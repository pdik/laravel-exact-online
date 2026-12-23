<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Financial;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/financial/OfficialReturns (GET, POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=FinancialOfficialReturns
 *
 * @property string|null $ID Primary key
 * @property float|null $Amount Total liquidation amount of the official return
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName CreatorFullName
 * @property string|null $Description Description of the official return
 * @property int|null $Division Division code
 * @property string|null $Document Document linked to the official return.
 * @property string|null $DocumentSubject DocumentSubject
 * @property int|null $Frequency Frequency Monthly = 10, TwoMonthly = 20, Quarterly = 30, Yearly = 40,FinancialYearQuarter = 100
 * @property int|null $IsCorrection IsCorrection
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property int|null $Period Financial period (for annual returns = 0)
 * @property string|null $PresentationData Registration data of the presenting proof document, JSON serialized dictionary Spanish legislation Keys:
 * @property CarbonImmutable|null $PresentationDate Presentation date of the official return to the tax authorities
 * @property string|null $PresentationFile For performance reasons presentation attachment is Write-Only.
 * @property string|null $PresentationFileName File name of presentation attachment.
 * @property string|null $Reference Reference of the official return
 * @property int|null $Source Source of the official return : 1 - EOL, 2 - RestAPI
 * @property int|null $Status Status of the official return
 * @property int|null $Type Type of the official return
 * @property string|null $TypeDescription Official return type description
 * @property int|null $Year Financial year of the official return
 */
class OfficialReturn extends Entity
{
    public const string PATH = 'financial/OfficialReturns';

    public const array METHODS = ['GET', 'POST'];

    public const ?string SCOPE = 'financial-returns';

    public const array TYPES = [
        'ID' => 'guid',
        'Amount' => 'float',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Description' => 'string',
        'Division' => 'int',
        'Document' => 'guid',
        'DocumentSubject' => 'string',
        'Frequency' => 'int',
        'IsCorrection' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Period' => 'int',
        'PresentationData' => 'string',
        'PresentationDate' => 'datetime',
        'PresentationFile' => 'binary',
        'PresentationFileName' => 'string',
        'Reference' => 'string',
        'Source' => 'int',
        'Status' => 'int',
        'Type' => 'int',
        'TypeDescription' => 'string',
        'Year' => 'int',
    ];

    public const array REQUIRED = [
        'Frequency',
        'Period',
        'Status',
        'Type',
        'Year',
    ];

    public const array READ_ONLY = [
        'Created',
        'Creator',
        'CreatorFullName',
        'Description',
        'Division',
        'DocumentSubject',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'Source',
        'TypeDescription',
    ];
}
