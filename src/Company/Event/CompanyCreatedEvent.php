<?php

declare(strict_types=1);

namespace B2BSuite\Company\Event;

use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\Event\ShopwareEvent;
use Symfony\Contracts\EventDispatcher\Event;

final class CompanyCreatedEvent extends Event implements ShopwareEvent
{
    public function __construct(
        private readonly string $companyId,
        private readonly Context $context,
    ) {
    }

    public function getCompanyId(): string
    {
        return $this->companyId;
    }

    public function getContext(): Context
    {
        return $this->context;
    }
}
