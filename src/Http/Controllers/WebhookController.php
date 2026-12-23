<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Pdik\ExactOnline\Webhooks\WebhookHandler;

final readonly class WebhookController
{
    public function __construct(private WebhookHandler $webhooks) {}

    public function __invoke(Request $request, ?string $connection = null): Response
    {
        return $this->webhooks->handle($request, $connection);
    }
}
