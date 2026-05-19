<?php

declare(strict_types=1);

namespace B2BSuite\Company\Exception;

use Shopware\Core\Framework\ShopwareHttpException;
use Symfony\Component\HttpFoundation\Response;

final class InsufficientPermissionsException extends ShopwareHttpException
{
    public function __construct(string $customerId, string $permission)
    {
        parent::__construct(
            'Customer "{{ customerId }}" does not have permission "{{ permission }}".',
            ['customerId' => $customerId, 'permission' => $permission]
        );
    }

    public function getErrorCode(): string
    {
        return 'B2B_SUITE__INSUFFICIENT_PERMISSIONS';
    }

    public function getStatusCode(): int
    {
        return Response::HTTP_FORBIDDEN;
    }
}
