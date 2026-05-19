<?php

declare(strict_types=1);

namespace B2BSuite\Erp\ScheduledTask;

use Shopware\Core\Framework\MessageQueue\ScheduledTask\ScheduledTask;

final class InventoryUpdateTask extends ScheduledTask
{
    public static function getTaskName(): string
    {
        return 'b2b_suite.inventory_update';
    }

    public static function getDefaultInterval(): int
    {
        return 3600; // 1 hour
    }
}
