<?php

declare(strict_types=1);

namespace B2BSuite\Company;

use B2BSuite\Company\Exception\InsufficientPermissionsException;
use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;

final class PermissionService
{
    public function __construct(
        private readonly EntityRepository $employeeRepository,
    ) {
    }

    public function hasPermission(string $customerId, string $permission, Context $context): bool
    {
        $criteria = new Criteria();
        $criteria->addFilter(new EqualsFilter('customerId', $customerId));
        $criteria->addAssociation('role');
        $criteria->setLimit(1);

        $result = $this->employeeRepository->search($criteria, $context);

        if ($result->getTotal() === 0) {
            return false;
        }

        $employee = $result->first();

        if ($employee === null) {
            return false;
        }

        // Admin employees have all permissions
        if ($employee->get('isAdmin') === true) {
            return true;
        }

        $role = $employee->get('role');

        if ($role === null) {
            return false;
        }

        $permissions = $role->get('permissions') ?? [];

        return \in_array($permission, $permissions, true);
    }

    public function assertPermission(string $customerId, string $permission, Context $context): void
    {
        if (!$this->hasPermission($customerId, $permission, $context)) {
            throw new InsufficientPermissionsException($customerId, $permission);
        }
    }
}
