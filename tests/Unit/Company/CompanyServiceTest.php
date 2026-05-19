<?php

declare(strict_types=1);

namespace B2BSuite\Tests\Unit\Company;

use B2BSuite\Company\CompanyEntity;
use B2BSuite\Company\CompanyRepository;
use B2BSuite\Company\CompanyService;
use B2BSuite\Company\Event\CompanyCreatedEvent;
use B2BSuite\Company\Exception\CompanyNotFoundException;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Shopware\Core\Framework\Context;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

final class CompanyServiceTest extends TestCase
{
    private CompanyRepository&MockObject $companyRepository;
    private EventDispatcherInterface&MockObject $eventDispatcher;
    private CompanyService $service;

    protected function setUp(): void
    {
        $this->companyRepository = $this->createMock(CompanyRepository::class);
        $this->eventDispatcher = $this->createMock(EventDispatcherInterface::class);
        $this->service = new CompanyService($this->companyRepository, $this->eventDispatcher);
    }

    public function testCreateCompanyCreatesRecordAndDispatchesEvent(): void
    {
        $context = Context::createDefaultContext();

        $this->companyRepository
            ->expects($this->once())
            ->method('create');

        $this->eventDispatcher
            ->expects($this->once())
            ->method('dispatch')
            ->with($this->isInstanceOf(CompanyCreatedEvent::class));

        $id = $this->service->createCompany('Acme Corp', 'REG-123', 'DE123456789', null, $context);

        $this->assertMatchesRegularExpression('/^[0-9a-f]{32}$/', $id);
    }

    public function testGetCompanyThrowsWhenNotFound(): void
    {
        $context = Context::createDefaultContext();

        $this->companyRepository
            ->method('findById')
            ->willReturn(null);

        $this->expectException(CompanyNotFoundException::class);

        $this->service->getCompany('nonexistentid00000000000000000000', $context);
    }

    public function testGetCompanyReturnsEntity(): void
    {
        $context = Context::createDefaultContext();
        $company = new CompanyEntity();

        $this->companyRepository
            ->method('findById')
            ->willReturn($company);

        $result = $this->service->getCompany('abc00000000000000000000000000000', $context);

        $this->assertSame($company, $result);
    }

    public function testDeactivateCompanyUpdatesStatus(): void
    {
        $context = Context::createDefaultContext();
        $company = new CompanyEntity();
        $company->setName('Test');
        $company->setStatus('active');

        $this->companyRepository
            ->method('findById')
            ->willReturn($company);

        $this->companyRepository
            ->expects($this->once())
            ->method('update')
            ->with($this->anything(), ['status' => 'inactive'], $context);

        $this->service->deactivateCompany('abc00000000000000000000000000000', $context);
    }
}
