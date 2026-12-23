<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\CustomField;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/customfield/UpdateCustomField (POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CustomFieldUpdateCustomField
 *
 * @property string|null $PropertyName Custom business property name
 * @property string|null $BusinessComponentName Business component name
 * @property string|null $Caption Custom field description
 * @property string|null $LinkId Entity id
 * @property string|null $RefersTo The name of the referencing entity. The supported values are Item, Account, Project, Opportunity, SalesOrder, Contact, User, Employee, Docum...
 * @property string|null $Type Represents the data type of the custom field. The supported datatypes are boolean, integer, string, double, date and GUID
 * @property string|null $Value Custom field data
 */
class UpdateCustomField extends Entity
{
    public const string PATH = 'customfield/UpdateCustomField';

    public const array METHODS = ['POST'];

    public const array KEY = ['PropertyName'];

    public const ?string SCOPE = 'organization-extensibility';

    public const array TYPES = [
        'PropertyName' => 'string',
        'BusinessComponentName' => 'string',
        'Caption' => 'string',
        'LinkId' => 'guid',
        'RefersTo' => 'string',
        'Type' => 'string',
        'Value' => 'string',
    ];

    public const array REQUIRED = [
        'PropertyName',
        'BusinessComponentName',
        'LinkId',
        'Value',
    ];
}
