<?php

declare(strict_types=1);

namespace B2BSuite\Company;

use B2BSuite\Company\Aggregate\Employee\EmployeeCollection;
use Shopware\Core\Framework\DataAbstractionLayer\Entity;
use Shopware\Core\Framework\DataAbstractionLayer\EntityIdTrait;

class CompanyEntity extends Entity
{
    use EntityIdTrait;

    protected string $name;

    protected ?string $registrationNumber = null;

    protected ?string $vatId = null;

    protected string $status;

    protected ?float $creditLimit = null;

    protected ?string $currencyId = null;

    protected ?string $customerId = null;

    protected ?EmployeeCollection $employees = null;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getRegistrationNumber(): ?string
    {
        return $this->registrationNumber;
    }

    public function setRegistrationNumber(?string $registrationNumber): void
    {
        $this->registrationNumber = $registrationNumber;
    }

    public function getVatId(): ?string
    {
        return $this->vatId;
    }

    public function setVatId(?string $vatId): void
    {
        $this->vatId = $vatId;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getCreditLimit(): ?float
    {
        return $this->creditLimit;
    }

    public function setCreditLimit(?float $creditLimit): void
    {
        $this->creditLimit = $creditLimit;
    }

    public function getCurrencyId(): ?string
    {
        return $this->currencyId;
    }

    public function setCurrencyId(?string $currencyId): void
    {
        $this->currencyId = $currencyId;
    }

    public function getCustomerId(): ?string
    {
        return $this->customerId;
    }

    public function setCustomerId(?string $customerId): void
    {
        $this->customerId = $customerId;
    }

    public function getEmployees(): ?EmployeeCollection
    {
        return $this->employees;
    }

    public function setEmployees(?EmployeeCollection $employees): void
    {
        $this->employees = $employees;
    }
}
