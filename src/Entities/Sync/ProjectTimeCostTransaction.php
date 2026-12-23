<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Project/TimeCostTransactions (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncProjectTimeCostTransactions
 *
 * @property int|null $Timestamp Timestamp
 * @property string|null $Account Guid ID of account that is linked to the project
 * @property string|null $AccountName Name of account that is linked to the project
 * @property float|null $AmountFC Calculated amount of the transaction based on (Quantity * PriceFC)
 * @property string|null $Attachment Attachment linked to the transaction (not mandatory)
 * @property CarbonImmutable|null $Created Date and time the transaction was created
 * @property string|null $Creator The Guid ID of user that created the transaction
 * @property string|null $CreatorFullName The full name of the user that created the record
 * @property string|null $Currency Currency of amount FC
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property CarbonImmutable|null $Date Date and time the transaction was done
 * @property int|null $Division Division code
 * @property string|null $DivisionDescription Description of Division
 * @property string|null $Employee Guid ID of the employee that is linked to the transaction
 * @property CarbonImmutable|null $EndTime End time of the time transaction
 * @property int|null $EntryNumber Number that represents the grouping of transactions
 * @property string|null $ErrorText (Only used by backgroundjobs) To determine which transaction has an error
 * @property int|null $HourStatus Status of the transaction: 1 = Draft, 2 = Rejected, 10 = Submitted, 11 = Failed on approval, 14 = Processing, 16 = Processing, 19 = Failed w...
 * @property string|null $ID Primary key
 * @property string|null $Item Item that is linked to the transaction, which provides the time or cost information
 * @property string|null $ItemDescription Description of the item that is linked to the transaction
 * @property bool|null $ItemDivisable Indicates if fractional quantities of the item can be used, for example quantity = 0.4
 * @property CarbonImmutable|null $Modified The date and time transaction record was modified
 * @property string|null $Modifier The Guid ID of the user that modified the records
 * @property string|null $ModifierFullName The full name of the user that modified the record
 * @property string|null $Notes Notes linked to the transaction for providing additional information (not mandatory)
 * @property float|null $PriceFC For use in AmountFC (Quantiy * Price FC)
 * @property string|null $Project Guid ID of project that is linked to the transaction
 * @property string|null $ProjectAccount Project account ID that is linked to the transaction (not mandatory)
 * @property string|null $ProjectAccountCode Project account code that is linked to the transaction
 * @property string|null $ProjectAccountName Project account name that is linked to the transaction
 * @property string|null $ProjectCode Project code that is linked to the transaction
 * @property string|null $ProjectDescription Project description that is linked to the transaction
 * @property float|null $Quantity Quantity of the item that is linked to the transaction
 * @property CarbonImmutable|null $StartTime Start time of the time transaction
 * @property string|null $Subscription Guid ID of subscription that is linked to the transaction
 * @property string|null $SubscriptionAccount Subscription account ID that is linked to the transaction, this is to identify the referenced subscription
 * @property string|null $SubscriptionAccountCode Subscription account code that is linked to the transaction
 * @property string|null $SubscriptionAccountName Subscription account name that is linked to the transaction
 * @property string|null $SubscriptionDescription Subscription description that is linked to the transaction
 * @property int|null $SubscriptionNumber Subscription number that is linked to the transaction
 * @property int|null $Type The type of transaction. E.g: 1 = Time, 2 = Cost
 * @property string|null $WBS Guid ID of activity for time transaction or expense for cost transaction that is linked to project WBS (work breakdown structure)
 * @property string|null $WBSDescription Name of activity for time transaction or expense for cost transaction that is linked to project WBS (work breakdown structure)
 */
class ProjectTimeCostTransaction extends Entity
{
    public const string PATH = 'sync/Project/TimeCostTransactions';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'projects-billing';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'Account' => 'guid',
        'AccountName' => 'string',
        'AmountFC' => 'float',
        'Attachment' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'CustomField' => 'string',
        'Date' => 'datetime',
        'Division' => 'int',
        'DivisionDescription' => 'string',
        'Employee' => 'guid',
        'EndTime' => 'datetime',
        'EntryNumber' => 'int',
        'ErrorText' => 'string',
        'HourStatus' => 'int',
        'ID' => 'guid',
        'Item' => 'guid',
        'ItemDescription' => 'string',
        'ItemDivisable' => 'bool',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'PriceFC' => 'float',
        'Project' => 'guid',
        'ProjectAccount' => 'guid',
        'ProjectAccountCode' => 'string',
        'ProjectAccountName' => 'string',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'Quantity' => 'float',
        'StartTime' => 'datetime',
        'Subscription' => 'guid',
        'SubscriptionAccount' => 'guid',
        'SubscriptionAccountCode' => 'string',
        'SubscriptionAccountName' => 'string',
        'SubscriptionDescription' => 'string',
        'SubscriptionNumber' => 'int',
        'Type' => 'int',
        'WBS' => 'guid',
        'WBSDescription' => 'string',
    ];
}
