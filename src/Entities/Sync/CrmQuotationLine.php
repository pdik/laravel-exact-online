<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/CRM/QuotationLines (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncCRMQuotationLines
 *
 * @property int|null $Timestamp Timestamp
 * @property float|null $AmountDC Amount in the default currency of the company
 * @property float|null $AmountDiscount Discount amount in the currency of the transaction
 * @property float|null $AmountDiscountExclVat Discount amount excluding VAT in the currency of the transaction
 * @property float|null $AmountFC Amount in the currency of the transaction
 * @property string|null $CostCenter Reference to Cost center
 * @property string|null $CostCenterDescription Description of CostCenter
 * @property string|null $CostUnit Reference to Cost unit
 * @property string|null $CostUnitDescription Description of CostUnit
 * @property CarbonImmutable|null $Created Date and time on which the quotation was created
 * @property string|null $Creator User ID of the creator
 * @property string|null $CreatorFullName Name of the creator
 * @property string|null $CustomerItemCode Code the customer uses for this item
 * @property string|null $CustomField Custom field endpoint
 * @property string|null $Description By default this contains the item description
 * @property float|null $Discount Discount given on the default price. This is stored as a fraction. ie 5.5% is stored as .055
 * @property int|null $Division Division code
 * @property string|null $ID Primary key
 * @property string|null $Item Reference to the item that is sold in this quotation line
 * @property string|null $ItemDescription Description of the item
 * @property int|null $LineNumber Indicates the sequence of the lines within one quotation
 * @property CarbonImmutable|null $Modified Date and time on which the quotation was last modified
 * @property string|null $Modifier User ID of the modifier
 * @property string|null $ModifierFullName Name of the modifier
 * @property float|null $NetPrice Net price of the quotation line
 * @property string|null $Notes Extra notes
 * @property bool|null $Optional Indicates the optional line
 * @property float|null $Quantity The number of items sold in default units. The quantity shown in the entry screen is Quantity * UnitFactor
 * @property string|null $QuotationID Identifies the quotation. All the lines of a quotation have the same QuotationID
 * @property int|null $QuotationNumber Unique number to indentify the quotation. By default this number is based on the setting for first available number
 * @property string|null $UnitCode Code of the item unit
 * @property string|null $UnitDescription Description of the item unit
 * @property float|null $UnitPrice Price per item unit
 * @property float|null $VATAmountFC VAT amount of the line in the currency of the transaction
 * @property string|null $VATCode The VAT code that is used when the quotation is invoiced
 * @property string|null $VATDescription Description of the VAT code
 * @property float|null $VATPercentage The VAT percentage of the VAT code
 */
class CrmQuotationLine extends Entity
{
    public const string PATH = 'sync/CRM/QuotationLines';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'crm-quotes';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'AmountDC' => 'float',
        'AmountDiscount' => 'float',
        'AmountDiscountExclVat' => 'float',
        'AmountFC' => 'float',
        'CostCenter' => 'string',
        'CostCenterDescription' => 'string',
        'CostUnit' => 'string',
        'CostUnitDescription' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomerItemCode' => 'string',
        'CustomField' => 'string',
        'Description' => 'string',
        'Discount' => 'float',
        'Division' => 'int',
        'ID' => 'guid',
        'Item' => 'guid',
        'ItemDescription' => 'string',
        'LineNumber' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'NetPrice' => 'float',
        'Notes' => 'string',
        'Optional' => 'bool',
        'Quantity' => 'float',
        'QuotationID' => 'guid',
        'QuotationNumber' => 'int',
        'UnitCode' => 'string',
        'UnitDescription' => 'string',
        'UnitPrice' => 'float',
        'VATAmountFC' => 'float',
        'VATCode' => 'string',
        'VATDescription' => 'string',
        'VATPercentage' => 'float',
    ];
}
