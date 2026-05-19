<?php

declare(strict_types=1);

namespace B2BSuite\Api\Store;

use B2BSuite\Api\Dto\PricingCalculateRequest;
use B2BSuite\Pricing\CustomerPricingService;
use B2BSuite\Pricing\QuantityDiscountService;
use Shopware\Core\Framework\Context;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route(path: '/store-api/b2b/pricing')]
final class PricingController extends AbstractController
{
    public function __construct(
        private readonly CustomerPricingService $pricingService,
        private readonly QuantityDiscountService $quantityDiscountService,
        private readonly ValidatorInterface $validator,
    ) {
    }

    #[Route(path: '/calculate', methods: ['POST'], name: 'store-api.b2b.pricing.calculate')]
    public function calculate(Request $request, Context $context): JsonResponse
    {
        $dto = PricingCalculateRequest::fromRequest($request);
        $violations = $this->validator->validate($dto);

        if (\count($violations) > 0) {
            $errors = [];
            foreach ($violations as $violation) {
                $errors[] = ['field' => $violation->getPropertyPath(), 'message' => $violation->getMessage()];
            }

            return new JsonResponse(['errors' => $errors], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $price = $this->pricingService->getPrice(
            $dto->productId,
            $dto->companyId,
            $dto->quantity,
            $dto->listPrice,
            $context,
        );

        $tiers = $this->quantityDiscountService->getQuantityTiers(
            $dto->productId,
            $dto->companyId,
            $dto->listPrice,
            $context,
        );

        return new JsonResponse([
            'productId' => $dto->productId,
            'companyId' => $dto->companyId,
            'quantity' => $dto->quantity,
            'listPrice' => $dto->listPrice,
            'calculatedPrice' => $price,
            'quantityTiers' => $tiers,
        ]);
    }
}
