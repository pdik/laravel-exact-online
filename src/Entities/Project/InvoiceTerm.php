<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Project;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/project/InvoiceTerms (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ProjectInvoiceTerms
 *
 * @property string|null $ID Primary key
 * @property float|null $Amount Amount in the currency of the transaction
 * @property CarbonImmutable|null $Created Date and time when the invoice term was created
 * @property string|null $Creator ID of user that created the invoice term
 * @property string|null $CreatorFullName Full name of user that created the record
 * @property string|null $Deliverable WBS's deliverable linked to the invoice term
 * @property string|null $Description Description of invoice term
 * @property int|null $Division Division number
 * @property CarbonImmutable|null $ExecutionFromDate Execution date: From of invoice term
 * @property CarbonImmutable|null $ExecutionToDate Execution date: To of invoice term
 * @property CarbonImmutable|null $InvoiceDate Invoice date of invoice term
 * @property string|null $InvoiceId ID of sales invoice
 * @property int|null $InvoiceStatus The invoice status of the invoice term. E.g: 10 = Draft, 20 = Open, 30 = Processing..., 50 = Processed
 * @property string|null $Item Item that linked to the invoice term
 * @property string|null $ItemDescription Description of item that linked to the invoice term
 * @property CarbonImmutable|null $Modified Last modified date of invoice term
 * @property string|null $Modifier ID of user that modified the record
 * @property string|null $ModifierFullName Full name of user that modified the record
 * @property string|null $Notes Notes linked to the invoice term for providing additional information
 * @property float|null $Percentage Percentage of amount per project's budgeted amount
 * @property string|null $Project ID of project that linked to the invoice term
 * @property string|null $ProjectDescription Project description that linked to the invoice term
 * @property string|null $VATCode VAT code that used in the invoice term
 * @property string|null $VATCodeDescription Description of VAT code that used in the invoice term
 * @property float|null $VATPercentage Percentage of VAT code that used in the invoice term
 * @property string|null $WBS ID of WBS that linked to the invoice term
 */
class InvoiceTerm extends Entity
{
    public const string PATH = 'project/InvoiceTerms';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'projects-projects';

    public const array TYPES = [
        'ID' => 'guid',
        'Amount' => 'float',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Deliverable' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'ExecutionFromDate' => 'datetime',
        'ExecutionToDate' => 'datetime',
        'InvoiceDate' => 'datetime',
        'InvoiceId' => 'guid',
        'InvoiceStatus' => 'int',
        'Item' => 'guid',
        'ItemDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'Percentage' => 'float',
        'Project' => 'guid',
        'ProjectDescription' => 'string',
        'VATCode' => 'string',
        'VATCodeDescription' => 'string',
        'VATPercentage' => 'float',
        'WBS' => 'guid',
    ];

    public const array REQUIRED = [
        'Amount',
        'Project',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'Deliverable',
        'Division',
        'InvoiceId',
        'InvoiceStatus',
        'ItemDescription',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'Percentage',
        'ProjectDescription',
        'VATCodeDescription',
        'VATPercentage',
        'WBS',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
