<?php

declare(strict_types=1);

namespace B2BSuite\Api\Dto;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateQuoteRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Uuid]
        public string $companyId,
        #[Assert\NotBlank]
        #[Assert\Uuid]
        public string $customerId,
        #[Assert\NotBlank]
        #[Assert\Uuid]
        public string $currencyId,
        #[Assert\Length(max: 5000)]
        public ?string $comment,
    ) {
    }

    public static function fromRequest(Request $request): self
    {
        /** @var array<string, mixed> $data */
        $data = $request->toArray();

        return new self(
            companyId: (string) ($data['companyId'] ?? ''),
            customerId: (string) ($data['customerId'] ?? ''),
            currencyId: (string) ($data['currencyId'] ?? ''),
            comment: isset($data['comment']) ? (string) $data['comment'] : null,
        );
    }
}
