<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Http;

use GuzzleHttp\Exception\ConnectException;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Sleep;
use Pdik\ExactOnline\Auth\Credentials;
use Pdik\ExactOnline\Auth\TokenManager;
use Pdik\ExactOnline\Concerns\HasServices;
use Pdik\ExactOnline\Contracts\CredentialsResolver;
use Pdik\ExactOnline\Entities\Entity;
use Pdik\ExactOnline\Entities\EntityMap;
use Pdik\ExactOnline\Entities\System\Me;
use Pdik\ExactOnline\Events\RateLimited;
use Pdik\ExactOnline\Events\ResponseReceived;
use Pdik\ExactOnline\Exceptions\ConfigurationException;
use Pdik\ExactOnline\Exceptions\ConnectionFailedException;
use Pdik\ExactOnline\Exceptions\ExactOnlineException;
use Pdik\ExactOnline\Exceptions\InvalidQueryException;
use Pdik\ExactOnline\Exceptions\NotConnectedException;
use Pdik\ExactOnline\Exceptions\OutcomeUnknownException;
use Pdik\ExactOnline\Exceptions\RateLimitedException;
use Pdik\ExactOnline\Exceptions\RequestException;
use Pdik\ExactOnline\Exceptions\ServerException;
use Pdik\ExactOnline\Query\Builder;
use Pdik\ExactOnline\Support\EventDispatcher;
use Pdik\ExactOnline\Sync\Synchronizer;
use Pdik\ExactOnline\Webhooks\SubscriptionManager;

/**
 * Talks to Exact Online for one connection and one division. Holds no tokens, so an instance
 * stays valid for as long as you like, also in long-running workers.
 */
final readonly class ExactClient
{
    use HasServices;

    public function __construct(
        public string $connection,
        private ?int $divisionOverride,
        private Factory $http,
        private TokenManager $tokens,
        private CredentialsResolver $credentials,
        private CallGuard $guard,
        private EventDispatcher $events,
        private Repository $config,
        private EntityMap $entities,
    ) {}

    /**
     * The same connection, pointed at another administration.
     */
    public function forDivision(int $division): self
    {
        return new self($this->connection, $division, $this->http, $this->tokens, $this->credentials, $this->guard, $this->events, $this->config, $this->entities);
    }

    public function division(): int
    {
        return $this->divisionOverride
            ?? $this->tokens->current($this->connection)->division
            ?? throw new ConfigurationException("Connection [{$this->connection}] has no division; pick one with forDivision().");
    }

    /**
     * @template TEntity of Entity
     *
     * @param  class-string<TEntity>  $entity
     * @return Builder<TEntity>
     */
    public function query(string $entity): Builder
    {
        /** @var class-string<TEntity> $class */
        $class = $this->entities->resolve($entity);

        return new Builder($this, $class, $this->entities);
    }

    /**
     * The authorised user, including the division they last worked in.
     */
    public function user(): Me
    {
        return $this->query(Me::class)->first() ?? throw new ConnectionFailedException('Exact Online did not return the current user.');
    }

    public function synchronizer(): Synchronizer
    {
        return app()->make(Synchronizer::class, ['client' => $this]);
    }

    public function webhookSubscriptions(): SubscriptionManager
    {
        return new SubscriptionManager($this, $this->config);
    }

    /**
     * @param  array<string, scalar|null>  $query
     */
    public function get(string $path, array $query = []): Response
    {
        return $this->send('GET', $path, $query);
    }

    /**
     * @param  array<string, mixed>  $body
     */
    public function post(string $path, array $body): Response
    {
        return $this->send('POST', $path, body: $body);
    }

    /**
     * @param  array<string, mixed>  $body
     */
    public function put(string $path, array $body): Response
    {
        return $this->send('PUT', $path, body: $body);
    }

    public function delete(string $path): Response
    {
        return $this->send('DELETE', $path);
    }

    /**
     * Fetch the content behind a link Exact returned, such as DocumentAttachment::$Url or Item::$PictureUrl.
     */
    public function download(string $url): string
    {
        return $this->send('GET', $url, headers: ['Accept' => '*/*'])->body();
    }

    /**
     * Send a request. The path may start with `{division}`, be relative to the division, or be a full URL Exact returned.
     *
     * @param  array<string, scalar|null>  $query
     * @param  array<string, mixed>|null  $body
     * @param  array<string, string>  $headers
     */
    public function send(string $method, string $path, array $query = [], ?array $body = null, array $headers = []): Response
    {
        $credentials = $this->credentials->resolve($this->connection);
        $division = $this->needsDivision($path) ? $this->division() : null;
        $url = $this->url($credentials, $path, $division, $query);
        $endpoint = $this->endpoint($url);
        // Exact counts per app and division, whichever user makes the call.
        $budget = hash('xxh128', $credentials->clientId).':'.($division ?? $this->divisionIn($url) ?? $this->connection);

        $retries = $method === 'GET' ? (int) $this->config->get('exact-online.http.retries', 2) : 0;
        $waited = 0;

        for ($attempt = 0; ; $attempt++) {
            try {
                return $this->guard->sequentially($budget, fn (): Response => $this->attempt($method, $url, $endpoint, $budget, $body, $headers));
            } catch (RateLimitedException $exception) {
                $this->events->dispatch(new RateLimited($this->connection, $division, $exception->retryAfter, $exception->daily));
                $waited += $exception->retryAfter;

                // A refused call was never executed, so waiting and repeating is safe for every method.
                if ($exception->daily || $waited > (int) $this->config->get('exact-online.limits.max_wait', 60)) {
                    throw $exception;
                }

                Sleep::for($exception->retryAfter)->seconds();
                $attempt--;
            } catch (ConnectionFailedException|ServerException $exception) {
                if ($attempt >= $retries) {
                    throw $exception;
                }

                Sleep::for(500 * 2 ** $attempt)->milliseconds();
            }
        }
    }

    /**
     * @param  array<string, mixed>|null  $body
     * @param  array<string, string>  $headers
     */
    private function attempt(string $method, string $url, string $endpoint, string $budget, ?array $body, array $headers): Response
    {
        $this->guard->check($budget, $endpoint);

        $token = $this->tokens->current($this->connection);
        $response = $this->transmit($method, $url, $endpoint, $token->accessToken, $body, $headers);

        if ($response->status() === 401) {
            try {
                $fresh = $this->tokens->refresh($this->connection, $token);
            } catch (NotConnectedException $exception) {
                throw $exception;
            } catch (ExactOnlineException $exception) {
                $this->guard->record($budget, $endpoint, $response);

                throw $exception;
            }

            if ($fresh->accessToken !== $token->accessToken) {
                $this->guard->record($budget, $endpoint, $response);
                $response = $this->transmit($method, $url, $endpoint, $fresh->accessToken, $body, $headers);
            }
        }

        if ($response->status() === 429) {
            throw $this->guard->refused($budget, $response);
        }

        $this->guard->record($budget, $endpoint, $response);

        if ($response->successful()) {
            return $response;
        }

        $exception = RequestException::fromResponse($response, $method, $endpoint);

        throw $method === 'POST' && $exception instanceof ServerException
            ? new OutcomeUnknownException("Exact Online failed while handling POST {$endpoint} (HTTP {$response->status()}); check whether the record exists before retrying.", previous: $exception)
            : $exception;
    }

    /**
     * @param  array<string, mixed>|null  $body
     * @param  array<string, string>  $headers
     */
    private function transmit(string $method, string $url, string $endpoint, string $accessToken, ?array $body, array $headers): Response
    {
        $started = hrtime(true);

        try {
            $request = $this->http->withToken($accessToken)
                ->withHeaders($headers + ['Accept' => 'application/json'])
                ->connectTimeout((int) $this->config->get('exact-online.http.connect_timeout', 5))
                ->timeout((int) $this->config->get('exact-online.http.timeout', 30))
                // Redirects could carry the bearer token to another host.
                ->withoutRedirecting();

            if ($body !== null) {
                // Exact fails on escaped slashes, for example in a webhook's CallbackURL.
                $request->withBody(json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION));
            }

            $response = $request->send($method, $url);
        } catch (ConnectionException $exception) {
            if ($method === 'POST' && ! $this->neverSent($exception)) {
                throw new OutcomeUnknownException("No answer to POST {$endpoint}; check whether the record exists before retrying.", previous: $exception);
            }

            throw new ConnectionFailedException("Exact Online could not be reached for {$method} {$endpoint}.", previous: $exception);
        }

        $remaining = fn (string $header): ?int => is_numeric($response->header($header)) ? (int) $response->header($header) : null;

        $this->events->dispatch(new ResponseReceived(
            $this->connection, $method, $endpoint, $response->status(), (hrtime(true) - $started) / 1e6, $this->divisionIn($url),
            $remaining('X-RateLimit-Remaining'), $remaining('X-RateLimit-Minutely-Remaining'),
        ));

        return $response;
    }

    /**
     * Failing to resolve the host or to open the connection means Exact never saw the request.
     */
    private function neverSent(ConnectionException $exception): bool
    {
        $previous = $exception->getPrevious();

        if (! $previous instanceof ConnectException) {
            return false;
        }

        // Guzzle 7 also uses this class for timeouts and answers that never came. From Guzzle 8 on it only means that no
        // connection was made.
        return ! is_callable([$previous, 'getHandlerContext'])
            || in_array($previous->getHandlerContext()['errno'] ?? null, [5, 6, 7, 35, 60], true);
    }

    private function needsDivision(string $path): bool
    {
        return ! str_starts_with($path, 'https://') && ! str_starts_with($path, 'current/');
    }

    /**
     * @param  array<string, scalar|null>  $query
     */
    private function url(Credentials $credentials, string $path, ?int $division, array $query): string
    {
        if (str_starts_with($path, 'https://')) {
            // Links come out of response bodies; only ever send the token to Exact itself.
            if (! str_starts_with($path, $credentials->baseUrl.'/')) {
                throw new InvalidQueryException('Refusing to send an Exact Online token to another host.');
            }

            return $path;
        }

        $path = ltrim($path, '/');

        if ($division !== null) {
            $path = str_contains($path, '{division}') ? str_replace('{division}', (string) $division, $path) : "{$division}/{$path}";
        }

        $query = array_filter($query, fn (mixed $value): bool => $value !== null);

        return "{$credentials->baseUrl}/api/v1/{$path}".($query === [] ? '' : '?'.http_build_query($query, '', '&', PHP_QUERY_RFC3986));
    }

    /**
     * The endpoint without host, division, key or query, as used for error budgets and messages.
     */
    private function endpoint(string $url): string
    {
        $path = (string) preg_replace('#^/api/v1/#', '', (string) parse_url($url, PHP_URL_PATH));

        return (string) preg_replace(['#^(beta/)?\d+/#', '#\(.*$#'], ['$1', ''], $path);
    }

    private function divisionIn(string $url): ?int
    {
        return preg_match('#/api/v1/(?:beta/)?(\d+)/#', $url, $match) === 1 ? (int) $match[1] : null;
    }
}
