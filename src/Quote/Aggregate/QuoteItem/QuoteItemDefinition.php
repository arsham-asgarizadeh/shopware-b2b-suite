<?php

declare(strict_types=1);

namespace B2BSuite\Quote\Aggregate\QuoteItem;

use B2BSuite\Quote\QuoteDefinition;
use Shopware\Core\Content\Product\ProductDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\EntityDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\Field\FkField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\PrimaryKey;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\Required;
use Shopware\Core\Framework\DataAbstractionLayer\Field\FloatField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\IdField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\IntField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\ManyToOneAssociationField;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;

class QuoteItemDefinition extends EntityDefinition
{
    public const ENTITY_NAME = 'b2b_quote_item';

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function getEntityClass(): string
    {
        return QuoteItemEntity::class;
    }

    public function getCollectionClass(): string
    {
        return QuoteItemCollection::class;
    }

    protected function defineFields(): FieldCollection
    {
        return new FieldCollection([
            (new IdField('id', 'id'))->addFlags(new PrimaryKey(), new Required()),
            (new FkField('quote_id', 'quoteId', QuoteDefinition::class))->addFlags(new Required()),
            (new FkField('product_id', 'productId', ProductDefinition::class))->addFlags(new Required()),
            (new IntField('quantity', 'quantity'))->addFlags(new Required()),
            (new FloatField('unit_price', 'unitPrice'))->addFlags(new Required()),
            (new FloatField('total_price', 'totalPrice'))->addFlags(new Required()),
            new ManyToOneAssociationField('quote', 'quote_id', QuoteDefinition::class, 'id', false),
        ]);
    }
}
