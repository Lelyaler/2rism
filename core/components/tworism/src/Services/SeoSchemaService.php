<?php

declare(strict_types=1);

namespace Tworism\Services;

use MODX\Revolution\modResource;
use MODX\Revolution\modX;

final class SeoSchemaService
{
    public function __construct(
        private readonly modX $modx,
        private readonly LocaleService $locale,
        private readonly CatalogService $catalog
    ) {
    }

    /**
     * Renders complete technical SEO head markup:
     * canonical, robots (noindex on filtered/search), hreflang (en/ru/x-default), OpenGraph, and Schema.org JSON-LD.
     */
    public function renderHeadTags(?modResource $res = null): string
    {
        $resource = $res ?? $this->modx->resource;
        if (!$resource) {
            return '';
        }

        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8090';
        $origin = $scheme . '://' . $host;

        $langLinks = $this->locale->getLanguageLinks($resource);
        $currentPath = $langLinks['current_lang'] === 'ru' ? $langLinks['ru_url'] : $langLinks['en_url'];
        $canonical = $origin . $currentPath;

        $resId = (int) $resource->get('id');
        $alias = (string) $resource->get('alias');
        $hasFilterParams = !empty($_GET['s']) || !empty($_GET['location']) || !empty($_GET['region']) || !empty($_GET['max_price']) || !empty($_GET['sort']);
        $tvNoindex = $this->locale->getRawTvValue($resId, 'seo_noindex') === '1';
        $isNoindex = $tvNoindex || $alias === 'search' || $alias === 'my-trips' || $alias === '404' || $hasFilterParams;

        $title = (string) ($resource->get('longtitle') ?: $resource->get('pagetitle'));
        $desc = (string) ($resource->get('description') ?: $resource->get('introtext'));
        $image = $this->locale->getRawTvValue($resId, 'hero_image') ?: '/assets/templates/2rism/image/header/AdobeStock_251238249 1.webp';
        $imageAbs = str_starts_with($image, 'http') ? $image : $origin . '/' . ltrim($image, '/');
        $ogLocale = $this->locale->t('og_locale');

        $out = [];
        $out[] = '<link rel="canonical" href="' . tworism_esc($canonical) . '">';
        $out[] = '<meta name="robots" content="' . ($isNoindex ? 'noindex, follow' : 'index, follow') . '">';
        $out[] = '<link rel="alternate" hreflang="en" href="' . tworism_esc($origin . $langLinks['en_url']) . '">';
        $out[] = '<link rel="alternate" hreflang="ru" href="' . tworism_esc($origin . $langLinks['ru_url']) . '">';
        $out[] = '<link rel="alternate" hreflang="x-default" href="' . tworism_esc($origin . $langLinks['en_url']) . '">';
        $out[] = '<meta property="og:type" content="' . ($this->detectSchemaType($resource) === 'Article' ? 'article' : 'website') . '">';
        $out[] = '<meta property="og:title" content="' . tworism_esc($title) . '">';
        $out[] = '<meta property="og:description" content="' . tworism_esc($desc) . '">';
        $out[] = '<meta property="og:url" content="' . tworism_esc($canonical) . '">';
        $out[] = '<meta property="og:image" content="' . tworism_esc($imageAbs) . '">';
        $out[] = '<meta property="og:locale" content="' . tworism_esc($ogLocale) . '">';

        $schemas = $this->buildSchemas($resource, $origin, $canonical, $imageAbs);
        foreach ($schemas as $schema) {
            $json = json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
            if ($json !== false) {
                $out[] = "<script type=\"application/ld+json\">\n{$json}\n</script>";
            }
        }

        return implode("\n   ", $out);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildSchemas(modResource $res, string $origin, string $canonical, string $imageAbs): array
    {
        $schemas = [];
        $type = $this->detectSchemaType($res);
        $detail = $this->catalog->getDetail($res, $type);
        $ctx = (string) $res->get('context_key');
        $searchPath = ($ctx === 'ru' ? '/ru' : '') . '/search/?location={search_term_string}';

        if ($type === 'Home') {
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                'name' => '2rism Travel Platform',
                'url' => $canonical,
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => $origin . $searchPath,
                    'query-input' => 'required name=search_term_string',
                ],
            ];
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'TravelAgency',
                'name' => '2rism Travel Agency',
                'url' => $origin . '/',
                'logo' => $origin . '/assets/templates/2rism/image/header/logo.svg',
            ];
        } elseif ($type === 'Hotel') {
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'Hotel',
                'name' => $detail['pagetitle'],
                'description' => $detail['description'] ?: $detail['introtext'],
                'image' => $imageAbs,
                'url' => $canonical,
                'priceRange' => '$' . $detail['price_usd'] . ' / night',
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => $detail['location_label'],
                ],
                'aggregateRating' => [
                    '@type' => 'AggregateRating',
                    'ratingValue' => (string) $detail['rating'],
                    'reviewCount' => (string) max(12, $detail['reviews_count']),
                ],
            ];
        } elseif ($type === 'Destination') {
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'TouristDestination',
                'name' => $detail['pagetitle'],
                'description' => $detail['description'] ?: $detail['introtext'],
                'image' => $imageAbs,
                'url' => $canonical,
                'touristType' => $detail['tags'],
            ];
        } elseif ($type === 'Article') {
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'Article',
                'headline' => $detail['pagetitle'],
                'description' => $detail['description'] ?: $detail['introtext'],
                'image' => $imageAbs,
                'author' => [
                    '@type' => 'Person',
                    'name' => $detail['author_name'],
                ],
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => '2rism Travel Agency',
                ],
                'mainEntityOfPage' => $canonical,
            ];
        }

        // BreadcrumbList for all non-home pages
        if ($type !== 'Home') {
            $crumbs = $this->buildBreadcrumbItems($res, $origin);
            if (count($crumbs) > 1) {
                $schemas[] = [
                    '@context' => 'https://schema.org',
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => $crumbs,
                ];
            }
        }

        return $schemas;
    }

    private function detectSchemaType(modResource $res): string
    {
        $ctx = (string) $res->get('context_key');
        $siteStart = (int) $this->modx->getContext($ctx)?->getOption('site_start', 1);
        if ((int) $res->get('id') === $siteStart) {
            return 'Home';
        }

        $parent = $res->getOne('Parent');
        $parentAlias = $parent ? (string) $parent->get('alias') : '';
        return match ($parentAlias) {
            'hotels' => 'Hotel',
            'destinations' => 'Destination',
            'guides' => 'Article',
            default => 'WebPage',
        };
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildBreadcrumbItems(modResource $res, string $origin): array
    {
        $ctx = (string) $res->get('context_key');
        $homePath = $ctx === 'ru' ? '/ru/' : '/';
        $items = [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => $this->locale->t('breadcrumbs_home'),
                'item' => $origin . $homePath,
            ],
        ];

        $chain = [];
        $current = $res;
        while ($current) {
            $chain[] = $current;
            $parentId = (int) $current->get('parent');
            $current = $parentId > 0 ? $this->modx->getObject(modResource::class, $parentId) : null;
        }
        $chain = array_reverse($chain);

        $pos = 2;
        foreach ($chain as $node) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $pos++,
                'name' => (string) $node->get('pagetitle'),
                'item' => $origin . $this->locale->buildResourcePath($node),
            ];
        }

        return $items;
    }
}
