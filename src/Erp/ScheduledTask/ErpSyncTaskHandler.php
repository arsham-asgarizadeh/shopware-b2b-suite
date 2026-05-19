<?php

declare(strict_types=1);

namespace B2BSuite\Erp\ScheduledTask;

use B2BSuite\Erp\Message\ImportInventoryMessage;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\MessageQueue\ScheduledTask\ScheduledTaskHandler;
use Symfony\Component\Messenger\MessageBusInterface;

final class ErpSyncTaskHandler extends ScheduledTaskHandler
{
    public function __construct(
        EntityRepository $scheduledTaskRepository,
        private readonly MessageBusInterface $messageBus,
    ) {
        parent::__construct($scheduledTaskRepository);
    }

    public static function getHandledMessages(): iterable
    {
        return [ErpSyncTask::class];
    }

    public function run(): void
    {
        $this->messageBus->dispatch(
            new ImportInventoryMessage(new \DateTimeImmutable('-15 minutes'))
        );
    }
}
