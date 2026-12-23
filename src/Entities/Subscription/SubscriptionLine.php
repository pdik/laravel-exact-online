<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Subscription;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/subscription/SubscriptionLines (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SubscriptionSubscriptionLines
 *
 * @property string|null $ID Primary key
 * @property float|null $AmountDC Amount in the default currency of the company
 * @property float|null $AmountFC Amount in the currency of the transaction
 * @property string|null $Costcenter Cost center linked to the subscription line
 * @property string|null $Costunit Cost unit linked to the subscription line
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property string|null $Description Description of the subscription line
 * @property float|null $Discount Discount percentage of the subscription line
 * @property int|null $Division Code of division the subscription line is made
 * @property string|null $EntryID Entry ID referencing to the subscription
 * @property CarbonImmutable|null $FromDate The date which the subscription line starts
 * @property string|null $Item The item that is used by the subscription line for sales details. Reference to Item
 * @property string|null $ItemDescription Description of Item used by the subscription line
 * @property int|null $LineNumber Line number of the subscription line per subscription
 * @property int|null $LineType Reference to LineType endpoint
 * @property string|null $LineTypeDescription Description of LineType
 * @property CarbonImmutable|null $Modified Date and time when the subscription line has been modified
 * @property float|null $NetPrice Net price in the currency of the transaction
 * @property string|null $Notes To add or retrieve additional information in the subscription line
 * @property float|null $Quantity Quantity of item used in the subscription line
 * @property int|null $SubscriptionNumber Subscription number of the subscription line per subscription
 * @property CarbonImmutable|null $ToDate The date the subscription line ends
 * @property string|null $UnitCode The code of the unit used in the subscription line. E.g: kg, meter
 * @property string|null $UnitDescription Description of Unit used in the subscription line
 * @property float|null $UnitPrice Unit price in the currency of the transaction (price * unit factor)
 * @property float|null $VATAmountFC Vat Amount in the currency of the transaction
 * @property string|null $VATCode VAT code that is used in the subscription line
 * @property string|null $VATCodeDescription Description of VAT code that is used in the subscription line
 */
class SubscriptionLine extends Entity
{
    public const string PATH = 'subscription/SubscriptionLines';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'sales-contracts';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'ID' => 'guid',
        'AmountDC' => 'float',
        'AmountFC' => 'float',
        'Costcenter' => 'string',
        'Costunit' => 'string',
        'CustomField' => 'string',
        'Description' => 'string',
        'Discount' => 'float',
        'Division' => 'int',
        'EntryID' => 'guid',
        'FromDate' => 'datetime',
        'Item' => 'guid',
        'ItemDescription' => 'string',
        'LineNumber' => 'int',
        'LineType' => 'int',
        'LineTypeDescription' => 'string',
        'Modified' => 'datetime',
        'NetPrice' => 'float',
        'Notes' => 'string',
        'Quantity' => 'float',
        'SubscriptionNumber' => 'int',
        'ToDate' => 'datetime',
        'UnitCode' => 'string',
        'UnitDescription' => 'string',
        'UnitPrice' => 'float',
        'VATAmountFC' => 'float',
        'VATCode' => 'string',
        'VATCodeDescription' => 'string',
    ];

    public const array REQUIRED = [
        'EntryID',
        'Item',
    ];

    public const array READ_ONLY = [
        'CustomField',
        'Division',
        'ItemDescription',
        'LineNumber',
        'LineTypeDescription',
        'Modified',
        'SubscriptionNumber',
        'UnitDescription',
        'VATCodeDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
