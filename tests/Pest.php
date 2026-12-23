<?php

declare(strict_types=1);

use Pdik\ExactOnline\Tests\TestCase;

pest()->extend(TestCase::class)->in('Feature', 'Unit');

const GUID = '11111111-2222-3333-4444-555555555555';

/** @param array<int, array<string, mixed>> $rows */
function rows(array $rows, ?string $next = null): array
{
    return ['d' => array_filter(['results' => $rows, '__next' => $next], fn ($value) => $value !== null)];
}

function exactError(string $message): array
{
    return ['error' => ['code' => '', 'message' => ['lang' => '', 'value' => $message]]];
}
