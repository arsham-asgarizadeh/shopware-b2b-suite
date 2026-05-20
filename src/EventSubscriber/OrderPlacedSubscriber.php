<?php

declare(strict_types=1);

namespace B2BSuite\EventSubscriber;

use B2BSuite\Company\CompanyRepository;
use B2BSuite\Erp\Message\SyncOrderToErpMessage;
use Psr\Log\LoggerInterface;
use Shopware\Core\Checkout\Order\OrderEvents;
use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Event\EntityWrittenEvent;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Messenger\MessageBusInterface;

final class OrderPlacedSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly MessageBusInterface $messageBus,
        private readonly CompanyRepository $companyRepository,
        private readonly EntityRepository $orderRepository,
        private readonly LoggerInterface $logger,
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
            if (!$result->getChangeSet()?->hasChanged('order_date') && $result->getExistence()?->exists()) {
                continue;
            }

            $primaryKey = $result->getPrimaryKey();
            $orderId = \is_array($primaryKey) ? ($primaryKey['id'] ?? '') : (string) $primaryKey;

            if ($orderId === '') {
                continue;
            }

            $companyId = $this->resolveCompanyId($orderId, $event->getContext());

            $this->messageBus->dispatch(new SyncOrderToErpMessage($orderId, $companyId));
        }
    }

    private function resolveCompanyId(string $orderId, Context $context): string
    {
        $criteria = new Criteria([$orderId]);
        $criteria->addAssociation('orderCustomer');

        /** @var \Shopware\Core\Checkout\Order\OrderEntity|null $order */
        $order = $this->orderRepository->search($criteria, $context)->first();

        $customerId = $order?->getOrderCustomer()?->getCustomerId();

        if ($customerId === null || $customerId === '') {
            $this->logger->warning('ERP sync: could not resolve customerId from order', [
                'orderId' => $orderId,
            ]);

            return '';
        }

        $company = $this->companyRepository->findByCustomerId($customerId, $context);

        if ($company === null) {
            $this->logger->warning('ERP sync: no company found for customer', [
                'orderId' => $orderId,
                'customerId' => $customerId,
            ]);

            return '';
        }

        return $company->getId();
    }
}
