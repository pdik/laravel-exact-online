<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Contracts;

use Pdik\ExactOnline\Auth\Credentials;

/**
 * Supplies the app registration for a connection. Swap it when tenants use their own app or country site.
 */
interface CredentialsResolver
{
    public function resolve(string $connection): Credentials;
}
