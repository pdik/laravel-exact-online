<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Subscription/Subscriptions (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncSubscriptionSubscriptions
 *
 * @property int|null $Timestamp Timestamp
 * @property bool|null $BlockEntry Indicates if subscription is blocked for time cost entry
 * @property CarbonImmutable|null $CancellationDate Date of cancellation
 * @property string|null $Classification Guid ID of classification, to filter the report based on the classification of a subscription
 * @property string|null $ClassificationCode Code of classification, to filter the report based on the classification of a subscription
 * @property string|null $ClassificationDescription Description of classification, to filter the report based on the classification of a subscription
 * @property CarbonImmutable|null $Created Date when the subscription was created
 * @property string|null $Creator The Guid ID of the user that created the subscription
 * @property string|null $CreatorFullName The full name of the user that created the subscription
 * @property string|null $Currency Currency code used in the transactions
 * @property string|null $CustomerPONumber Purchase order number of that is linked to customer
 * @property string|null $Description Description of the subscription
 * @property int|null $Division Division number of the company that the subscription is linked to
 * @property CarbonImmutable|null $EndDate The date and time when the subscription ends
 * @property string|null $EntryID Primary key
 * @property int|null $InvoiceDay For monthly, quaterly, half-year and yearly invoice period, the day number of the month when the invoice of the subscription is sent. While...
 * @property CarbonImmutable|null $InvoicedTo The date when the invoice of the subscription is sent
 * @property string|null $InvoiceTo The account which the subsciption is invoiced to
 * @property string|null $InvoiceToContactPerson The ID of the contact person that is linked to the account the subscription is invoice to
 * @property string|null $InvoiceToContactPersonFullName The name of the contact person that is linked to the account the subscription is invoice to
 * @property string|null $InvoiceToName Name of the account to invoice to
 * @property CarbonImmutable|null $InvoicingStartDate Date to start invoicing the account
 * @property CarbonImmutable|null $Modified Date and time when the subscription has been modified
 * @property string|null $Modifier The ID of the user that modified the subscription
 * @property string|null $ModifierFullName The name of the user that modified the subscription
 * @property string|null $Notes For additional information regarding the subscription
 * @property int|null $Number Subscription number of the company
 * @property string|null $OrderedBy Reference to order account, GUID ID of the subscriber
 * @property string|null $OrderedByContactPerson Reference of contact person of order account, displays the contact name of the subscriber
 * @property string|null $OrderedByContactPersonFullName Name of contact person of order account, displays the full contact name of the subscriber
 * @property string|null $OrderedByName Name of order account, displays the name of the subscriber
 * @property string|null $PaymentCondition Code of subscriptions payment condition
 * @property string|null $PaymentConditionDescription Description of subscriptions payment condition
 * @property bool|null $Printed Indicates if subscription has been printed
 * @property string|null $Project The Guid ID of the project, reference to Project endpoint
 * @property string|null $ReasonCancelled Guid ID of the reason of cancellation record linked to the subscription
 * @property string|null $ReasonCancelledCode Code of the reason of cancellation record linked to the subscription
 * @property string|null $ReasonCancelledDescription Description of the reason of cancellation record linked to the subscription
 * @property CarbonImmutable|null $StartDate Start date of the subscription
 * @property string|null $SubscriptionType The GUID ID of the subscription condition, reference to SubscriptionType endpoint
 * @property string|null $SubscriptionTypeCode The code of the subscription condition record
 * @property string|null $SubscriptionTypeDescription The code of the subscription condition description
 */
class Subscription extends Entity
{
    public const string PATH = 'sync/Subscription/Subscriptions';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'sales-contracts';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'BlockEntry' => 'bool',
        'CancellationDate' => 'datetime',
        'Classification' => 'guid',
        'ClassificationCode' => 'string',
        'ClassificationDescription' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'CustomerPONumber' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'EndDate' => 'datetime',
        'EntryID' => 'guid',
        'InvoiceDay' => 'int',
        'InvoicedTo' => 'datetime',
        'InvoiceTo' => 'guid',
        'InvoiceToContactPerson' => 'guid',
        'InvoiceToContactPersonFullName' => 'string',
        'InvoiceToName' => 'string',
        'InvoicingStartDate' => 'datetime',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'Number' => 'int',
        'OrderedBy' => 'guid',
        'OrderedByContactPerson' => 'guid',
        'OrderedByContactPersonFullName' => 'string',
        'OrderedByName' => 'string',
        'PaymentCondition' => 'string',
        'PaymentConditionDescription' => 'string',
        'Printed' => 'bool',
        'Project' => 'guid',
        'ReasonCancelled' => 'guid',
        'ReasonCancelledCode' => 'string',
        'ReasonCancelledDescription' => 'string',
        'StartDate' => 'datetime',
        'SubscriptionType' => 'guid',
        'SubscriptionTypeCode' => 'string',
        'SubscriptionTypeDescription' => 'string',
    ];
}
