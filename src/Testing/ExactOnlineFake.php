<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Testing;

use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Contracts\Container\Container;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Str;
use Pdik\ExactOnline\Auth\Credentials;
use Pdik\ExactOnline\Auth\Stores\ArrayTokenStore;
use Pdik\ExactOnline\Auth\Token;
use Pdik\ExactOnline\Contracts\CredentialsResolver;
use Pdik\ExactOnline\Contracts\CursorStore;
use Pdik\ExactOnline\Contracts\TokenStore;
use Pdik\ExactOnline\Entities\Entity;
use Pdik\ExactOnline\Entities\System\Me;
use Pdik\ExactOnline\Exceptions\InvalidQueryException;
use Pdik\ExactOnline\Support\Cast;
use Pdik\ExactOnline\Sync\ArrayCursorStore;
use Pdik\ExactOnline\Webhooks\Action;
use Pdik\ExactOnline\Webhooks\Signature;
use Pdik\ExactOnline\Webhooks\Topic;
use PHPUnit\Framework\Assert;

/**
 * Stand-in for Exact Online in the tests of your app. The real client, query builder and validation run; only
 * the network is replaced, and calls to Exact do not show up in Http::assertSent(). Rows with a property that Exact does not have are refused, so fixtures stay honest.
 */
final class ExactOnlineFake
{
    private const string BASE_URL = 'https://start.exactonline.nl';

    private const string WEBHOOK_SECRET = 'fake-webhook-secret';

    /** @var array<string, list<list<array<string, mixed>>>> Pages per path. */
    private array $pages = [];

    /** @var array<string, list<array{int, string, (Closure(array<string, mixed>, string): bool)|null}>> */
    private array $errors = [];

    /** @var array<string, array<string, string>> Key property and its type per path. */
    private array $keys = [];

    private int $lastNumber = 0;

    /** @var list<array{method: string, path: string, body: array<string, mixed>, url: string}> */
    private array $sent = [];

    public function __construct(
        private readonly Container $container,
        private readonly int $division,
        string $connection,
    ) {
        $credentials = new Credentials('fake-client', 'fake-secret', 'https://example.test/callback', [self::WEBHOOK_SECRET], self::BASE_URL);

        $container->instance(TokenStore::class, new ArrayTokenStore);
        $container->instance(CursorStore::class, new ArrayCursorStore);
        $container->instance(CredentialsResolver::class, new class($credentials) implements CredentialsResolver
        {
            public function __construct(private readonly Credentials $credentials) {}

            public function resolve(string $connection): Credentials
            {
                return $this->credentials;
            }
        });
        $this->connect($connection);

        // A client of its own: whatever the test does with Http::fake() neither hides these answers nor is hidden.
        $http = new Factory($container->make(Dispatcher::class));
        $http->preventStrayRequests();
        $http->fake(fn (Request $request) => $this->answer($request));
        $container->instance('exact-online.http', $http);
    }

    /**
     * Add a connection with a valid token.
     */
    public function connect(string $connection, ?int $division = null): self
    {
        $this->container->make(TokenStore::class)->save($connection, new Token('fake-access', 'fake-refresh', CarbonImmutable::now()->addMinutes(10), $division ?? $this->division));

        return $this;
    }

    /**
     * What reading this endpoint returns. Pass more lists to answer in pages. Filters are not applied.
     *
     * @param  class-string<Entity>  $entity
     * @param  list<array<string, mixed>>  ...$pages
     */
    public function returns(string $entity, array ...$pages): self
    {
        foreach ($pages as $rows) {
            foreach ($rows as $row) {
                $unknown = array_diff_key($row, $entity::TYPES, $entity::RELATIONS);
                $unknown === [] || throw new InvalidQueryException('Exact Online has no '.implode(', ', array_keys($unknown)).' on '.$entity::PATH.'.');
            }
        }

        $this->pages[strtolower($entity::PATH)] = array_values($pages);

        return $this;
    }

    /**
     * Answer calls to this endpoint with an error: all of them, or only those that match. Matching failures add up;
     * one without a closure replaces them.
     *
     * @param  class-string<Entity>  $entity
     * @param  (Closure(array<string, mixed>, string): bool)|null  $when  Receives the body and the decoded URL.
     */
    public function fails(string $entity, int $status = 500, string $reason = 'Something is wrong', ?Closure $when = null): self
    {
        $path = strtolower($entity::PATH);
        $this->errors[$path] = [...$when === null ? [] : $this->errors[$path] ?? [], [$status, $reason, $when]];

        return $this;
    }

    /**
     * A signed webhook body, to post to your webhook route.
     */
    public function webhook(Topic|string $topic, string $key, Action $action = Action::Update, ?int $division = null): string
    {
        $content = json_encode([
            'Topic' => Topic::name($topic),
            'ClientId' => '00000000-0000-0000-0000-000000000001',
            'Division' => $division ?? $this->division,
            'Action' => $action->value,
            'Key' => $key,
            'ExactOnlineEndpoint' => self::BASE_URL.'/api/v1/'.($division ?? $this->division)."/(guid'{$key}')",
            'EventCreatedOn' => CarbonImmutable::now(Cast::timezone())->format('Y-m-d\TH:i:s.v'),
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);

        return '{"Content":'.$content.',"HashCode":"'.Signature::sign($content, self::WEBHOOK_SECRET).'"}';
    }

    /**
     * @param  class-string<Entity>  $entity
     * @param  (Closure(array<string, mixed>, string): bool)|null  $matches  Receives the body and the decoded URL.
     */
    public function assertSent(string $method, string $entity, ?Closure $matches = null, ?int $times = null): self
    {
        $found = $this->matching($method, $entity, $matches);

        $times === null
            ? Assert::assertNotEmpty($found, "No matching {$method} ".$entity::PATH.' was sent.')
            : Assert::assertCount($times, $found, "Expected {$times} matching {$method} ".$entity::PATH.'.');

        return $this;
    }

    /**
     * @param  class-string<Entity>  $entity
     */
    public function assertNotSent(string $method, string $entity): self
    {
        Assert::assertEmpty($this->matching($method, $entity, null), "Unexpected {$method} ".$entity::PATH.'.');

        return $this;
    }

    public function assertNothingSent(): self
    {
        Assert::assertEmpty($this->sent, 'Requests were sent to Exact Online.');

        return $this;
    }

    /**
     * @param  class-string<Entity>  $entity
     * @return list<array{method: string, path: string, body: array<string, mixed>, url: string}>
     */
    private function matching(string $method, string $entity, ?Closure $matches): array
    {
        return array_values(array_filter($this->sent, fn (array $sent): bool => $sent['method'] === strtoupper($method)
            && $sent['path'] === strtolower($entity::PATH)
            && ($matches === null || $matches($sent['body'], $sent['url']))));
    }

    private function answer(Request $request): mixed
    {
        if (str_ends_with($request->url(), '/api/oauth2/token')) {
            return Factory::response(['access_token' => 'fake-access-'.Str::random(8), 'refresh_token' => 'fake-refresh', 'expires_in' => '600']);
        }

        $url = rawurldecode($request->url());
        $path = strtolower((string) preg_replace(['#^.*?/api/v1/(beta/)?(\d+/)?#', '#[(?].*$#s', '#/\$count$#'], '', $url));
        $body = in_array($request->method(), ['POST', 'PUT'], true) ? (array) json_decode($request->body(), true) : [];
        $this->sent[] = ['method' => $request->method(), 'path' => $path, 'body' => $body, 'url' => $url];

        foreach ($this->errors[$path] ?? [] as [$status, $reason, $when]) {
            if ($when === null || $when($body, $url)) {
                return Factory::response(['error' => ['code' => '', 'message' => ['lang' => '', 'value' => $reason]]], $status);
            }
        }

        return match ($request->method()) {
            'GET' => $this->read($path, $url),
            'POST' => Factory::response(['d' => ($this->pages[$path][0][0] ?? []) + $body + $this->newKey($path)], 201),
            default => Factory::response('', 204),
        };
    }

    /**
     * A new key for a created record, as Exact would hand out.
     *
     * @return array<string, string|int>
     */
    private function newKey(string $path): array
    {
        $key = [];

        foreach ($this->keys[$path] ??= $this->keyTypes($path) as $property => $type) {
            $key += match ($type) {
                'guid' => [$property => (string) Str::uuid()],
                'int', 'int64' => [$property => ++$this->lastNumber],
                default => [],
            };
        }

        return $key;
    }

    /**
     * @return array<string, string>
     */
    private function keyTypes(string $path): array
    {
        $service = Str::before($path, '/');

        foreach (glob(dirname(__DIR__).'/Entities/*/*.php') ?: [] as $file) {
            $folder = basename(dirname($file));

            if (strtolower($folder) !== $service) {
                continue;
            }

            /** @var class-string<Entity> $class */
            $class = 'Pdik\\ExactOnline\\Entities\\'.$folder.'\\'.basename($file, '.php');

            if (strtolower($class::PATH) === $path) {
                return array_intersect_key($class::TYPES, array_flip($class::KEY));
            }
        }

        return [];
    }

    private function read(string $path, string $url): mixed
    {
        $pages = $this->pages[$path] ?? [strtolower(Me::PATH) === $path ? [['CurrentDivision' => $this->division]] : []];

        if (str_contains($url, '/$count')) {
            return Factory::response((string) array_sum(array_map(count(...), $pages)));
        }

        $number = preg_match('/fakePage=(\d+)/', $url, $match) === 1 ? (int) $match[1] : 0;
        $data = ['results' => $pages[$number] ?? []];

        if (isset($pages[$number + 1])) {
            $data['__next'] = self::BASE_URL."/api/v1/{$this->division}/{$path}?fakePage=".($number + 1);
        }

        return Factory::response(['d' => $data]);
    }
}
