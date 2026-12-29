<?php

declare(strict_types=1);

namespace Tworism\Services;

use MODX\Revolution\modResource;
use MODX\Revolution\modX;
use PDO;

final class CatalogService
{
    public function __construct(
        private readonly modX $modx,
        private readonly LocaleService $locale
    ) {
    }

    /**
     * Batch-loads all published child resources of a container alias in the active context
     * along with all their TV values in a single SQL query (zero N+1 queries).
     *
     * @param array<string, mixed> $filters
     * @return array<int, array<string, mixed>>
     */
    public function getItems(string $containerAlias, array $filters = [], ?string $contextKey = null): array
    {
        $ctx = $contextKey ?? ($this->modx->context?->get('key') ?: 'web');
        $parent = $this->modx->getObject(modResource::class, [
            'context_key' => $ctx,
            'alias' => $containerAlias,
            'published' => 1,
            'deleted' => 0,
        ]);

        if (!$parent) {
            return [];
        }

        $q = $this->modx->newQuery(modResource::class);
        $q->where([
            'context_key' => $ctx,
            'parent' => $parent->get('id'),
            'published' => 1,
            'deleted' => 0,
            'hidemenu' => 0,
        ]);
        $q->sortby('menuindex', 'ASC');

        /** @var modResource[] $resources */
        $resources = $this->modx->getCollection(modResource::class, $q);
        if (!$resources) {
            return [];
        }

        $ids = array_map(static fn (modResource $r): int => (int) $r->get('id'), $resources);
        $tvMap = $this->batchLoadTvs($ids);

        $items = [];
        foreach ($resources as $res) {
            $id = (int) $res->get('id');
            $tvs = $tvMap[$id] ?? [];
            $item = $this->hydrateItem($res, $tvs, $containerAlias);

            if (!$this->matchesFilters($item, $filters)) {
                continue;
            }
            $items[] = $item;
        }

        $items = $this->sortItems($items, (string) ($filters['sort'] ?? 'popular'));

        $limit = isset($filters['limit']) ? (int) $filters['limit'] : 0;
        $offset = isset($filters['offset']) ? max(0, (int) $filters['offset']) : 0;
        if ($limit > 0) {
            $items = array_slice($items, $offset, $limit);
        }

        return $items;
    }

    /**
     * Load a single resource hydrated with its TVs and decoded MIGX JSON arrays.
     *
     * @return array<string, mixed>
     */
    public function getDetail(modResource $res, string $type = 'page'): array
    {
        $id = (int) $res->get('id');
        $tvMap = $this->batchLoadTvs([$id]);
        return $this->hydrateItem($res, $tvMap[$id] ?? [], $type);
    }

    /**
     * Search across destinations, hotels, guides, and activities in the current context.
     *
     * @param array<string, mixed> $params
     * @return array{total: int, destinations: array<int, array<string, mixed>>, hotels: array<int, array<string, mixed>>, guides: array<int, array<string, mixed>>, activities: array<int, array<string, mixed>>}
     */
    public function searchAll(array $params, ?string $contextKey = null): array
    {
        $query = trim((string) ($params['location'] ?? $params['q'] ?? ''));
        $activity = trim((string) ($params['activity'] ?? 'All'));
        $region = trim((string) ($params['region'] ?? 'all'));

        $baseFilter = [
            'q' => $query,
            'activity' => $activity,
            'region' => $region,
        ];

        $destinations = $this->getItems('destinations', $baseFilter, $contextKey);
        $hotels = $this->getItems('hotels', ['q' => $query, 'region' => $region], $contextKey);
        $guides = $this->getItems('guides', ['q' => $query], $contextKey);
        $activities = $this->getItems('activities', ['q' => $query !== '' ? $query : ($activity !== 'All' ? $activity : '')], $contextKey);

        return [
            'total' => count($destinations) + count($hotels) + count($guides) + count($activities),
            'destinations' => $destinations,
            'hotels' => $hotels,
            'guides' => $guides,
            'activities' => $activities,
        ];
    }

    /**
     * Batch-loads all Template Variables for a set of resource IDs in one SQL query.
     *
     * @param int[] $resourceIds
     * @return array<int, array<string, string>>
     */
    private function batchLoadTvs(array $resourceIds): array
    {
        if ($resourceIds === []) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($resourceIds), '?'));
        $prefix = $this->modx->getOption('table_prefix', null, 'modx_');
        $sql = "SELECT cv.contentid, tv.name, cv.value
                FROM {$prefix}site_tmplvar_contentvalues cv
                INNER JOIN {$prefix}site_tmplvars tv ON tv.id = cv.tmplvarid
                WHERE cv.contentid IN ({$placeholders})";

        $stmt = $this->modx->prepare($sql);
        if (!$stmt || !$stmt->execute(array_values($resourceIds))) {
            return [];
        }

        $result = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $cid = (int) $row['contentid'];
            $result[$cid][(string) $row['name']] = (string) $row['value'];
        }

        return $result;
    }

    /**
     * @param array<string, string> $tvs
     * @return array<string, mixed>
     */
    private function hydrateItem(modResource $res, array $tvs, string $type): array
    {
        $rawTags = trim($tvs['card_tags'] ?? '');
        $tags = $rawTags !== '' ? array_values(array_filter(array_map('trim', explode(',', $rawTags)))) : [];

        $heroImg = $tvs['hero_image'] ?? '/assets/templates/2rism/image/popular/img.webp';
        if ($heroImg !== '' && !str_contains($heroImg, '?')) {
            $heroImg .= '?v=2';
        }

        return [
            'id' => (int) $res->get('id'),
            'alias' => (string) $res->get('alias'),
            'type' => $type,
            'pagetitle' => (string) $res->get('pagetitle'),
            'longtitle' => (string) ($res->get('longtitle') ?: $res->get('pagetitle')),
            'description' => (string) $res->get('description'),
            'introtext' => (string) $res->get('introtext'),
            'content' => (string) $res->get('content'),
            'url' => $this->locale->buildResourcePath($res),
            'image' => $heroImg,
            'price_usd' => (int) ($tvs['price_usd'] ?? 0),
            'rating' => (float) ($tvs['rating'] ?? 4.8),
            'reviews_count' => (int) ($tvs['reviews_count'] ?? 0),
            'region' => strtolower(trim($tvs['region'] ?? 'usa')),
            'country' => (string) ($tvs['country'] ?? ''),
            'location_label' => (string) ($tvs['location_label'] ?? ''),
            'duration' => (string) ($tvs['duration'] ?? ''),
            'badge' => (string) ($tvs['badge'] ?? ''),
            'perk' => (string) ($tvs['perk'] ?? ''),
            'activity_type' => (string) ($tvs['activity_type'] ?? 'Culture'),
            'author_name' => (string) ($tvs['author_name'] ?? '2rism Editorial'),
            'read_time' => (string) ($tvs['read_time'] ?? '5 min read'),
            'exp_count' => (string) ($tvs['exp_count'] ?? ''),
            'tags' => $tags,
            'amenities' => $this->decodeMigx($tvs['amenities_migx'] ?? ''),
            'itinerary' => $this->decodeMigx($tvs['itinerary_migx'] ?? ''),
            'stats' => $this->decodeMigx($tvs['stats_migx'] ?? ''),
            'seo_noindex' => ($tvs['seo_noindex'] ?? '0') === '1',
            'linked_resource_id' => (int) ($tvs['linked_resource_id'] ?? 0),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function decodeMigx(string $json): array
    {
        if (trim($json) === '') {
            return [];
        }
        $decoded = json_decode($json, true);
        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @param array<string, mixed> $item
     * @param array<string, mixed> $filters
     */
    private function matchesFilters(array $item, array $filters): bool
    {
        $region = strtolower(trim((string) ($filters['region'] ?? 'all')));
        if ($region !== '' && $region !== 'all' && $item['region'] !== $region) {
            return false;
        }

        $activity = trim((string) ($filters['activity'] ?? 'All'));
        if ($activity !== '' && strcasecmp($activity, 'All') !== 0) {
            if (stripos($item['activity_type'], $activity) === false && stripos(implode(' ', $item['tags']), $activity) === false) {
                return false;
            }
        }

        $maxPrice = isset($filters['max_price']) ? (int) $filters['max_price'] : 0;
        if ($maxPrice > 0 && $item['price_usd'] > $maxPrice) {
            return false;
        }

        $minRating = isset($filters['min_rating']) ? (float) $filters['min_rating'] : 0.0;
        if ($minRating > 0 && $item['rating'] < $minRating) {
            return false;
        }

        $q = mb_strtolower(trim((string) ($filters['q'] ?? '')), 'UTF-8');
        if ($q !== '') {
            $haystack = mb_strtolower(implode(' ', [
                $item['pagetitle'],
                $item['longtitle'],
                $item['introtext'],
                $item['country'],
                $item['location_label'],
                $item['region'],
                $item['badge'],
                $item['perk'],
                $item['activity_type'],
                implode(' ', $item['tags']),
            ]), 'UTF-8');
            if (!str_contains($haystack, $q)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param array<int, array<string, mixed>> $items
     * @return array<int, array<string, mixed>>
     */
    private function sortItems(array $items, string $sort): array
    {
        if ($sort === 'price_asc') {
            usort($items, static fn (array $a, array $b): int => $a['price_usd'] <=> $b['price_usd']);
        } elseif ($sort === 'price_desc') {
            usort($items, static fn (array $a, array $b): int => $b['price_usd'] <=> $a['price_usd']);
        } elseif ($sort === 'rating') {
            usort($items, static fn (array $a, array $b): int => $b['rating'] <=> $a['rating']);
        }
        return $items;
    }
}
