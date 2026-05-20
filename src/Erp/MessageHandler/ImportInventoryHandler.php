<?php

declare(strict_types=1);

namespace B2BSuite\Erp\MessageHandler;

use B2BSuite\Erp\InventoryImportService;
use B2BSuite\Erp\Message\ImportInventoryMessage;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class ImportInventoryHandler
{
    public function __construct(
        private readonly InventoryImportService $inventoryImportService,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function __invoke(ImportInventoryMessage $message): void
    {
        $this->logger->info('ERP inventory import started', [
            'since' => $message->since->format(\DateTimeInterface::ATOM),
            'fullSync' => $message->fullSync,
        ]);

        $start = microtime(true);

        try {
            $this->inventoryImportService->import($message->since, $message->fullSync);

            $this->logger->info('ERP inventory import completed', [
                'durationMs' => round((microtime(true) - $start) * 1000, 2),
            ]);
        } catch (\Throwable $e) {
            $this->logger->error('ERP inventory import failed', [
                'error' => $e->getMessage(),
                'exception' => $e,
            ]);

            throw $e;
        }
    }
}
