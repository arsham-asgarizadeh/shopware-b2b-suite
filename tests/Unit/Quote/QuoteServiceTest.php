<?php

declare(strict_types=1);

namespace B2BSuite\Tests\Unit\Quote;

use B2BSuite\Quote\Exception\QuoteNotFoundException;
use B2BSuite\Quote\QuoteEntity;
use B2BSuite\Quote\QuoteRepository;
use B2BSuite\Quote\QuoteService;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Shopware\Core\Framework\Context;

final class QuoteServiceTest extends TestCase
{
    private QuoteRepository&MockObject $quoteRepository;
    private QuoteService $service;

    protected function setUp(): void
    {
        $this->quoteRepository = $this->createMock(QuoteRepository::class);
        $this->service = new QuoteService($this->quoteRepository);
    }

    public function testCreateQuoteReturnsValidHexId(): void
    {
        $context = Context::createDefaultContext();

        $this->quoteRepository
            ->expects($this->once())
            ->method('create');

        $id = $this->service->createQuote(
            'companyid00000000000000000000000',
            'customerid0000000000000000000000',
            'currencyid0000000000000000000000',
            null,
            $context,
        );

        $this->assertMatchesRegularExpression('/^[0-9a-f]{32}$/', $id);
    }

    public function testAddItemThrowsWhenQuoteIsNotDraft(): void
    {
        $context = Context::createDefaultContext();

        $quote = new QuoteEntity();
        $quote->setStatus('submitted');
        $quote->setTotalAmount(0.0);

        $this->quoteRepository
            ->method('findById')
            ->willReturn($quote);

        $this->expectException(\LogicException::class);

        $this->service->addItem(
            'quoteid000000000000000000000000',
            'productid00000000000000000000000',
            2,
            50.0,
            $context,
        );
    }

    public function testSubmitQuoteTransitionsStatusFromDraftToSubmitted(): void
    {
        $context = Context::createDefaultContext();

        $quote = new QuoteEntity();
        $quote->setStatus('draft');
        $quote->setTotalAmount(0.0);

        $this->quoteRepository
            ->method('findById')
            ->willReturn($quote);

        $this->quoteRepository
            ->expects($this->once())
            ->method('update')
            ->with($this->anything(), ['status' => 'submitted'], $context);

        $this->service->submitQuote('quoteid000000000000000000000000', $context);
    }

    public function testGetQuoteThrowsWhenNotFound(): void
    {
        $context = Context::createDefaultContext();

        $this->quoteRepository
            ->method('findById')
            ->willReturn(null);

        $this->expectException(QuoteNotFoundException::class);

        $this->service->getQuote('nonexistentquote0000000000000000', $context);
    }
}
