<?php

declare(strict_types=1);

namespace B2BSuite\Api\Store;

use B2BSuite\Api\Dto\AddQuoteItemRequest;
use B2BSuite\Api\Dto\CreateQuoteRequest;
use B2BSuite\Quote\QuoteService;
use B2BSuite\Quote\QuoteToOrderConverter;
use Shopware\Core\Framework\Context;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route(path: '/store-api/b2b/quote')]
final class QuoteController extends AbstractController
{
    public function __construct(
        private readonly QuoteService $quoteService,
        private readonly QuoteToOrderConverter $converter,
        private readonly ValidatorInterface $validator,
    ) {
    }

    #[Route(path: '', methods: ['POST'], name: 'store-api.b2b.quote.create')]
    public function create(Request $request, Context $context): JsonResponse
    {
        $dto = CreateQuoteRequest::fromRequest($request);
        $violations = $this->validator->validate($dto);

        if (\count($violations) > 0) {
            return $this->validationErrorResponse($violations);
        }

        $id = $this->quoteService->createQuote(
            $dto->companyId,
            $dto->customerId,
            $dto->currencyId,
            $dto->comment,
            $context,
        );

        return new JsonResponse(['id' => $id], Response::HTTP_CREATED);
    }

    #[Route(path: '/{id}/items', methods: ['POST'], name: 'store-api.b2b.quote.add-item', requirements: ['id' => '[0-9a-f]{32}'])]
    public function addItem(string $id, Request $request, Context $context): JsonResponse
    {
        $dto = AddQuoteItemRequest::fromRequest($request);
        $violations = $this->validator->validate($dto);

        if (\count($violations) > 0) {
            return $this->validationErrorResponse($violations);
        }

        $this->quoteService->addItem($id, $dto->productId, $dto->quantity, $dto->unitPrice, $context);

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }

    #[Route(path: '/{id}/submit', methods: ['POST'], name: 'store-api.b2b.quote.submit', requirements: ['id' => '[0-9a-f]{32}'])]
    public function submit(string $id, Context $context): JsonResponse
    {
        $this->quoteService->submitQuote($id, $context);

        return new JsonResponse(['status' => 'submitted']);
    }

    #[Route(path: '/{id}/convert', methods: ['POST'], name: 'store-api.b2b.quote.convert', requirements: ['id' => '[0-9a-f]{32}'])]
    public function convert(string $id, Context $context): JsonResponse
    {
        $orderId = $this->converter->convert($id, $context);

        return new JsonResponse(['orderId' => $orderId], Response::HTTP_CREATED);
    }

    /**
     * @param \Symfony\Component\Validator\ConstraintViolationListInterface<\Symfony\Component\Validator\ConstraintViolationInterface> $violations
     */
    private function validationErrorResponse(\Symfony\Component\Validator\ConstraintViolationListInterface $violations): JsonResponse
    {
        $errors = [];
        foreach ($violations as $violation) {
            $errors[] = ['field' => $violation->getPropertyPath(), 'message' => $violation->getMessage()];
        }

        return new JsonResponse(['errors' => $errors], Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}
