<?php

namespace App\Controller;

use App\Service\SafariDataProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SafariController extends AbstractController
{
    public function __construct(
        private readonly SafariDataProvider $safariDataProvider,
    ) {}

    #[Route('/', name: 'safari_home', methods: ['GET'])]
    public function index(): Response
    {
        $days = $this->safariDataProvider->getAllDays();

        return $this->render('safari/index.html.twig', [
            'days' => $days,
            'daysJson' => json_encode(array_map(fn($day) => $day->toArray(), $days)),
        ]);
    }

    #[Route('/day/{day}', name: 'safari_day', requirements: ['day' => '\d+'], methods: ['GET'])]
    public function day(int $day): Response
    {
        $safariDay = $this->safariDataProvider->getDayByNumber($day);

        if (!$safariDay) {
            throw $this->createNotFoundException('Safari day not found.');
        }

        return $this->render('safari/day.html.twig', [
            'safariDay' => $safariDay,
        ]);
    }
}
