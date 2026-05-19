<?php

declare(strict_types=1);

namespace B2BSuite\Company;

use B2BSuite\Company\Event\CompanyCreatedEvent;
use B2BSuite\Company\Event\CompanyStatusChangedEvent;
use B2BSuite\Company\Exception\CompanyNotFoundException;
use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\Uuid\Uuid;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

final class CompanyService
{
    public function __construct(
        private readonly CompanyRepository $companyRepository,
        private readonly EventDispatcherInterface $eventDispatcher,
    ) {
    }

    public function createCompany(
        string $name,
        ?string $registrationNumber,
        ?string $vatId,
        ?string $customerId,
        Context $context,
    ): string {
        $id = Uuid::randomHex();

        $this->companyRepository->create([
            'id' => $id,
            'name' => $name,
            'registrationNumber' => $registrationNumber,
            'vatId' => $vatId,
            'customerId' => $customerId,
            'status' => 'active',
        ], $context);

        $this->eventDispatcher->dispatch(new CompanyCreatedEvent($id, $context));

        return $id;
    }

    public function getCompany(string $id, Context $context): CompanyEntity
    {
        $company = $this->companyRepository->findById($id, $context);

        if ($company === null) {
            throw new CompanyNotFoundException($id);
        }

        return $company;
    }

    public function deactivateCompany(string $id, Context $context): void
    {
        $company = $this->getCompany($id, $context);
        $previousStatus = $company->getStatus();

        $this->companyRepository->update($id, ['status' => 'inactive'], $context);

        $this->eventDispatcher->dispatch(
            new CompanyStatusChangedEvent($id, $previousStatus, 'inactive', $context)
        );
    }

    public function activateCompany(string $id, Context $context): void
    {
        $company = $this->getCompany($id, $context);
        $previousStatus = $company->getStatus();

        $this->companyRepository->update($id, ['status' => 'active'], $context);

        $this->eventDispatcher->dispatch(
            new CompanyStatusChangedEvent($id, $previousStatus, 'active', $context)
        );
    }
}
