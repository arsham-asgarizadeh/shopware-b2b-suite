<?php declare(strict_types=1);

namespace B2BSuite\Migration;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Migration\MigrationStep;

final class Migration1700000005CreateQuoteTable extends MigrationStep
{
    public function getCreationTimestamp(): int
    {
        return 1700000005;
    }

    public function update(Connection $connection): void
    {
        $connection->executeStatement(<<<'SQL'
            CREATE TABLE IF NOT EXISTS `b2b_quote` (
                `id`           BINARY(16)    NOT NULL,
                `company_id`   BINARY(16)    NOT NULL,
                `customer_id`  BINARY(16)    NOT NULL,
                `order_id`     BINARY(16)    NULL,
                `status`       ENUM('draft','submitted','approved','rejected','converted') NOT NULL DEFAULT 'draft',
                `total_amount` DECIMAL(19,4) NOT NULL DEFAULT 0,
                `currency_id`  BINARY(16)    NOT NULL,
                `comment`      TEXT          NULL,
                `valid_until`  DATETIME(3)   NULL,
                `created_at`   DATETIME(3)   NOT NULL,
                `updated_at`   DATETIME(3)   NULL,
                PRIMARY KEY (`id`),
                INDEX `idx_b2b_quote_company`  (`company_id`),
                INDEX `idx_b2b_quote_customer` (`customer_id`),
                INDEX `idx_b2b_quote_status`   (`status`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        SQL);

        $connection->executeStatement(<<<'SQL'
            CREATE TABLE IF NOT EXISTS `b2b_quote_item` (
                `id`          BINARY(16)    NOT NULL,
                `quote_id`    BINARY(16)    NOT NULL,
                `product_id`  BINARY(16)    NOT NULL,
                `quantity`    INT UNSIGNED  NOT NULL,
                `unit_price`  DECIMAL(19,4) NOT NULL,
                `total_price` DECIMAL(19,4) NOT NULL,
                `created_at`  DATETIME(3)   NOT NULL,
                `updated_at`  DATETIME(3)   NULL,
                PRIMARY KEY (`id`),
                INDEX `idx_b2b_quote_item_quote`   (`quote_id`),
                INDEX `idx_b2b_quote_item_product` (`product_id`),
                CONSTRAINT `fk_b2b_quote_item_quote`
                    FOREIGN KEY (`quote_id`) REFERENCES `b2b_quote` (`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        SQL);
    }

    public function updateDestructive(Connection $connection): void
    {
    }
}
