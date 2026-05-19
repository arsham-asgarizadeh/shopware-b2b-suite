<?php

declare(strict_types=1);

namespace B2BSuite\Pricing;

use Shopware\Core\Framework\Context;

final class QuantityDiscountService
{
    public function __construct(
        private readonly PricingRuleRepository $pricingRuleRepository,
        private readonly DynamicPricingCalculator $calculator,
    ) {
    }

    /**
     * Returns a list of pricing tiers: [[minQuantity => int, price => float], ...].
     *
     * @return list<array{minQuantity: int, price: float}>
     */
    public function getQuantityTiers(
        string $productId,
        string $companyId,
        float $listPrice,
        Context $context,
    ): array {
        $rules = $this->pricingRuleRepository->findByCompanyId($companyId, $context);

        $tiers = [];

        foreach ($rules as $rule) {
            if ($rule->getProductId() !== $productId) {
                continue;
            }

            if ($rule->getRuleType() !== 'quantity') {
                continue;
            }

            $minQty = $rule->getMinQuantity() ?? 1;
            $price = $this->calculator->calculate($listPrice, $rule, $minQty);

            $tiers[] = ['minQuantity' => $minQty, 'price' => $price];
        }

        usort($tiers, static fn (array $a, array $b) => $a['minQuantity'] <=> $b['minQuantity']);

        return $tiers;
    }
}
