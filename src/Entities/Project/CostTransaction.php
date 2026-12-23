<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Project;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/project/CostTransactions (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ProjectCostTransactions
 *
 * @property string|null $ID Primary key
 * @property string|null $Account Reference to the account
 * @property string|null $AccountName Name of account that is linked to the project
 * @property float|null $AmountFC Calculated amount of the transaction based on (Quantity * PriceFC)
 * @property string|null $Attachment Attachment linked to the transaction (not mandatory)
 * @property CarbonImmutable|null $Created Date and time the transaction was created
 * @property string|null $Creator The Guid ID of user that created the transaction
 * @property string|null $CreatorFullName The full name of the user
 * @property string|null $Currency Currency of amount FC
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property CarbonImmutable|null $Date Date and time the cost transaction was done
 * @property int|null $Division Division code
 * @property string|null $DivisionDescription Description of Division
 * @property string|null $Employee Guid ID of the employee that is linked to the cost transaction
 * @property int|null $EntryNumber Number that represents the grouping of cost transactions
 * @property string|null $ErrorText (Only used by backgroundjobs) To determine which transaction has an error
 * @property string|null $Expense ProjectWBS (work breakdown structure) type 3
 * @property string|null $ExpenseDescription Description of ProjectWBS Expense
 * @property int|null $HourStatus For POST/PUT: Status of the transaction: 1 = Draft, 10 = Submitted For GET: Status of the transaction: 1 = Draft, 2 = Rejected, 10 = Submitt...
 * @property string|null $Item Item that is linked to the transaction, which provides the cost information
 * @property string|null $ItemDescription Description of the item that is linked to the transaction
 * @property bool|null $ItemDivisable Indicates if fractional quantities of the item can be used, for example quantity = 0.4
 * @property CarbonImmutable|null $Modified The date and time transaction record was modified
 * @property string|null $Modifier The ID of the user that modified the records
 * @property string|null $ModifierFullName The full name of the user that modified the record
 * @property string|null $Notes Notes linked to the transaction for providing additional information (not mandatory)
 * @property float|null $PriceFC For use in AmountFC (Quantiy * Price FC)
 * @property string|null $Project Project that is linked to the transaction
 * @property string|null $ProjectAccount Project account ID that is linked to the transaction (not mandatory)
 * @property string|null $ProjectAccountCode Project account code that is linked to the transaction
 * @property string|null $ProjectAccountName Project account name that is linked to the transaction
 * @property string|null $ProjectDescription Project description that is linked to the transaction
 * @property float|null $Quantity Quantity of the item that is linked to the transaction
 * @property string|null $Subscription Subscription that is linked to the transaction
 * @property string|null $SubscriptionAccount Subscription account that is linked to the transaction, this is to identify the referenced subscription
 * @property string|null $SubscriptionAccountCode Subscription account code that is linked to the transaction
 * @property string|null $SubscriptionAccountName Subscription account name that is linked to the transaction
 * @property string|null $SubscriptionDescription Subscription description that is linked to the transaction
 * @property int|null $SubscriptionNumber Subscription number that is linked to the transaction
 * @property int|null $Type The type of transaction. E.g: Time = 1, Cost = 2
 */
class CostTransaction extends Entity
{
    public const string PATH = 'project/CostTransactions';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'projects-projects';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'ID' => 'guid',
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
        'EntryNumber' => 'int',
        'ErrorText' => 'string',
        'Expense' => 'guid',
        'ExpenseDescription' => 'string',
        'HourStatus' => 'int',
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
        'ProjectDescription' => 'string',
        'Quantity' => 'float',
        'Subscription' => 'guid',
        'SubscriptionAccount' => 'guid',
        'SubscriptionAccountCode' => 'string',
        'SubscriptionAccountName' => 'string',
        'SubscriptionDescription' => 'string',
        'SubscriptionNumber' => 'int',
        'Type' => 'int',
    ];

    public const array REQUIRED = [
        'Item',
        'Quantity',
    ];

    public const array READ_ONLY = [
        'AccountName',
        'AmountFC',
        'Created',
        'Creator',
        'CreatorFullName',
        'CustomField',
        'Division',
        'DivisionDescription',
        'ItemDescription',
        'ItemDivisable',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'ProjectAccount',
        'ProjectAccountCode',
        'ProjectAccountName',
        'ProjectDescription',
        'SubscriptionAccountCode',
        'SubscriptionAccountName',
        'SubscriptionDescription',
        'SubscriptionNumber',
        'Type',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
