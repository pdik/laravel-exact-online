<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Webhooks;

use Pdik\ExactOnline\Exceptions\ConfigurationException;
use Pdik\ExactOnline\Exceptions\WebhookRejectedException;
use SensitiveParameter;

/**
 * Exact signs webhooks in the body: `{"Content":{...},"HashCode":"..."}`, where HashCode is the HMAC-SHA256 of the
 * Content node exactly as sent. Needs no framework, so it also fits an existing webhook pipeline.
 */
final class Signature
{
    /**
     * Exact checks a new callback URL with an empty POST that must be answered with 200.
     */
    public static function isValidationPing(string $body): bool
    {
        return trim($body) === '';
    }

    /**
     * @param  string  $body  The raw request body. Decoding and encoding it again would change the hash.
     * @param  string|list<string>  $secrets
     */
    public static function verify(string $body, #[SensitiveParameter] string|array $secrets): WebhookCall
    {
        $secrets = array_filter((array) $secrets, fn (string $secret): bool => $secret !== '');
        $secrets !== [] || throw new ConfigurationException('No Exact Online webhook secret is configured.');

        if (preg_match('/^\s*\{\s*"Content"\s*:\s*(\{.*\})\s*,\s*"HashCode"\s*:\s*"([0-9a-fA-F]+)"\s*\}\s*$/sD', $body, $match) !== 1) {
            throw new WebhookRejectedException('The body is not an Exact Online webhook.');
        }

        foreach ($secrets as $secret) {
            if (hash_equals(self::sign($match[1], $secret), strtoupper($match[2]))) {
                return WebhookCall::fromContent($match[1]);
            }
        }

        throw new WebhookRejectedException('The webhook signature does not match.');
    }

    public static function sign(string $content, #[SensitiveParameter] string $secret): string
    {
        return strtoupper(hash_hmac('sha256', $content, $secret));
    }
}
