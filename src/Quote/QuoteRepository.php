<?php

declare(strict_types=1);

namespace B2BSuite\Quote;

use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;

class QuoteRepository
{
    public function __construct(
        private readonly EntityRepository $repository,
        private readonly EntityRepository $quoteItemRepository,
    ) {
    }

    public function findById(string $id, Context $context): ?QuoteEntity
    {
        $criteria = new Criteria([$id]);
        $criteria->addAssociation('items');

        /** @var QuoteCollection $result */
        $result = $this->repository->search($criteria, $context)->getEntities();

        return $result->get($id);
    }

    public function findByCompanyId(string $companyId, Context $context): QuoteCollection
    {
        $criteria = new Criteria();
        $criteria->addFilter(new EqualsFilter('companyId', $companyId));
        $criteria->addAssociation('items');

        /** @var QuoteCollection $result */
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

    /**
     * @param array<string, mixed> $data
     */
    public function update(string $id, array $data, Context $context): void
    {
        $this->repository->update([array_merge(['id' => $id], $data)], $context);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function createItem(array $data, Context $context): void
    {
        $this->quoteItemRepository->create([$data], $context);
    }
}
