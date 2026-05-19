<?php

declare(strict_types=1);

namespace B2BSuite\Tests\Unit\Erp;

use B2BSuite\Erp\ErpSyncService;
use B2BSuite\Erp\Message\SyncOrderToErpMessage;
use B2BSuite\Erp\MessageHandler\SyncOrderToErpHandler;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class SyncOrderToErpHandlerTest extends TestCase
{
    private ErpSyncService&MockObject $erpSyncService;
    private SyncOrderToErpHandler $handler;

    protected function setUp(): void
    {
        $this->erpSyncService = $this->createMock(ErpSyncService::class);
        $this->handler = new SyncOrderToErpHandler($this->erpSyncService);
    }

    public function testHandlerCallsSyncServiceWithCorrectArguments(): void
    {
        $orderId = 'order00000000000000000000000001';
        $companyId = 'company0000000000000000000000001';

        $this->erpSyncService
            ->expects($this->once())
            ->method('syncOrder')
            ->with($orderId, $companyId);

        ($this->handler)(new SyncOrderToErpMessage($orderId, $companyId));
    }
}
