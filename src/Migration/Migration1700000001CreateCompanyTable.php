<?php declare(strict_types=1);

namespace B2BSuite\Migration;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Migration\MigrationStep;

final class Migration1700000001CreateCompanyTable extends MigrationStep
{
    public function getCreationTimestamp(): int
    {
        return 1700000001;
    }

    public function update(Connection $connection): void
    {
        $connection->executeStatement(<<<'SQL'
            CREATE TABLE IF NOT EXISTS `b2b_company` (
                `id`                    BINARY(16)      NOT NULL,
                `name`                  VARCHAR(255)    NOT NULL,
                `registration_number`   VARCHAR(100)    NULL,
                `vat_id`               VARCHAR(50)     NULL,
                `status`               ENUM('active','inactive','pending') NOT NULL DEFAULT 'active',
                `credit_limit`         DECIMAL(19,4)   NULL,
                `currency_id`          BINARY(16)      NULL,
                `customer_id`          BINARY(16)      NULL,
                `created_at`           DATETIME(3)     NOT NULL,
                `updated_at`           DATETIME(3)     NULL,
                PRIMARY KEY (`id`),
                INDEX `idx_b2b_company_customer` (`customer_id`),
                INDEX `idx_b2b_company_status`   (`status`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        SQL);
    }

    public function updateDestructive(Connection $connection): void
    {
    }
}
