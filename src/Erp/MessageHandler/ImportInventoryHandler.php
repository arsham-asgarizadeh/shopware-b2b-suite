<?php

declare(strict_types=1);

namespace B2BSuite\Erp\MessageHandler;

use B2BSuite\Erp\InventoryImportService;
use B2BSuite\Erp\Message\ImportInventoryMessage;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class ImportInventoryHandler
{
    public function __construct(
        private readonly InventoryImportService $inventoryImportService,
    ) {
    }

    public function __invoke(ImportInventoryMessage $message): void
    {
        $this->inventoryImportService->import($message->since, $message->fullSync);
    }
}
