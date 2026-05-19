<?php

declare(strict_types=1);

namespace B2BSuite\Pricing\Exception;

use Shopware\Core\Framework\ShopwareHttpException;
use Symfony\Component\HttpFoundation\Response;

final class NoPricingRuleException extends ShopwareHttpException
{
    public function __construct(string $productId, string $companyId)
    {
        parent::__construct(
            'No pricing rule found for product "{{ productId }}" and company "{{ companyId }}".',
            ['productId' => $productId, 'companyId' => $companyId]
        );
    }

    public function getErrorCode(): string
    {
        return 'B2B_SUITE__NO_PRICING_RULE';
    }

    public function getStatusCode(): int
    {
        return Response::HTTP_NOT_FOUND;
    }
}
