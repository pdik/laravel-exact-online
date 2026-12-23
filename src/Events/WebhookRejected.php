<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Events;

/**
 * An incoming webhook was refused or matched no connection. The connection is empty when the URL did not name one.
 */
class WebhookRejected extends ExactEvent
{
    public function __construct(
        string $connection,
        public readonly string $reason,
    ) {
        parent::__construct($connection);
    }
}
