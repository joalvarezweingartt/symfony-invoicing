<?php

namespace App\Controller\Api;

use App\Entity\Invoice;
use App\Entity\InvoiceLine;
use App\Repository\InvoiceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/invoices')]
class InvoiceController
{
    private EntityManagerInterface $entityManager;
    private InvoiceRepository $repository;

    public function __construct(EntityManagerInterface $entityManager, InvoiceRepository $repository)
    {
        $this->entityManager = $entityManager;
        $this->repository = $repository;
    }

    #[Route('', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $invoices = $this->repository->findAll();
        $data = array_map([$this, 'serialize'], $invoices);
        return new JsonResponse($data);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $invoice = $this->repository->find($id);
        if (!$invoice) {
            return new JsonResponse(['error' => 'Invoice not found'], Response::HTTP_NOT_FOUND);
        }
        return new JsonResponse($this->serialize($invoice));
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!$data || !isset($data['number'], $data['customerName'])) {
            return new JsonResponse(['error' => 'Missing required fields'], Response::HTTP_BAD_REQUEST);
        }

        $invoice = new Invoice();
        $invoice->setNumber($data['number']);
        $invoice->setCustomerName($data['customerName']);

        if (isset($data['status'])) {
            $invoice->setStatus($data['status']);
        }

        if (isset($data['lines']) && is_array($data['lines'])) {
            foreach ($data['lines'] as $lineData) {
                $line = new InvoiceLine();
                $line->setDescription($lineData['description'] ?? '');
                $line->setQuantity($lineData['quantity'] ?? 1);
                $line->setUnitPrice($lineData['unitPrice'] ?? 0);
                $invoice->addLine($line);
            }
        }

        $this->entityManager->persist($invoice);
        $this->entityManager->flush();

        return new JsonResponse($this->serialize($invoice), Response::HTTP_CREATED);
    }

    private function serialize(Invoice $invoice): array
    {
        $lines = [];
        foreach ($invoice->getLines() as $line) {
            $lines[] = [
                'id' => $line->getId(),
                'description' => $line->getDescription(),
                'quantity' => $line->getQuantity(),
                'unitPrice' => $line->getUnitPrice(),
                'total' => $line->getTotal(),
            ];
        }

        return [
            'id' => $invoice->getId(),
            'number' => $invoice->getNumber(),
            'customerName' => $invoice->getCustomerName(),
            'total' => $invoice->getTotal(),
            'status' => $invoice->getStatus(),
            'createdAt' => $invoice->getCreatedAt()->format('Y-m-d H:i:s'),
            'lines' => $lines,
        ];
    }
}
