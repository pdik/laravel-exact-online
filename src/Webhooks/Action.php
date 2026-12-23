<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Webhooks;

/**
 * Exact has no separate action for new records: creating one is reported as an update.
 */
enum Action: string
{
    case Update = 'Update';
    case Delete = 'Delete';
}
