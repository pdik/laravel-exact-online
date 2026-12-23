<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Sync;

/**
 * What a row in sync/Deleted was, as numbered by Exact.
 */
enum DeletedType: int
{
    case TransactionLines = 1;
    case Accounts = 2;
    case Addresses = 3;
    case Attachments = 4;
    case Contacts = 5;
    case Documents = 6;
    case GLAccounts = 7;
    case ItemPrices = 8;
    case Items = 9;
    case PaymentTerms = 10;
    case SalesOrders = 12;
    case SalesInvoices = 13;
    case TimeCostTransactions = 14;
    case StockPositions = 15;
    case GoodsDeliveries = 16;
    case GoodsDeliveryLines = 17;
    case GLClassifications = 18;
    case ItemWarehouses = 19;
    case StorageLocationStockPositions = 20;
    case Projects = 21;
    case PurchaseOrders = 22;
    case Subscriptions = 23;
    case SubscriptionLines = 24;
    case ProjectWBS = 25;
    case ProjectPlanning = 26;
    case LeaveAbsenceHoursByDay = 27;
    case SerialBatchNumbers = 28;
    case StockSerialBatchNumbers = 29;
    case ItemAccounts = 30;
    case DiscountTables = 31;
    case SalesOrderHeaders = 32;
    case SalesOrderLines = 33;
    case QuotationHeaders = 34;
    case QuotationLines = 35;
    case ShopOrders = 36;
    case ShopOrderMaterialPlans = 37;
    case ShopOrderRoutingStepPlans = 38;
    case Schedules = 39;
    case ScheduleEntries = 40;
    case ItemStorageLocations = 41;
    case Employees = 42;
    case Employments = 43;
    case EmploymentContracts = 44;
    case EmploymentOrganizations = 45;
    case EmploymentCLAs = 46;
    case EmploymentSalaries = 47;
    case BankAccounts = 48;
    case EmploymentTaxAuthoritiesGeneral = 49;
    case ShopOrderPurchasePlanning = 50;
    case ShopOrderSubOrders = 51;
    case RequirementIssues = 53;
    case BillOfMaterialMaterials = 54;
    case BillOfMaterialVersions = 55;
    case LeaveRegistrations = 56;
    case LeaveBuildUpRegistrations = 57;
    case AbsenceRegistrationTransactions = 58;
    case AbsenceRegistrations = 59;
    case PurchaseEntries = 60;
    case PurchaseEntryLines = 61;
    case SalesEntries = 62;
    case SalesEntryLines = 63;
    case BankEntries = 64;
}
