<?php

declare(strict_types=1);

namespace B2BSuite\Company;

use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;

class CompanyRepository
{
    public function __construct(
        private readonly EntityRepository $repository,
    ) {
    }

    public function findById(string $id, Context $context): ?CompanyEntity
    {
        $criteria = new Criteria([$id]);
        $criteria->addAssociation('employees');
        $criteria->addAssociation('employees.role');

        $result = $this->repository->search($criteria, $context)->getEntities();

        /** @var CompanyCollection $result */
        return $result->get($id);
    }

    public function findByCustomerId(string $customerId, Context $context): ?CompanyEntity
    {
        $criteria = new Criteria();
        $criteria->addFilter(new EqualsFilter('customerId', $customerId));
        $criteria->addAssociation('employees');

        /** @var CompanyCollection $result */
        $result = $this->repository->search($criteria, $context)->getEntities();

        return $result->first();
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

    public function delete(string $id, Context $context): void
    {
        $this->repository->delete([['id' => $id]], $context);
    }
}
