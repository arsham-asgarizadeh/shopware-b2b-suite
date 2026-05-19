<?php

declare(strict_types=1);

namespace B2BSuite\Erp;

use Shopware\Core\Checkout\Order\OrderEntity;
use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;

final class OrderExportService
{
    public function __construct(
        private readonly EntityRepository $orderRepository,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function buildPayload(string $orderId): array
    {
        $context = Context::createDefaultContext();

        $criteria = new Criteria([$orderId]);
        $criteria->addAssociation('lineItems');
        $criteria->addAssociation('lineItems.product');
        $criteria->addAssociation('addresses');
        $criteria->addAssociation('currency');

        $order = $this->orderRepository->search($criteria, $context)->first();

        if (!$order instanceof OrderEntity) {
            return [];
        }

        $lineItems = [];

        if ($order->getLineItems() !== null) {
            foreach ($order->getLineItems() as $lineItem) {
                $lineItems[] = [
                    'productId' => $lineItem->getProductId(),
                    'label' => $lineItem->getLabel(),
                    'quantity' => $lineItem->getQuantity(),
                    'unitPrice' => $lineItem->getUnitPrice(),
                    'totalPrice' => $lineItem->getTotalPrice(),
                ];
            }
        }

        return [
            'orderNumber' => $order->getOrderNumber(),
            'orderDate' => $order->getOrderDate()->format(\DateTimeInterface::ATOM),
            'currencyCode' => $order->getCurrency()?->getIsoCode(),
            'amountTotal' => $order->getAmountTotal(),
            'lineItems' => $lineItems,
        ];
    }
}
