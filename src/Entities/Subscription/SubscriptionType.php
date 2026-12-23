<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Subscription;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/subscription/SubscriptionTypes (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SubscriptionSubscriptionTypes
 *
 * @property string|null $ID Primary key
 * @property int|null $AutomaticGenerateInvoiceDays Number of days before or after generating the subscription invoice. Company settings and automatic generate invoice type need to be enabled...
 * @property string|null $AutomaticGenerateInvoiceDescription Description of the automatic generated invoice
 * @property int|null $AutomaticGenerateInvoiceType Type of automatic generate invoice: 1=Never, 2=Before the subscription period, 3=After the subscription period. Company settings need to be...
 * @property int|null $AutomaticSendInvoiceDays Number of days after sending the subscription invoice. Company settings and automatic sending invoice type need to be enabled before subscri...
 * @property int|null $AutomaticSendInvoiceMethod Method of automatic send invoice: 1=Send based on account, 2=Send via email, 3=Create documents, 4=Send via digital postbox, 5=Send and trac...
 * @property int|null $AutomaticSendInvoiceSender Sender's email of automatic send invoice: 1=Company email address, 2=Main user email address. Company settings need to be enabled before sub...
 * @property string|null $AutomaticSendInvoiceSenderMailbox ID of automatic send invoice sender's mailbox. Company settings need to be enabled before subscription invoice sent automatically
 * @property int|null $AutomaticSendInvoiceType Type of automatic send invoice: 1=Never, 2=When available. Company settings need to be enabled before subscription invoice sent automaticall...
 * @property int|null $CancellationPeriod Cancellation period of subscription type
 * @property string|null $CancellationPeriodUnit Unit of cancellation period: wk=Week, mm=Month, yy=Year, hy=Half-year, qt=Quarter
 * @property string|null $Code Code
 * @property CarbonImmutable|null $Created Date and time when the subscription type was created
 * @property string|null $Creator ID of user that created the subscription type
 * @property string|null $CreatorFullName Full name of user that created the subscription type
 * @property string|null $CustomField Custom field endpoint. Provided only for the Exact Online Premium users.
 * @property string|null $Description Description of subscription type
 * @property int|null $Division Division code
 * @property int|null $EnablePaymentLink Enable payment link: 0=Never, 1=Always, 2=Based on account
 * @property int|null $InvoiceCorrectionMethod Invoice correction method: 1=Ratio based, 2=Zero Invoice, 3=Never invoiced
 * @property int|null $InvoicePeriod Invoice period of subscription type
 * @property string|null $InvoicePeriodUnit Unit of invoice period: wk=Week, mm=Month, yy=Year, hy=Half-year, qt=Quarter
 * @property int|null $ManualRenewalMethod Manual renewal method: 1=Use item prices, 2=Use current subscription prices
 * @property CarbonImmutable|null $Modified Last modified date of subscription type
 * @property string|null $Modifier ID of user that modified the subscription type
 * @property string|null $ModifierFullName Full name of user that modified the subscription type
 * @property string|null $Notes Additional information about subscription type
 * @property int|null $ProlongationType Prolongation type: 0=No, 1=Manual, 2=Automatic
 * @property int|null $RenewalCancellationPeriod Renewal cancellation period of subscription type
 * @property string|null $RenewalCancellationPeriodUnit Unit of renewal cancellation period: wk=Week, mm=Month, yy=Year, hy=Half-year, qt=Quarter
 * @property int|null $RenewalPeriod Renewal period of subscription type
 * @property string|null $RenewalPeriodUnit Unit of renewal period: wk=Week, mm=Month, yy=Year, hy=Half-year, qt=Quarter
 * @property int|null $SubscriptionPeriod Subscription period of subscription type
 * @property string|null $SubscriptionPeriodUnit Unit of subscription period: wk=Week, mm=Month, yy=Year, hy=Half-year, qt=Quarter
 */
class SubscriptionType extends Entity
{
    public const string PATH = 'subscription/SubscriptionTypes';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'sales-contracts';

    public const array TYPES = [
        'ID' => 'guid',
        'AutomaticGenerateInvoiceDays' => 'int',
        'AutomaticGenerateInvoiceDescription' => 'string',
        'AutomaticGenerateInvoiceType' => 'int',
        'AutomaticSendInvoiceDays' => 'int',
        'AutomaticSendInvoiceMethod' => 'int',
        'AutomaticSendInvoiceSender' => 'int',
        'AutomaticSendInvoiceSenderMailbox' => 'guid',
        'AutomaticSendInvoiceType' => 'int',
        'CancellationPeriod' => 'int',
        'CancellationPeriodUnit' => 'string',
        'Code' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomField' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'EnablePaymentLink' => 'int',
        'InvoiceCorrectionMethod' => 'int',
        'InvoicePeriod' => 'int',
        'InvoicePeriodUnit' => 'string',
        'ManualRenewalMethod' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'ProlongationType' => 'int',
        'RenewalCancellationPeriod' => 'int',
        'RenewalCancellationPeriodUnit' => 'string',
        'RenewalPeriod' => 'int',
        'RenewalPeriodUnit' => 'string',
        'SubscriptionPeriod' => 'int',
        'SubscriptionPeriodUnit' => 'string',
    ];
}
