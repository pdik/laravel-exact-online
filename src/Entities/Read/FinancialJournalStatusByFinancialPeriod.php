<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/financial/JournalStatusByFinancialPeriod (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadFinancialJournalStatusByFinancialPeriod
 *
 * @property string|null $Journal Reference to Journal
 * @property int|null $Period Financial period
 * @property int|null $Year Financial year
 * @property string|null $JournalDescription Description of Journal
 * @property int|null $JournalType Type of Journal 10=Cash, 12=Bank, 20=Sales, 21=Return invoice, 22=Purchase, 23=Received return invoice, 90=General journal
 * @property string|null $JournalTypeDescription Description of JournalType
 * @property int|null $Status Journal status for this year and period 0=open, 1=closed
 * @property string|null $StatusDescription Description of Status
 */
class FinancialJournalStatusByFinancialPeriod extends Entity
{
    public const string PATH = 'read/financial/JournalStatusByFinancialPeriod';

    public const array METHODS = ['GET'];

    public const array KEY = ['Journal', 'Period', 'Year'];

    public const ?string SCOPE = 'financial-accounting';

    public const array TYPES = [
        'Journal' => 'string',
        'Period' => 'int',
        'Year' => 'int',
        'JournalDescription' => 'string',
        'JournalType' => 'int',
        'JournalTypeDescription' => 'string',
        'Status' => 'int',
        'StatusDescription' => 'string',
    ];
}
