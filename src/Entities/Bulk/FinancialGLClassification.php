<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Bulk;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/bulk/Financial/GLClassifications (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=BulkFinancialGLClassifications
 *
 * @property string|null $ID Primary key
 * @property bool|null $Abstract Abstract elements are only used in presentation linkbases to group other elements. They are not supposed to be used in instance documents
 * @property string|null $Balance Only used for amount concepts: in that case either 'debit' or 'credit'
 * @property string|null $Code The Code is unique
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Description of the element. Note that this description is only used for division-specific taxonomies (or reporting schemes).
 * @property int|null $Division Division is optional. For taxonomies of Taxonomies.Type = 0 (general taxonomies), the Division is empty. For division specific taxonomies it...
 * @property bool|null $IsTupleSubElement Obsolete
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Name The Name is unique in the namespace
 * @property bool|null $Nillable Determines whether usage of the element is mandatory in an instance document
 * @property string|null $Parent Parent element for reporting schemes. In a reporting scheme, an element can have only one parent. This column is only used for reporting sch...
 * @property string|null $PeriodType Only used for item concepts: either 'instant' or 'duration'. 'instant' is used for balance types of concepts, 'duration' is used for P&L typ...
 * @property string|null $SubstitutionGroup Mostly import sutstitutiongroup is xbrli:tuple, which makes the element a tuple concept. The default substitutiongroup for item concepts is...
 * @property string|null $TaxonomyNamespace Namespace of the element
 * @property string|null $TaxonomyNamespaceDescription Description of TaxonomyNamespace
 * @property string|null $Type Type of the element
 */
class FinancialGLClassification extends Entity
{
    public const string PATH = 'bulk/Financial/GLClassifications';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'financial-generalledgers';

    public const array TYPES = [
        'ID' => 'guid',
        'Abstract' => 'bool',
        'Balance' => 'string',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'IsTupleSubElement' => 'bool',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Name' => 'string',
        'Nillable' => 'bool',
        'Parent' => 'guid',
        'PeriodType' => 'string',
        'SubstitutionGroup' => 'string',
        'TaxonomyNamespace' => 'guid',
        'TaxonomyNamespaceDescription' => 'string',
        'Type' => 'guid',
    ];

    public const ?array FILTERABLE = [
        'ID',
        'Code',
        'Name',
        'Parent',
        'TaxonomyNamespace',
        'Type',
    ];
}
