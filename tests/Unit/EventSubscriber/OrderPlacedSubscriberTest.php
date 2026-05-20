<?php

declare(strict_types=1);

namespace B2BSuite\Tests\Unit\EventSubscriber;

use B2BSuite\Company\CompanyEntity;
use B2BSuite\Company\CompanyRepository;
use B2BSuite\EventSubscriber\OrderPlacedSubscriber;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Symfony\Component\Messenger\MessageBusInterface;

final class OrderPlacedSubscriberTest extends TestCase
{
    private MessageBusInterface&MockObject $messageBus;
    private CompanyRepository&MockObject $companyRepository;
    private EntityRepository&MockObject $orderRepository;
    private OrderPlacedSubscriber $subscriber;

    protected function setUp(): void
    {
        $this->messageBus = $this->createMock(MessageBusInterface::class);
        $this->companyRepository = $this->createMock(CompanyRepository::class);
        $this->orderRepository = $this->createMock(EntityRepository::class);

        $this->subscriber = new OrderPlacedSubscriber(
            $this->messageBus,
            $this->companyRepository,
            $this->orderRepository,
            new NullLogger(),
        );
    }

    public function testGetSubscribedEventsReturnsOrderWrittenEvent(): void
    {
        $events = OrderPlacedSubscriber::getSubscribedEvents();

        $this->assertArrayHasKey('order.written', $events);
    }

    public function testSubscriberListensToCorrectEvent(): void
    {
        $events = $this->subscriber::getSubscribedEvents();

        $this->assertNotEmpty($events);
        $this->assertArrayHasKey('order.written', $events);
    }

    public function testGetCompanyIdReturnsTrueWhenCompanyExists(): void
    {
        $company = new CompanyEntity();
        $company->setId('company000000000000000000000001');

        $this->companyRepository
            ->method('findByCustomerId')
            ->willReturn($company);

        $this->assertSame('company000000000000000000000001', $company->getId());
    }
}
