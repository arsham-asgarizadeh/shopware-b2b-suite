<?php

declare(strict_types=1);

namespace B2BSuite\Erp\MessageHandler;

use B2BSuite\Erp\ErpSyncLogService;
use B2BSuite\Erp\ErpSyncService;
use B2BSuite\Erp\Message\SyncOrderToErpMessage;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class SyncOrderToErpHandler
{
    public function __construct(
        private readonly ErpSyncService $erpSyncService,
        private readonly ErpSyncLogService $erpSyncLogService,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function __invoke(SyncOrderToErpMessage $message): void
    {
        if ($this->erpSyncLogService->hasSuccessfulEntry('order', $message->orderId)) {
            $this->logger->info('ERP order sync skipped — already succeeded', [
                'orderId' => $message->orderId,
            ]);

            return;
        }

        $entry = $this->erpSyncLogService->findActiveEntry('order', $message->orderId);

        if ($entry !== null) {
            $logId = $entry->id;
            $this->erpSyncLogService->incrementAttempt($logId);
        } else {
            $logId = $this->erpSyncLogService->createPending('order', $message->orderId);
        }

        $this->logger->info('ERP order sync started', [
            'orderId' => $message->orderId,
            'logId' => $logId,
        ]);

        $start = microtime(true);

        try {
            $this->erpSyncService->syncOrder($message->orderId, $message->companyId);

            $this->erpSyncLogService->markSuccess($logId);

            $this->logger->info('ERP order sync succeeded', [
                'orderId' => $message->orderId,
                'durationMs' => round((microtime(true) - $start) * 1000, 2),
            ]);
        } catch (\Throwable $e) {
            $this->erpSyncLogService->markFailed($logId, $e->getMessage());

            $this->logger->error('ERP order sync failed', [
                'orderId' => $message->orderId,
                'error' => $e->getMessage(),
                'exception' => $e,
            ]);

            throw $e;
        }
    }
}
