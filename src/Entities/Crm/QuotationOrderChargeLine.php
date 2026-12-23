<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Crm;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/crm/QuotationOrderChargeLines (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CRMQuotationOrderChargeLines
 *
 * @property string|null $ID Line ID of shipping method or order charges
 * @property float|null $AmountDC Amount excluded VAT in reporting currency for shipping cost or order charges
 * @property float|null $AmountFCExclVAT Amount excluded VAT in trading currency for shipping cost or order charges
 * @property float|null $AmountFCInclVAT Amount included VAT in trading currency for shipping cost or order charges
 * @property float|null $AmountVATFC VAT amount in trading currency for shipping cost or order charges
 * @property int|null $Division Division code
 * @property bool|null $IsShippingCost Indicates whether the order charge line is shipping cost
 * @property int|null $LineNumber Line number of shipping cost and order charges
 * @property string|null $OrderCharge ID of order charges is mandatory for order charge. However, it is not required for shipping cost
 * @property string|null $OrderChargeCode Code of shipping method or order charges
 * @property string|null $OrderChargeDescription Description from shipping method or order charges master
 * @property string|null $OrderChargesLineDescription Line description of shipping cost or order charges (only available in WD Premium packages)
 * @property string|null $QuotationID The OrderID identifies the quotation. All the lines of aquotation have the same QuotationID
 * @property string|null $VATCode VAT code that is used for shipping cost or order charges
 * @property string|null $VATDescription VAT description for shipping cost or order charges
 * @property float|null $VATPercentage The vat percentage of the VAT code. This is the percentage at the moment the invoice is created. It's also used for the default calculation...
 */
class QuotationOrderChargeLine extends Entity
{
    public const string PATH = 'crm/QuotationOrderChargeLines';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'crm-quotes';

    public const array TYPES = [
        'ID' => 'guid',
        'AmountDC' => 'float',
        'AmountFCExclVAT' => 'float',
        'AmountFCInclVAT' => 'float',
        'AmountVATFC' => 'float',
        'Division' => 'int',
        'IsShippingCost' => 'bool',
        'LineNumber' => 'int',
        'OrderCharge' => 'guid',
        'OrderChargeCode' => 'string',
        'OrderChargeDescription' => 'string',
        'OrderChargesLineDescription' => 'string',
        'QuotationID' => 'guid',
        'VATCode' => 'string',
        'VATDescription' => 'string',
        'VATPercentage' => 'float',
    ];

    public const array REQUIRED = [
        'QuotationID',
    ];

    public const array READ_ONLY = [
        'AmountDC',
        'AmountVATFC',
        'Division',
        'LineNumber',
        'OrderChargeCode',
        'OrderChargeDescription',
        'VATDescription',
        'VATPercentage',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
