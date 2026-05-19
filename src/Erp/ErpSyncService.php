<?php

declare(strict_types=1);

namespace B2BSuite\Erp;

use B2BSuite\Erp\Client\ErpClientInterface;
use B2BSuite\Erp\Exception\ErpSyncException;

class ErpSyncService
{
    public function __construct(
        private readonly ErpClientInterface $erpClient,
        private readonly OrderExportService $orderExportService,
    ) {
    }

    public function syncOrder(string $orderId, string $companyId): void
    {
        $payload = $this->orderExportService->buildPayload($orderId);

        try {
            $this->erpClient->exportOrder($orderId, $payload);
        } catch (\Throwable $e) {
            throw new ErpSyncException(
                sprintf('Failed to sync order "%s" to ERP: %s', $orderId, $e->getMessage()),
                0,
                $e,
            );
        }
    }

    public function isErpHealthy(): bool
    {
        return $this->erpClient->isHealthy();
    }
}
