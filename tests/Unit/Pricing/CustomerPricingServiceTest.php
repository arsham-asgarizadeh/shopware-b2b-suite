<?php

declare(strict_types=1);

namespace B2BSuite\Tests\Unit\Pricing;

use B2BSuite\Pricing\CustomerPricingService;
use B2BSuite\Pricing\DynamicPricingCalculator;
use B2BSuite\Pricing\PricingRuleEntity;
use B2BSuite\Pricing\PricingRuleRepository;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Shopware\Core\Framework\Context;

final class CustomerPricingServiceTest extends TestCase
{
    private PricingRuleRepository&MockObject $repository;
    private DynamicPricingCalculator $calculator;
    private CustomerPricingService $service;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(PricingRuleRepository::class);
        $this->calculator = new DynamicPricingCalculator();
        $this->service = new CustomerPricingService($this->repository, $this->calculator);
    }

    public function testGetPriceReturnsListPriceWhenNoRuleFound(): void
    {
        $context = Context::createDefaultContext();

        $this->repository
            ->method('findBestRuleForProduct')
            ->willReturn(null);

        $price = $this->service->getPrice('product-id', 'company-id', 1, 100.0, $context);

        $this->assertSame(100.0, $price);
    }

    public function testGetPriceAppliesFixedRule(): void
    {
        $context = Context::createDefaultContext();

        $rule = new PricingRuleEntity();
        $rule->setRuleType('fixed');
        $rule->setValue(75.0);

        $this->repository
            ->method('findBestRuleForProduct')
            ->willReturn($rule);

        $price = $this->service->getPrice('product-id', 'company-id', 1, 100.0, $context);

        $this->assertSame(75.0, $price);
    }

    public function testGetPriceAppliesPercentageRule(): void
    {
        $context = Context::createDefaultContext();

        $rule = new PricingRuleEntity();
        $rule->setRuleType('percentage');
        $rule->setValue(20.0);

        $this->repository
            ->method('findBestRuleForProduct')
            ->willReturn($rule);

        $price = $this->service->getPrice('product-id', 'company-id', 5, 100.0, $context);

        $this->assertSame(80.0, $price);
    }
}
