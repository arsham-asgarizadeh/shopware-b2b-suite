<?php

declare(strict_types=1);

namespace B2BSuite\Tests\Unit\Erp;

use B2BSuite\Erp\InventoryImportService;
use B2BSuite\Erp\Message\ImportInventoryMessage;
use B2BSuite\Erp\MessageHandler\ImportInventoryHandler;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

final class ImportInventoryHandlerTest extends TestCase
{
    private InventoryImportService&MockObject $importService;
    private ImportInventoryHandler $handler;

    protected function setUp(): void
    {
        $this->importService = $this->createMock(InventoryImportService::class);
        $this->handler = new ImportInventoryHandler($this->importService, new NullLogger());
    }

    public function testHandlerCallsImportServiceWithCorrectArguments(): void
    {
        $since = new \DateTimeImmutable('-1 hour');
        $message = new ImportInventoryMessage($since, fullSync: true);

        $this->importService
            ->expects($this->once())
            ->method('import')
            ->with($since, true);

        ($this->handler)($message);
    }
}
