<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Cashflow;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/cashflow/Banks (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CashflowBanks
 *
 * @property string|null $ID Primary key
 * @property string|null $BankName The name of the bank
 * @property string|null $BICCode The bank identification code of the bank
 * @property string|null $Country The country in which the bank is based
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Description The extended description of the bank
 * @property string|null $Format The account format used by the bank
 * @property string|null $HomePageAddress The website of the bank
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Status The status of the bank. A = Active, P = Passive
 */
class Bank extends Entity
{
    public const string PATH = 'cashflow/Banks';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'financial-cashflow';

    public const array TYPES = [
        'ID' => 'guid',
        'BankName' => 'string',
        'BICCode' => 'string',
        'Country' => 'string',
        'Created' => 'datetime',
        'Description' => 'string',
        'Format' => 'string',
        'HomePageAddress' => 'string',
        'Modified' => 'datetime',
        'Status' => 'string',
    ];
}
