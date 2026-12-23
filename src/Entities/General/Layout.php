<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\General;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/general/Layouts (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=GeneralLayouts
 *
 * @property string|null $ID Primary key
 * @property int|null $Category Category of the layout. Supported values are: 0 = SalesInvoice 1 = Reminder 3 = Quotation 5 = SalesOrder 7 = Subscription 9 = DeliveryNote 1...
 * @property string|null $CategoryName Name of the category.
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of the creator
 * @property string|null $CreatorFullName Name of the creator
 * @property int|null $Division Division code
 * @property string|null $Language Language of the layout.
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of the last modifier
 * @property string|null $ModifierFullName Name of the last modifier
 * @property int|null $Status Status of the layout. 1 = Inactive, 2 = Active
 * @property string|null $Subject Layout name
 * @property int|null $Type Type: 1=Layout, 2=E-mail text layout
 */
class Layout extends Entity
{
    public const string PATH = 'general/Layouts';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = '-';

    public const array TYPES = [
        'ID' => 'guid',
        'Category' => 'int',
        'CategoryName' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'Language' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Status' => 'int',
        'Subject' => 'string',
        'Type' => 'int',
    ];
}
