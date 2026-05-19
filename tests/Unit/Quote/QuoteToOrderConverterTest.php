<?php

declare(strict_types=1);

namespace B2BSuite\Tests\Unit\Quote;

use B2BSuite\Quote\Exception\QuoteAlreadyConvertedException;
use B2BSuite\Quote\Exception\QuoteNotFoundException;
use B2BSuite\Quote\QuoteEntity;
use B2BSuite\Quote\QuoteRepository;
use B2BSuite\Quote\QuoteToOrderConverter;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Shopware\Core\Framework\Context;

final class QuoteToOrderConverterTest extends TestCase
{
    private QuoteRepository&MockObject $quoteRepository;
    private QuoteToOrderConverter $converter;

    protected function setUp(): void
    {
        $this->quoteRepository = $this->createMock(QuoteRepository::class);
        $this->converter = new QuoteToOrderConverter($this->quoteRepository);
    }

    public function testConvertThrowsWhenQuoteNotFound(): void
    {
        $context = Context::createDefaultContext();

        $this->quoteRepository
            ->method('findById')
            ->willReturn(null);

        $this->expectException(QuoteNotFoundException::class);

        $this->converter->convert('nonexistentquote0000000000000000', $context);
    }

    public function testConvertThrowsWhenQuoteAlreadyConverted(): void
    {
        $context = Context::createDefaultContext();

        $quote = new QuoteEntity();
        $quote->setStatus('converted');

        $this->quoteRepository
            ->method('findById')
            ->willReturn($quote);

        $this->expectException(QuoteAlreadyConvertedException::class);

        $this->converter->convert('quoteid000000000000000000000000', $context);
    }

    public function testConvertThrowsWhenQuoteNotApproved(): void
    {
        $context = Context::createDefaultContext();

        $quote = new QuoteEntity();
        $quote->setStatus('submitted');

        $this->quoteRepository
            ->method('findById')
            ->willReturn($quote);

        $this->expectException(\LogicException::class);

        $this->converter->convert('quoteid000000000000000000000000', $context);
    }

    public function testConvertReturnsOrderIdAndUpdatesQuote(): void
    {
        $context = Context::createDefaultContext();

        $quote = new QuoteEntity();
        $quote->setStatus('approved');

        $this->quoteRepository
            ->method('findById')
            ->willReturn($quote);

        $this->quoteRepository
            ->expects($this->once())
            ->method('update')
            ->with(
                $this->anything(),
                $this->callback(fn (array $data) => $data['status'] === 'converted' && isset($data['orderId'])),
                $context,
            );

        $orderId = $this->converter->convert('quoteid000000000000000000000000', $context);

        $this->assertMatchesRegularExpression('/^[0-9a-f]{32}$/', $orderId);
    }
}
