<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\OpeningBalance;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/openingbalance/CurrentYear/AfterEntry (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=OpeningBalanceCurrentYearAfterEntry
 *
 * @property int|null $Division Division code.
 * @property string|null $GLAccount The balance sheet account.
 * @property int|null $ReportingYear The reporting year of the opening balance.
 * @property float|null $Amount The opening balance amount of the G/L account.
 * @property string|null $BalanceSide Indicates whether the G/L account is a debit or credit account. D = Debit, C = Credit.
 * @property string|null $GLAccountCode The code of the G/L account.
 * @property string|null $GLAccountDescription The description of the G/L account.
 */
class CurrentYearAfterEntry extends Entity
{
    public const string PATH = 'openingbalance/CurrentYear/AfterEntry';

    public const array METHODS = ['GET'];

    public const array KEY = ['Division', 'GLAccount', 'ReportingYear'];

    public const ?string SCOPE = 'financial-accounting';

    public const array TYPES = [
        'Division' => 'int',
        'GLAccount' => 'guid',
        'ReportingYear' => 'int',
        'Amount' => 'float',
        'BalanceSide' => 'string',
        'GLAccountCode' => 'string',
        'GLAccountDescription' => 'string',
    ];
}
