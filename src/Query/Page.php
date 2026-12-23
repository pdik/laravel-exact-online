<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Query;

use Illuminate\Http\Client\Response;

/**
 * One page of raw rows plus the link to the next.
 *
 * @internal
 */
final readonly class Page
{
    /**
     * @param  list<array<string, mixed>>  $rows
     */
    private function __construct(
        public array $rows,
        public ?string $next,
    ) {}

    /**
     * Exact uses `d.results`, a bare list (with $top) and a single object.
     */
    public static function fromResponse(Response $response): self
    {
        $data = $response->json('d');

        if (! is_array($data) || $data === []) {
            return new self([], null);
        }

        $rows = match (true) {
            array_is_list($data) => $data,
            array_key_exists('results', $data) => array_values((array) $data['results']),
            default => [$data],
        };

        $next = $data['__next'] ?? null;

        return new self(array_values(array_filter($rows, is_array(...))), is_string($next) && $next !== '' ? $next : null);
    }
}
