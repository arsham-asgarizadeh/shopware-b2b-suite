<?php

declare(strict_types=1);

namespace B2BSuite\Pricing;

use Shopware\Core\Framework\DataAbstractionLayer\EntityCollection;

/**
 * @extends EntityCollection<PricingRuleEntity>
 */
class PricingRuleCollection extends EntityCollection
{
    protected function getExpectedClass(): string
    {
        return PricingRuleEntity::class;
    }
}
