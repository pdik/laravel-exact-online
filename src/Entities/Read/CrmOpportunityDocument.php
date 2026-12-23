<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Read;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Documents\DocumentAttachment;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/read/crm/OpportunityDocuments (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=ReadCRMOpportunityDocuments
 *
 * @property string|null $ID Primary key
 * @property string|null $Account ID of the related account of this document
 * @property list<DocumentAttachment>|null $Attachments Attachments linked to the document. Binaries are not sent in the response.
 * @property string|null $Contact ID of the related contact of this document
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property CarbonImmutable|null $DocumentDate Entry date of the incoming document
 * @property string|null $DocumentFolder Id of document folder
 * @property string|null $DocumentViewUrl Url to view the document
 * @property bool|null $HasEmptyBody Indicates that the document body is empty
 * @property int|null $HID Human-readable ID, formatted as xx.xxx.xxx. Unique. May not be equal to zero
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $Opportunity The opportunity linked to the document
 * @property int|null $PurchaseInvoiceNumber Purchase invoice number.
 * @property int|null $PurchaseOrderNumber Purchase order number.
 * @property int|null $SalesInvoiceNumber 'Our reference' of the transaction that belongs to this document
 * @property int|null $SalesOrderNumber Number of the sales order
 * @property int|null $SendMethod Send Method
 * @property int|null $Share
 * @property int|null $SharePointConnectionStatus SharePointConnectionStatus of this document
 * @property string|null $SharePointID SharePointID of this document
 * @property int|null $Source Source
 * @property string|null $SourceDescription Translated description of the Source type
 * @property string|null $Subject Subject of this document
 * @property int|null $Type The document type
 * @property string|null $TypeDescription Translated description of the document type. $filter and $orderby are not supported for this property.
 */
class CrmOpportunityDocument extends Entity
{
    public const string PATH = 'read/crm/OpportunityDocuments';

    public const array METHODS = ['GET'];

    public const ?string SCOPE = 'crm-opportunities';

    public const array TYPES = [
        'ID' => 'guid',
        'Account' => 'guid',
        'Contact' => 'guid',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'DocumentDate' => 'datetime',
        'DocumentFolder' => 'guid',
        'DocumentViewUrl' => 'string',
        'HasEmptyBody' => 'bool',
        'HID' => 'int',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'Opportunity' => 'guid',
        'PurchaseInvoiceNumber' => 'int',
        'PurchaseOrderNumber' => 'int',
        'SalesInvoiceNumber' => 'int',
        'SalesOrderNumber' => 'int',
        'SendMethod' => 'int',
        'Share' => 'int',
        'SharePointConnectionStatus' => 'int',
        'SharePointID' => 'string',
        'Source' => 'int',
        'SourceDescription' => 'string',
        'Subject' => 'string',
        'Type' => 'int',
        'TypeDescription' => 'string',
    ];

    public const array RELATIONS = [
        'Attachments' => DocumentAttachment::class,
    ];
}
