<?php

declare(strict_types=1);

namespace B2BSuite\Erp\Message;

final readonly class ImportInventoryMessage
{
    public function __construct(
        public \DateTimeImmutable $since,
        public bool $fullSync = false,
    ) {
    }
}
