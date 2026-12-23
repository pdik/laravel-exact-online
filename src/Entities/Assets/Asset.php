<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Assets;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/assets/Assets (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=AssetsAssets
 *
 * @property string|null $ID Primary key
 * @property int|null $AlreadyDepreciated Indicates if an asset was already depreciated before registering it in Exact Online
 * @property string|null $AssetFrom In case of a transfer or a split, the original asset ID is saved in this field. This is done to provide tracability of the Asset
 * @property string|null $AssetFromDescription Description of AssetFrom
 * @property string|null $AssetGroup Asset group identifies GLAccounts to be used for Asset transactions
 * @property string|null $AssetGroupCode Code of the asset group
 * @property string|null $AssetGroupDescription Description of the asset group
 * @property float|null $CatalogueValue The catalogue value of the asset
 * @property string|null $Code Code of the asset
 * @property list<CommercialBuildingValue>|null $CommercialBuildingValues Commercial building value. You can have several commercial building value, with start and end dates
 * @property string|null $Costcenter Assets can be linked to a cost center
 * @property string|null $CostcenterDescription Description of Costcenter
 * @property string|null $Costunit Assets can be linked to a cost unit
 * @property string|null $CostunitDescription Description of Costunit
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $CustomField Custom field endpoint
 * @property float|null $DeductionPercentage Used for Belgium legislation. Used to produce the official 'Investment deduction' report
 * @property float|null $DepreciatedAmount Amount that is already depreciated when adding an existing asset. Can only be filled when 'Alreadydepreciated' is on
 * @property int|null $DepreciatedPeriods Number of periods that already have been depreciated for the asset. Can only be filled when 'Alreadydepreciated' is on
 * @property CarbonImmutable|null $DepreciatedStartDate StartDate of depreciating. Can only be filled when 'Alreadydepreciated' is on
 * @property string|null $Description This is the description of the Asset
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $EndDate Asset EndDate is filled when asset is Sold or Inactive
 * @property int|null $EngineEmission Engine emission of the asset, needed to calculate the co² report
 * @property int|null $EngineType Engine type of the asset, Needed to generate a co² report
 * @property string|null $GLTransactionLine Links to the gltransactions.id. GL transaction line based on which the asset is created
 * @property string|null $GLTransactionLineDescription Description of GLTransactionLine
 * @property string|null $InvestmentAccount Supplier of the asset
 * @property string|null $InvestmentAccountCode Code of InvestmentAccount
 * @property string|null $InvestmentAccountName Name of InvestmentAccount
 * @property float|null $InvestmentAmountDC Investment amount in the default currency of the company
 * @property float|null $InvestmentAmountFC Investment value of the asset. Currently the field is filled with the PurchasePriceLocal. Can be status 'Not used' after sources have been c...
 * @property string|null $InvestmentCurrency Indicates the currency of the investment amount
 * @property string|null $InvestmentCurrencyDescription Description of InvestmentCurrency
 * @property CarbonImmutable|null $InvestmentDate Refers to the original date when the asset was bought
 * @property int|null $InvestmentDeduction Belgian functionality, to determine how a local legal report regarding investment deduction must be created
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Notes Extra remarks for the asset
 * @property string|null $Parent Parent asset
 * @property string|null $ParentCode Code of Parent
 * @property string|null $ParentDescription Description of Parent
 * @property string|null $Picture Image for an asset
 * @property string|null $PictureFileName Filename of the image
 * @property string|null $PrimaryMethod First method of depreciation. Currently, it is the only one used
 * @property string|null $PrimaryMethodCode Code of PrimaryMethod
 * @property string|null $PrimaryMethodDescription Description of PrimaryMethod
 * @property float|null $ResidualValue Indicates the residual value of the asset at the end of the depreciation
 * @property CarbonImmutable|null $StartDate Asset Depreciation StartDate
 * @property int|null $Status Identifies the status of the Asset. (1 = Active, 2 = Not validated, 3 = Inactive, 4 = Depreciated, 5 = Blocked, 6 = Sold)
 * @property string|null $TransactionEntryID Reference to the transaction lines that make up the financial entry.
 * @property int|null $TransactionEntryNo Entry number of transaction
 * @property string|null $Type Indicate if an asset is commercial building or other asset. (0 = Other Assets, 1 = Commercial Building)
 */
class Asset extends Entity
{
    public const string PATH = 'assets/Assets';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'financial-assets';

    public const array TYPES = [
        'ID' => 'guid',
        'AlreadyDepreciated' => 'int',
        'AssetFrom' => 'guid',
        'AssetFromDescription' => 'string',
        'AssetGroup' => 'guid',
        'AssetGroupCode' => 'string',
        'AssetGroupDescription' => 'string',
        'CatalogueValue' => 'float',
        'Code' => 'string',
        'Costcenter' => 'string',
        'CostcenterDescription' => 'string',
        'Costunit' => 'string',
        'CostunitDescription' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'CustomField' => 'string',
        'DeductionPercentage' => 'float',
        'DepreciatedAmount' => 'float',
        'DepreciatedPeriods' => 'int',
        'DepreciatedStartDate' => 'datetime',
        'Description' => 'string',
        'Division' => 'int',
        'EndDate' => 'datetime',
        'EngineEmission' => 'int',
        'EngineType' => 'int',
        'GLTransactionLine' => 'guid',
        'GLTransactionLineDescription' => 'string',
        'InvestmentAccount' => 'guid',
        'InvestmentAccountCode' => 'string',
        'InvestmentAccountName' => 'string',
        'InvestmentAmountDC' => 'float',
        'InvestmentAmountFC' => 'float',
        'InvestmentCurrency' => 'string',
        'InvestmentCurrencyDescription' => 'string',
        'InvestmentDate' => 'datetime',
        'InvestmentDeduction' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Notes' => 'string',
        'Parent' => 'guid',
        'ParentCode' => 'string',
        'ParentDescription' => 'string',
        'Picture' => 'binary',
        'PictureFileName' => 'string',
        'PrimaryMethod' => 'guid',
        'PrimaryMethodCode' => 'string',
        'PrimaryMethodDescription' => 'string',
        'ResidualValue' => 'float',
        'StartDate' => 'datetime',
        'Status' => 'int',
        'TransactionEntryID' => 'guid',
        'TransactionEntryNo' => 'int',
        'Type' => 'string',
    ];

    public const array RELATIONS = [
        'CommercialBuildingValues' => CommercialBuildingValue::class,
    ];
}
