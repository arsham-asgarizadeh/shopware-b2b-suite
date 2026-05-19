<?php

declare(strict_types=1);

namespace B2BSuite\Tests\Unit\Company;

use B2BSuite\Company\Exception\InsufficientPermissionsException;
use B2BSuite\Company\PermissionService;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\EntitySearchResult;

final class PermissionServiceTest extends TestCase
{
    private EntityRepository&MockObject $employeeRepository;
    private PermissionService $service;

    protected function setUp(): void
    {
        $this->employeeRepository = $this->createMock(EntityRepository::class);
        $this->service = new PermissionService($this->employeeRepository);
    }

    public function testHasPermissionReturnsFalseWhenNoEmployee(): void
    {
        $context = Context::createDefaultContext();

        $searchResult = $this->createMock(EntitySearchResult::class);
        $searchResult->method('getTotal')->willReturn(0);
        $searchResult->method('first')->willReturn(null);

        $this->employeeRepository
            ->method('search')
            ->willReturn($searchResult);

        $this->assertFalse($this->service->hasPermission('customer-id', 'b2b.quote.create', $context));
    }

    public function testAssertPermissionThrowsOnMissingPermission(): void
    {
        $context = Context::createDefaultContext();

        $searchResult = $this->createMock(EntitySearchResult::class);
        $searchResult->method('getTotal')->willReturn(0);
        $searchResult->method('first')->willReturn(null);

        $this->employeeRepository
            ->method('search')
            ->willReturn($searchResult);

        $this->expectException(InsufficientPermissionsException::class);

        $this->service->assertPermission('customer-id', 'b2b.quote.create', $context);
    }
}
