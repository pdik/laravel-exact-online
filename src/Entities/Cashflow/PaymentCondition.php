<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Cashflow;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/cashflow/PaymentConditions (GET, POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CashflowPaymentConditions
 *
 * @property string|null $ID Primary key
 * @property string|null $Code Code of the payment condition
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $CreditManagementScenario Default credit management scenario to be used for new payment terms
 * @property string|null $CreditManagementScenarioCode Code of CreditManagementScenario
 * @property string|null $CreditManagementScenarioDescription Description of CreditManagementScenario
 * @property string|null $Description Description of the payment condition
 * @property string|null $DiscountCalculation Indicates how the discount amount is calculated. Values: E = Excluding VAT, I = Including VAT
 * @property int|null $DiscountPaymentDays Number of days to pay within, to have the right to take the discount
 * @property float|null $DiscountPercentage Discount percentage
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property int|null $PaymentDays Number of days to be included in the due date calculation. Example: invoice date = 17/01 PaymentEndOfMonths = 2 => 31/03 PaymentDays = 15 =>...
 * @property string|null $PaymentDiscountType Type of payment discount. Values: B = Settlement discount, K = Credit surcharge
 * @property int|null $PaymentEndOfMonths Number of month endings to be included in the due date calculation
 * @property string|null $PaymentMethod Method of payment. Values: B = On credit, I = Collection, K = Cash, Q = PSP Collection
 * @property float|null $Percentage Percentage (stored as fraction) of total invoice amount
 * @property string|null $VATCalculation Indicates how the VAT amount is calculated Values: E = Excluding discount, I = Including discount
 */
class PaymentCondition extends Entity
{
    public const string PATH = 'cashflow/PaymentConditions';

    public const array METHODS = ['GET', 'POST'];

    public const ?string SCOPE = 'financial-cashflow';

    public const array TYPES = [
        'ID' => 'guid',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CreditManagementScenario' => 'guid',
        'CreditManagementScenarioCode' => 'string',
        'CreditManagementScenarioDescription' => 'string',
        'Description' => 'string',
        'DiscountCalculation' => 'string',
        'DiscountPaymentDays' => 'int',
        'DiscountPercentage' => 'float',
        'Division' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'PaymentDays' => 'int',
        'PaymentDiscountType' => 'string',
        'PaymentEndOfMonths' => 'int',
        'PaymentMethod' => 'string',
        'Percentage' => 'float',
        'VATCalculation' => 'string',
    ];

    public const array REQUIRED = [
        'Code',
        'Description',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'CreditManagementScenarioCode',
        'CreditManagementScenarioDescription',
        'Division',
        'Modified',
        'Modifier',
        'ModifierFullName',
    ];
}
