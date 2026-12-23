<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\SalesOrder;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/salesorder/GoodsDeliveries (GET, POST, PUT)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SalesOrderGoodsDeliveries
 *
 * @property string|null $EntryID Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of the creator
 * @property string|null $CreatorFullName Name of the creator
 * @property string|null $DeliveryAccount Reference to account for delivery
 * @property string|null $DeliveryAccountCode Delivery account code
 * @property string|null $DeliveryAccountName Account name
 * @property string|null $DeliveryAddress Reference to shipping address
 * @property string|null $DeliveryContact Reference to contact for delivery
 * @property string|null $DeliveryContactPersonFullName Name of the contact person of the customer who will receive delivered goods
 * @property CarbonImmutable|null $DeliveryDate Date of goods delivery
 * @property int|null $DeliveryNumber Delivery number
 * @property string|null $Description Header description
 * @property int|null $Division Division code
 * @property string|null $Document Document that is manually linked to the sales order delivery
 * @property string|null $DocumentSubject Document Subject
 * @property int|null $EntryNumber Entry number
 * @property list<GoodsDeliveryLine>|null $GoodsDeliveryLines Collection of lines
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Remarks Remarks
 * @property string|null $ShippingMethod Reference to shipping method. Define shipping method during POST, else it will be empty by default.
 * @property string|null $ShippingMethodCode Code of shipping method
 * @property string|null $ShippingMethodDescription Description of shipping method
 * @property int|null $ShippingMethodExternalReference External Reference of shipping method. 10=DHL, 20=PostNL, 999=Other. Only supported for Exact Online E-commerce
 * @property string|null $TrackingNumber Reference to header tracking number
 * @property string|null $Warehouse Warehouse
 * @property string|null $WarehouseCode Code of Warehouse
 * @property string|null $WarehouseDescription Description of Warehouse
 */
class GoodsDelivery extends Entity
{
    public const string PATH = 'salesorder/GoodsDeliveries';

    public const array METHODS = ['GET', 'POST', 'PUT'];

    public const array KEY = ['EntryID'];

    public const ?string SCOPE = 'logistics-wms';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'EntryID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'DeliveryAccount' => 'guid',
        'DeliveryAccountCode' => 'string',
        'DeliveryAccountName' => 'string',
        'DeliveryAddress' => 'guid',
        'DeliveryContact' => 'guid',
        'DeliveryContactPersonFullName' => 'string',
        'DeliveryDate' => 'datetime',
        'DeliveryNumber' => 'int',
        'Description' => 'string',
        'Division' => 'int',
        'Document' => 'guid',
        'DocumentSubject' => 'string',
        'EntryNumber' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Remarks' => 'string',
        'ShippingMethod' => 'guid',
        'ShippingMethodCode' => 'string',
        'ShippingMethodDescription' => 'string',
        'ShippingMethodExternalReference' => 'int',
        'TrackingNumber' => 'string',
        'Warehouse' => 'guid',
        'WarehouseCode' => 'string',
        'WarehouseDescription' => 'string',
    ];

    public const array RELATIONS = [
        'GoodsDeliveryLines' => GoodsDeliveryLine::class,
    ];

    public const array REQUIRED = [
        'DeliveryDate',
        'GoodsDeliveryLines',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'DeliveryAccount',
        'DeliveryAccountCode',
        'DeliveryAccountName',
        'DeliveryAddress',
        'DeliveryContact',
        'DeliveryContactPersonFullName',
        'DeliveryNumber',
        'Division',
        'DocumentSubject',
        'EntryNumber',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'ShippingMethodCode',
        'ShippingMethodDescription',
        'ShippingMethodExternalReference',
        'Warehouse',
        'WarehouseCode',
        'WarehouseDescription',
    ];

    public const array CREATE_ONLY = [
        'EntryID',
        'GoodsDeliveryLines',
    ];
}
