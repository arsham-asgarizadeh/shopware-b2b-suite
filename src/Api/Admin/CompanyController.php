<?php

declare(strict_types=1);

namespace B2BSuite\Api\Admin;

use B2BSuite\Api\Dto\CreateCompanyRequest;
use B2BSuite\Company\CompanyService;
use Shopware\Core\Framework\Context;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route(path: '/api/b2b/company')]
final class CompanyController extends AbstractController
{
    public function __construct(
        private readonly CompanyService $companyService,
        private readonly ValidatorInterface $validator,
    ) {
    }

    #[Route(path: '', methods: ['GET'], name: 'api.b2b.company.list')]
    public function list(Context $context): JsonResponse
    {
        // Simplified: list is handled through the generic DAL admin API in real Shopware.
        // This endpoint exists as a convenience wrapper.
        return new JsonResponse(['message' => 'Use /api/search/b2b_company for full search capabilities.']);
    }

    #[Route(path: '/{id}', methods: ['GET'], name: 'api.b2b.company.detail', requirements: ['id' => '[0-9a-f]{32}'])]
    public function detail(string $id, Context $context): JsonResponse
    {
        $company = $this->companyService->getCompany($id, $context);

        return new JsonResponse([
            'id' => $company->getId(),
            'name' => $company->getName(),
            'registrationNumber' => $company->getRegistrationNumber(),
            'vatId' => $company->getVatId(),
            'status' => $company->getStatus(),
            'creditLimit' => $company->getCreditLimit(),
            'customerId' => $company->getCustomerId(),
        ]);
    }

    #[Route(path: '', methods: ['POST'], name: 'api.b2b.company.create')]
    public function create(Request $request, Context $context): JsonResponse
    {
        $dto = CreateCompanyRequest::fromRequest($request);
        $violations = $this->validator->validate($dto);

        if (\count($violations) > 0) {
            $errors = [];
            foreach ($violations as $violation) {
                $errors[] = [
                    'field' => $violation->getPropertyPath(),
                    'message' => $violation->getMessage(),
                ];
            }

            return new JsonResponse(['errors' => $errors], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $id = $this->companyService->createCompany(
            $dto->name,
            $dto->registrationNumber,
            $dto->vatId,
            $dto->customerId,
            $context,
        );

        return new JsonResponse(['id' => $id], Response::HTTP_CREATED);
    }

    #[Route(path: '/{id}/deactivate', methods: ['POST'], name: 'api.b2b.company.deactivate', requirements: ['id' => '[0-9a-f]{32}'])]
    public function deactivate(string $id, Context $context): JsonResponse
    {
        $this->companyService->deactivateCompany($id, $context);

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }

    #[Route(path: '/{id}/activate', methods: ['POST'], name: 'api.b2b.company.activate', requirements: ['id' => '[0-9a-f]{32}'])]
    public function activate(string $id, Context $context): JsonResponse
    {
        $this->companyService->activateCompany($id, $context);

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}
