<?php

declare(strict_types=1);

namespace B2BSuite\Erp\ScheduledTask;

use B2BSuite\Erp\Message\SyncOrderToErpMessage;
use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\MessageQueue\ScheduledTask\ScheduledTaskHandler;
use Shopware\Core\Framework\Uuid\Uuid;
use Symfony\Component\Messenger\MessageBusInterface;

final class RetryFailedJobsTaskHandler extends ScheduledTaskHandler
{
    private const MAX_ATTEMPTS = 3;

    public function __construct(
        EntityRepository $scheduledTaskRepository,
        private readonly Connection $connection,
        private readonly MessageBusInterface $messageBus,
    ) {
        parent::__construct($scheduledTaskRepository);
    }

    public static function getHandledMessages(): iterable
    {
        return [RetryFailedJobsTask::class];
    }

    public function run(): void
    {
        $rows = $this->connection->fetchAllAssociative(
            'SELECT `id`, `entity_id`, `attempt_count`
             FROM `b2b_erp_sync_log`
             WHERE `status` = :status AND `attempt_count` < :maxAttempts
             AND `entity_type` = :entityType
             ORDER BY `created_at` ASC
             LIMIT 50',
            [
                'status' => 'failed',
                'maxAttempts' => self::MAX_ATTEMPTS,
                'entityType' => 'order',
            ],
        );

        foreach ($rows as $row) {
            $orderId = Uuid::fromBytesToHex($row['entity_id']);

            $this->messageBus->dispatch(
                new SyncOrderToErpMessage($orderId, '', (int) $row['attempt_count'] + 1)
            );
        }
    }
}
