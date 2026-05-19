<?php

declare(strict_types=1);

namespace B2BSuite\Api\Dto;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class PricingCalculateRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Uuid]
        public string $productId,
        #[Assert\NotBlank]
        #[Assert\Uuid]
        public string $companyId,
        #[Assert\Positive]
        public int $quantity,
        #[Assert\PositiveOrZero]
        public float $listPrice,
    ) {
    }

    public static function fromRequest(Request $request): self
    {
        /** @var array<string, mixed> $data */
        $data = $request->toArray();

        return new self(
            productId: (string) ($data['productId'] ?? ''),
            companyId: (string) ($data['companyId'] ?? ''),
            quantity: (int) ($data['quantity'] ?? 1),
            listPrice: (float) ($data['listPrice'] ?? 0.0),
        );
    }
}
