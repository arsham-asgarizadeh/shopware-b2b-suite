<?php

declare(strict_types=1);

namespace B2BSuite\Pricing;

use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\OrFilter;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\RangeFilter;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Sorting\FieldSorting;

class PricingRuleRepository
{
    public function __construct(
        private readonly EntityRepository $repository,
    ) {
    }

    public function findBestRuleForProduct(
        string $productId,
        string $companyId,
        int $quantity,
        Context $context,
    ): ?PricingRuleEntity {
        $now = (new \DateTimeImmutable())->format(\DateTimeInterface::ATOM);

        $criteria = new Criteria();
        $criteria->addFilter(new EqualsFilter('productId', $productId));
        $criteria->addFilter(new EqualsFilter('companyId', $companyId));

        // Only return rules valid today (NULL = no restriction)
        $criteria->addFilter(new OrFilter([
            new EqualsFilter('validFrom', null),
            new RangeFilter('validFrom', [RangeFilter::LTE => $now]),
        ]));
        $criteria->addFilter(new OrFilter([
            new EqualsFilter('validTo', null),
            new RangeFilter('validTo', [RangeFilter::GTE => $now]),
        ]));

        // Only return rules matching the requested quantity (NULL = no restriction)
        $criteria->addFilter(new OrFilter([
            new EqualsFilter('minQuantity', null),
            new RangeFilter('minQuantity', [RangeFilter::LTE => $quantity]),
        ]));
        $criteria->addFilter(new OrFilter([
            new EqualsFilter('maxQuantity', null),
            new RangeFilter('maxQuantity', [RangeFilter::GTE => $quantity]),
        ]));

        $criteria->addSorting(new FieldSorting('priority', FieldSorting::ASCENDING));
        $criteria->setLimit(1);

        /** @var PricingRuleCollection $result */
        $result = $this->repository->search($criteria, $context)->getEntities();

        return $result->first();
    }

    /**
     * @return PricingRuleCollection
     */
    public function findByCompanyId(string $companyId, Context $context): PricingRuleCollection
    {
        $criteria = new Criteria();
        $criteria->addFilter(new EqualsFilter('companyId', $companyId));
        $criteria->addSorting(new FieldSorting('priority', FieldSorting::ASCENDING));

        /** @var PricingRuleCollection $result */
        $result = $this->repository->search($criteria, $context)->getEntities();

        return $result;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data, Context $context): void
    {
        $this->repository->create([$data], $context);
    }

    public function delete(string $id, Context $context): void
    {
        $this->repository->delete([['id' => $id]], $context);
    }
}
