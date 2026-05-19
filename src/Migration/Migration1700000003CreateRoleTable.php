<?php declare(strict_types=1);

namespace B2BSuite\Migration;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Migration\MigrationStep;

final class Migration1700000003CreateRoleTable extends MigrationStep
{
    public function getCreationTimestamp(): int
    {
        return 1700000003;
    }

    public function update(Connection $connection): void
    {
        $connection->executeStatement(<<<'SQL'
            CREATE TABLE IF NOT EXISTS `b2b_role` (
                `id`          BINARY(16)   NOT NULL,
                `company_id`  BINARY(16)   NOT NULL,
                `name`        VARCHAR(255) NOT NULL,
                `permissions` JSON         NOT NULL,
                `created_at`  DATETIME(3)  NOT NULL,
                `updated_at`  DATETIME(3)  NULL,
                PRIMARY KEY (`id`),
                INDEX `idx_b2b_role_company` (`company_id`),
                CONSTRAINT `fk_b2b_role_company`
                    FOREIGN KEY (`company_id`) REFERENCES `b2b_company` (`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        SQL);
    }

    public function updateDestructive(Connection $connection): void
    {
    }
}
