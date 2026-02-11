<?php

namespace App\Controller\Api;

use App\Service\SafariDataProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/safari', name: 'api_safari_')]
class SafariApiController extends AbstractController
{
    public function __construct(
        private readonly SafariDataProvider $safariDataProvider,
    ) {}

    #[Route('/days', name: 'days', methods: ['GET'])]
    public function days(): JsonResponse
    {
        $days = $this->safariDataProvider->getAllDays();
        $stats = $this->safariDataProvider->getStats();

        return $this->json([
            'success' => true,
            'data' => array_map(fn($day) => $day->toArray(), $days),
            'meta' => $stats,
        ]);
    }

    #[Route('/day/{day}', name: 'day', requirements: ['day' => '\d+'], methods: ['GET'])]
    public function day(int $day): JsonResponse
    {
        $safariDay = $this->safariDataProvider->getDayByNumber($day);

        if (!$safariDay) {
            return $this->json([
                'success' => false,
                'error' => 'Safari day not found',
            ], 404);
        }

        return $this->json([
            'success' => true,
            'data' => $safariDay->toArray(),
        ]);
    }

    #[Route('/route', name: 'route', methods: ['GET'])]
    public function route(): JsonResponse
    {
        $route = $this->safariDataProvider->getRoute();

        return $this->json([
            'success' => true,
            'data' => $route,
        ]);
    }

    #[Route('/stats', name: 'stats', methods: ['GET'])]
    public function stats(): JsonResponse
    {
        $stats = $this->safariDataProvider->getStats();

        return $this->json([
            'success' => true,
            'data' => $stats,
        ]);
    }
}
