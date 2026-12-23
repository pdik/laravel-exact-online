<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Cashflow;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/cashflow/DirectDebitMandates (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CashflowDirectDebitMandates
 *
 * @property string|null $ID Primary key
 * @property string|null $Account Account to which the mandate belongs.
 * @property string|null $Attachment Contain attachment (Format: Base64 encoded) of the mandate belongs. Binaries are not sent in the response.
 * @property string|null $AttachmentFileName Filename of the attachment to which the mandate belongs.
 * @property string|null $BankAccount Bank account to which the mandate belongs.
 * @property CarbonImmutable|null $CancellationDate Date that the mandate is cancelled. Used to check the validity of the mandate.
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Description Displays the description of the mandate.
 * @property int|null $Division Division code
 * @property int|null $FirstSend Indicates the first collection hasn't been sent/confirmed with this mandate.
 * @property int|null $Main Indicates if the mandate is the main, you can have only one main mandate
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property int|null $PaymentType Depending on the payment type, a different bank file will be generated. 0 = One-off payment, 1 = Recurrent payment, 2 = AdHoc (UK only)
 * @property string|null $Reference Displays a reference number for the mandate. It is a unique reference number that you can assign to each mandate.
 * @property CarbonImmutable|null $SignatureDate Date that the mandate is signed. The collection must take place after the signature date of the mandate. The date is used to check the valid...
 * @property int|null $Type Depending on the type, a different bank file will be generated. 0 = Core, 1 = B2B and 2 = bottomline (UK only)
 */
class DirectDebitMandate extends Entity
{
    public const string PATH = 'cashflow/DirectDebitMandates';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'financial-cashflow';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'Attachment' => 'binary',
        'AttachmentFileName' => 'string',
        'BankAccount' => 'guid',
        'CancellationDate' => 'datetime',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'FirstSend' => 'int',
        'Main' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'PaymentType' => 'int',
        'Reference' => 'string',
        'SignatureDate' => 'datetime',
        'Type' => 'int',
    ];

    public const array REQUIRED = [
        'Account',
        'BankAccount',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'Division',
        'Modified',
        'Modifier',
        'ModifierFullName',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
