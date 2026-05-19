<?php

declare(strict_types=1);

namespace B2BSuite\Quote\Aggregate\QuoteItem;

use Shopware\Core\Framework\DataAbstractionLayer\EntityCollection;

/**
 * @extends EntityCollection<QuoteItemEntity>
 */
class QuoteItemCollection extends EntityCollection
{
    protected function getExpectedClass(): string
    {
        return QuoteItemEntity::class;
    }

    public function getTotalAmount(): float
    {
        return array_sum($this->map(fn (QuoteItemEntity $item) => $item->getTotalPrice()));
    }
}
