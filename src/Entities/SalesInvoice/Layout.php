<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\SalesInvoice;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/salesinvoice/Layouts (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SalesInvoiceLayouts
 *
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of the creator
 * @property string|null $CreatorFullName Name of the creator
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of the last modifier
 * @property string|null $ModifierFullName Name of the last modifier
 * @property string|null $Subject Layout name
 * @property int|null $Type Type: 1=Layout, 2=E-mail text layout
 */
class Layout extends Entity
{
    public const string PATH = 'salesinvoice/Layouts';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'sales-invoices';

    public const array TYPES = [
        'ID' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Subject' => 'string',
        'Type' => 'int',
    ];
}
