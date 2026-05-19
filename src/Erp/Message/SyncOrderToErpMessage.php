<?php

declare(strict_types=1);

namespace B2BSuite\Erp\Message;

final readonly class SyncOrderToErpMessage
{
    public function __construct(
        public string $orderId,
        public string $companyId,
        public int $attemptNumber = 1,
    ) {
    }
}
