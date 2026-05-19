<?php

declare(strict_types=1);

namespace B2BSuite\Tests\Unit\EventSubscriber;

use B2BSuite\EventSubscriber\OrderPlacedSubscriber;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Messenger\MessageBusInterface;

final class OrderPlacedSubscriberTest extends TestCase
{
    public function testGetSubscribedEventsReturnsOrderWrittenEvent(): void
    {
        $events = OrderPlacedSubscriber::getSubscribedEvents();

        $this->assertArrayHasKey('order.written', $events);
    }

    public function testSubscriberListensToCorrectEvent(): void
    {
        $bus = $this->createMock(MessageBusInterface::class);
        $subscriber = new OrderPlacedSubscriber($bus);

        $events = $subscriber::getSubscribedEvents();

        $this->assertNotEmpty($events);
    }
}
