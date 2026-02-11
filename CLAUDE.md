# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

SafariMap is a Symfony 7.2 web application for mapping and displaying safari day itineraries (Tanzania). It stores daily safari stops with geolocation data, activities, wildlife sightings, and travel logistics.

## Tech Stack

- **PHP 8.4**, **Symfony 7.2**
- **Doctrine ORM 3** with attribute mappings (`src/Entity/`)
- **PostgreSQL 16** (via Docker Compose)
- **AssetMapper** (no Webpack/Node) with Stimulus and Turbo (Hotwire)
- **Twig** templates
- **PHPUnit 12** for testing

## Common Commands

```bash
# Start services (PostgreSQL, Mailpit)
docker compose up -d

# Symfony console
php bin/console

# Run dev server
symfony serve

# Run all tests
php bin/phpunit

# Run a single test file
php bin/phpunit tests/Path/To/TestFile.php

# Run a single test method
php bin/phpunit --filter testMethodName

# Doctrine migrations
php bin/console doctrine:migrations:migrate
php bin/console doctrine:migrations:diff
php bin/console make:migration

# Clear cache
php bin/console cache:clear

# Debug routes
php bin/console debug:router

# Asset mapper
php bin/console debug:asset-map
php bin/console importmap:require <package>
```

## Architecture

- **Entity layer**: `src/Entity/` — Doctrine entities with PHP 8 attributes for ORM mapping. Core entity is `SafariDay` (day number, title, description, lat/lng coordinates, distance, duration, accommodation, activities, wildlife, highlights, and optional next-stop coordinates).
- **Repository layer**: `src/Repository/` — Doctrine `ServiceEntityRepository` classes.
- **Routing**: Attribute-based routing configured in `config/routes.yaml`, controllers go in `src/Controller/`.
- **Templates**: `templates/` — Twig templates extending `base.html.twig`.
- **Frontend**: `assets/` — JavaScript via Stimulus controllers, CSS in `assets/styles/`, importmap in `importmap.php`.
- **Config**: `config/packages/` — Symfony bundle configs (YAML). Environment-specific overrides via `when@test`, `when@prod` blocks.

## Database

PostgreSQL connection configured via `DATABASE_URL` env var. Docker Compose provides the database service. Test environment appends `_test` suffix to the database name.

## Environment Files

- `.env` — Default values (committed)
- `.env.dev` — Dev-specific overrides (committed)
- `.env.test` — Test-specific overrides (committed)
- `.env.local` — Local overrides (gitignored)
