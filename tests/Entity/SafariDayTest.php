<?php

namespace App\Tests\Entity;

use App\Entity\SafariDay;
use PHPUnit\Framework\TestCase;

class SafariDayTest extends TestCase
{
    public function testCanCreateSafariDayWithAllProperties(): void
    {
        $safariDay = new SafariDay(
            day: 1,
            title: 'Test Day',
            description: 'Test Description',
            latitude: -3.3869,
            longitude: 36.6830,
            distance: 45,
            duration: '50 min',
            accommodation: 'Test Lodge',
            accommodationDescription: 'Test Lodge Description',
            activities: ['Activity 1', 'Activity 2'],
            wildlife: ['Lion', 'Elephant'],
            highlights: ['Highlight 1', 'Highlight 2'],
            parkName: 'Test Park',
            parkDescription: 'Test Park Description',
            nextLatitude: -4.0500,
            nextLongitude: 36.0000,
        );

        $this->assertSame(1, $safariDay->day);
        $this->assertSame('Test Day', $safariDay->title);
        $this->assertSame('Test Description', $safariDay->description);
        $this->assertSame(-3.3869, $safariDay->latitude);
        $this->assertSame(36.6830, $safariDay->longitude);
        $this->assertSame(45, $safariDay->distance);
        $this->assertSame('50 min', $safariDay->duration);
        $this->assertSame('Test Lodge', $safariDay->accommodation);
        $this->assertSame('Test Lodge Description', $safariDay->accommodationDescription);
        $this->assertSame(['Activity 1', 'Activity 2'], $safariDay->activities);
        $this->assertSame(['Lion', 'Elephant'], $safariDay->wildlife);
        $this->assertSame(['Highlight 1', 'Highlight 2'], $safariDay->highlights);
        $this->assertSame('Test Park', $safariDay->parkName);
        $this->assertSame('Test Park Description', $safariDay->parkDescription);
        $this->assertSame(-4.0500, $safariDay->nextLatitude);
        $this->assertSame(36.0000, $safariDay->nextLongitude);
    }

    public function testToArrayReturnsCorrectFormat(): void
    {
        $safariDay = new SafariDay(
            day: 2,
            title: 'Tarangire',
            description: 'Safari day description',
            latitude: -4.0500,
            longitude: 36.0000,
            distance: 120,
            duration: '2h',
            accommodation: 'Maweninga Camp',
            accommodationDescription: 'Camp description',
            activities: ['Safari', 'Sunset viewing'],
            wildlife: ['Elephants', 'Antelopes'],
            highlights: ['Baobab trees', 'River Tarangire'],
            parkName: 'Tarangire National Park',
            parkDescription: 'Park established in 1970',
            nextLatitude: -3.5333,
            nextLongitude: 35.8333,
        );

        $array = $safariDay->toArray();

        $this->assertIsArray($array);
        $this->assertArrayHasKey('id', $array);
        $this->assertArrayHasKey('day', $array);
        $this->assertArrayHasKey('title', $array);
        $this->assertArrayHasKey('description', $array);
        $this->assertArrayHasKey('location', $array);
        $this->assertArrayHasKey('travel', $array);
        $this->assertArrayHasKey('accommodation', $array);
        $this->assertArrayHasKey('accommodationDescription', $array);
        $this->assertArrayHasKey('activities', $array);
        $this->assertArrayHasKey('wildlife', $array);
        $this->assertArrayHasKey('highlights', $array);
        $this->assertArrayHasKey('park', $array);
        $this->assertArrayHasKey('next', $array);

        $this->assertSame(2, $array['day']);
        $this->assertSame('Tarangire', $array['title']);

        $this->assertIsArray($array['location']);
        $this->assertSame(-4.0500, $array['location']['latitude']);
        $this->assertSame(36.0000, $array['location']['longitude']);

        $this->assertIsArray($array['travel']);
        $this->assertSame(120, $array['travel']['distance']);
        $this->assertSame('2h', $array['travel']['duration']);

        $this->assertIsArray($array['park']);
        $this->assertSame('Tarangire National Park', $array['park']['name']);
        $this->assertSame('Park established in 1970', $array['park']['description']);

        $this->assertIsArray($array['next']);
        $this->assertSame(-3.5333, $array['next']['latitude']);
        $this->assertSame(35.8333, $array['next']['longitude']);
    }

    public function testToArrayWithNullableFields(): void
    {
        $safariDay = new SafariDay(
            day: 11,
            title: 'Departure',
            description: 'Final day',
            latitude: -6.1659,
            longitude: 39.1880,
            distance: 0,
            duration: '0',
            accommodation: null,
            accommodationDescription: null,
            activities: [],
            wildlife: [],
            highlights: [],
            parkName: null,
            parkDescription: null,
            nextLatitude: null,
            nextLongitude: null,
        );

        $array = $safariDay->toArray();

        $this->assertNull($array['accommodation']);
        $this->assertNull($array['accommodationDescription']);
        $this->assertNull($array['park']);
        $this->assertNull($array['next']);
        $this->assertSame([], $array['activities']);
        $this->assertSame([], $array['wildlife']);
        $this->assertSame([], $array['highlights']);
    }

    public function testDefaultValues(): void
    {
        $safariDay = new SafariDay();

        $this->assertSame(0, $safariDay->day);
        $this->assertSame('', $safariDay->title);
        $this->assertSame('', $safariDay->description);
        $this->assertSame(0.0, $safariDay->latitude);
        $this->assertSame(0.0, $safariDay->longitude);
        $this->assertSame(0, $safariDay->distance);
        $this->assertSame('', $safariDay->duration);
        $this->assertNull($safariDay->accommodation);
        $this->assertNull($safariDay->accommodationDescription);
        $this->assertSame([], $safariDay->activities);
        $this->assertSame([], $safariDay->wildlife);
        $this->assertSame([], $safariDay->highlights);
        $this->assertNull($safariDay->parkName);
        $this->assertNull($safariDay->parkDescription);
        $this->assertNull($safariDay->nextLatitude);
        $this->assertNull($safariDay->nextLongitude);
    }

    public function testGetIdReturnsNull(): void
    {
        $safariDay = new SafariDay();

        // ID should be null until persisted to database
        $this->assertNull($safariDay->getId());
    }
}
