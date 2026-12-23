<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Webhooks;

use Pdik\ExactOnline\Entities;
use Pdik\ExactOnline\Entities\Entity;

/**
 * Webhook topics. Everywhere a topic is accepted a plain string works too, for topics Exact adds later.
 *
 * Exact's reference spells out most names. For Contacts, Opportunities, GLAccounts, DocumentAttachments,
 * MailMessagesSent and MailMessageAttachments it only says that the endpoint has webhooks, so those names are
 * taken from the endpoint.
 */
enum Topic: string
{
    case Accounts = 'Accounts';
    case BankAccounts = 'BankAccounts';
    case BankEntries = 'BankEntries';
    case CashEntries = 'CashEntries';
    case Contacts = 'Contacts';
    case CostTransactions = 'CostTransactions';
    case DocumentAttachments = 'DocumentAttachments';
    case Documents = 'Documents';
    case GeneralJournalEntries = 'GeneralJournalEntries';
    case GLAccounts = 'GLAccounts';
    case GoodsDeliveries = 'GoodsDeliveries';
    case Items = 'Items';
    case MailMessageAttachments = 'MailMessageAttachments';
    case MailMessagesSent = 'MailMessagesSent';
    case Opportunities = 'Opportunities';
    case ProjectPlanning = 'ProjectPlanning';
    case Projects = 'Projects';
    case PurchaseEntries = 'PurchaseEntries';
    case PurchaseOrders = 'PurchaseOrders';
    case Quotations = 'Quotations';
    case SalesEntries = 'SalesEntries';
    case SalesInvoices = 'SalesInvoices';
    case SalesOrders = 'SalesOrders';
    case StockPositions = 'StockPositions';
    case Subscriptions = 'Subscriptions';
    case TimeTransactions = 'TimeTransactions';

    /**
     * The entity a webhook key refers to, or null when it cannot be looked up by key.
     *
     * @return class-string<Entity>|null
     */
    public function entity(): ?string
    {
        return match ($this) {
            self::Accounts => Entities\Crm\Account::class,
            self::BankAccounts => Entities\Crm\BankAccount::class,
            self::BankEntries => Entities\FinancialTransaction\BankEntry::class,
            self::CashEntries => Entities\FinancialTransaction\CashEntry::class,
            self::Contacts => Entities\Crm\Contact::class,
            self::CostTransactions => Entities\Project\CostTransaction::class,
            self::DocumentAttachments => Entities\Documents\DocumentAttachment::class,
            self::Documents => Entities\Documents\Document::class,
            self::GeneralJournalEntries => Entities\GeneralJournalEntry\GeneralJournalEntry::class,
            self::GLAccounts => Entities\Financial\GLAccount::class,
            self::GoodsDeliveries => Entities\SalesOrder\GoodsDelivery::class,
            self::Items => Entities\Logistics\Item::class,
            self::MailMessageAttachments => Entities\Mailbox\MailMessageAttachment::class,
            self::MailMessagesSent => Entities\Mailbox\MailMessagesSent::class,
            self::Opportunities => Entities\Crm\Opportunity::class,
            self::ProjectPlanning => Entities\Project\ProjectPlanning::class,
            self::Projects => Entities\Project\Project::class,
            self::PurchaseEntries => Entities\PurchaseEntry\PurchaseEntry::class,
            self::PurchaseOrders => Entities\PurchaseOrder\PurchaseOrder::class,
            self::Quotations => Entities\Crm\Quotation::class,
            self::SalesEntries => Entities\SalesEntry\SalesEntry::class,
            self::SalesInvoices => Entities\SalesInvoice\SalesInvoice::class,
            self::SalesOrders => Entities\SalesOrder\SalesOrder::class,
            self::StockPositions => null,
            self::Subscriptions => Entities\Subscription\Subscription::class,
            self::TimeTransactions => Entities\Project\TimeTransaction::class,
        };
    }

    public static function name(self|string $topic): string
    {
        return $topic instanceof self ? $topic->value : $topic;
    }
}
