<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Cashflow;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/cashflow/BankStatementUploads (GET, POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CashflowBankStatementUploads
 *
 * @property string|null $ID The primary key of the bank statement upload.
 * @property list<BankStatementUploadAttachment>|null $Attachments Collection of attachments associated with the bank statement upload.
 * @property string|null $Bank Bank for which the bank statement is uploaded.
 * @property string|null $BankAccount Bank account for which the bank statement is uploaded.
 * @property string|null $BankStatementDocument Reference to document with bank statement upload
 * @property string|null $Country The country associated with the bank statement upload.
 * @property CarbonImmutable|null $Created The date and time on which the bank statement was created.
 * @property string|null $Creator The user ID of the uploader of the bank statement.
 * @property string|null $Currency The currency associated with the bank statement upload.
 * @property string|null $Description The description associated with the bank statement upload.
 * @property int|null $Division The division associated with the bank statement upload.
 * @property CarbonImmutable|null $Modified The date and time the uploaded bank statement was last modified.
 * @property string|null $Modifier The ID of the user that last modified the uploaded bank statement.
 * @property int|null $UploadStatus The status of bank statement upload. 0 - Unknown, 5 - Rejected, 20 - Open, 25 - Prepared, 42 - In Process, 50 - Processed
 * @property int|null $UploadType The type of bank statement upload. 1000 - CODA
 */
class BankStatementUpload extends Entity
{
    public const string PATH = 'cashflow/BankStatementUploads';

    public const array METHODS = ['GET', 'POST'];

    public const ?string SCOPE = 'financial-cashflow';

    public const array TYPES = [
        'ID' => 'guid',
        'Bank' => 'guid',
        'BankAccount' => 'string',
        'BankStatementDocument' => 'guid',
        'Country' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'Currency' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'UploadStatus' => 'int',
        'UploadType' => 'int',
    ];

    public const array RELATIONS = [
        'Attachments' => BankStatementUploadAttachment::class,
    ];

    public const array REQUIRED = [
        'UploadType',
    ];

    public const array READ_ONLY = [
        'ID',
        'Attachments',
        'Bank',
        'BankAccount',
        'BankStatementDocument',
        'Country',
        'Created',
        'Creator',
        'Currency',
        'Division',
        'Modified',
        'Modifier',
        'UploadStatus',
    ];
}
