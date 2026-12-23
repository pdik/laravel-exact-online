<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Contracts;

/**
 * Finds the connections a webhook belongs to when the callback URL does not name one.
 */
interface ResolvesConnections
{
    /**
     * @return list<string>
     */
    public function connectionsForDivision(int $division): array;
}
