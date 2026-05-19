<?php

declare(strict_types=1);

namespace B2BSuite\Quote;

use B2BSuite\Quote\Exception\QuoteAlreadyConvertedException;
use B2BSuite\Quote\Exception\QuoteNotFoundException;
use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\Uuid\Uuid;

final class QuoteToOrderConverter
{
    public function __construct(
        private readonly QuoteRepository $quoteRepository,
    ) {
    }

    public function convert(string $quoteId, Context $context): string
    {
        $quote = $this->quoteRepository->findById($quoteId, $context);

        if ($quote === null) {
            throw new QuoteNotFoundException($quoteId);
        }

        if ($quote->isConverted()) {
            throw new QuoteAlreadyConvertedException($quoteId);
        }

        if ($quote->getStatus() !== 'approved') {
            throw new \LogicException(
                sprintf('Only approved quotes can be converted. Quote status is "%s".', $quote->getStatus())
            );
        }

        // Generate a placeholder order ID — in a real integration this would
        // go through Shopware's CartPersister / OrderConverter pipeline.
        $orderId = Uuid::randomHex();

        $this->quoteRepository->update($quoteId, [
            'status' => 'converted',
            'orderId' => $orderId,
        ], $context);

        return $orderId;
    }
}
