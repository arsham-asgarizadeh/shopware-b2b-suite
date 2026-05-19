<?php

declare(strict_types=1);

namespace B2BSuite\Erp\ScheduledTask;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\MessageQueue\ScheduledTask\ScheduledTaskHandler;

final class CleanupTaskHandler extends ScheduledTaskHandler
{
    public function __construct(
        EntityRepository $scheduledTaskRepository,
        private readonly Connection $connection,
    ) {
        parent::__construct($scheduledTaskRepository);
    }

    public static function getHandledMessages(): iterable
    {
        return [CleanupTask::class];
    }

    public function run(): void
    {
        $cutoff = (new \DateTimeImmutable('-90 days'))->format('Y-m-d H:i:s');

        $this->connection->executeStatement(
            'DELETE FROM `b2b_erp_sync_log` WHERE `created_at` < :cutoff AND `status` = :status',
            ['cutoff' => $cutoff, 'status' => 'success'],
        );
    }
}
