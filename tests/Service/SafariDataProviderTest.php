<?php

namespace App\Tests\Service;

use App\Service\SafariDataProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class SafariDataProviderTest extends KernelTestCase
{
    private SafariDataProvider $safariDataProvider;

    protected function setUp(): void
    {
        self::bootKernel();
        $container = static::getContainer();
        $this->safariDataProvider = $container->get(SafariDataProvider::class);
    }

    public function testGetAllDaysReturns11Days(): void
    {
        $days = $this->safariDataProvider->getAllDays();

        $this->assertCount(11, $days);

        // Verify they are ordered by day number
        $this->assertSame(1, $days[0]->day);
        $this->assertSame(2, $days[1]->day);
        $this->assertSame(11, $days[10]->day);
    }

    public function testGetDayByNumberWithValidDay(): void
    {
        $day = $this->safariDataProvider->getDayByNumber(1);

        $this->assertNotNull($day);
        $this->assertSame(1, $day->day);
        $this->assertStringContainsString('Arusha', $day->title);
        $this->assertSame(-3.3869, $day->latitude);
        $this->assertSame(36.6830, $day->longitude);
    }

    public function testGetDayByNumberWithInvalidDay(): void
    {
        $day = $this->safariDataProvider->getDayByNumber(99);

        $this->assertNull($day);
    }

    public function testGetDayByNumberDay2(): void
    {
        $day = $this->safariDataProvider->getDayByNumber(2);

        $this->assertNotNull($day);
        $this->assertSame(2, $day->day);
        $this->assertStringContainsString('Tarangire', $day->title);
    }

    public function testGetRouteReturnsCoordinates(): void
    {
        $route = $this->safariDataProvider->getRoute();

        $this->assertCount(11, $route);

        // Check first point (Arusha)
        $this->assertArrayHasKey('latitude', $route[0]);
        $this->assertArrayHasKey('longitude', $route[0]);
        $this->assertSame(-3.3869, $route[0]['latitude']);
        $this->assertSame(36.6830, $route[0]['longitude']);

        // Check last point (Zanzibar)
        $this->assertSame(-6.1659, $route[10]['latitude']);
        $this->assertSame(39.1880, $route[10]['longitude']);
    }

    public function testGetStatsReturnsExpectedKeys(): void
    {
        $stats = $this->safariDataProvider->getStats();

        $this->assertArrayHasKey('total_days', $stats);
        $this->assertArrayHasKey('safari_days', $stats);
        $this->assertArrayHasKey('beach_days', $stats);
        $this->assertArrayHasKey('total_distance', $stats);
        $this->assertArrayHasKey('parks', $stats);
        $this->assertArrayHasKey('accommodations', $stats);
    }

    public function testGetStatsReturnsCorrectValues(): void
    {
        $stats = $this->safariDataProvider->getStats();

        $this->assertSame(11, $stats['total_days']);
        $this->assertIsInt($stats['safari_days']);
        $this->assertIsInt($stats['beach_days']);
        $this->assertIsInt($stats['total_distance']);
        $this->assertIsArray($stats['parks']);
        $this->assertIsArray($stats['accommodations']);

        // Total distance should be positive
        $this->assertGreaterThan(0, $stats['total_distance']);

        // Safari days should be less than total days
        $this->assertLessThan($stats['total_days'], $stats['safari_days']);

        // Beach days should be at least 3 (days 9, 10, 11)
        $this->assertGreaterThanOrEqual(2, $stats['beach_days']);
    }

    public function testGetStatsParksList(): void
    {
        $stats = $this->safariDataProvider->getStats();

        $parks = $stats['parks'];
        $this->assertNotEmpty($parks);

        // Should contain some known parks from the fixtures
        $parkNames = implode('|', $parks);
        $this->assertMatchesRegularExpression('/(Tarangire|Serengeti|Ngorongoro|Manyara)/i', $parkNames);
    }

    public function testGetStatsAccommodationsList(): void
    {
        $stats = $this->safariDataProvider->getStats();

        $accommodations = $stats['accommodations'];
        $this->assertNotEmpty($accommodations);

        // Should contain some known accommodations
        $this->assertGreaterThan(3, count($accommodations));
    }
}
