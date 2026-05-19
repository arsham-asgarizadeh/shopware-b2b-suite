<?php

declare(strict_types=1);

namespace B2BSuite\EventSubscriber;

use B2BSuite\Company\CompanyRepository;
use Shopware\Core\Checkout\Customer\Event\CustomerLoginEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

final class CustomerLoginSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly CompanyRepository $companyRepository,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CustomerLoginEvent::class => 'onCustomerLogin',
        ];
    }

    public function onCustomerLogin(CustomerLoginEvent $event): void
    {
        $customerId = $event->getCustomer()->getId();
        $context = $event->getContext();

        $company = $this->companyRepository->findByCustomerId($customerId, $context);

        if ($company === null) {
            return;
        }

        // Store the company context extension on the sales channel context for downstream use.
        // In a production implementation this would extend SalesChannelContext via a ContextFactory.
        $event->getContext()->addExtension('b2b_company_id', new \Shopware\Core\Framework\Struct\ArrayStruct([
            'companyId' => $company->getId(),
            'companyName' => $company->getName(),
            'companyStatus' => $company->getStatus(),
        ]));
    }
}
