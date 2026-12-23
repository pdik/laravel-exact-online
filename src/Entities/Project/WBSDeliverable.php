<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Project;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/project/WBSDeliverables (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ProjectWBSDeliverables
 *
 * @property string|null $ID Primary key
 * @property bool|null $Completed To indicated if the WBS deliverable is completed. WBS deliverable can only be set to completed when an invoice term is linked
 * @property CarbonImmutable|null $Created The date and time when the WBS deliverable was created
 * @property string|null $Creator The ID of the user that created the WBS deliverable
 * @property string|null $CreatorFullName The full name of the user that created the WBS deliverable
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property string|null $Description Description of the WBS deliverable
 * @property int|null $Division Division code
 * @property bool|null $Milestone To indicated if this is a milestone
 * @property CarbonImmutable|null $Modified The date when the WBS deliverable was modified
 * @property string|null $Modifier The ID of the user that modified the WBS deliverable
 * @property string|null $ModifierFullName The full name of the user that modified the WBS deliverable
 * @property string|null $Notes For additional information
 * @property string|null $PartOf ID of the WBS deliverable part of
 * @property string|null $PartOfDescription Description of part of
 * @property string|null $Project ID of the project that linked to WBS deliverable
 * @property string|null $ProjectDescription Project description that is linked to WBS deliverable
 * @property string|null $ProjectTerm ID of invoice term that linked to the WBS deliverable. Invoice term can only be linked when the project is using billing milestones and the...
 * @property string|null $ProjectTermDescription Description of invoice term that linked to the WBS deliverable
 * @property bool|null $ReleaseInvoiceTerm Action to release the invoice term. You can only release a WBS deliverable's invoice term once and it cannot be undo
 * @property CarbonImmutable|null $ReleaseInvoiceTermDate Release invoice term date. The linked invoice term date can be updated by using this property. The update will only happen when releasing a...
 * @property int|null $SequenceNumber Sequence number of the WBS deliverable. Last sequence will be selected if not specified
 */
class WBSDeliverable extends Entity
{
    public const string PATH = 'project/WBSDeliverables';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'projects-projects';

    public const array TYPES = [
        'ID' => 'guid',
        'Completed' => 'bool',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomField' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'Milestone' => 'bool',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'PartOf' => 'guid',
        'PartOfDescription' => 'string',
        'Project' => 'guid',
        'ProjectDescription' => 'string',
        'ProjectTerm' => 'guid',
        'ProjectTermDescription' => 'string',
        'ReleaseInvoiceTerm' => 'bool',
        'ReleaseInvoiceTermDate' => 'datetime',
        'SequenceNumber' => 'int',
    ];

    public const array REQUIRED = [
        'Description',
        'Project',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'CustomField',
        'Division',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'PartOfDescription',
        'ProjectDescription',
        'ProjectTermDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
