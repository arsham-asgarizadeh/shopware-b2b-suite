<?php

declare(strict_types=1);

namespace B2BSuite\Api\Admin;

use B2BSuite\Erp\ErpSyncService;
use B2BSuite\Erp\Message\ImportInventoryMessage;
use B2BSuite\Erp\Message\SyncOrderToErpMessage;
use Shopware\Core\Framework\Context;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/api/b2b/erp')]
final class ErpSyncController extends AbstractController
{
    public function __construct(
        private readonly ErpSyncService $erpSyncService,
        private readonly MessageBusInterface $messageBus,
    ) {
    }

    #[Route(path: '/health', methods: ['GET'], name: 'api.b2b.erp.health')]
    public function health(): JsonResponse
    {
        $isHealthy = $this->erpSyncService->isErpHealthy();

        return new JsonResponse(
            ['healthy' => $isHealthy, 'timestamp' => (new \DateTimeImmutable())->format(\DateTimeInterface::ATOM)],
            $isHealthy ? Response::HTTP_OK : Response::HTTP_SERVICE_UNAVAILABLE,
        );
    }

    #[Route(path: '/sync/order/{orderId}', methods: ['POST'], name: 'api.b2b.erp.sync.order', requirements: ['orderId' => '[0-9a-f]{32}'])]
    public function syncOrder(string $orderId, Context $context): JsonResponse
    {
        $this->messageBus->dispatch(new SyncOrderToErpMessage($orderId, ''));

        return new JsonResponse(['status' => 'dispatched', 'orderId' => $orderId]);
    }

    #[Route(path: '/sync/inventory', methods: ['POST'], name: 'api.b2b.erp.sync.inventory')]
    public function syncInventory(): JsonResponse
    {
        $this->messageBus->dispatch(
            new ImportInventoryMessage(new \DateTimeImmutable('-1 hour'), fullSync: true)
        );

        return new JsonResponse(['status' => 'dispatched']);
    }
}
