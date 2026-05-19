<?php

declare(strict_types=1);

namespace B2BSuite\Pricing;

final class DynamicPricingCalculator
{
    public function calculate(float $listPrice, PricingRuleEntity $rule, int $quantity): float
    {
        return match ($rule->getRuleType()) {
            'fixed' => $rule->getValue(),
            'percentage' => round($listPrice * (1 - $rule->getValue() / 100), 2),
            'quantity' => round($listPrice * (1 - $rule->getValue() / 100), 2),
            default => $listPrice,
        };
    }
}
