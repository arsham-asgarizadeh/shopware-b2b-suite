<?php

declare(strict_types=1);

namespace B2BSuite\Quote;

use B2BSuite\Company\CompanyDefinition;
use B2BSuite\Quote\Aggregate\QuoteItem\QuoteItemDefinition;
use Shopware\Core\Checkout\Customer\CustomerDefinition;
use Shopware\Core\Checkout\Order\OrderDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\EntityDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\Field\DateTimeField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\FkField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\PrimaryKey;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\Required;
use Shopware\Core\Framework\DataAbstractionLayer\Field\FloatField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\IdField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\LongTextField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\OneToManyAssociationField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\StringField;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;
use Shopware\Core\System\Currency\CurrencyDefinition;

class QuoteDefinition extends EntityDefinition
{
    public const ENTITY_NAME = 'b2b_quote';

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function getEntityClass(): string
    {
        return QuoteEntity::class;
    }

    public function getCollectionClass(): string
    {
        return QuoteCollection::class;
    }

    protected function defineFields(): FieldCollection
    {
        return new FieldCollection([
            (new IdField('id', 'id'))->addFlags(new PrimaryKey(), new Required()),
            (new FkField('company_id', 'companyId', CompanyDefinition::class))->addFlags(new Required()),
            (new FkField('customer_id', 'customerId', CustomerDefinition::class))->addFlags(new Required()),
            new FkField('order_id', 'orderId', OrderDefinition::class),
            (new StringField('status', 'status', 20))->addFlags(new Required()),
            (new FloatField('total_amount', 'totalAmount'))->addFlags(new Required()),
            (new FkField('currency_id', 'currencyId', CurrencyDefinition::class))->addFlags(new Required()),
            new LongTextField('comment', 'comment'),
            new DateTimeField('valid_until', 'validUntil'),
            new OneToManyAssociationField('items', QuoteItemDefinition::class, 'quote_id'),
        ]);
    }
}
