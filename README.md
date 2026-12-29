# 2rism Travel Platform — MODX Revolution 3 (EN / RU)

Multi-page bilingual travel platform built on **MODX Revolution 3.2.5**, **PHP 8.2 (OOP, PSR-4)**, **pdoTools 3 (Fenom file templates)**, and **MIGX 3**.

## Architecture Highlights

- **File-Based Fenom Templates (`core/elements/`)**: All templates, chunks, snippets, and plugins are stored in Git as static files using Fenom template inheritance (`{extends 'file:templates/base.tpl'}`).
- **Bilingual EN / RU Contexts (`web` + `ru`)**: Custom `TworismRouter` plugin (`OnHandleRequest`) routes `/` (EN) and `/ru/` (RU) with cross-linked resources (`linked_resource_id` TV), automatic `<link rel="alternate" hreflang="en|ru|x-default">`, and bilingual XML sitemap (`/sitemap.xml`).
- **Zero N+1 TV Queries**: `CatalogService` batch-loads Template Variables across resource collections in a single prepared SQL query.
- **MIGX Structured Content**: Hotel amenities (`amenities_migx`), day-by-day & timed itineraries (`itinerary_migx`), and company metrics (`stats_migx`).
- **JSON REST API (`/api/v1/*`)**: CSRF-protected endpoints for Hotel Bookings (`POST /api/v1/booking` with authoritative server-side price calculation), Contact Inquiries (`POST /api/v1/contact`), Newsletter (`POST /api/v1/newsletter`), Reviews (`POST /api/v1/comment`), AJAX Catalog Filtering (`GET /api/v1/catalog`), and cached Currency Rates (`GET /api/v1/rates` via MODX `modCacheManager`).
- **Technical SEO & Schema.org JSON-LD**: Automatic structured data (`WebSite`, `TravelAgency`, `Hotel`, `TouristDestination`, `Article`, `BreadcrumbList`), canonical tags, OpenGraph, and `noindex, follow` on search/filtered pages.
- **Custom Manager Dashboard Widget**: Real-time overview of hotel bookings, contact inquiries, and newsletter subscribers directly in `/manager/`.

## Quick Start (Docker)

```bash
docker compose up -d --build
```

- **Site (EN):** `http://localhost:8090/`
- **Site (RU):** `http://localhost:8090/ru/`
- **MODX Manager:** `http://localhost:8090/manager/` (`admin` / `Admin2rism!2026`)
- **XML Sitemap:** `http://localhost:8090/sitemap.xml`
