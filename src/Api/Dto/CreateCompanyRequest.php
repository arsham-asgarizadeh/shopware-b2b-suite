<?php

declare(strict_types=1);

namespace B2BSuite\Api\Dto;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateCompanyRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public string $name,
        #[Assert\Length(max: 100)]
        public ?string $registrationNumber,
        #[Assert\Length(max: 50)]
        public ?string $vatId,
        #[Assert\Uuid]
        public ?string $customerId,
    ) {
    }

    public static function fromRequest(Request $request): self
    {
        /** @var array<string, mixed> $data */
        $data = $request->toArray();

        return new self(
            name: (string) ($data['name'] ?? ''),
            registrationNumber: isset($data['registrationNumber']) ? (string) $data['registrationNumber'] : null,
            vatId: isset($data['vatId']) ? (string) $data['vatId'] : null,
            customerId: isset($data['customerId']) ? (string) $data['customerId'] : null,
        );
    }
}
