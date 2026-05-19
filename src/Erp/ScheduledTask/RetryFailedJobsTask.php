<?php

declare(strict_types=1);

namespace B2BSuite\Erp\ScheduledTask;

use Shopware\Core\Framework\MessageQueue\ScheduledTask\ScheduledTask;

final class RetryFailedJobsTask extends ScheduledTask
{
    public static function getTaskName(): string
    {
        return 'b2b_suite.retry_failed_jobs';
    }

    public static function getDefaultInterval(): int
    {
        return 300; // 5 minutes
    }
}
