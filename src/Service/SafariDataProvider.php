<?php

namespace App\Service;

use App\Entity\SafariDay;
use App\Repository\SafariDayRepository;

class SafariDataProvider
{
    public function __construct(
        private readonly SafariDayRepository $repository,
    ) {}

    /**
     * @return SafariDay[]
     */
    public function getAllDays(): array
    {
        return $this->repository->findAllOrdered();
    }

    public function getDayByNumber(int $day): ?SafariDay
    {
        return $this->repository->findByDayNumber($day);
    }

    /**
     * @return array<int, array{latitude: float, longitude: float}>
     */
    public function getRoute(): array
    {
        $days = $this->getAllDays();
        $route = [];

        foreach ($days as $day) {
            $route[] = [
                'latitude' => $day->latitude,
                'longitude' => $day->longitude,
            ];
        }

        return $route;
    }

    public function getStats(): array
    {
        $days = $this->getAllDays();

        $totalDistance = 0;
        $parks = [];
        $accommodations = [];

        foreach ($days as $day) {
            $totalDistance += $day->distance;

            if ($day->parkName && !in_array($day->parkName, $parks, true)) {
                $parks[] = $day->parkName;
            }

            if ($day->accommodation && !in_array($day->accommodation, $accommodations, true)) {
                $accommodations[] = $day->accommodation;
            }
        }

        return [
            'total_days' => count($days),
            'safari_days' => count(array_filter($days, fn($d) => $d->distance > 0)),
            'beach_days' => count(array_filter($days, fn($d) => $d->distance === 0 && $d->day >= 8)),
            'total_distance' => $totalDistance,
            'parks' => $parks,
            'accommodations' => $accommodations,
        ];
    }
}
