<?php declare(strict_types=1);

namespace B2BSuite\Migration;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Migration\MigrationStep;

final class Migration1700000006CreateErpSyncLogTable extends MigrationStep
{
    public function getCreationTimestamp(): int
    {
        return 1700000006;
    }

    public function update(Connection $connection): void
    {
        $connection->executeStatement(<<<'SQL'
            CREATE TABLE IF NOT EXISTS `b2b_erp_sync_log` (
                `id`            BINARY(16)   NOT NULL,
                `entity_type`   VARCHAR(100) NOT NULL,
                `entity_id`     BINARY(16)   NOT NULL,
                `status`        ENUM('pending','success','failed') NOT NULL DEFAULT 'pending',
                `attempt_count` TINYINT UNSIGNED NOT NULL DEFAULT 0,
                `response_data` JSON         NULL,
                `error_message` TEXT         NULL,
                `synced_at`     DATETIME(3)  NULL,
                `created_at`    DATETIME(3)  NOT NULL,
                `updated_at`    DATETIME(3)  NULL,
                PRIMARY KEY (`id`),
                INDEX `idx_b2b_erp_sync_entity` (`entity_type`, `entity_id`),
                INDEX `idx_b2b_erp_sync_status` (`status`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        SQL);
    }

    public function updateDestructive(Connection $connection): void
    {
    }
}
