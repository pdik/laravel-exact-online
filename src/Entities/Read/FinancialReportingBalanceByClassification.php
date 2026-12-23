<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/financial/ReportingBalanceByClassification (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadFinancialReportingBalanceByClassification
 *
 * @property int|null $ID Record ID
 * @property float|null $Amount The sum of the amounts of all transactions in the grouping.
 * @property float|null $AmountCredit The sum of the amounts of all credit transactions in the grouping.
 * @property float|null $AmountDebit The sum of the amounts of all debit transactions in the grouping.
 * @property string|null $BalanceType Balance type of the G/L account: B = Balance Sheet, W = Profit & Loss.
 * @property string|null $ClassificationCode Classification code
 * @property string|null $ClassificationDescription Classification description
 * @property string|null $CostCenterCode The code of the cost center.
 * @property string|null $CostCenterDescription The description of the cost center.
 * @property string|null $CostUnitCode The code of the cost unit.
 * @property string|null $CostUnitDescription The description of the cost unit.
 * @property int|null $Count The number of transactions in the grouping.
 * @property int|null $Division Division code
 * @property string|null $GLAccount G/L account
 * @property string|null $GLAccountCode The code of the G/L account.
 * @property string|null $GLAccountDescription The description of the G/L account.
 * @property string|null $GLScheme G/L scheme
 * @property int|null $ReportingPeriod The reporting period of the transactions in the grouping.
 * @property int|null $ReportingYear The reporting year of the transactions in the grouping.
 * @property int|null $Status Status: 20 = Open, 50 = Processed. To get 'after entry' results, both Open and Processed amounts have to be included. This is by default, so...
 * @property int|null $Type The type of the transactions in the grouping.
 */
class FinancialReportingBalanceByClassification extends Entity
{
    public const string PATH = 'read/financial/ReportingBalanceByClassification';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'financial-accounting';

    public const array TYPES = [
        'ID' => 'int64',
        'Amount' => 'float',
        'AmountCredit' => 'float',
        'AmountDebit' => 'float',
        'BalanceType' => 'string',
        'ClassificationCode' => 'string',
        'ClassificationDescription' => 'string',
        'CostCenterCode' => 'string',
        'CostCenterDescription' => 'string',
        'CostUnitCode' => 'string',
        'CostUnitDescription' => 'string',
        'Count' => 'int',
        'Division' => 'int',
        'GLAccount' => 'guid',
        'GLAccountCode' => 'string',
        'GLAccountDescription' => 'string',
        'GLScheme' => 'guid',
        'ReportingPeriod' => 'int',
        'ReportingYear' => 'int',
        'Status' => 'int',
        'Type' => 'int',
    ];
}
