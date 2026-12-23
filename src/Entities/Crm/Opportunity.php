<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Crm;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/crm/Opportunities (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CRMOpportunities
 *
 * @property string|null $ID Primary key
 * @property string|null $Account Lead to which the opportunity applies
 * @property string|null $AccountCode Code of Account
 * @property string|null $AccountName Name of Account
 * @property CarbonImmutable|null $ActionDate Indicates the date before/on the NextAction is supposed to be done
 * @property float|null $AmountDC Amount in the default currency of the company. AmountDC = AmountFC * RateFC
 * @property float|null $AmountFC Amount in the currency of the transaction
 * @property string|null $Campaign Reference to the campaign opportunity is related to
 * @property string|null $CampaignDescription Description of Campaign
 * @property CarbonImmutable|null $CloseDate The date when the opportunity is expected to be closed
 * @property string|null $Contact Contact ID of main contact person
 * @property string|null $ContactFullName Name of the main contact person
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of the creator
 * @property string|null $Currency Currency code
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property int|null $Division Division code
 * @property string|null $LeadSource The source of the lead/opportunity
 * @property string|null $LeadSourceDescription Description of LeadSource
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of the last modifier
 * @property string|null $Name Name of the opportunity
 * @property string|null $NextAction Indicates what follow up action is to be undertaken to move the opportunity towards a deal. Is used in combination with ActionDate
 * @property string|null $Notes Notes of the opportunity
 * @property int|null $Number Internal number of the opportunity
 * @property string|null $OpportunityStage The stage of the opportunity. This is a list defined by the user
 * @property string|null $OpportunityStageDescription Description of OpportunityStage
 * @property int|null $OpportunityStatus Status: 1=Open, 2=Closed won, 3=Closed lost
 * @property string|null $Owner The resource who owns the opportunity and is responsible to close the opportunity (either won or lost)
 * @property string|null $OwnerFullName Name of Owner
 * @property float|null $Probability The chance that the opportunity will be closed and won. The default for the probability depends on the default from the opportunity stage
 * @property string|null $Project Reference to project
 * @property string|null $ProjectCode Code of Project
 * @property string|null $ProjectDescription Description of Project
 * @property float|null $RateFC Exchange rate from original to division currency
 * @property string|null $ReasonCode Indicates the reason why the opportunity was lost.
 * @property string|null $ReasonCodeDescription Description of ReasonCode
 * @property string|null $SalesType Reference to Sales type
 * @property string|null $SalesTypeDescription Description of SalesType
 */
class Opportunity extends Entity
{
    public const string PATH = 'crm/Opportunities';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'crm-opportunities';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountCode' => 'string',
        'AccountName' => 'string',
        'ActionDate' => 'datetime',
        'AmountDC' => 'float',
        'AmountFC' => 'float',
        'Campaign' => 'guid',
        'CampaignDescription' => 'string',
        'CloseDate' => 'datetime',
        'Contact' => 'guid',
        'ContactFullName' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'CustomField' => 'string',
        'Division' => 'int',
        'LeadSource' => 'guid',
        'LeadSourceDescription' => 'string',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Name' => 'string',
        'NextAction' => 'string',
        'Notes' => 'string',
        'Number' => 'int',
        'OpportunityStage' => 'guid',
        'OpportunityStageDescription' => 'string',
        'OpportunityStatus' => 'int',
        'Owner' => 'guid',
        'OwnerFullName' => 'string',
        'Probability' => 'float',
        'Project' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'RateFC' => 'float',
        'ReasonCode' => 'guid',
        'ReasonCodeDescription' => 'string',
        'SalesType' => 'guid',
        'SalesTypeDescription' => 'string',
    ];

    public const array READ_ONLY = [
        'AccountCode',
        'AccountName',
        'CampaignDescription',
        'ContactFullName',
        'Created',
        'Creator',
        'CreatorFullName',
        'CustomField',
        'Division',
        'LeadSourceDescription',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'Number',
        'OpportunityStageDescription',
        'OpportunityStatus',
        'OwnerFullName',
        'ProjectCode',
        'ProjectDescription',
        'ReasonCodeDescription',
        'SalesTypeDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
