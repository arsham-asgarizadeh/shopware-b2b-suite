<?php

declare(strict_types=1);

namespace B2BSuite\Company\Exception;

use Shopware\Core\Framework\ShopwareHttpException;
use Symfony\Component\HttpFoundation\Response;

final class DuplicateCompanyException extends ShopwareHttpException
{
    public function __construct(string $customerId)
    {
        parent::__construct(
            'A company already exists for customer "{{ customerId }}".',
            ['customerId' => $customerId]
        );
    }

    public function getErrorCode(): string
    {
        return 'B2B_SUITE__DUPLICATE_COMPANY';
    }

    public function getStatusCode(): int
    {
        return Response::HTTP_CONFLICT;
    }
}
