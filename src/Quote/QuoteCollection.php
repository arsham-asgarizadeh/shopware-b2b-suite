<?php

declare(strict_types=1);

namespace B2BSuite\Quote;

use Shopware\Core\Framework\DataAbstractionLayer\EntityCollection;

/**
 * @extends EntityCollection<QuoteEntity>
 */
class QuoteCollection extends EntityCollection
{
    protected function getExpectedClass(): string
    {
        return QuoteEntity::class;
    }
}
