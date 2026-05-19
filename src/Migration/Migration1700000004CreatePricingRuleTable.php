<?php declare(strict_types=1);

namespace B2BSuite\Migration;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Migration\MigrationStep;

final class Migration1700000004CreatePricingRuleTable extends MigrationStep
{
    public function getCreationTimestamp(): int
    {
        return 1700000004;
    }

    public function update(Connection $connection): void
    {
        $connection->executeStatement(<<<'SQL'
            CREATE TABLE IF NOT EXISTS `b2b_pricing_rule` (
                `id`                BINARY(16)     NOT NULL,
                `company_id`        BINARY(16)     NULL,
                `customer_group_id` BINARY(16)     NULL,
                `product_id`        BINARY(16)     NULL,
                `rule_type`         ENUM('fixed','percentage','quantity') NOT NULL,
                `value`             DECIMAL(19,4)  NOT NULL,
                `min_quantity`      INT UNSIGNED   NULL,
                `max_quantity`      INT UNSIGNED   NULL,
                `valid_from`        DATETIME(3)    NULL,
                `valid_to`          DATETIME(3)    NULL,
                `priority`          INT            NOT NULL DEFAULT 100,
                `created_at`        DATETIME(3)    NOT NULL,
                `updated_at`        DATETIME(3)    NULL,
                PRIMARY KEY (`id`),
                INDEX `idx_b2b_pricing_company` (`company_id`),
                INDEX `idx_b2b_pricing_product` (`product_id`),
                INDEX `idx_b2b_pricing_priority` (`priority`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        SQL);
    }

    public function updateDestructive(Connection $connection): void
    {
    }
}
