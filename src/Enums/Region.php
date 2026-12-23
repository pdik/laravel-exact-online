<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Enums;

/**
 * Country sites of Exact Online. An app is registered on one of them.
 */
enum Region: string
{
    case Netherlands = 'nl';
    case Belgium = 'be';
    case Germany = 'de';
    case France = 'fr';
    case Spain = 'es';
    case UnitedKingdom = 'uk';
    case UnitedStates = 'us';

    public function baseUrl(): string
    {
        return 'https://start.exactonline.'.match ($this) {
            self::UnitedKingdom => 'co.uk',
            self::UnitedStates => 'com',
            default => $this->value,
        };
    }
}
