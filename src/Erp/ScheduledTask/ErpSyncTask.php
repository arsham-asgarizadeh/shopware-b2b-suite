<?php

declare(strict_types=1);

namespace B2BSuite\Erp\ScheduledTask;

use Shopware\Core\Framework\MessageQueue\ScheduledTask\ScheduledTask;

final class ErpSyncTask extends ScheduledTask
{
    public static function getTaskName(): string
    {
        return 'b2b_suite.erp_sync';
    }

    public static function getDefaultInterval(): int
    {
        return 900; // 15 minutes
    }
}
