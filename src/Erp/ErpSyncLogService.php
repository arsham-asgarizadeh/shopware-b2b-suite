<?php

declare(strict_types=1);

namespace B2BSuite\Erp;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Uuid\Uuid;

class ErpSyncLogService
{
    public function __construct(
        private readonly Connection $connection,
    ) {
    }

    public function createPending(string $entityType, string $entityId): string
    {
        $logId = Uuid::randomHex();
        $now = (new \DateTimeImmutable())->format('Y-m-d H:i:s.v');

        $this->connection->insert('b2b_erp_sync_log', [
            'id' => Uuid::fromHexToBytes($logId),
            'entity_type' => $entityType,
            'entity_id' => Uuid::fromHexToBytes($entityId),
            'status' => 'pending',
            'attempt_count' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return $logId;
    }

    /**
     * @param array<string, mixed>|null $responseData
     */
    public function markSuccess(string $logId, ?array $responseData = null): void
    {
        $now = (new \DateTimeImmutable())->format('Y-m-d H:i:s.v');

        $this->connection->update('b2b_erp_sync_log', [
            'status' => 'success',
            'synced_at' => $now,
            'updated_at' => $now,
            'response_data' => $responseData !== null ? json_encode($responseData, \JSON_THROW_ON_ERROR) : null,
        ], [
            'id' => Uuid::fromHexToBytes($logId),
        ]);
    }

    public function markFailed(string $logId, string $errorMessage): void
    {
        $this->connection->update('b2b_erp_sync_log', [
            'status' => 'failed',
            'error_message' => $errorMessage,
            'updated_at' => (new \DateTimeImmutable())->format('Y-m-d H:i:s.v'),
        ], [
            'id' => Uuid::fromHexToBytes($logId),
        ]);
    }

    public function incrementAttempt(string $logId): void
    {
        $this->connection->executeStatement(
            'UPDATE b2b_erp_sync_log SET attempt_count = attempt_count + 1, updated_at = NOW(3) WHERE id = :id',
            ['id' => Uuid::fromHexToBytes($logId)],
        );
    }

    public function hasSuccessfulEntry(string $entityType, string $entityId): bool
    {
        $count = $this->connection->fetchOne(
            'SELECT COUNT(*) FROM b2b_erp_sync_log WHERE entity_type = :type AND entity_id = :id AND status = :status',
            [
                'type' => $entityType,
                'id' => Uuid::fromHexToBytes($entityId),
                'status' => 'success',
            ],
        );

        return (int) $count > 0;
    }

    public function findActiveEntry(string $entityType, string $entityId): ?ErpSyncLogEntry
    {
        $row = $this->connection->fetchAssociative(
            'SELECT * FROM b2b_erp_sync_log
             WHERE entity_type = :type AND entity_id = :id AND status IN (:pending, :failed)
             ORDER BY created_at DESC
             LIMIT 1',
            [
                'type' => $entityType,
                'id' => Uuid::fromHexToBytes($entityId),
                'pending' => 'pending',
                'failed' => 'failed',
            ],
        );

        if ($row === false) {
            return null;
        }

        return new ErpSyncLogEntry(
            id: Uuid::fromBytesToHex((string) $row['id']),
            entityType: (string) $row['entity_type'],
            entityId: Uuid::fromBytesToHex((string) $row['entity_id']),
            status: (string) $row['status'],
            attemptCount: (int) $row['attempt_count'],
            errorMessage: isset($row['error_message']) ? (string) $row['error_message'] : null,
            syncedAt: isset($row['synced_at'])
                ? new \DateTimeImmutable((string) $row['synced_at'])
                : null,
            createdAt: new \DateTimeImmutable((string) $row['created_at']),
        );
    }
}
