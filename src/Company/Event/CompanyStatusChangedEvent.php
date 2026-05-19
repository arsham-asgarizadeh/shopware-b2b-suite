<?php

declare(strict_types=1);

namespace B2BSuite\Company\Event;

use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\Event\ShopwareEvent;
use Symfony\Contracts\EventDispatcher\Event;

final class CompanyStatusChangedEvent extends Event implements ShopwareEvent
{
    public function __construct(
        private readonly string $companyId,
        private readonly string $previousStatus,
        private readonly string $newStatus,
        private readonly Context $context,
    ) {
    }

    public function getCompanyId(): string
    {
        return $this->companyId;
    }

    public function getPreviousStatus(): string
    {
        return $this->previousStatus;
    }

    public function getNewStatus(): string
    {
        return $this->newStatus;
    }

    public function getContext(): Context
    {
        return $this->context;
    }
}
