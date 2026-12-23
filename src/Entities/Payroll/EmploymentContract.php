<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Payroll;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/payroll/EmploymentContracts (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=PayrollEmploymentContracts
 *
 * @property string|null $ID Primary key
 * @property int|null $ContractFlexPhase Flexible employment contract phase
 * @property string|null $ContractFlexPhaseDescription Flexible employment contract phase description.
 * @property bool|null $CreateAutoCorrection Confirmation: Create Auto Correction When the 'payroll run' already finalized and the update is made to the employment contract start date,...
 * @property CarbonImmutable|null $Created Creation date
 * @property bool|null $CreatePredecessorsForLinkedAgencies Confirmation: Create Predecessors For Linked Agencies The system will block the POST/PUT action when one of the condition below fulfilled: W...
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property string|null $Document Document ID of the employment contract
 * @property string|null $Employee ID of employee
 * @property string|null $EmployeeFullName Name of employee
 * @property int|null $EmployeeHID Numeric ID of the employee
 * @property int|null $EmployeeType Type of employee. 1 - Employee, 2 - Contractor, 3 - Temporary, 4 - Student, 5 - Flexworker
 * @property string|null $EmployeeTypeDescription Employee type description
 * @property string|null $Employment Employment ID
 * @property int|null $EmploymentHID Obsolete
 * @property int|null $EmploymentNumber Employment number
 * @property CarbonImmutable|null $EndDate End date of employment contract
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Obsolete
 * @property CarbonImmutable|null $ProbationEndDate Employment probation end date
 * @property int|null $ProbationPeriod Employment probation period
 * @property string|null $ProbationPeriodDescription Contract probation period description
 * @property int|null $ReasonContract Employment contract reason code. 1 - New employment, 2 - Employment change, 3 - New legal employer, 4 - Acquisition 5 - Previous contract ex...
 * @property string|null $ReasonContractDescription Employment contract reason description
 * @property int|null $Sequence Sequence number
 * @property CarbonImmutable|null $StartDate Start date of employment contract Note : Be aware that for PUT, when you use a start date in the past it will also update years in service t...
 * @property int|null $Type Type of employment contract. 1 - Definite, 2 - Indefinite, 3 - External
 * @property string|null $TypeDescription Description of employment contract type
 */
class EmploymentContract extends Entity
{
    public const string PATH = 'payroll/EmploymentContracts';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'hrm-payroll';

    public const array TYPES = [
        'ID' => 'guid',
        'ContractFlexPhase' => 'int',
        'ContractFlexPhaseDescription' => 'string',
        'CreateAutoCorrection' => 'bool',
        'Created' => 'datetime',
        'CreatePredecessorsForLinkedAgencies' => 'bool',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'Document' => 'guid',
        'Employee' => 'guid',
        'EmployeeFullName' => 'string',
        'EmployeeHID' => 'int',
        'EmployeeType' => 'int',
        'EmployeeTypeDescription' => 'string',
        'Employment' => 'guid',
        'EmploymentHID' => 'int',
        'EmploymentNumber' => 'int',
        'EndDate' => 'datetime',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'ProbationEndDate' => 'datetime',
        'ProbationPeriod' => 'int',
        'ProbationPeriodDescription' => 'string',
        'ReasonContract' => 'int',
        'ReasonContractDescription' => 'string',
        'Sequence' => 'int',
        'StartDate' => 'datetime',
        'Type' => 'int',
        'TypeDescription' => 'string',
    ];
}
