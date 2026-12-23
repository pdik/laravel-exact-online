<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Crm;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/crm/AcceptQuotation (POST)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=CRMAcceptQuotation
 *
 * @property string|null $QuotationID Identifier of the quotation.
 * @property int|null $Action 0 = No action (Default), 1 = create sales order, 2 = create sales invoice, 3 = create project, 4 = add to existing project, 5 = create subsc...
 * @property string|null $AddToExistingProjectSuccess Contains information if the quotation was successfully added to existing project.
 * @property bool|null $CreateItemPriceAgreement Create a project item price agreement. Only needed when Action = 3 or Action = 4. Default = True.
 * @property bool|null $CreateProjectWBS Create a project work breakdown structure. Only needed when ProjectBudgetType = 2.
 * @property int|null $Division Division code
 * @property string|null $ErrorMessage Contains the error message if an error occurred during the acception of the quotation.
 * @property string|null $InvoiceJournal The journal in which the sales invoice will be booked. Mandatory for Action = 2.
 * @property string|null $NotificationLayout Based on this layout the notification email is sent. In case it is not specified, then no email is sent.
 * @property string|null $OpportunityStage The stage of the linked opportunity after accepting the quotation.
 * @property list<OptionalQuotationLineID>|null $OptionalQuotationLineIDs Collection of optional quotation line IDs.
 * @property int|null $ProjectBudgetType The budget type of the project that will be created. Default = 0.
 * @property string|null $ProjectClassification The ID of the project classification.
 * @property string|null $ProjectCode The code of the project that will be created. Mandatory for Action = 3.
 * @property string|null $ProjectDescription The description of the project that will be created. Mandatory for Action = 3.
 * @property string|null $ProjectID The ID of the project that will be linked to the quotation. Mandatory for Action = 4.
 * @property CarbonImmutable|null $ProjectInvoiceDate The invoicing date of the project. Mandatory for ProjectInvoicingAction = 2.
 * @property int|null $ProjectInvoicingAction The project invoicing action. 0 = None (Default), 1 = Create invoice terms, 2 = As quoted.
 * @property int|null $ProjectPrepaindTypes The prepaid type. Mandatory for ProjectType = 5. 1 = Retainer, 2 = Hour type bundle.
 * @property float|null $ProjectPriceAgreement PriceAgreement.
 * @property string|null $ProjectSuccess Contains information if the project was successfully created.
 * @property int|null $ProjectType The type of the project that will be created. 2 = Fixed price (Default), 3 = Time and Material, 4 = Non billable, 5 = Prepaid.
 * @property string|null $ProjectWBSPartOf The ID of the WBS deliverable part of. Only needed when Action = 4 and CreateProjectWBS = True.
 * @property string|null $ReasonCode Reason why the quotation was accepted.
 * @property string|null $SalesInvoiceSuccess Contains information if the sales invoice was successfully created.
 * @property string|null $SalesOrderSuccess Contains information if the sales order was successfully created.
 * @property string|null $SubscriptionDescription Description of the subscription.
 * @property CarbonImmutable|null $SubscriptionStartDate Start date of the subscription.
 * @property string|null $SubscriptionSuccess Contains information if the subscription was successfully created.
 * @property string|null $SubscriptionType The ID of the subscription condition. Mandatory for Action = 5.
 * @property string|null $SuccessMessage Contains information if the quotation was successfully accepted.
 * @property bool|null $UpdateProjectBudgetAndPriceAgreement Update project budget, price agreement and hours. Only needed when Action = 4. Default = True.
 * @property string|null $YourRef The number by which this quotation is identified by the order account
 */
class AcceptQuotation extends Entity
{
    public const string PATH = 'crm/AcceptQuotation';

    public const array METHODS = ['POST'];

    public const array KEY = ['QuotationID'];

    public const ?string SCOPE = 'crm-quotes';

    public const array TYPES = [
        'QuotationID' => 'guid',
        'Action' => 'int',
        'AddToExistingProjectSuccess' => 'string',
        'CreateItemPriceAgreement' => 'bool',
        'CreateProjectWBS' => 'bool',
        'Division' => 'int',
        'ErrorMessage' => 'string',
        'InvoiceJournal' => 'string',
        'NotificationLayout' => 'guid',
        'OpportunityStage' => 'guid',
        'ProjectBudgetType' => 'int',
        'ProjectClassification' => 'guid',
        'ProjectCode' => 'string',
        'ProjectDescription' => 'string',
        'ProjectID' => 'guid',
        'ProjectInvoiceDate' => 'datetime',
        'ProjectInvoicingAction' => 'int',
        'ProjectPrepaindTypes' => 'int',
        'ProjectPriceAgreement' => 'float',
        'ProjectSuccess' => 'string',
        'ProjectType' => 'int',
        'ProjectWBSPartOf' => 'guid',
        'ReasonCode' => 'guid',
        'SalesInvoiceSuccess' => 'string',
        'SalesOrderSuccess' => 'string',
        'SubscriptionDescription' => 'string',
        'SubscriptionStartDate' => 'datetime',
        'SubscriptionSuccess' => 'string',
        'SubscriptionType' => 'guid',
        'SuccessMessage' => 'string',
        'UpdateProjectBudgetAndPriceAgreement' => 'bool',
        'YourRef' => 'string',
    ];

    public const array RELATIONS = [
        'OptionalQuotationLineIDs' => OptionalQuotationLineID::class,
    ];

    public const array REQUIRED = [
        'QuotationID',
    ];

    public const array READ_ONLY = [
        'AddToExistingProjectSuccess',
        'Division',
        'ErrorMessage',
        'ProjectSuccess',
        'SalesInvoiceSuccess',
        'SalesOrderSuccess',
        'SubscriptionSuccess',
        'SuccessMessage',
    ];
}
