<?php

declare(strict_types=1);

namespace B2BSuite\Company\Aggregate\Employee;

use B2BSuite\Company\Aggregate\Role\RoleEntity;
use B2BSuite\Company\CompanyEntity;
use Shopware\Core\Framework\DataAbstractionLayer\Entity;
use Shopware\Core\Framework\DataAbstractionLayer\EntityIdTrait;

class EmployeeEntity extends Entity
{
    use EntityIdTrait;

    protected string $companyId;

    protected string $customerId;

    protected ?string $roleId = null;

    protected bool $isAdmin = false;

    protected ?CompanyEntity $company = null;

    protected ?RoleEntity $role = null;

    public function getCompanyId(): string
    {
        return $this->companyId;
    }

    public function setCompanyId(string $companyId): void
    {
        $this->companyId = $companyId;
    }

    public function getCustomerId(): string
    {
        return $this->customerId;
    }

    public function setCustomerId(string $customerId): void
    {
        $this->customerId = $customerId;
    }

    public function getRoleId(): ?string
    {
        return $this->roleId;
    }

    public function setRoleId(?string $roleId): void
    {
        $this->roleId = $roleId;
    }

    public function isAdmin(): bool
    {
        return $this->isAdmin;
    }

    public function setIsAdmin(bool $isAdmin): void
    {
        $this->isAdmin = $isAdmin;
    }

    public function getCompany(): ?CompanyEntity
    {
        return $this->company;
    }

    public function setCompany(?CompanyEntity $company): void
    {
        $this->company = $company;
    }

    public function getRole(): ?RoleEntity
    {
        return $this->role;
    }

    public function setRole(?RoleEntity $role): void
    {
        $this->role = $role;
    }
}
