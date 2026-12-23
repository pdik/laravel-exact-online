<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Documents;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/documents/Documents (GET, POST, PUT, DELETE)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=DocumentsDocuments
 *
 * @property string|null $ID Primary key
 * @property string|null $Account ID of the related account of this document
 * @property string|null $AccountCode Code of Account
 * @property string|null $AccountName Name of Account
 * @property bool|null $ActionRegenerateEntryProposal ActionRegenerateEntryProposal
 * @property float|null $AmountFC Amount in the currency of the transaction
 * @property string|null $Body Body of this document
 * @property string|null $Category ID of the category of this document
 * @property string|null $CategoryDescription Description of Category
 * @property string|null $Contact ID of the related contact of this document
 * @property string|null $ContactFullName Contact full name
 * @property string|null $ContractID The contract linked to the document
 * @property string|null $ContractNumber Contract Number
 * @property string|null $CostcenterCode CostCenter Code
 * @property string|null $CostcenterDescription CostCenter Description
 * @property string|null $CostunitCode CostUnit Code
 * @property string|null $CostunitDescription CostUnit Description
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property string|null $Currency Currency code
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $DocumentDate Entry date of the incoming document
 * @property string|null $DocumentFolder The Id of document folder
 * @property string|null $DocumentFolderCode The Code of document folder
 * @property string|null $DocumentFolderDescription The Decsription of document folder
 * @property string|null $DocumentViewUrl Url to view the document
 * @property string|null $EntryStatusDescription EntryStatusDescription
 * @property CarbonImmutable|null $ExpiryDate Expiry date of this document
 * @property string|null $FinancialTransactionEntryID Reference to the transaction lines of the financial entry. For a document of type sales invoice it will return the InvoiceID of the sales in...
 * @property bool|null $HasEmptyBody Indicates that the document body is empty
 * @property int|null $HID Human-readable ID, formatted as xx.xxx.xxx. Unique. May not be equal to zero
 * @property bool|null $InheritShare InheritShare value
 * @property string|null $InvoiceNotes Invoice notes
 * @property bool|null $IsMarkAsPaidEditable Is MarkAsPaid editable
 * @property string|null $Item The item linked to the document
 * @property string|null $ItemCode Code of Item
 * @property string|null $ItemDescription Description of Item
 * @property string|null $Language The language code of the document
 * @property bool|null $MarkAsPaid Mark as paid
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $Opportunity The opportunity linked to the document
 * @property string|null $Project The project linked to the document
 * @property string|null $ProjectCode Code of project
 * @property string|null $ProjectDescription Description of project
 * @property int|null $ProposedEntryStatus ProposedEntryStatus, 0 = Void, 5 = Rejected, 20 = Open, 50 = Processed
 * @property int|null $SalesInvoiceNumber 'Our reference' of the transaction that belongs to this document
 * @property int|null $SalesOrderNumber Number of the sales order
 * @property int|null $ScanServiceStatus Obsolete
 * @property int|null $SendMethod Send method
 * @property int|null $ShopOrderNumber Number of the shop order
 * @property string|null $Subject Subject of this document
 * @property string|null $TeamsMeetingId Teams meeting id
 * @property int|null $Type ID of the type of this document
 * @property string|null $TypeDescription Description of Type
 */
class Document extends Entity
{
    public const string PATH = 'documents/Documents';

    public const array METHODS = ['GET', 'POST', 'PUT', 'DELETE'];

    public const ?string SCOPE = 'organization-documents';

    public const bool WEBHOOK = true;

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'AccountCode' => 'string',
        'AccountName' => 'string',
        'ActionRegenerateEntryProposal' => 'bool',
        'AmountFC' => 'float',
        'Body' => 'string',
        'Category' => 'guid',
        'CategoryDescription' => 'string',
        'Contact' => 'guid',
        'ContactFullName' => 'string',
        'ContractID' => 'guid',
        'ContractNumber' => 'string',
        'CostcenterCode' => 'string',
        'CostcenterDescription' => 'string',
        'CostunitCode' => 'string',
        'CostunitDescription' => 'string',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Currency' => 'string',
        'Division' => 'int',
        'DocumentDate' => 'datetime',
        'DocumentFolder' => 'guid',
        'DocumentFolderCode' => 'string',
        'DocumentFolderDescription' => 'string',
        'DocumentViewUrl' => 'string',
        'EntryStatusDescription' => 'string',
        'ExpiryDate' => 'datetime',
        'FinancialTransactionEntryID' => 'guid',
        'HasEmptyBody' => 'bool',
        'HID' => 'int',
        'InheritShare' => 'bool',
        'InvoiceNotes' => 'string',
        'IsMarkAsPaidEditable' => 'bool',
        'Item' => 'guid',
        'ItemCode' => 'string',
        'ItemDescription' => 'string',
        'Language' => 'string',
        'MarkAsPaid' => 'bool',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'Opportunity' => 'guid',
        'Project' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'ProposedEntryStatus' => 'int',
        'SalesInvoiceNumber' => 'int',
        'SalesOrderNumber' => 'int',
        'ScanServiceStatus' => 'int',
        'SendMethod' => 'int',
        'ShopOrderNumber' => 'int',
        'Subject' => 'string',
        'TeamsMeetingId' => 'string',
        'Type' => 'int',
        'TypeDescription' => 'string',
    ];

    public const array REQUIRED = [
        'Subject',
        'Type',
    ];

    public const array READ_ONLY = [
        'AccountCode',
        'AccountName',
        'ContactFullName',
        'ContractNumber',
        'CostcenterDescription',
        'CostunitDescription',
        'Created',
        'Creator',
        'Division',
        'DocumentFolderCode',
        'DocumentFolderDescription',
        'DocumentViewUrl',
        'EntryStatusDescription',
        'HasEmptyBody',
        'IsMarkAsPaidEditable',
        'ItemCode',
        'ItemDescription',
        'Modified',
        'Modifier',
        'ModifierFullName',
        'ProjectCode',
        'ProjectDescription',
        'ScanServiceStatus',
        'SendMethod',
        'TypeDescription',
    ];

    public const array CREATE_ONLY = [
        'ID',
    ];
}
