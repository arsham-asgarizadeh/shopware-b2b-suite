<?php

declare(strict_types=1);

namespace B2BSuite\EventSubscriber;

use B2BSuite\Erp\Message\SyncOrderToErpMessage;
use Shopware\Core\Checkout\Order\OrderEvents;
use Shopware\Core\Framework\DataAbstractionLayer\Event\EntityWrittenEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Messenger\MessageBusInterface;

final class OrderPlacedSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly MessageBusInterface $messageBus,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            OrderEvents::ORDER_WRITTEN_EVENT => 'onOrderWritten',
        ];
    }

    public function onOrderWritten(EntityWrittenEvent $event): void
    {
        foreach ($event->getWriteResults() as $result) {
            // Only dispatch ERP sync for newly created orders, not updates
            if (!$result->getChangeSet()?->hasChanged('order_date') && $result->getExistence()?->exists()) {
                continue;
            }

            $primaryKey = $result->getPrimaryKey();
            $orderId = \is_array($primaryKey) ? ($primaryKey['id'] ?? '') : (string) $primaryKey;

            if ($orderId === '') {
                continue;
            }

            $this->messageBus->dispatch(new SyncOrderToErpMessage($orderId, ''));
        }
    }
}
