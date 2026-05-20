<?php

declare(strict_types=1);

namespace B2BSuite\Erp;

final readonly class ErpSyncLogEntry
{
    public function __construct(
        public string $id,
        public string $entityType,
        public string $entityId,
        public string $status,
        public int $attemptCount,
        public ?string $errorMessage,
        public ?\DateTimeImmutable $syncedAt,
        public \DateTimeImmutable $createdAt,
    ) {
    }
}
