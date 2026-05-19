<?php

declare(strict_types=1);

namespace B2BSuite\Pricing;

use B2BSuite\Company\CompanyDefinition;
use Shopware\Core\Checkout\Customer\Aggregate\CustomerGroup\CustomerGroupDefinition;
use Shopware\Core\Content\Product\ProductDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\EntityDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\Field\DateTimeField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\FkField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\PrimaryKey;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\Required;
use Shopware\Core\Framework\DataAbstractionLayer\Field\FloatField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\IdField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\IntField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\StringField;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;

class PricingRuleDefinition extends EntityDefinition
{
    public const ENTITY_NAME = 'b2b_pricing_rule';

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function getEntityClass(): string
    {
        return PricingRuleEntity::class;
    }

    public function getCollectionClass(): string
    {
        return PricingRuleCollection::class;
    }

    protected function defineFields(): FieldCollection
    {
        return new FieldCollection([
            (new IdField('id', 'id'))->addFlags(new PrimaryKey(), new Required()),
            new FkField('company_id', 'companyId', CompanyDefinition::class),
            new FkField('customer_group_id', 'customerGroupId', CustomerGroupDefinition::class),
            new FkField('product_id', 'productId', ProductDefinition::class),
            (new StringField('rule_type', 'ruleType', 20))->addFlags(new Required()),
            (new FloatField('value', 'value'))->addFlags(new Required()),
            new IntField('min_quantity', 'minQuantity'),
            new IntField('max_quantity', 'maxQuantity'),
            new DateTimeField('valid_from', 'validFrom'),
            new DateTimeField('valid_to', 'validTo'),
            (new IntField('priority', 'priority'))->addFlags(new Required()),
        ]);
    }
}
