<?php

declare(strict_types=1);

namespace B2BSuite\EventSubscriber;

use Shopware\Core\Content\Product\ProductEvents;
use Shopware\Core\Framework\DataAbstractionLayer\Event\EntityWrittenEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Contracts\Cache\CacheInterface;

final class ProductWrittenSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly CacheInterface $cache,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ProductEvents::PRODUCT_WRITTEN_EVENT => 'onProductWritten',
        ];
    }

    public function onProductWritten(EntityWrittenEvent $event): void
    {
        foreach ($event->getWriteResults() as $result) {
            $primaryKey = $result->getPrimaryKey();
            $productId = \is_array($primaryKey) ? ($primaryKey['id'] ?? '') : (string) $primaryKey;

            if ($productId === '') {
                continue;
            }

            // Invalidate any cached pricing rules for this product
            $this->cache->delete(sprintf('b2b_pricing_%s', $productId));
        }
    }
}
