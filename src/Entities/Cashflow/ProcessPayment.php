<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Cashflow;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/cashflow/ProcessPayments (POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CashflowProcessPayments
 *
 * @property string|null $ID Primary key.
 * @property string|null $BankExportDocumentsUrl This is a URL to get the documents that were created after the payments were successfully processed. These documents have to be sent to the...
 * @property int|null $Division Division code
 * @property string|null $ErrorMessage Contains the error message if an error occurred during the processing of the payment(s).
 * @property mixed $PaymentIDs Use this field to pass a collection of GUIDs representing the IDs of the payments that have to be processed.
 * @property string|null $SuccessMessage Contains information if the payments were successfully processed.
 */
class ProcessPayment extends Entity
{
    public const string PATH = 'cashflow/ProcessPayments';

    public const array METHODS = ['POST'];

    public const ?string SCOPE = 'financial-cashflow';

    public const array TYPES = [
        'ID' => 'guid',
        'BankExportDocumentsUrl' => 'string',
        'Division' => 'int',
        'ErrorMessage' => 'string',
        'PaymentIDs' => 'mixed',
        'SuccessMessage' => 'string',
    ];

    public const array REQUIRED = [
        'PaymentIDs',
    ];

    public const array READ_ONLY = [
        'ID',
        'BankExportDocumentsUrl',
        'Division',
        'ErrorMessage',
        'SuccessMessage',
    ];
}
