<?php

declare(strict_types=1);

namespace B2BSuite\Pricing;

use Shopware\Core\Framework\Context;

final class CustomerPricingService
{
    public function __construct(
        private readonly PricingRuleRepository $pricingRuleRepository,
        private readonly DynamicPricingCalculator $calculator,
    ) {
    }

    public function getPrice(
        string $productId,
        string $companyId,
        int $quantity,
        float $listPrice,
        Context $context,
    ): float {
        $rule = $this->pricingRuleRepository->findBestRuleForProduct(
            $productId,
            $companyId,
            $quantity,
            $context,
        );

        if ($rule === null) {
            return $listPrice;
        }

        return $this->calculator->calculate($listPrice, $rule, $quantity);
    }
}
