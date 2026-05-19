<?php

declare(strict_types=1);

namespace B2BSuite\Quote\Exception;

use Shopware\Core\Framework\ShopwareHttpException;
use Symfony\Component\HttpFoundation\Response;

final class QuoteAlreadyConvertedException extends ShopwareHttpException
{
    public function __construct(string $quoteId)
    {
        parent::__construct(
            'Quote "{{ quoteId }}" has already been converted to an order.',
            ['quoteId' => $quoteId]
        );
    }

    public function getErrorCode(): string
    {
        return 'B2B_SUITE__QUOTE_ALREADY_CONVERTED';
    }

    public function getStatusCode(): int
    {
        return Response::HTTP_CONFLICT;
    }
}
