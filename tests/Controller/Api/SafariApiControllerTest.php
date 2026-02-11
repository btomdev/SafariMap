<?php

namespace App\Tests\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class SafariApiControllerTest extends WebTestCase
{
    public function testGetDaysReturns200(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/safari/days');

        $this->assertResponseIsSuccessful();
        $this->assertResponseStatusCodeSame(200);
    }

    public function testGetDaysReturnsJsonArray(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/safari/days');

        $this->assertResponseHeaderSame('Content-Type', 'application/json');

        $data = json_decode($client->getResponse()->getContent(), true);

        $this->assertIsArray($data);
        $this->assertArrayHasKey('success', $data);
        $this->assertArrayHasKey('data', $data);
        $this->assertArrayHasKey('meta', $data);
        $this->assertTrue($data['success']);
    }

    public function testGetDaysReturns11Days(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/safari/days');

        $data = json_decode($client->getResponse()->getContent(), true);

        $this->assertCount(11, $data['data']);
    }

    public function testGetDaysDataStructure(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/safari/days');

        $data = json_decode($client->getResponse()->getContent(), true);
        $firstDay = $data['data'][0];

        // Verify structure of each day
        $this->assertArrayHasKey('id', $firstDay);
        $this->assertArrayHasKey('day', $firstDay);
        $this->assertArrayHasKey('title', $firstDay);
        $this->assertArrayHasKey('description', $firstDay);
        $this->assertArrayHasKey('location', $firstDay);
        $this->assertArrayHasKey('travel', $firstDay);
        $this->assertArrayHasKey('accommodation', $firstDay);
        $this->assertArrayHasKey('activities', $firstDay);
        $this->assertArrayHasKey('wildlife', $firstDay);
        $this->assertArrayHasKey('highlights', $firstDay);

        // Verify nested structures
        $this->assertArrayHasKey('latitude', $firstDay['location']);
        $this->assertArrayHasKey('longitude', $firstDay['location']);
        $this->assertArrayHasKey('distance', $firstDay['travel']);
        $this->assertArrayHasKey('duration', $firstDay['travel']);
    }

    public function testGetDaysMetaStructure(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/safari/days');

        $data = json_decode($client->getResponse()->getContent(), true);
        $meta = $data['meta'];

        $this->assertArrayHasKey('total_days', $meta);
        $this->assertArrayHasKey('safari_days', $meta);
        $this->assertArrayHasKey('beach_days', $meta);
        $this->assertArrayHasKey('total_distance', $meta);
        $this->assertArrayHasKey('parks', $meta);
        $this->assertArrayHasKey('accommodations', $meta);

        $this->assertSame(11, $meta['total_days']);
    }

    public function testGetDayByNumberReturns200(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/safari/day/1');

        $this->assertResponseIsSuccessful();
        $this->assertResponseStatusCodeSame(200);
    }

    public function testGetDayByNumberReturnsCorrectDay(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/safari/day/1');

        $data = json_decode($client->getResponse()->getContent(), true);

        $this->assertTrue($data['success']);
        $this->assertArrayHasKey('data', $data);
        $this->assertSame(1, $data['data']['day']);
        $this->assertStringContainsString('Arusha', $data['data']['title']);
    }

    public function testGetDayByNumberDay2(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/safari/day/2');

        $data = json_decode($client->getResponse()->getContent(), true);

        $this->assertTrue($data['success']);
        $this->assertSame(2, $data['data']['day']);
        $this->assertStringContainsString('Tarangire', $data['data']['title']);
    }

    public function testGetDayByNumberReturns404ForInvalidDay(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/safari/day/99');

        $this->assertResponseStatusCodeSame(404);

        $data = json_decode($client->getResponse()->getContent(), true);

        $this->assertFalse($data['success']);
        $this->assertArrayHasKey('error', $data);
        $this->assertSame('Safari day not found', $data['error']);
    }

    public function testGetDayByNumberReturns404ForDay0(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/safari/day/0');

        $this->assertResponseStatusCodeSame(404);
    }

    public function testGetRouteReturns200(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/safari/route');

        $this->assertResponseIsSuccessful();
        $this->assertResponseStatusCodeSame(200);
    }

    public function testGetRouteReturnsCoordinates(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/safari/route');

        $data = json_decode($client->getResponse()->getContent(), true);

        $this->assertTrue($data['success']);
        $this->assertArrayHasKey('data', $data);
        $this->assertCount(11, $data['data']);

        // Verify first coordinate
        $firstPoint = $data['data'][0];
        $this->assertArrayHasKey('latitude', $firstPoint);
        $this->assertArrayHasKey('longitude', $firstPoint);
        $this->assertIsFloat($firstPoint['latitude']);
        $this->assertIsFloat($firstPoint['longitude']);
    }

    public function testGetStatsReturns200(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/safari/stats');

        $this->assertResponseIsSuccessful();
        $this->assertResponseStatusCodeSame(200);
    }

    public function testGetStatsReturnsExpectedKeys(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/safari/stats');

        $data = json_decode($client->getResponse()->getContent(), true);

        $this->assertTrue($data['success']);
        $this->assertArrayHasKey('data', $data);

        $stats = $data['data'];
        $this->assertArrayHasKey('total_days', $stats);
        $this->assertArrayHasKey('safari_days', $stats);
        $this->assertArrayHasKey('beach_days', $stats);
        $this->assertArrayHasKey('total_distance', $stats);
        $this->assertArrayHasKey('parks', $stats);
        $this->assertArrayHasKey('accommodations', $stats);
    }

    public function testGetStatsReturnsValidValues(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/safari/stats');

        $data = json_decode($client->getResponse()->getContent(), true);
        $stats = $data['data'];

        $this->assertSame(11, $stats['total_days']);
        $this->assertIsInt($stats['safari_days']);
        $this->assertIsInt($stats['beach_days']);
        $this->assertIsInt($stats['total_distance']);
        $this->assertIsArray($stats['parks']);
        $this->assertIsArray($stats['accommodations']);

        $this->assertGreaterThan(0, $stats['total_distance']);
    }

    public function testAllEndpointsReturnJson(): void
    {
        $client = static::createClient();

        $endpoints = [
            '/api/safari/days',
            '/api/safari/day/1',
            '/api/safari/route',
            '/api/safari/stats',
        ];

        foreach ($endpoints as $endpoint) {
            $client->request('GET', $endpoint);
            $this->assertResponseHeaderSame('Content-Type', 'application/json');
        }
    }
}
