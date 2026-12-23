<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Cashflow;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/beta/{division}/cashflow/AllocationRule (GET, POST, PUT, DELETE) [beta]
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CashflowAllocationRule
 *
 * @property string|null $ID Primary key
 * @property string|null $Account The account ID to which the imported bank transaction must be allocated.
 * @property string|null $AccountBankAccount The bank account number that should be in the imported bank transaction in order to perform the automatic allocation on bank account. Either...
 * @property string|null $Costcenter The cost centre that will be allocated to the imported bank transaction.
 * @property string|null $Costunit The cost unit that will be allocated to the imported bank transaction.
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property int|null $Division Division Code
 * @property string|null $GLAccount The G/L account to which the imported bank transaction must be allocated.
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $VATCode The VAT code that will be allocated to the imported bank transaction.
 * @property string|null $Words Words for the automatic allocation. Either bank account or word must be filled.
 */
class AllocationRule extends Entity
{
    public const string PATH = 'cashflow/AllocationRule';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'financial-cashflow';

    public const bool BETA = true;

    public const string PREFIX = 'beta/{division}/';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountBankAccount' => 'string',
        'Costcenter' => 'string',
        'Costunit' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'Division' => 'int',
        'GLAccount' => 'guid',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'VATCode' => 'string',
        'Words' => 'string',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'Division',
        'Modified',
        'Modifier',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
