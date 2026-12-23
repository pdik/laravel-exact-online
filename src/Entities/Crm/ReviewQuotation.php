<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Crm;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/crm/ReviewQuotation (POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CRMReviewQuotation
 *
 * @property string|null $QuotationID Identifier of the quotation.
 * @property bool|null $CopyItemPrices Indicates if the item prices should be copied from the original quotation or the default item prices should be used. Take note: If this fiel...
 * @property string|null $Description The description of the new quotation.
 * @property int|null $Division Division code.
 * @property string|null $Document The document linked to the new quotation.
 * @property string|null $ErrorMessage Contains the error message if an error occurred during the reviewing of the quotation.
 * @property string|null $NewQuotationID Identifier of the newly created quotation.
 * @property string|null $OrderAccount The account who made the order.
 * @property string|null $OrderAccountContact The contact person of the account who made the order.
 * @property string|null $PaymentCondition The paymentcondition linked to the new quotation.
 * @property CarbonImmutable|null $QuotationDate The date of the new quotation.
 * @property string|null $SuccessMessage Contains information if the quotation was successfully reviewed.
 */
class ReviewQuotation extends Entity
{
    public const string PATH = 'crm/ReviewQuotation';

    public const array METHODS = ['POST'];

    public const array KEY = ['QuotationID'];

    public const ?string SCOPE = 'crm-quotes';

    public const array TYPES = [
        'QuotationID' => 'guid',
        'CopyItemPrices' => 'bool',
        'Description' => 'string',
        'Division' => 'int',
        'Document' => 'guid',
        'ErrorMessage' => 'string',
        'NewQuotationID' => 'guid',
        'OrderAccount' => 'guid',
        'OrderAccountContact' => 'guid',
        'PaymentCondition' => 'string',
        'QuotationDate' => 'datetime',
        'SuccessMessage' => 'string',
    ];

    public const array REQUIRED = [
        'QuotationID',
    ];

    public const array READ_ONLY = [
        'Division',
        'ErrorMessage',
        'NewQuotationID',
        'SuccessMessage',
    ];
}
