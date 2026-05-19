<?php

declare(strict_types=1);

namespace B2BSuite\Erp;

use B2BSuite\Erp\Client\ErpClientInterface;
use Shopware\Core\Content\Product\ProductEntity;
use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;

class InventoryImportService
{
    public function __construct(
        private readonly ErpClientInterface $erpClient,
        private readonly EntityRepository $productRepository,
    ) {
    }

    public function import(\DateTimeImmutable $since, bool $fullSync = false): void
    {
        $context = Context::createDefaultContext();
        $updates = $this->erpClient->fetchInventoryUpdates($since);

        foreach ($updates as $update) {
            $productNumber = (string) ($update['productNumber'] ?? '');
            $stock = (int) ($update['stock'] ?? 0);

            if ($productNumber === '') {
                continue;
            }

            $this->updateProductStock($productNumber, $stock, $context);
        }
    }

    private function updateProductStock(string $productNumber, int $stock, Context $context): void
    {
        $criteria = new Criteria();
        $criteria->addFilter(new EqualsFilter('productNumber', $productNumber));
        $criteria->setLimit(1);

        /** @var ProductEntity|null $product */
        $product = $this->productRepository->search($criteria, $context)->first();

        if ($product === null) {
            return;
        }

        $this->productRepository->update([
            ['id' => $product->getId(), 'stock' => $stock],
        ], $context);
    }
}
