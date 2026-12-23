<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Exceptions;

use Illuminate\Http\Client\Response;

/**
 * Exact answered with an error. `$reason` holds its own explanation, which is fit to show to a user.
 */
class RequestException extends ExactOnlineException
{
    final public function __construct(
        string $message,
        public readonly int $status,
        public readonly string $reason,
        public readonly string $method,
        public readonly string $path,
        public readonly ?string $correlationId = null,
    ) {
        parent::__construct($message, $status);
    }

    public static function fromResponse(Response $response, string $method, string $path): self
    {
        $status = $response->status();
        $reason = self::reason($response);

        $class = match (true) {
            $status === 401 => UnauthorizedException::class,
            $status === 403 => ForbiddenException::class,
            $status === 404 => NotFoundException::class,
            // Exact reports most validation problems as a 500 with an explanation.
            $status === 500 && $reason !== '', $status < 500 && $status !== 408 => RequestRejectedException::class,
            default => ServerException::class,
        };

        return new $class(
            "Exact Online answered {$method} {$path} with HTTP {$status}".($reason === '' ? '.' : ": {$reason}"),
            $status,
            $reason,
            $method,
            $path,
            $response->header('X-Exact-Correlation-Id') ?: null,
        );
    }

    private static function reason(Response $response): string
    {
        $message = $response->json('error.message.value') ?? $response->json('error.message') ?? $response->json('Message');

        return trim(is_string($message) && $message !== '' ? $message : $response->header('Reason'));
    }
}
