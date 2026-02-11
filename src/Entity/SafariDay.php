<?php

namespace App\Entity;

use App\Repository\SafariDayRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SafariDayRepository::class)]
class SafariDay
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    public function __construct(
        #[ORM\Column]
        public int $day = 0,

        #[ORM\Column(length: 255)]
        public string $title = '',

        #[ORM\Column(type: Types::TEXT)]
        public string $description = '',

        #[ORM\Column]
        public float $latitude = 0.0,

        #[ORM\Column]
        public float $longitude = 0.0,

        #[ORM\Column]
        public int $distance = 0,

        #[ORM\Column(length: 255)]
        public string $duration = '',

        #[ORM\Column(type: Types::TEXT, nullable: true)]
        public ?string $accommodation = null,

        #[ORM\Column(type: Types::TEXT, nullable: true)]
        public ?string $accommodationDescription = null,

        #[ORM\Column(type: Types::JSON)]
        public array $activities = [],

        #[ORM\Column(type: Types::JSON)]
        public array $wildlife = [],

        #[ORM\Column(type: Types::JSON)]
        public array $highlights = [],

        #[ORM\Column(length: 255, nullable: true)]
        public ?string $parkName = null,

        #[ORM\Column(type: Types::TEXT, nullable: true)]
        public ?string $parkDescription = null,

        #[ORM\Column(nullable: true)]
        public ?float $nextLatitude = null,

        #[ORM\Column(nullable: true)]
        public ?float $nextLongitude = null,

        #[ORM\Column(type: Types::JSON)]
        public array $images = [],
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'day' => $this->day,
            'title' => $this->title,
            'description' => $this->description,
            'location' => [
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
            ],
            'travel' => [
                'distance' => $this->distance,
                'duration' => $this->duration,
            ],
            'accommodation' => $this->accommodation,
            'accommodationDescription' => $this->accommodationDescription,
            'activities' => $this->activities,
            'wildlife' => $this->wildlife,
            'highlights' => $this->highlights,
            'park' => $this->parkName ? [
                'name' => $this->parkName,
                'description' => $this->parkDescription,
            ] : null,
            'next' => ($this->nextLatitude !== null && $this->nextLongitude !== null) ? [
                'latitude' => $this->nextLatitude,
                'longitude' => $this->nextLongitude,
            ] : null,
            'images' => $this->images,
        ];
    }
}
