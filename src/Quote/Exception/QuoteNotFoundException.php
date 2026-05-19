<?php

declare(strict_types=1);

namespace B2BSuite\Quote\Exception;

use Shopware\Core\Framework\ShopwareHttpException;
use Symfony\Component\HttpFoundation\Response;

final class QuoteNotFoundException extends ShopwareHttpException
{
    public function __construct(string $quoteId)
    {
        parent::__construct(
            'Quote with id "{{ quoteId }}" was not found.',
            ['quoteId' => $quoteId]
        );
    }

    public function getErrorCode(): string
    {
        return 'B2B_SUITE__QUOTE_NOT_FOUND';
    }

    public function getStatusCode(): int
    {
        return Response::HTTP_NOT_FOUND;
    }
}
