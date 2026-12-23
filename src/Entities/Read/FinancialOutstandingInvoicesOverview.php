<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/financial/OutstandingInvoicesOverview (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadFinancialOutstandingInvoicesOverview
 *
 * @property string|null $CurrencyCode Primary key
 * @property float|null $OutstandingPayableInvoiceAmount Total invoice amount to be paid
 * @property float|null $OutstandingPayableInvoiceCount Number of invoices to be paid
 * @property float|null $OutstandingReceivableInvoiceAmount Total invoice amount to be received
 * @property float|null $OutstandingReceivableInvoiceCount Number of invoices to be received
 * @property float|null $OverduePayableInvoiceAmount Total payable invoice amount that is overdue
 * @property float|null $OverduePayableInvoiceCount Number of payable invoices that are overdue
 * @property float|null $OverdueReceivableInvoiceAmount Total receivable invoice amount that is overdue
 * @property float|null $OverdueReceivableInvoiceCount Number of receivable invoices that are overdue
 */
class FinancialOutstandingInvoicesOverview extends Entity
{
    public const string PATH = 'read/financial/OutstandingInvoicesOverview';

    public const array METHODS = ['GET'];

    public const array KEY = ['CurrencyCode'];

    public const ?string SCOPE = 'financial-receivables financial-payables';

    public const array TYPES = [
        'CurrencyCode' => 'string',
        'OutstandingPayableInvoiceAmount' => 'float',
        'OutstandingPayableInvoiceCount' => 'float',
        'OutstandingReceivableInvoiceAmount' => 'float',
        'OutstandingReceivableInvoiceCount' => 'float',
        'OverduePayableInvoiceAmount' => 'float',
        'OverduePayableInvoiceCount' => 'float',
        'OverdueReceivableInvoiceAmount' => 'float',
        'OverdueReceivableInvoiceCount' => 'float',
    ];
}
