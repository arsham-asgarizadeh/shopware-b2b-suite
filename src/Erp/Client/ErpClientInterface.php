<?php

declare(strict_types=1);

namespace B2BSuite\Erp\Client;

use B2BSuite\Erp\Exception\ErpConnectionException;

interface ErpClientInterface
{
    /**
     * Export an order payload to the ERP system.
     *
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     * @throws ErpConnectionException
     */
    public function exportOrder(string $orderId, array $payload): array;

    /**
     * Fetch inventory updates from the ERP since a given timestamp.
     *
     * @return list<array<string, mixed>>
     * @throws ErpConnectionException
     */
    public function fetchInventoryUpdates(\DateTimeImmutable $since): array;

    public function isHealthy(): bool;
}
