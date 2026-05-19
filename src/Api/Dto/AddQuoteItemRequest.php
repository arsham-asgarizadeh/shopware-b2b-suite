<?php

declare(strict_types=1);

namespace B2BSuite\Api\Dto;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class AddQuoteItemRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Uuid]
        public string $productId,
        #[Assert\Positive]
        public int $quantity,
        #[Assert\PositiveOrZero]
        public float $unitPrice,
    ) {
    }

    public static function fromRequest(Request $request): self
    {
        /** @var array<string, mixed> $data */
        $data = $request->toArray();

        return new self(
            productId: (string) ($data['productId'] ?? ''),
            quantity: (int) ($data['quantity'] ?? 1),
            unitPrice: (float) ($data['unitPrice'] ?? 0.0),
        );
    }
}
