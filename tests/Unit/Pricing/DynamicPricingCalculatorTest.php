<?php

declare(strict_types=1);

namespace B2BSuite\Tests\Unit\Pricing;

use B2BSuite\Pricing\DynamicPricingCalculator;
use B2BSuite\Pricing\PricingRuleEntity;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class DynamicPricingCalculatorTest extends TestCase
{
    private DynamicPricingCalculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new DynamicPricingCalculator();
    }

    #[DataProvider('providePricingRules')]
    public function testCalculate(string $ruleType, float $value, float $listPrice, int $qty, float $expected): void
    {
        $rule = $this->createRule($ruleType, $value);

        $this->assertSame($expected, $this->calculator->calculate($listPrice, $rule, $qty));
    }

    /**
     * @return array<string, array{string, float, float, int, float}>
     */
    public static function providePricingRules(): array
    {
        return [
            'fixed price' => ['fixed', 50.0, 100.0, 1, 50.0],
            '10% discount' => ['percentage', 10.0, 100.0, 1, 90.0],
            '15% quantity off' => ['quantity', 15.0, 100.0, 10, 85.0],
            'unknown type' => ['unknown', 10.0, 100.0, 1, 100.0],
        ];
    }

    private function createRule(string $ruleType, float $value): PricingRuleEntity
    {
        $rule = new PricingRuleEntity();
        $rule->setRuleType($ruleType);
        $rule->setValue($value);

        return $rule;
    }
}
