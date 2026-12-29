<?php
/**
 * TworismBootstrap snippet — prepares strongly-typed context, locale, SEO,
 * navigation, currency, and page data placeholders for Fenom templates.
 */
declare(strict_types=1);

require_once MODX_CORE_PATH . 'components/tworism/bootstrap.php';

use MODX\Revolution\modResource;
use Tworism\Services\BookingService;
use Tworism\Services\CatalogService;
use Tworism\Services\CurrencyService;
use Tworism\Services\LocaleService;
use Tworism\Services\SeoSchemaService;

$locale = new LocaleService($modx);
$currency = new CurrencyService($modx);
$catalog = new CatalogService($modx, $locale);
$booking = new BookingService($modx, $currency);
$seo = new SeoSchemaService($modx, $locale, $catalog);

$res = $modx->resource;
$ctx = $res ? (string) $res->get('context_key') : ($modx->context?->get('key') ?: 'web');
$lang = $locale->getLang($ctx);
$prefix = $lang === 'ru' ? '/ru' : '';
$t = $locale->getStrings($lang);
$langLinks = $locale->getLanguageLinks($res);

// Build primary navigation from context structure
$currentUri = $res ? $locale->buildResourcePath($res) : '/';
$navItems = [
    ['label' => $t['nav_home'], 'url' => $prefix === '' ? '/' : $prefix . '/', 'key' => 'home'],
    ['label' => $t['nav_destinations'], 'url' => $prefix . '/destinations/', 'key' => 'destinations'],
    ['label' => $t['nav_hotels'], 'url' => $prefix . '/hotels/', 'key' => 'hotels'],
    ['label' => $t['nav_guides'], 'url' => $prefix . '/guides/', 'key' => 'guides'],
    ['label' => $t['nav_activities'], 'url' => $prefix . '/activities/', 'key' => 'activities'],
    ['label' => $t['nav_about'], 'url' => $prefix . '/about/', 'key' => 'about'],
    ['label' => $t['nav_contact'], 'url' => $prefix . '/contact/', 'key' => 'contact'],
];
foreach ($navItems as &$ni) {
    if ($ni['key'] === 'home') {
        $ni['active'] = ($currentUri === '/' || $currentUri === '/ru/');
    } else {
        $ni['active'] = str_starts_with($currentUri, $ni['url']);
    }
}
unset($ni);

// Build breadcrumbs chain
$breadcrumbs = [
    ['title' => $t['breadcrumbs_home'], 'url' => $prefix === '' ? '/' : $prefix . '/', 'current' => false],
];
if ($res) {
    $siteStart = (int) $modx->getContext($ctx)?->getOption('site_start', 1);
    if ((int) $res->get('id') !== $siteStart) {
        $chain = [];
        $cur = $res;
        while ($cur) {
            $chain[] = $cur;
            $pid = (int) $cur->get('parent');
            $cur = $pid > 0 ? $modx->getObject(modResource::class, $pid) : null;
        }
        $chain = array_reverse($chain);
        $lastIdx = count($chain) - 1;
        foreach ($chain as $idx => $node) {
            $breadcrumbs[] = [
                'title' => (string) $node->get('pagetitle'),
                'url' => $locale->buildResourcePath($node),
                'current' => $idx === $lastIdx,
            ];
        }
    }
}

$pageType = (string) ($scriptProperties['page'] ?? 'page');
$detail = $res ? $catalog->getDetail($res, $pageType) : [];

$data = [
    'lang' => $lang,
    'prefix' => $prefix,
    'csrf' => tworism_csrf_token(),
    't' => $t,
    'lang_links' => $langLinks,
    'seo_head' => $seo->renderHeadTags($res),
    'nav' => $navItems,
    'breadcrumbs' => $breadcrumbs,
    'currency' => $currency->getActiveCurrency(),
    'detail' => $detail,
    'my_trips_url' => $prefix . '/my-trips/',
    'search_url' => $prefix . '/search/',
];

if ($pageType === 'home') {
    $data['destinations'] = $catalog->getItems('destinations', ['limit' => 6], $ctx);
    $data['hotels'] = $catalog->getItems('hotels', ['limit' => 4], $ctx);
    $data['guides'] = $catalog->getItems('guides', ['limit' => 2], $ctx);
    $data['activities'] = $catalog->getItems('activities', ['limit' => 4], $ctx);
    $aboutRes = $modx->getObject(modResource::class, ['context_key' => $ctx, 'alias' => 'about', 'published' => 1]);
    $data['about'] = $aboutRes ? $catalog->getDetail($aboutRes, 'about') : [];
} elseif ($pageType === 'destinations') {
    $filters = [
        'region' => $_GET['region'] ?? 'all',
        'q' => $_GET['s'] ?? '',
        'sort' => $_GET['sort'] ?? 'popular',
    ];
    $data['filters'] = $filters;
    $data['items'] = $catalog->getItems('destinations', $filters, $ctx);
} elseif ($pageType === 'destination_detail') {
    $data['related_hotels'] = $catalog->getItems('hotels', ['limit' => 2], $ctx);
    $data['comments'] = $res ? $booking->getComments((int) $res->get('id')) : [];
} elseif ($pageType === 'hotels') {
    $filters = [
        'region' => $_GET['region'] ?? 'all',
        'q' => $_GET['s'] ?? '',
        'max_price' => $_GET['max_price'] ?? 0,
        'sort' => $_GET['sort'] ?? 'popular',
    ];
    $data['filters'] = $filters;
    $data['items'] = $catalog->getItems('hotels', $filters, $ctx);
} elseif ($pageType === 'hotel_detail') {
    $data['other_hotels'] = array_values(array_filter(
        $catalog->getItems('hotels', [], $ctx),
        static fn (array $h): bool => $h['id'] !== ($detail['id'] ?? 0)
    ));
    $data['comments'] = $res ? $booking->getComments((int) $res->get('id')) : [];
} elseif ($pageType === 'guides') {
    $data['items'] = $catalog->getItems('guides', [], $ctx);
} elseif ($pageType === 'guide_detail') {
    $data['comments'] = $res ? $booking->getComments((int) $res->get('id')) : [];
    $data['other_guides'] = array_values(array_filter(
        $catalog->getItems('guides', [], $ctx),
        static fn (array $g): bool => $g['id'] !== ($detail['id'] ?? 0)
    ));
} elseif ($pageType === 'activities') {
    $data['items'] = $catalog->getItems('activities', [], $ctx);
} elseif ($pageType === 'activity_detail') {
    $actType = (string) ($detail['activity_type'] ?? '');
    $matched = $catalog->getItems('destinations', ['activity' => $actType], $ctx);
    $data['related_destinations'] = $matched !== [] ? $matched : $catalog->getItems('destinations', ['limit' => 3], $ctx);
} elseif ($pageType === 'search') {
    $params = [
        'location' => $_GET['location'] ?? $_GET['s'] ?? '',
        'activity' => $_GET['activity'] ?? 'All',
        'guests' => $_GET['guests'] ?? '2',
        'date' => $_GET['date'] ?? '',
    ];
    $data['search_params'] = $params;
    $data['search_results'] = $catalog->searchAll($params, $ctx);
}

$modx->setPlaceholder('tw', $data);
return '';