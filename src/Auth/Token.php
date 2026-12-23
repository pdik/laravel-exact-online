<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Auth;

use Carbon\CarbonImmutable;
use SensitiveParameter;

/**
 * Everything needed to act on behalf of one Exact Online connection.
 */
final readonly class Token
{
    public function __construct(
        #[SensitiveParameter]
        public string $accessToken,
        #[SensitiveParameter]
        public string $refreshToken,
        public CarbonImmutable $expiresAt,
        public ?int $division = null,
    ) {}

    public function isUsable(int $leewaySeconds = 0): bool
    {
        return $this->expiresAt->subSeconds($leewaySeconds)->isFuture();
    }

    public function withDivision(?int $division): self
    {
        return new self($this->accessToken, $this->refreshToken, $this->expiresAt, $division);
    }

    /**
     * @return array<string, mixed>
     */
    public function __debugInfo(): array
    {
        return ['accessToken' => '***', 'refreshToken' => '***', 'expiresAt' => $this->expiresAt, 'division' => $this->division];
    }
}
