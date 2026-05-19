<?php

declare(strict_types=1);

namespace B2BSuite\Quote;

use B2BSuite\Quote\Exception\QuoteNotFoundException;
use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\Uuid\Uuid;

class QuoteService
{
    public function __construct(
        private readonly QuoteRepository $quoteRepository,
    ) {
    }

    public function createQuote(
        string $companyId,
        string $customerId,
        string $currencyId,
        ?string $comment,
        Context $context,
    ): string {
        $id = Uuid::randomHex();

        $this->quoteRepository->create([
            'id' => $id,
            'companyId' => $companyId,
            'customerId' => $customerId,
            'currencyId' => $currencyId,
            'status' => 'draft',
            'totalAmount' => 0.0,
            'comment' => $comment,
        ], $context);

        return $id;
    }

    public function addItem(
        string $quoteId,
        string $productId,
        int $quantity,
        float $unitPrice,
        Context $context,
    ): void {
        $quote = $this->getQuote($quoteId, $context);

        if (!$quote->isDraft()) {
            throw new \LogicException(sprintf('Cannot add items to a quote with status "%s".', $quote->getStatus()));
        }

        $totalPrice = round($quantity * $unitPrice, 2);

        $this->quoteRepository->createItem([
            'id' => Uuid::randomHex(),
            'quoteId' => $quoteId,
            'productId' => $productId,
            'quantity' => $quantity,
            'unitPrice' => $unitPrice,
            'totalPrice' => $totalPrice,
        ], $context);

        $newTotal = $quote->getTotalAmount() + $totalPrice;
        $this->quoteRepository->update($quoteId, ['totalAmount' => $newTotal], $context);
    }

    public function submitQuote(string $quoteId, Context $context): void
    {
        $this->transitionStatus($quoteId, 'draft', 'submitted', $context);
    }

    public function approveQuote(string $quoteId, Context $context): void
    {
        $this->transitionStatus($quoteId, 'submitted', 'approved', $context);
    }

    public function rejectQuote(string $quoteId, Context $context): void
    {
        $this->transitionStatus($quoteId, 'submitted', 'rejected', $context);
    }

    public function getQuote(string $quoteId, Context $context): QuoteEntity
    {
        $quote = $this->quoteRepository->findById($quoteId, $context);

        if ($quote === null) {
            throw new QuoteNotFoundException($quoteId);
        }

        return $quote;
    }

    private function transitionStatus(
        string $quoteId,
        string $expectedStatus,
        string $newStatus,
        Context $context,
    ): void {
        $quote = $this->getQuote($quoteId, $context);

        if ($quote->getStatus() !== $expectedStatus) {
            throw new \LogicException(
                sprintf('Cannot transition quote from "%s" to "%s".', $quote->getStatus(), $newStatus)
            );
        }

        $this->quoteRepository->update($quoteId, ['status' => $newStatus], $context);
    }
}
