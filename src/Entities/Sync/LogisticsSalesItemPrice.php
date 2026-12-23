<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Logistics/SalesItemPrices (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncLogisticsSalesItemPrices
 *
 * @property int|null $Timestamp Timestamp
 * @property string|null $Account ID of the customer
 * @property string|null $AccountName Name of the customer account
 * @property string|null $Barcode This is the barcode for the unit other than standard unit of the item. Only supported by the Premium for Wholesale & Distribution and Manufa...
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Currency The currency of the price
 * @property string|null $DefaultItemUnit The default unit of the item
 * @property string|null $DefaultItemUnitDescription The description of the default item unit
 * @property int|null $Division Division code
 * @property string|null $Employee ID of the employee that is linked to sales item price
 * @property CarbonImmutable|null $EndDate Together with StartDate this determines whether the price is active
 * @property string|null $ID Primary key
 * @property string|null $Item Item ID
 * @property string|null $ItemCode Code of Item
 * @property string|null $ItemDescription Description of Item
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property float|null $NumberOfItemsPerUnit This is the multiplication factor when going from default item unit to the unit of this price.For example if the default item unit is 'gram'...
 * @property float|null $Price The actual price of this sales item
 * @property string|null $Project ID of project that is linked to sales item price
 * @property string|null $ProjectDescription Description of the project
 * @property float|null $Quantity Minimum quantity to which the price is applicable
 * @property CarbonImmutable|null $StartDate Together with EndDate this determines whether the price is active
 * @property string|null $Unit The unit code of the price
 * @property string|null $UnitDescription Description of the price unit
 */
class LogisticsSalesItemPrice extends Entity
{
    public const string PATH = 'sync/Logistics/SalesItemPrices';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'sales-prices';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'Account' => 'guid',
        'AccountName' => 'string',
        'Barcode' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'DefaultItemUnit' => 'string',
        'DefaultItemUnitDescription' => 'string',
        'Division' => 'int',
        'Employee' => 'guid',
        'EndDate' => 'datetime',
        'ID' => 'guid',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'NumberOfItemsPerUnit' => 'float',
        'Price' => 'float',
        'Project' => 'guid',
        'ProjectDescription' => 'string',
        'Quantity' => 'float',
        'StartDate' => 'datetime',
        'Unit' => 'string',
        'UnitDescription' => 'string',
    ];
}
