<?php

declare(strict_types=1);

namespace B2BSuite\Erp\ScheduledTask;

use Shopware\Core\Framework\MessageQueue\ScheduledTask\ScheduledTask;

final class CleanupTask extends ScheduledTask
{
    public static function getTaskName(): string
    {
        return 'b2b_suite.cleanup';
    }

    public static function getDefaultInterval(): int
    {
        return 86400; // 24 hours
    }
}
