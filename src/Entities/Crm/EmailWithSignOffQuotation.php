<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Crm;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/crm/EmailWithSignOffQuotation (POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CRMEmailWithSignOffQuotation
 *
 * @property string|null $QuotationID Identifier of the quotation.
 * @property string|null $AcceptEmailLayout If you enter for this field, your customer receives an email with the quotation after approval of the quotation.
 * @property string|null $AcceptOpportunityStage The stage of the opportunity after approval of the quotation.
 * @property int|null $Action 0 = No action (Default), 1 = create sales order, 2 = create sales invoice, 3 = create project, 4 = add to existing project, 5 = create subsc...
 * @property bool|null $AllowProvideYourRef Allow customers to enter their purchase order number.
 * @property bool|null $CreateItemPriceAgreement Create a project item price agreement. Only needed when Action = 3 or Action = 4. Default = True.
 * @property bool|null $CreateProjectWBS Create a project work breakdown structure. Only needed when ProjectBudgetType = 2.
 * @property int|null $Division Division code.
 * @property string|null $DocumentLayout Based on this layout a PDF is created and attached to an Exact Online document and an email. In case it is not specified, the default layout...
 * @property string|null $EmailLayout Based on this layout the email text is produced.
 * @property string|null $ErrorMessage Contains the error message if an error occurred during the creation of the Email.
 * @property string|null $ExtraText Extra text that can be added to the printed document and email.
 * @property string|null $InvoiceJournal The journal in which the sales invoice will be booked. Mandatory for Action = 2. For CRM standalone: If the value is not provided, the defau...
 * @property int|null $ProjectBudgetType The budget type of the project that will be created. 0 = None (Default), 1 = Hours per hour type, 2 = Work breakdown structure (WBS).
 * @property string|null $ProjectClassification The ID of the project classification.
 * @property string|null $ProjectCode The code of the project that will be created. Required for Action = 3. Note: ProjectCode is not mandatory in PSA packages. If no ProjectCode...
 * @property string|null $ProjectDescription The description of the project that will be created. Mandatory for Action = 3.
 * @property string|null $ProjectID The ID of the project that will be linked to the quotation. Mandatory for Action = 4. For Action = 5, project will be linked to the subscrip...
 * @property CarbonImmutable|null $ProjectInvoiceDate The invoicing date of the project. Mandatory for ProjectInvoicingAction = 2.
 * @property int|null $ProjectInvoicingAction The project invoicing action. 0 = None (Default), 1 = Create invoice terms, 2 = As quoted.
 * @property int|null $ProjectPrepaidTypes The prepaid type. Mandatory for ProjectType = 5. 1 = Retainer, 2 = Hour type bundle.
 * @property float|null $ProjectPriceAgreement Price agreement.
 * @property int|null $ProjectType The type of the project that will be created. 2 = Fixed price (Default), 3 = Time and Material, 4 = Non billable, 5 = Prepaid.
 * @property string|null $ProjectWBSPartOf The ID of the WBS deliverable part of. Only needed when Action = 4 and CreateProjectWBS = True.
 * @property CarbonImmutable|null $QuotationDate Date of the quotation printed.
 * @property string|null $RejectEmailLayout If you enter for this field, your customer receives an email informing them of the rejected quotation.
 * @property string|null $RejectOpportunityStage The stage of the opportunity after reject the quotation.
 * @property string|null $SenderEmailAddress Email address from which the email will be sent. If not specified, the company email address will be used.
 * @property string|null $Subject Subject of the email. If LayoutEmailSubject featureset is enabled, subject in email text layout will be used.
 * @property CarbonImmutable|null $SubscriptionDate The start date of the subscription. Mandatory for Action = 5.
 * @property string|null $SubscriptionDescription The description of the subscription that will be created. Mandatory for Action = 5.
 * @property string|null $SubscriptionType The ID of the subscription condition. Mandatory for Action = 5.
 * @property string|null $SuccessMessage Contains information if the quotation was successfully sent.
 * @property bool|null $UpdateProjectBudgetAndPriceAgreement Update project budget, price agreement and hours. Only needed when Action = 4. Default = True.
 * @property string|null $YourRef The number by which this quotation is identified by the order account.
 */
class EmailWithSignOffQuotation extends Entity
{
    public const string PATH = 'crm/EmailWithSignOffQuotation';

    public const array METHODS = ['POST'];

    public const array KEY = ['QuotationID'];

    public const ?string SCOPE = 'crm-quotes';

    public const array TYPES = [
        'QuotationID' => 'guid',
        'AcceptEmailLayout' => 'guid',
        'AcceptOpportunityStage' => 'guid',
        'Action' => 'int',
        'AllowProvideYourRef' => 'bool',
        'CreateItemPriceAgreement' => 'bool',
        'CreateProjectWBS' => 'bool',
        'Division' => 'int',
        'DocumentLayout' => 'guid',
        'EmailLayout' => 'guid',
        'ErrorMessage' => 'string',
        'ExtraText' => 'string',
        'InvoiceJournal' => 'string',
        'ProjectBudgetType' => 'int',
        'ProjectClassification' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'ProjectID' => 'guid',
        'ProjectInvoiceDate' => 'datetime',
        'ProjectInvoicingAction' => 'int',
        'ProjectPrepaidTypes' => 'int',
        'ProjectPriceAgreement' => 'float',
        'ProjectType' => 'int',
        'ProjectWBSPartOf' => 'guid',
        'QuotationDate' => 'datetime',
        'RejectEmailLayout' => 'guid',
        'RejectOpportunityStage' => 'guid',
        'SenderEmailAddress' => 'string',
        'Subject' => 'string',
        'SubscriptionDate' => 'datetime',
        'SubscriptionDescription' => 'string',
        'SubscriptionType' => 'guid',
        'SuccessMessage' => 'string',
        'UpdateProjectBudgetAndPriceAgreement' => 'bool',
        'YourRef' => 'string',
    ];

    public const array REQUIRED = [
        'QuotationID',
        'EmailLayout',
    ];

    public const array READ_ONLY = [
        'Division',
        'ErrorMessage',
        'SenderEmailAddress',
        'SuccessMessage',
    ];
}
