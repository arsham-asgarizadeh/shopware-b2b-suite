<?php

declare(strict_types=1);

namespace B2BSuite\Erp\MessageHandler;

use B2BSuite\Erp\ErpSyncService;
use B2BSuite\Erp\Message\SyncOrderToErpMessage;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class SyncOrderToErpHandler
{
    public function __construct(
        private readonly ErpSyncService $erpSyncService,
    ) {
    }

    public function __invoke(SyncOrderToErpMessage $message): void
    {
        $this->erpSyncService->syncOrder($message->orderId, $message->companyId);
    }
}
