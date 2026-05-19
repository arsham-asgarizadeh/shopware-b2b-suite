<?php

declare(strict_types=1);

namespace B2BSuite\Company\Exception;

use Shopware\Core\Framework\ShopwareHttpException;
use Symfony\Component\HttpFoundation\Response;

final class CompanyNotFoundException extends ShopwareHttpException
{
    public function __construct(string $companyId)
    {
        parent::__construct(
            'Company with id "{{ companyId }}" was not found.',
            ['companyId' => $companyId]
        );
    }

    public function getErrorCode(): string
    {
        return 'B2B_SUITE__COMPANY_NOT_FOUND';
    }

    public function getStatusCode(): int
    {
        return Response::HTTP_NOT_FOUND;
    }
}
