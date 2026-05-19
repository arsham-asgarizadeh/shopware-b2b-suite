<?php

declare(strict_types=1);

namespace B2BSuite\Company\Aggregate\Employee;

use Shopware\Core\Framework\DataAbstractionLayer\EntityCollection;

/**
 * @extends EntityCollection<EmployeeEntity>
 */
class EmployeeCollection extends EntityCollection
{
    protected function getExpectedClass(): string
    {
        return EmployeeEntity::class;
    }

    /**
     * @return list<string>
     */
    public function getCustomerIds(): array
    {
        return $this->map(fn (EmployeeEntity $e) => $e->getCustomerId());
    }
}
