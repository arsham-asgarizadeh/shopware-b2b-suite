<?php

declare(strict_types=1);

namespace B2BSuite\Tests\Unit\Erp;

use B2BSuite\Erp\ErpSyncLogEntry;
use B2BSuite\Erp\ErpSyncLogService;
use B2BSuite\Erp\ErpSyncService;
use B2BSuite\Erp\Exception\ErpSyncException;
use B2BSuite\Erp\Message\SyncOrderToErpMessage;
use B2BSuite\Erp\MessageHandler\SyncOrderToErpHandler;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

final class SyncOrderToErpHandlerTest extends TestCase
{
    private ErpSyncService&MockObject $erpSyncService;
    private ErpSyncLogService&MockObject $erpSyncLogService;
    private SyncOrderToErpHandler $handler;

    protected function setUp(): void
    {
        $this->erpSyncService = $this->createMock(ErpSyncService::class);
        $this->erpSyncLogService = $this->createMock(ErpSyncLogService::class);
        $this->handler = new SyncOrderToErpHandler(
            $this->erpSyncService,
            $this->erpSyncLogService,
            new NullLogger(),
        );
    }

    public function testSkipsWhenAlreadySynced(): void
    {
        $this->erpSyncLogService
            ->method('hasSuccessfulEntry')
            ->willReturn(true);

        $this->erpSyncService
            ->expects($this->never())
            ->method('syncOrder');

        ($this->handler)(new SyncOrderToErpMessage('order00000000000000000000000001', ''));
    }

    public function testHandlerSyncsAndLogsSuccessForNewOrder(): void
    {
        $orderId = 'order00000000000000000000000001';
        $companyId = 'company000000000000000000000001';
        $logId = 'logid00000000000000000000000001';

        $this->erpSyncLogService->method('hasSuccessfulEntry')->willReturn(false);
        $this->erpSyncLogService->method('findActiveEntry')->willReturn(null);
        $this->erpSyncLogService->method('createPending')->willReturn($logId);

        $this->erpSyncService
            ->expects($this->once())
            ->method('syncOrder')
            ->with($orderId, $companyId);

        $this->erpSyncLogService
            ->expects($this->once())
            ->method('markSuccess')
            ->with($logId);

        ($this->handler)(new SyncOrderToErpMessage($orderId, $companyId));
    }

    public function testHandlerLogsAndRethrowsOnSyncFailure(): void
    {
        $logId = 'logid00000000000000000000000001';

        $this->erpSyncLogService->method('hasSuccessfulEntry')->willReturn(false);
        $this->erpSyncLogService->method('findActiveEntry')->willReturn(null);
        $this->erpSyncLogService->method('createPending')->willReturn($logId);

        $exception = new ErpSyncException('ERP timeout');

        $this->erpSyncService
            ->method('syncOrder')
            ->willThrowException($exception);

        $this->erpSyncLogService
            ->expects($this->once())
            ->method('markFailed')
            ->with($logId, 'ERP timeout');

        $this->expectException(ErpSyncException::class);

        ($this->handler)(new SyncOrderToErpMessage('order00000000000000000000000001', ''));
    }

    public function testHandlerIncrementsAttemptForExistingActiveEntry(): void
    {
        $orderId = 'order00000000000000000000000001';
        $logId = 'logid00000000000000000000000001';

        $existingEntry = new ErpSyncLogEntry(
            id: $logId,
            entityType: 'order',
            entityId: $orderId,
            status: 'failed',
            attemptCount: 1,
            errorMessage: 'previous error',
            syncedAt: null,
            createdAt: new \DateTimeImmutable(),
        );

        $this->erpSyncLogService->method('hasSuccessfulEntry')->willReturn(false);
        $this->erpSyncLogService->method('findActiveEntry')->willReturn($existingEntry);

        $this->erpSyncLogService
            ->expects($this->once())
            ->method('incrementAttempt')
            ->with($logId);

        $this->erpSyncLogService
            ->expects($this->never())
            ->method('createPending');

        $this->erpSyncLogService->method('markSuccess');

        ($this->handler)(new SyncOrderToErpMessage($orderId, ''));
    }
}
