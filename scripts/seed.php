<?php
/**
 * Idempotent MODX Revolution 3 Seeder for 2rism Travel Platform (EN + RU Contexts).
 */
declare(strict_types=1);

define('MODX_API_MODE', true);
require_once '/var/www/html/index.php';
require_once '/var/www/html/core/components/tworism/bootstrap.php';

use MODX\Revolution\modAccessContext;
use MODX\Revolution\modAccessPolicy;
use MODX\Revolution\modCategory;
use MODX\Revolution\modContentType;
use MODX\Revolution\modContext;
use MODX\Revolution\modContextSetting;
use MODX\Revolution\modDashboardWidget;
use MODX\Revolution\modDashboardWidgetPlacement;
use MODX\Revolution\modPlugin;
use MODX\Revolution\modPluginEvent;
use MODX\Revolution\modResource;
use MODX\Revolution\modSnippet;
use MODX\Revolution\modSystemSetting;
use MODX\Revolution\Sources\modMediaSourceElement;
use MODX\Revolution\modTemplate;
use MODX\Revolution\modTemplateVar;
use MODX\Revolution\modTemplateVarTemplate;
use Tworism\Services\BookingService;
use Tworism\Services\CurrencyService;

$appUrl = rtrim((string) (getenv('APP_URL') ?: 'http://localhost:8090'), '/');
$parsedHost = parse_url($appUrl, PHP_URL_HOST) . (parse_url($appUrl, PHP_URL_PORT) ? ':' . parse_url($appUrl, PHP_URL_PORT) : '');

// 1. Custom DB Tables
$bookingService = new BookingService($modx, new CurrencyService($modx));
$bookingService->ensureTables();

// 2. System Settings
$systemSettings = [
    'site_name' => '2rism Travel Platform',
    'friendly_urls' => '1',
    'use_alias_path' => '1',
    'container_suffix' => '/',
    'automatic_alias' => '1',
    'friendly_urls_strict' => '0',
    'use_frozen_parent_uris' => '0',
    'pdotools_fenom_parser' => '1',
    'pdotools_fenom_modx' => '1',
    'pdotools_fenom_default' => '1',
    'pdotools_elements_path' => '{core_path}elements/',
];
foreach ($systemSettings as $k => $v) {
    $s = $modx->getObject(modSystemSetting::class, ['key' => $k]);
    if (!$s) {
        $s = $modx->newObject(modSystemSetting::class);
        $s->set('key', $k);
        $s->set('xtype', 'textfield');
        $s->set('namespace', str_starts_with($k, 'pdotools_') ? 'pdotools' : 'core');
    }
    $s->set('value', $v);
    $s->save();
    $modx->setOption($k, $v);
}

// Ensure HTML content type uses clean trailing slash (no .html extension)
$htmlCt = $modx->getObject(modContentType::class, ['mime_type' => 'text/html']);
if ($htmlCt) {
    $htmlCt->set('file_extensions', '/');
    $htmlCt->save();
}

// 3. Contexts: 'web' (EN) + 'ru' (RU)
$setContextSetting = static function (string $ctxKey, string $key, string $value) use ($modx): void {
    $cs = $modx->getObject(modContextSetting::class, ['context_key' => $ctxKey, 'key' => $key]);
    if (!$cs) {
        $cs = $modx->newObject(modContextSetting::class);
        $cs->set('context_key', $ctxKey);
        $cs->set('key', $key);
        $cs->set('xtype', 'textfield');
        $cs->set('namespace', 'core');
    }
    $cs->set('value', $value);
    $cs->save();
};

$ruCtx = $modx->getObject(modContext::class, ['key' => 'ru']);
if (!$ruCtx) {
    $ruCtx = $modx->newObject(modContext::class);
    $ruCtx->set('key', 'ru');
    $ruCtx->set('name', 'Russian');
    $ruCtx->set('description', 'Russian language context (/ru/)');
    $ruCtx->set('rank', 2);
    $ruCtx->save();
}

// Grant public (anonymous) Load Only access to 'ru' context
$loadPolicy = $modx->getObject(modAccessPolicy::class, ['name' => 'Load Only']);
if ($loadPolicy) {
    $acl = $modx->getObject(modAccessContext::class, [
        'target' => 'ru',
        'principal_class' => 'MODX\\Revolution\\modUserGroup',
        'principal' => 0,
    ]);
    if (!$acl) {
        $acl = $modx->newObject(modAccessContext::class);
        $acl->fromArray([
            'target' => 'ru',
            'principal_class' => 'MODX\\Revolution\\modUserGroup',
            'principal' => 0,
            'authority' => 9999,
            'policy' => $loadPolicy->get('id'),
        ]);
        $acl->save();
    }
}

$setContextSetting('web', 'cultureKey', 'en');
$setContextSetting('web', 'base_url', '/');
$setContextSetting('web', 'http_host', $parsedHost);
$setContextSetting('web', 'site_url', $appUrl . '/');

$setContextSetting('ru', 'cultureKey', 'ru');
$setContextSetting('ru', 'base_url', '/ru/');
$setContextSetting('ru', 'http_host', $parsedHost);
$setContextSetting('ru', 'site_url', $appUrl . '/ru/');

// 4. Category
$category = $modx->getObject(modCategory::class, ['category' => '2rism']);
if (!$category) {
    $category = $modx->newObject(modCategory::class);
    $category->set('category', '2rism');
    $category->save();
}
$catId = (int) $category->get('id');

// 5. Static Fenom Templates
$templateFiles = [
    'home' => '2rism - Home',
    'destinations' => '2rism - Destinations Catalog',
    'destination_detail' => '2rism - Destination Detail',
    'hotels' => '2rism - Hotels Catalog',
    'hotel_detail' => '2rism - Hotel Detail',
    'guides' => '2rism - Guides Catalog',
    'guide_detail' => '2rism - Guide Detail',
    'activities' => '2rism - Activities Catalog',
    'activity_detail' => '2rism - Activity Detail',
    'search' => '2rism - Search Results',
    'my_trips' => '2rism - My Trips',
    'about' => '2rism - About Us',
    'contact' => '2rism - Contact',
    '404' => '2rism - 404 Not Found',
    'sitemap' => '2rism - XML Sitemap',
];

$templates = [];
foreach ($templateFiles as $key => $name) {
    $tpl = $modx->getObject(modTemplate::class, ['templatename' => $name]);
    if (!$tpl) {
        $tpl = $modx->newObject(modTemplate::class);
        $tpl->set('templatename', $name);
    }
    $tpl->set('category', $catId);
    $tpl->set('static', 1);
    $tpl->set('source', 1);
    $tpl->set('static_file', "core/elements/templates/{$key}.tpl");
    $tpl->set('content', file_get_contents("/var/www/html/core/elements/templates/{$key}.tpl") ?: '');
    $tpl->save();
    $templates[$key] = (int) $tpl->get('id');
}

// 6. Static Snippets
$snippetFiles = [
    'TworismBootstrap' => 'core/elements/snippets/TworismBootstrap.php',
    'TworismSitemap' => 'core/elements/snippets/TworismSitemap.php',
];
foreach ($snippetFiles as $name => $path) {
    $sn = $modx->getObject(modSnippet::class, ['name' => $name]);
    if (!$sn) {
        $sn = $modx->newObject(modSnippet::class);
        $sn->set('name', $name);
    }
    $sn->set('category', $catId);
    $sn->set('static', 1);
    $sn->set('source', 1);
    $sn->set('static_file', $path);
    $code = file_get_contents("/var/www/html/{$path}") ?: '';
    $code = preg_replace('/^<\?php\s*/', '', $code);
    $sn->set('snippet', $code);
    $sn->save();
}

// 7. Static Plugin (TworismRouter -> OnHandleRequest)
$plugin = $modx->getObject(modPlugin::class, ['name' => 'TworismRouter']);
if (!$plugin) {
    $plugin = $modx->newObject(modPlugin::class);
    $plugin->set('name', 'TworismRouter');
}
$plugin->set('category', $catId);
$plugin->set('static', 1);
$plugin->set('source', 1);
$plugin->set('static_file', 'core/elements/plugins/TworismRouter.php');
$pCode = file_get_contents('/var/www/html/core/elements/plugins/TworismRouter.php') ?: '';
$pCode = preg_replace('/^<\?php\s*/', '', $pCode);
$plugin->set('plugincode', $pCode);
$plugin->set('disabled', 0);
$plugin->save();

$pe = $modx->getObject(modPluginEvent::class, ['pluginid' => $plugin->get('id'), 'event' => 'OnHandleRequest']);
if (!$pe) {
    $pe = $modx->newObject(modPluginEvent::class);
    $pe->fromArray([
        'pluginid' => $plugin->get('id'),
        'event' => 'OnHandleRequest',
        'priority' => 0,
        'propertyset' => 0,
    ], '', true, true);
    $pe->save();
}

// 8. Custom Manager Dashboard Widget
$widget = $modx->getObject(modDashboardWidget::class, ['name' => '2rism Bookings & Inquiries']);
if (!$widget) {
    $widget = $modx->newObject(modDashboardWidget::class);
    $widget->fromArray([
        'name' => '2rism Bookings & Inquiries',
        'description' => 'Live overview of recent hotel reservations, contact inquiries, and newsletter subscribers.',
        'type' => 'file',
        'content' => '[[++core_path]]elements/widgets/TworismDashboardWidget.php',
        'namespace' => 'core',
        'size' => 'half',
    ]);
    $widget->save();

    $placement = $modx->newObject(modDashboardWidgetPlacement::class);
    $placement->fromArray([
        'dashboard' => 1,
        'widget' => $widget->get('id'),
        'rank' => 0,
    ], '', true, true);
    $placement->save();
}

// 9. Template Variables (including MIGX JSON configs)
$hasMigx = is_dir('/var/www/html/core/components/migx');
$migxType = $hasMigx ? 'migx' : 'textarea';

$tvDefs = [
    'hero_image' => ['type' => 'image', 'caption' => 'Hero / Cover Image'],
    'price_usd' => ['type' => 'number', 'caption' => 'Base Price (USD)'],
    'rating' => ['type' => 'text', 'caption' => 'Rating (e.g. 4.9)'],
    'reviews_count' => ['type' => 'number', 'caption' => 'Reviews Count'],
    'region' => ['type' => 'text', 'caption' => 'Region Code (usa/europe/asia)'],
    'country' => ['type' => 'text', 'caption' => 'Country'],
    'location_label' => ['type' => 'text', 'caption' => 'Location Display Label'],
    'duration' => ['type' => 'text', 'caption' => 'Duration Label'],
    'badge' => ['type' => 'text', 'caption' => 'Card Badge'],
    'perk' => ['type' => 'text', 'caption' => 'Key Perks Line'],
    'activity_type' => ['type' => 'text', 'caption' => 'Activity Category'],
    'author_name' => ['type' => 'text', 'caption' => 'Guide Author'],
    'read_time' => ['type' => 'text', 'caption' => 'Read Time'],
    'exp_count' => ['type' => 'text', 'caption' => 'Expeditions Count'],
    'card_tags' => ['type' => 'text', 'caption' => 'Tags (comma-separated)'],
    'amenities_migx' => [
        'type' => $migxType,
        'caption' => 'Hotel Amenities (MIGX)',
        'input_properties' => $hasMigx ? [
            'formtabs' => json_encode([['caption' => 'Amenity', 'fields' => [['field' => 'title', 'caption' => 'Title']]]]),
            'columns' => json_encode([['header' => 'Amenity', 'dataIndex' => 'title']]),
        ] : [],
    ],
    'itinerary_migx' => [
        'type' => $migxType,
        'caption' => 'Itinerary Timeline (MIGX)',
        'input_properties' => $hasMigx ? [
            'formtabs' => json_encode([['caption' => 'Stop', 'fields' => [
                ['field' => 'time', 'caption' => 'Time / Day'],
                ['field' => 'title', 'caption' => 'Stop Title'],
                ['field' => 'desc', 'caption' => 'Description', 'inputTVtype' => 'textarea'],
            ]]]),
            'columns' => json_encode([
                ['header' => 'Time / Day', 'dataIndex' => 'time'],
                ['header' => 'Title', 'dataIndex' => 'title'],
            ]),
        ] : [],
    ],
    'stats_migx' => [
        'type' => $migxType,
        'caption' => 'About Stats (MIGX)',
        'input_properties' => $hasMigx ? [
            'formtabs' => json_encode([['caption' => 'Metric', 'fields' => [
                ['field' => 'value', 'caption' => 'Value'],
                ['field' => 'label', 'caption' => 'Label'],
            ]]]),
            'columns' => json_encode([
                ['header' => 'Value', 'dataIndex' => 'value'],
                ['header' => 'Label', 'dataIndex' => 'label'],
            ]),
        ] : [],
    ],
    'seo_noindex' => ['type' => 'text', 'caption' => 'SEO Noindex (1/0)'],
    'linked_resource_id' => ['type' => 'number', 'caption' => 'Linked Translation Resource ID'],
];

$allTplIds = array_values($templates);
foreach ($tvDefs as $tvName => $cfg) {
    $tv = $modx->getObject(modTemplateVar::class, ['name' => $tvName]);
    if (!$tv) {
        $tv = $modx->newObject(modTemplateVar::class);
        $tv->set('name', $tvName);
    }
    $tv->set('category', $catId);
    $tv->set('type', $cfg['type']);
    $tv->set('caption', $cfg['caption']);
    if (!empty($cfg['input_properties'])) {
        $tv->set('input_properties', $cfg['input_properties']);
    }
    $tv->save();

    if ($tvName === 'hero_image') {
        foreach (['web', 'ru'] as $mCtx) {
            $mse = $modx->getObject(modMediaSourceElement::class, [
                'object' => $tv->get('id'),
                'object_class' => modTemplateVar::class,
                'context_key' => $mCtx,
            ]);
            if (!$mse) {
                $mse = $modx->newObject(modMediaSourceElement::class);
                $mse->fromArray([
                    'source' => 1,
                    'object' => $tv->get('id'),
                    'object_class' => modTemplateVar::class,
                    'context_key' => $mCtx,
                ], '', true, true);
                $mse->save();
            }
        }
    }

    foreach ($allTplIds as $tid) {
        $link = $modx->getObject(modTemplateVarTemplate::class, ['tmplvarid' => $tv->get('id'), 'templateid' => $tid]);
        if (!$link) {
            $link = $modx->newObject(modTemplateVarTemplate::class);
            $link->fromArray(['tmplvarid' => $tv->get('id'), 'templateid' => $tid], '', true, true);
            $link->save();
        }
    }
}

// 10. Helper to Upsert Resource + TVs
$upsertResource = static function (string $ctx, int $parent, array $data, array $tvValues = []) use ($modx, $templates): modResource {
    $res = $modx->getObject(modResource::class, [
        'context_key' => $ctx,
        'parent' => $parent,
        'alias' => $data['alias'],
    ]);
    if (!$res) {
        // Reuse initial resource #1 for EN home
        if ($ctx === 'web' && $parent === 0 && $data['alias'] === 'home') {
            $res = $modx->getObject(modResource::class, 1);
        }
        if (!$res) {
            $res = $modx->newObject(modResource::class);
        }
    }

    $res->fromArray([
        'context_key' => $ctx,
        'parent' => $parent,
        'pagetitle' => $data['pagetitle'],
        'longtitle' => $data['longtitle'] ?? $data['pagetitle'],
        'description' => $data['description'] ?? ($data['introtext'] ?? ''),
        'introtext' => $data['introtext'] ?? '',
        'content' => $data['content'] ?? '',
        'alias' => $data['alias'],
        'template' => $templates[$data['template']] ?? $templates['home'],
        'published' => 1,
        'deleted' => 0,
        'isfolder' => $data['isfolder'] ?? 0,
        'hidemenu' => $data['hidemenu'] ?? 0,
        'searchable' => $data['searchable'] ?? 1,
        'menuindex' => $data['menuindex'] ?? 0,
        'content_type' => $data['content_type'] ?? 1,
    ]);
    if (!empty($data['uri_override'])) {
        $res->set('uri_override', 1);
        $res->set('uri', $data['uri']);
    } else {
        $computedUri = $data['alias'] === 'home' ? '' : ($data['alias'] . '/');
        if ($parent > 0) {
            $parentObj = $modx->getObject(modResource::class, $parent);
            if ($parentObj) {
                $pAlias = trim((string) $parentObj->get('alias'), '/');
                $computedUri = $pAlias . '/' . $data['alias'] . '/';
            }
        }
        $res->set('uri_override', 1);
        $res->set('uri', $computedUri);
    }
    $res->save();

    foreach ($tvValues as $tvKey => $tvVal) {
        if (is_array($tvVal)) {
            $tvVal = json_encode($tvVal, JSON_UNESCAPED_UNICODE);
        }
        $res->setTVValue($tvKey, (string) $tvVal);
    }

    return $res;
};

// 11. Full EN & RU Content Datasets
$datasets = [
    'web' => [
        'home' => [
            'pagetitle' => 'Home',
            'longtitle' => '2rism — Discover Curated Travel & Boutique Destinations',
            'introtext' => 'Handpicked iconic landscapes, secluded luxury stays, and authentic adventures tailored for curious minds.',
            'alias' => 'home',
            'template' => 'home',
            'menuindex' => 0,
        ],
        'destinations_page' => [
            'pagetitle' => 'Destinations',
            'longtitle' => 'Popular Curated Destinations',
            'introtext' => 'Explore handpicked coastal drives, desert canyons, pine lakes, and European capitals.',
            'alias' => 'destinations',
            'template' => 'destinations',
            'isfolder' => 1,
            'menuindex' => 1,
            'tvs' => ['hero_image' => '/assets/templates/2rism/image/popular/img.webp'],
        ],
        'destinations' => [
            [
                'alias' => 'big-sur',
                'pagetitle' => 'Big Sur',
                'longtitle' => 'Big Sur Coastal Escape — California, USA',
                'introtext' => 'Dramatic Pacific cliffs, redwood canyons, and scenic Highway 1 viewpoints.',
                'content' => '<p>Big Sur stretches along 90 miles of untamed California coastline where the Santa Lucia Mountains rise abruptly from the Pacific Ocean. Drive iconic Bixby Creek Bridge at sunrise, hike through ancient coastal redwoods in Pfeiffer Big Sur State Park, and unwind at cliffside wellness sanctuaries.</p><p>Our 4-day boutique itinerary balances scenic coastal stops with private wine tastings in Carmel Valley and sunset dining overlooking McWay Falls.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/popular/img.webp',
                    'price_usd' => 340,
                    'rating' => '4.9',
                    'region' => 'usa',
                    'country' => 'USA',
                    'location_label' => 'California, USA',
                    'duration' => '4 Days',
                    'activity_type' => 'Sport',
                    'card_tags' => 'Coastal Drive,Redwoods,Photography',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => 'Day 1', 'title' => 'Monterey to Bixby Creek Bridge', 'desc' => 'Pick up your grand tourer and stop at Garrapata bluffs for golden-hour ocean panoramas.'],
                        ['MIGX_id' => 2, 'time' => 'Day 2', 'title' => 'Pfeiffer Redwoods & McWay Falls', 'desc' => 'Guided morning trail through ancient redwoods followed by coastal cove overlook.'],
                        ['MIGX_id' => 3, 'time' => 'Day 3', 'title' => 'Esalen Hot Springs & Carmel Valley', 'desc' => 'Cliffside thermal soak and private biodynamic vineyard tasting.'],
                        ['MIGX_id' => 4, 'time' => 'Day 4', 'title' => 'Point Lobos Reserve & Farewell Lunch', 'desc' => 'Sea otter spotting along Cypress Grove Trail before returning north.'],
                    ],
                ],
            ],
            [
                'alias' => 'prescott',
                'pagetitle' => 'Prescott',
                'longtitle' => 'Prescott Pine Lakes & Highlands — Arizona, USA',
                'introtext' => 'Mile-high ponderosa pine forests, granite boulders at Watson Lake, and historic charm.',
                'content' => '<p>Nestled in the Bradshaw Mountains at 5,400 feet, Prescott offers crisp mountain air, emerald kayaking waters framed by surreal Granite Dells formations, and vibrant western heritage along Whiskey Row.</p><p>Ideal for a restorative 3-day weekend combining alpine kayaking, forest trails, and artisan roasteries.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/popular/img-1.webp',
                    'price_usd' => 280,
                    'rating' => '4.8',
                    'region' => 'usa',
                    'country' => 'USA',
                    'location_label' => 'Arizona, USA',
                    'duration' => '3 Days',
                    'activity_type' => 'Sport',
                    'card_tags' => 'Mountain Lakes,Kayaking,Pine Forest',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => 'Day 1', 'title' => 'Watson Lake Kayak Expedition', 'desc' => 'Paddle between sculpted granite spires on calm morning water.'],
                        ['MIGX_id' => 2, 'time' => 'Day 2', 'title' => 'Thumb Butte Ridge Trail', 'desc' => 'Panoramic loop hike through Prescott National Forest pines.'],
                        ['MIGX_id' => 3, 'time' => 'Day 3', 'title' => 'Courthouse Plaza & Local Galleries', 'desc' => 'Slow morning coffee, turquoise art studios, and mountain sunset dinner.'],
                    ],
                ],
            ],
            [
                'alias' => 'fort-myers',
                'pagetitle' => 'Fort Myers',
                'longtitle' => 'Fort Myers & Sanibel Shell Beaches — Florida, USA',
                'introtext' => 'Powder-white Gulf islands, turquoise mangrove kayaks, and barefoot coastal resorts.',
                'content' => '<p>Fort Myers and neighboring Sanibel Island are celebrated worldwide for tranquil turquoise waters, untouched shell beaches, and dolphin-filled estuaries. Spend five sun-drenched days island hopping by private catamaran and dining on fresh Gulf catch.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/popular/img-2.webp',
                    'price_usd' => 390,
                    'rating' => '4.9',
                    'region' => 'usa',
                    'country' => 'USA',
                    'location_label' => 'Florida, USA',
                    'duration' => '5 Days',
                    'activity_type' => 'Extreme',
                    'card_tags' => 'Shell Beach,Sailing,Sunset Cruise',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => 'Day 1', 'title' => 'Sanibel Island Arrival & Beach Walk', 'desc' => 'Check into your Gulf-front suite and explore Bowman’s Beach at sunset.'],
                        ['MIGX_id' => 2, 'time' => 'Day 2', 'title' => 'Captiva Catamaran Sail', 'desc' => 'Full-day coastal sail with snorkeling and wild dolphin encounters.'],
                        ['MIGX_id' => 3, 'time' => 'Day 3', 'title' => 'Ding Darling Mangrove Preserve', 'desc' => 'Guided eco-kayak paddle through serene wildlife waterways.'],
                    ],
                ],
            ],
            [
                'alias' => 'tucson',
                'pagetitle' => 'Tucson',
                'longtitle' => 'Tucson Sonoran Desert & Canyons — Arizona, USA',
                'introtext' => 'Giant saguaro forests, UNESCO City of Gastronomy dining, and stargazing retreats.',
                'content' => '<p>Surrounded by five mountain ranges, Tucson blends dramatic Sonoran Desert landscapes with world-renowned culinary heritage. Hike Sabino Canyon at dawn, experience luxury desert spa rituals, and observe crystal-clear night skies with an astronomer.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/popular/img-3.webp',
                    'price_usd' => 310,
                    'rating' => '4.7',
                    'region' => 'usa',
                    'country' => 'USA',
                    'location_label' => 'Arizona, USA',
                    'duration' => '3 Days',
                    'activity_type' => 'Sport',
                    'card_tags' => 'Canyon Treks,Desert Spa,Gastronomy',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => 'Day 1', 'title' => 'Saguaro National Park Sunset Drive', 'desc' => 'Golden-hour loop among 200-year-old giant saguaro cacti.'],
                        ['MIGX_id' => 2, 'time' => 'Day 2', 'title' => 'Sabino Canyon Trail & Desert Tasting', 'desc' => 'Guided canyon trek followed by Sonoran chef tasting menu.'],
                    ],
                ],
            ],
            [
                'alias' => 'st-joseph',
                'pagetitle' => 'St. Joseph',
                'longtitle' => 'St. Joseph Lake Michigan Dunes — Michigan, USA',
                'introtext' => 'Iconic pier lighthouses, sweeping freshwater dunes, and Lake Michigan wine trails.',
                'content' => '<p>Perched on a bluff overlooking Lake Michigan, St. Joseph delivers timeless coastal charm with sandy beaches, historic red-roofed lighthouses, and family-run cool-climate wineries just inland.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/popular/img-4.webp',
                    'price_usd' => 260,
                    'rating' => '4.8',
                    'region' => 'usa',
                    'country' => 'USA',
                    'location_label' => 'Michigan, USA',
                    'duration' => '2 Days',
                    'activity_type' => 'Relax',
                    'card_tags' => 'Lake Dunes,Lighthouse,Wineries',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => 'Day 1', 'title' => 'Silver Beach & North Pier Lighthouse', 'desc' => 'Evening stroll along the pier and lakeshore sunset picnic.'],
                        ['MIGX_id' => 2, 'time' => 'Day 2', 'title' => 'Southwest Michigan Wine Trail', 'desc' => 'Private tasting across three boutique lakeside estates.'],
                    ],
                ],
            ],
            [
                'alias' => 'madrid',
                'pagetitle' => 'Madrid',
                'longtitle' => 'Madrid Art, Architecture & Tapas — Spain',
                'introtext' => 'Golden Triangle art museums, sunlit Retiro gardens, and late-night culinary tours.',
                'content' => '<p>Madrid pulses with regal boulevards, world-class art collections at the Prado and Reina Sofía, and intimate neighborhood tapas bars in La Latina and Chueca. Our 6-day cultural itinerary includes after-hours gallery visits and a day excursion to medieval Toledo.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/popular/img-5.webp',
                    'price_usd' => 480,
                    'rating' => '4.95',
                    'region' => 'europe',
                    'country' => 'Spain',
                    'location_label' => 'Madrid, Spain',
                    'duration' => '6 Days',
                    'activity_type' => 'Culture',
                    'card_tags' => 'Art & Tapas,Architecture,Nightlife',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => 'Day 1', 'title' => 'Gran Vía & Rooftop Aperitivo', 'desc' => 'Boutique hotel check-in and panoramic sunset drinks above Círculo de Bellas Artes.'],
                        ['MIGX_id' => 2, 'time' => 'Day 2', 'title' => 'Prado Museum & Retiro Park', 'desc' => 'Art historian private tour followed by rowboats on Retiro Lake.'],
                        ['MIGX_id' => 3, 'time' => 'Day 3', 'title' => 'La Latina Tapas & Flamenco Evening', 'desc' => 'Curated 5-stop culinary crawl and authentic tablao performance.'],
                    ],
                ],
            ],
            [
                'alias' => 'amalfi-coast',
                'pagetitle' => 'Amalfi Coast',
                'longtitle' => 'Amalfi Coast Cliffside Villages & Sea — Italy',
                'introtext' => 'Terraced lemon groves, pastel Positano alleys, Ravello gardens, and private wooden boats.',
                'content' => '<p>Carved into dramatic limestone cliffs above the Tyrrhenian Sea, the Amalfi Coast is Italy’s most cinematic shoreline. Cruise from Positano to Ravello by private wooden gozzo boat, dine in terraced Michelin kitchens, and stroll fragrant lemon terraces above Conca dei Marini.</p><p>Our 5-day coastal itinerary avoids highway traffic via private sea transfers and includes sunset aperitivi at historic cliffside monasteries.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/popular/amalfi-coast.webp',
                    'price_usd' => 520,
                    'rating' => '4.96',
                    'region' => 'europe',
                    'country' => 'Italy',
                    'location_label' => 'Amalfi, Italy',
                    'duration' => '5 Days',
                    'activity_type' => 'Relax',
                    'card_tags' => 'Mediterranean,Sea Transfers,Michelin',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => 'Day 1', 'title' => 'Positano Arrival & Cliffside Sunset', 'desc' => 'Private boat transfer from Naples and twilight aperitivo overlooking Spiaggia Grande.'],
                        ['MIGX_id' => 2, 'time' => 'Day 2', 'title' => 'Ravello Villa Cimbrone & Lemon Groves', 'desc' => 'Walk the Terrace of Infinity and taste estate-pressed limoncello in a family orchard.'],
                        ['MIGX_id' => 3, 'time' => 'Day 3', 'title' => 'Capri & Grotta Bianca Yacht Day', 'desc' => 'Skippered wooden gozzo cruise around Faraglioni sea stacks with coastal lunch.'],
                    ],
                ],
            ],
            [
                'alias' => 'udaipur',
                'pagetitle' => 'Udaipur',
                'longtitle' => 'Udaipur City of Lakes & Palaces — Rajasthan, India',
                'introtext' => 'Marble lakeside palaces, sunset boat rides on Lake Pichola, and royal Mewar heritage.',
                'content' => '<p>Cradled by the ancient Aravalli Hills, Udaipur enchants travelers with shimmering marble palaces reflected in Lake Pichola, labyrinthine miniature-painting bazaars, and courtyard havelis glowing with lanterns at dusk.</p><p>Experience four restorative days blending heritage architecture, private rooftop cooking classes, and Ayurvedic spa rituals.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/hotels/Udaipur, India.webp',
                    'price_usd' => 410,
                    'rating' => '4.92',
                    'region' => 'asia',
                    'country' => 'India',
                    'location_label' => 'Rajasthan, India',
                    'duration' => '4 Days',
                    'activity_type' => 'Culture',
                    'card_tags' => 'Royal Palaces,Lake Cruises,Ayurveda',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => 'Day 1', 'title' => 'Lake Pichola Sunset Shikara', 'desc' => 'Private wooden boat cruise past Jag Mandir and Lake Palace in golden light.'],
                        ['MIGX_id' => 2, 'time' => 'Day 2', 'title' => 'City Palace & Miniature Art Studios', 'desc' => 'Curator-led tour of royal courtyards followed by Old City spice market walk.'],
                        ['MIGX_id' => 3, 'time' => 'Day 3', 'title' => 'Monsoon Palace & Royal Ayurvedic Spa', 'desc' => 'Hilltop panoramic views over the lakes and afternoon traditional wellness ritual.'],
                    ],
                ],
            ],
        ],
        'hotels_page' => [
            'pagetitle' => 'Hotels & Restaurants',
            'longtitle' => 'Handpicked Boutique Hotels & Restaurants',
            'introtext' => 'Verified cliffside monasteries, lakefront icons, heritage palaces, and contemporary urban suites.',
            'alias' => 'hotels',
            'template' => 'hotels',
            'isfolder' => 1,
            'menuindex' => 2,
            'tvs' => ['hero_image' => '/assets/templates/2rism/image/hotels/Monastero.webp'],
        ],
        'hotels' => [
            [
                'alias' => 'monastero-santa-rosa',
                'pagetitle' => 'Monastero Santa Rosa Hotel & Spa',
                'introtext' => 'Restored 17th-century Amalfi Coast monastery with cliffside infinity pool and Michelin dining.',
                'content' => '<p>Suspended between cliffs and sky over the Gulf of Salerno, Monastero Santa Rosa blends centuries-old monastic serenity with an extraordinary heated infinity pool carved into the rock face, vaulted thermal spa suites, and a Michelin-starred restaurant celebrating Campanian coastal harvests.</p><p>Each of the 20 individually designed rooms overlooks the Tyrrhenian Sea and terraced Mediterranean herb gardens.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/hotels/Monastero.webp',
                    'price_usd' => 680,
                    'rating' => '5.0',
                    'reviews_count' => 214,
                    'region' => 'europe',
                    'country' => 'Italy',
                    'location_label' => 'Salerno, Italy',
                    'badge' => 'Featured Spa',
                    'perk' => 'Cliffside infinity pool · Michelin dining · Ocean view suites',
                    'amenities_migx' => [
                        ['MIGX_id' => 1, 'title' => 'Heated Cliffside Infinity Pool'],
                        ['MIGX_id' => 2, 'title' => 'Panoramic Sea View Suites'],
                        ['MIGX_id' => 3, 'title' => 'Michelin-Starred Restaurant'],
                        ['MIGX_id' => 4, 'title' => 'Vaulted Thermal Spa Suite'],
                        ['MIGX_id' => 5, 'title' => 'Private Boat Transfers'],
                    ],
                ],
            ],
            [
                'alias' => 'grand-hotel-tremezzo',
                'pagetitle' => 'Grand Hotel Tremezzo',
                'introtext' => 'Art Nouveau palace on Lake Como with a floating lake pool and century-old botanical park.',
                'content' => '<p>An iconic Belle Époque palace perched on the western shore of Lake Como facing Bellagio. Grand Hotel Tremezzo pairs historic Italian elegance with three swimming pools — including the famous water-on-water floating pool — private Venetian water limousines, and panoramic T Spa suites.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/hotels/Grand Hotel.webp',
                    'price_usd' => 820,
                    'rating' => '4.9',
                    'reviews_count' => 189,
                    'region' => 'europe',
                    'country' => 'Italy',
                    'location_label' => 'Lake Como, Italy',
                    'badge' => 'Lakefront Icon',
                    'perk' => 'Floating lake pool · 100-year park · Private water limousine',
                    'amenities_migx' => [
                        ['MIGX_id' => 1, 'title' => 'Floating Lake Como Pool'],
                        ['MIGX_id' => 2, 'title' => 'Bellagio Panoramic Terraces'],
                        ['MIGX_id' => 3, 'title' => 'Private Venetian Water Limo'],
                        ['MIGX_id' => 4, 'title' => '100-Year Historic Park'],
                        ['MIGX_id' => 5, 'title' => 'T Spa Wellness Sanctuary'],
                    ],
                ],
            ],
            [
                'alias' => 'the-oberoi-udaivilas',
                'pagetitle' => 'The Oberoi Udaivilas, Udaipur',
                'introtext' => 'Royal Mewar palace resort on Lake Pichola with semi-private pools and courtyard domes.',
                'content' => '<p>Set across 50 acres of lush gardens on the banks of Lake Pichola, The Oberoi Udaivilas captures the romance of royal Rajasthan with sandstone domes, hand-painted frescoes, private reflection pools, and sunset shikara boat arrivals.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/hotels/Udaipur, India.webp',
                    'price_usd' => 540,
                    'rating' => '4.9',
                    'reviews_count' => 162,
                    'region' => 'asia',
                    'country' => 'India',
                    'location_label' => 'Udaipur, India',
                    'badge' => 'Heritage Palace',
                    'perk' => 'Private courtyards · Lake Pichola boat transfers · Royal spa',
                    'amenities_migx' => [
                        ['MIGX_id' => 1, 'title' => 'Semi-Private Reflection Pools'],
                        ['MIGX_id' => 2, 'title' => 'Lake Pichola Boat Arrival'],
                        ['MIGX_id' => 3, 'title' => 'Ayurvedic Royal Spa'],
                        ['MIGX_id' => 4, 'title' => 'Peacock Sanctuary Gardens'],
                    ],
                ],
            ],
            [
                'alias' => 'aka-beverly-hills',
                'pagetitle' => 'AKA Beverly Hills',
                'introtext' => 'Contemporary luxury residence suites steps from Rodeo Drive with private terraces.',
                'content' => '<p>Designed for discerning urban travelers seeking privacy and residential spaciousness, AKA Beverly Hills offers sunlit private balconies overlooking the Hollywood Hills, chef-grade kitchens, and dedicated 24/7 resident concierge service right in the Golden Triangle.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/hotels/AKA Beverly Hills.webp',
                    'price_usd' => 490,
                    'rating' => '4.8',
                    'reviews_count' => 143,
                    'region' => 'usa',
                    'country' => 'USA',
                    'location_label' => 'Los Angeles, USA',
                    'badge' => 'Urban Luxury',
                    'perk' => 'Private balconies · Rodeo Drive access · Rooftop terrace lounge',
                    'amenities_migx' => [
                        ['MIGX_id' => 1, 'title' => 'Hollywood Hills Private Terrace'],
                        ['MIGX_id' => 2, 'title' => 'Steps from Rodeo Drive'],
                        ['MIGX_id' => 3, 'title' => '24/7 Dedicated Concierge'],
                        ['MIGX_id' => 4, 'title' => 'In-Suite Gourmet Kitchen'],
                    ],
                ],
            ],
            [
                'alias' => 'post-ranch-inn',
                'pagetitle' => 'Post Ranch Inn, Big Sur',
                'introtext' => 'Architectural redwood treehouses suspended 1,200 feet above the Pacific Ocean.',
                'content' => '<p>Perched high on the ridges of Big Sur, Post Ranch Inn is an architectural sanctuary of organic timber, glass, and stone. Wake to Pacific mist rolling below your private deck, soak in cliffside infinity spas, and dine at Sierra Mar with one of California’s finest wine cellars.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/hotels/post-ranch-inn.webp',
                    'price_usd' => 790,
                    'rating' => '5.0',
                    'reviews_count' => 176,
                    'region' => 'usa',
                    'country' => 'USA',
                    'location_label' => 'Big Sur, USA',
                    'badge' => 'Cliffside Sanctuary',
                    'perk' => 'Ocean-view basking pools · Guided stargazing · Sierra Mar dining',
                    'amenities_migx' => [
                        ['MIGX_id' => 1, 'title' => 'Cliffside Heated Basking Pools'],
                        ['MIGX_id' => 2, 'title' => 'Redwood Treehouse Architecture'],
                        ['MIGX_id' => 3, 'title' => 'Nightly Astronomer Stargazing'],
                        ['MIGX_id' => 4, 'title' => 'Complimentary Gourmet Breakfast'],
                    ],
                ],
            ],
            [
                'alias' => 'palacio-de-los-duques',
                'pagetitle' => 'Palacio de los Duques, Madrid',
                'introtext' => '19th-century aristocratic palace with historic private garden and rooftop pool.',
                'content' => '<p>Steps from Madrid’s Royal Palace and Opera House, Palacio de los Duques merges Velázquez-inspired interior artistry with a tranquil 1,000 m² secret garden, rooftop plunge pool overlooking Habsburg rooftops, and modern Spanish haute cuisine.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/hotels/palacio-de-los-duques.webp',
                    'price_usd' => 440,
                    'rating' => '4.85',
                    'reviews_count' => 154,
                    'region' => 'europe',
                    'country' => 'Spain',
                    'location_label' => 'Madrid, Spain',
                    'badge' => 'Historic Palace',
                    'perk' => 'Secret palace garden · Rooftop pool · Royal Palace views',
                    'amenities_migx' => [
                        ['MIGX_id' => 1, 'title' => 'Historic 1,000 m² Private Garden'],
                        ['MIGX_id' => 2, 'title' => 'Rooftop Plunge Pool & Bar'],
                        ['MIGX_id' => 3, 'title' => 'Thai Room Wellness Spa'],
                        ['MIGX_id' => 4, 'title' => 'Steps from Royal Palace'],
                    ],
                ],
            ],
        ],
        'guides_page' => [
            'pagetitle' => 'Travel Guides',
            'longtitle' => 'Travel Tips, Stories & Local Itineraries',
            'introtext' => 'Timed neighborhood walks, culinary crawls, and photography vantage points crafted by locals.',
            'alias' => 'guides',
            'template' => 'guides',
            'isfolder' => 1,
            'menuindex' => 3,
            'tvs' => ['hero_image' => '/assets/templates/2rism/image/travel/Brooklyn Bridge.webp'],
        ],
        'guides' => [
            [
                'alias' => 'east-village-ice-cream-crawl',
                'pagetitle' => 'East Village Ice Cream Crawl',
                'introtext' => 'Five world-class artisanal ice cream parlors along a 1.5-mile guided Manhattan tasting walk.',
                'content' => '<p>New York’s East Village hides one of the densest concentrations of micro-batch creameries in the world. From classic French egg-custard scoops to botanical Asian infusions, this afternoon route pairs each tasting stop with historic architecture and leafy square pauses.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/travel/East Village.webp',
                    'badge' => 'Food & Culture',
                    'read_time' => '4 min read',
                    'author_name' => 'Maria Philips',
                    'reviews_count' => 12,
                    'duration' => 'Duration: ~3.5 Hours · Distance: 1.5 Miles · 5 Stops',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => '01:00 PM', 'title' => "Morgenstern's Finest Ice Cream", 'desc' => 'Start with French-style egg custard scoops — try Raw Milk or Burnt Honey.'],
                        ['MIGX_id' => 2, 'time' => '02:00 PM', 'title' => 'Van Leeuwen Artisan Scoop Shop', 'desc' => 'Walk down St. Marks Place for Sicilian Pistachio and vegan cashew-milk classics.'],
                        ['MIGX_id' => 3, 'time' => '03:15 PM', 'title' => 'Sundaes and Cones', 'desc' => 'Beloved neighborhood favorite famous for Sweet Taro, Black Sesame, and Corn.'],
                        ['MIGX_id' => 4, 'time' => '04:30 PM', 'title' => "Ray's Candy Store & Tompkins Square Park", 'desc' => 'Wrap up with classic NYC egg creams and warm beignets under the park elms.'],
                    ],
                ],
            ],
            [
                'alias' => 'brooklyn-bridge-photo-walk',
                'pagetitle' => 'Brooklyn Bridge Cinematic Photo Walk',
                'introtext' => 'Capture golden hour from DUMBO cobblestones up to the iconic gothic limestone arches.',
                'content' => '<p>Whether you shoot on a 35mm prime or a flagship phone, timing is everything on the Brooklyn Bridge. Start at dawn in DUMBO before the crowds arrive, ascend the pedestrian walkway as warm light hits the steel suspension cables, and finish with espresso along Pier 1.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/travel/Brooklyn Bridge.webp',
                    'badge' => 'Photography',
                    'read_time' => '6 min read',
                    'author_name' => 'James Calzoni',
                    'reviews_count' => 17,
                    'duration' => 'Duration: ~4.5 Hours · Distance: 2.8 Miles · 4 Vantage Points',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => '06:30 AM', 'title' => 'Washington St & Water St (DUMBO)', 'desc' => 'Frame the Manhattan Bridge tower between historic red-brick warehouses.'],
                        ['MIGX_id' => 2, 'time' => '07:45 AM', 'title' => 'Brooklyn Bridge Pedestrian Promenade', 'desc' => 'Capture leading lines of diagonal steel cables and gothic stone arches.'],
                        ['MIGX_id' => 3, 'time' => '09:15 AM', 'title' => 'Fulton Ferry Landing Espresso Break', 'desc' => 'Unobstructed Lower Manhattan skyline views with fresh pastry.'],
                        ['MIGX_id' => 4, 'time' => '10:30 AM', 'title' => 'Brooklyn Bridge Park Pier 1', 'desc' => 'Gentle walk overlooking New York Harbor and Governors Island.'],
                    ],
                ],
            ],
            [
                'alias' => 'amalfi-coast-villages',
                'pagetitle' => 'Amalfi Coast Villages & Lemon Terraces',
                'introtext' => 'A slow coastal day connecting Ravello cliff gardens, fragrant lemon walks, and hidden coves.',
                'content' => '<p>Skip the crowded bus route along Highway SS163 and experience the Amalfi Coast the way locals do: on ancient stone footpaths connecting hilltop Ravello down through terraced sfusato lemon groves straight to the sea.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/hotels/Monastero.webp',
                    'badge' => 'Coastal Route',
                    'read_time' => '5 min read',
                    'author_name' => 'Sofia Moretti',
                    'reviews_count' => 24,
                    'duration' => 'Duration: Full Day · Distance: 4.2 Miles · 4 Scenic Stops',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => '09:00 AM', 'title' => 'Villa Cimbrone Gardens (Ravello)', 'desc' => 'Arrive at opening to have the marble Terrace of Infinity almost to yourself.'],
                        ['MIGX_id' => 2, 'time' => '11:30 AM', 'title' => 'Sentiero dei Limoni (Lemon Path)', 'desc' => 'Descend ancient shaded stone steps through terraced Maiori lemon groves.'],
                        ['MIGX_id' => 3, 'time' => '02:00 PM', 'title' => 'Conca dei Marini Sea Lunch', 'desc' => 'Fresh scialatielli ai frutti di mare right beside the turquoise fishing cove.'],
                        ['MIGX_id' => 4, 'time' => '06:00 PM', 'title' => 'Positano Sunset Boat Return', 'desc' => 'Watch pastel houses light up from the water with chilled Franciacorta.'],
                    ],
                ],
            ],
            [
                'alias' => 'madrid-48-hours',
                'pagetitle' => '48 Hours in Madrid: Art, Parks & Tapas',
                'introtext' => 'How to pair Prado masterpieces with sunlit plazas, vermouth bars, and rooftop sunsets.',
                'content' => '<p>Madrid rewards travelers who adopt its late, joyful rhythm: unhurried gallery mornings, leafy siestas in Retiro Park, vermouth hour in Literary Quarter taverns, and vibrant midnight tapas crawls.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/popular/img-5.webp',
                    'badge' => 'City Break',
                    'read_time' => '5 min read',
                    'author_name' => 'Diego Navarro',
                    'reviews_count' => 19,
                    'duration' => 'Duration: 2 Days · Walkable Center · 4 Key Neighborhoods',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => '10:00 AM', 'title' => 'Museo del Prado & Barrio de las Letras', 'desc' => 'Focus on Velázquez and Goya halls before strolling cobblestone literary streets.'],
                        ['MIGX_id' => 2, 'time' => '02:00 PM', 'title' => 'Crystal Palace & Retiro Lake', 'desc' => 'Shaded walk past the glass pavilion and afternoon espresso by the pond.'],
                        ['MIGX_id' => 3, 'time' => '07:30 PM', 'title' => 'Círculo de Bellas Artes Rooftop', 'desc' => '360-degree golden-hour skyline views over Gran Vía domes.'],
                        ['MIGX_id' => 4, 'time' => '09:30 PM', 'title' => 'Cava Baja Tapas Crawl (La Latina)', 'desc' => 'Sample jamón ibérico, croquetas, and Rioja across three historic tabernas.'],
                    ],
                ],
            ],
        ],
        'activities_page' => [
            'pagetitle' => 'Activities',
            'longtitle' => 'Curated Outdoor Adventures & Activities',
            'introtext' => 'Coastal sailing regattas, alpine rock climbing, powder ski safaris, and scenic ridge hikes.',
            'alias' => 'activities',
            'template' => 'activities',
            'isfolder' => 1,
            'menuindex' => 4,
            'tvs' => ['hero_image' => '/assets/templates/2rism/image/activities/Sailing.webp'],
        ],
        'activities' => [
            [
                'alias' => 'sailing',
                'pagetitle' => 'Sailing',
                'introtext' => 'Regattas, sunset cruises & island hopping across Mediterranean and Gulf waters.',
                'content' => '<p>Chart private skippered catamarans and classic wooden yachts across turquoise bays. From sunrise anchorages off Sanibel Island to Amalfi coastal coves, every sailing itinerary is tailored to wind conditions and your crew’s pace.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/activities/Sailing.webp',
                    'exp_count' => '18 Expeditions',
                    'activity_type' => 'Extreme',
                ],
            ],
            [
                'alias' => 'climbing',
                'pagetitle' => 'Climbing',
                'introtext' => 'Alpine peaks, via ferratas & canyon rock led by IFMGA-certified guides.',
                'content' => '<p>Ascend granite spires, desert sandstone walls, and Dolomite via ferratas with small-group certified mountain guides and bespoke boutique lodge stays after each climb.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/activities/Climbing.webp',
                    'exp_count' => '12 Guided Routes',
                    'activity_type' => 'Sport',
                ],
            ],
            [
                'alias' => 'skiing',
                'pagetitle' => 'Skiing',
                'introtext' => 'Powder slopes, ski safaris & fireside chalet retreats across the Alps and Rockies.',
                'content' => '<p>Ski-in/ski-out design chalets, private off-piste powder guides, and curated alpine gastronomy from morning first tracks to thermal spa evenings.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/activities/Skiing.webp',
                    'exp_count' => '24 Ski Resorts',
                    'activity_type' => 'Extreme',
                ],
            ],
            [
                'alias' => 'hiking',
                'pagetitle' => 'Hiking',
                'introtext' => 'National parks, coastal redwoods, canyon traverses & alpine lake loops.',
                'content' => '<p>Discover uncrowded ridge trails and iconic national parks with local naturalists who handle route logistics, gourmet trail lunches, and evening boutique stays.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/activities/Hiking.webp',
                    'exp_count' => '36 Scenic Trails',
                    'activity_type' => 'Sport',
                ],
            ],
        ],
        'about' => [
            'pagetitle' => 'About',
            'longtitle' => 'Crafting Authentic Journeys Since 2014',
            'introtext' => 'At 2rism, we believe travel is more than visiting places — it is about genuine connection with local cultures, respecting natural habitats, and creating lasting memories.',
            'content' => '<p>Founded by independent travel architects in 2014, 2rism personally audits every boutique hotel, mountain guide, and neighborhood culinary route featured in our collection.</p><p>We partner directly with family-owned properties and certified local specialists so your journey feels effortless, sustainable, and deeply personal from first inquiry to return flight.</p>',
            'alias' => 'about',
            'template' => 'about',
            'menuindex' => 5,
            'tvs' => [
                'hero_image' => '/assets/templates/2rism/image/about/about.webp',
                'stats_migx' => [
                    ['MIGX_id' => 1, 'value' => '150+', 'label' => 'Curated Destinations'],
                    ['MIGX_id' => 2, 'value' => '42k+', 'label' => 'Happy Explorers'],
                    ['MIGX_id' => 3, 'value' => '99.2%', 'label' => 'Satisfaction Rate'],
                    ['MIGX_id' => 4, 'value' => '24/7', 'label' => 'Concierge Support'],
                ],
            ],
        ],
        'contact' => [
            'pagetitle' => 'Contact',
            'longtitle' => 'Contact 2rism Travel Specialists',
            'introtext' => 'Reach out for bespoke itinerary planning, boutique hotel bookings, or 24/7 concierge support.',
            'alias' => 'contact',
            'template' => 'contact',
            'menuindex' => 6,
        ],
        'search' => [
            'pagetitle' => 'Search',
            'longtitle' => 'Search Destinations, Hotels & Guides',
            'introtext' => 'Filter curated escapes, luxury stays, and outdoor adventures across the globe.',
            'alias' => 'search',
            'template' => 'search',
            'hidemenu' => 1,
            'searchable' => 0,
            'tvs' => ['seo_noindex' => '1'],
        ],
        'my_trips' => [
            'pagetitle' => 'My Trips',
            'longtitle' => 'My Trips & Saved Escapes',
            'introtext' => 'Your saved destinations, bookmarked itineraries, and confirmed hotel reservations.',
            'alias' => 'my-trips',
            'template' => 'my_trips',
            'hidemenu' => 1,
            'searchable' => 0,
            'tvs' => ['seo_noindex' => '1'],
        ],
        '404' => [
            'pagetitle' => 'Page Not Found',
            'longtitle' => '404 — Page Not Found',
            'introtext' => 'The requested destination page could not be found.',
            'alias' => '404',
            'template' => '404',
            'hidemenu' => 1,
            'searchable' => 0,
            'tvs' => ['seo_noindex' => '1'],
        ],
    ],

    'ru' => [
        'home' => [
            'pagetitle' => 'Главная',
            'longtitle' => '2rism — Авторские путешествия и бутик-отели по всему миру',
            'introtext' => 'Отобранные вручную маршруты, уединённые бутик-отели и аутентичные приключения для тех, кто ценит детали.',
            'alias' => 'home',
            'template' => 'home',
            'menuindex' => 0,
        ],
        'destinations_page' => [
            'pagetitle' => 'Направления',
            'longtitle' => 'Популярные авторские направления',
            'introtext' => 'Исследуйте живописные побережья, горные озёра, каньоны и европейские столицы.',
            'alias' => 'destinations',
            'template' => 'destinations',
            'isfolder' => 1,
            'menuindex' => 1,
            'tvs' => ['hero_image' => '/assets/templates/2rism/image/popular/img.webp'],
        ],
        'destinations' => [
            [
                'alias' => 'big-sur',
                'pagetitle' => 'Биг-Сур',
                'longtitle' => 'Биг-Сур и побережье Калифорнии — США',
                'introtext' => 'Отвесные тихоокеанские утёсы, рощи секвой и легендарное шоссе Highway 1.',
                'content' => '<p>Биг-Сур — это 140 километров дикого калифорнийского побережья, где горы Санта-Лусия уходят прямо в Тихий океан. Встречайте рассвет на мосту Биксби-Крик, гуляйте среди многовековых секвой и отдыхайте в уединённых спа-отелях над океаном.</p><p>Наш 4-дневный маршрут сочетает лучшие смотровые площадки с частной дегустацией вин в долине Кармел и ужином на закате у водопада Маквей.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/popular/img.webp',
                    'price_usd' => 340,
                    'rating' => '4.9',
                    'region' => 'usa',
                    'country' => 'США',
                    'location_label' => 'Калифорния, США',
                    'duration' => '4 дня',
                    'activity_type' => 'Sport',
                    'card_tags' => 'Побережье,Секвойи,Фотомаршрут',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => 'День 1', 'title' => 'Монтерей — мост Биксби-Крик', 'desc' => 'Выезд по Highway 1 и закатные панорамы океана на утёсах Гаррапата.'],
                        ['MIGX_id' => 2, 'time' => 'День 2', 'title' => 'Секвойи Пфайффер и водопад Маквей', 'desc' => 'Утренний трек с гидом через лес древних секвой и видовая бухта.'],
                        ['MIGX_id' => 3, 'time' => 'День 3', 'title' => 'Термальные источники и долина Кармел', 'desc' => 'Спа-отдых на обрыве океана и дегустация биодинамических вин.'],
                        ['MIGX_id' => 4, 'time' => 'День 4', 'title' => 'Заповедник Пойнт-Лобос', 'desc' => 'Прогулка по кипарисовой тропе и прощальный обед на побережье.'],
                    ],
                ],
            ],
            [
                'alias' => 'prescott',
                'pagetitle' => 'Прескотт',
                'longtitle' => 'Прескотт и сосновые озёра — Аризона, США',
                'introtext' => 'Высокогорные сосновые леса, гранитные скалы озера Уотсон и уютная атмосфера.',
                'content' => '<p>Расположенный на высоте 1650 метров в горах Брэдшоу, Прескотт дарит чистый хвойный воздух, изумрудные озёра среди причудливых гранитных скал и неспешный ритм исторического города.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/popular/img-1.webp',
                    'price_usd' => 280,
                    'rating' => '4.8',
                    'region' => 'usa',
                    'country' => 'США',
                    'location_label' => 'Аризона, США',
                    'duration' => '3 дня',
                    'activity_type' => 'Sport',
                    'card_tags' => 'Горные озёра,Каякинг,Хвойный лес',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => 'День 1', 'title' => 'Каякинг по озеру Уотсон', 'desc' => 'Утренний заплыв среди гранитных шпилей в спокойной воде.'],
                        ['MIGX_id' => 2, 'time' => 'День 2', 'title' => 'Хребет Тамб-Бьютт', 'desc' => 'Панорамный трек через национальный лес Прескотт.'],
                        ['MIGX_id' => 3, 'time' => 'День 3', 'title' => 'Исторический центр и галереи', 'desc' => 'Кофейни обжарщиков, местные мастерские и закатный ужин в горах.'],
                    ],
                ],
            ],
            [
                'alias' => 'fort-myers',
                'pagetitle' => 'Форт-Майерс',
                'longtitle' => 'Форт-Майерс и острова Санибел — Флорида, США',
                'introtext' => 'Белоснежные пляжи Мексиканского залива, прогулки под парусом и мангровые бухты.',
                'content' => '<p>Форт-Майерс и остров Санибел славятся прозрачной бирюзовой водой, нетронутыми ракушечными пляжами и дикими дельфинами. Проведите пять солнечных дней на борту катамарана и в бутик-отеле у самой кромки воды.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/popular/img-2.webp',
                    'price_usd' => 390,
                    'rating' => '4.9',
                    'region' => 'usa',
                    'country' => 'США',
                    'location_label' => 'Флорида, США',
                    'duration' => '5 дней',
                    'activity_type' => 'Extreme',
                    'card_tags' => 'Пляжи,Яхтинг,Закаты',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => 'День 1', 'title' => 'Прибытие на остров Санибел', 'desc' => 'Заселение в виллу у залива и вечерняя прогулка по пляжу Боуманс.'],
                        ['MIGX_id' => 2, 'time' => 'День 2', 'title' => 'Катамаран к острову Каптива', 'desc' => 'Морской переход со снорклингом и наблюдением за дельфинами.'],
                        ['MIGX_id' => 3, 'time' => 'День 3', 'title' => 'Заповедник Динг-Дарлинг', 'desc' => 'Эко-маршрут на каяках сквозь тихие мангровые протоки.'],
                    ],
                ],
            ],
            [
                'alias' => 'tucson',
                'pagetitle' => 'Тусон',
                'longtitle' => 'Тусон и пустыня Сонора — Аризона, США',
                'introtext' => 'Леса гигантских кактусов сагуаро, каньон Сабино и высокая гастрономия ЮНЕСКО.',
                'content' => '<p>Окружённый пятью горными хребтами, Тусон объединяет драматические пейзажи пустыни Сонора с богатой гастрономической культурой. Встречайте рассвет в каньоне Сабино и любуйтесь звёздным небом вместе с астрономом.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/popular/img-3.webp',
                    'price_usd' => 310,
                    'rating' => '4.7',
                    'region' => 'usa',
                    'country' => 'США',
                    'location_label' => 'Аризона, США',
                    'duration' => '3 дня',
                    'activity_type' => 'Sport',
                    'card_tags' => 'Каньоны,Пустыня,Гастрономия',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => 'День 1', 'title' => 'Национальный парк Сагуаро', 'desc' => 'Закатный маршрут среди 200-летних гигантских кактусов.'],
                        ['MIGX_id' => 2, 'time' => 'День 2', 'title' => 'Каньон Сабино и сет-ужин', 'desc' => 'Трек с натуралистом и дегустационный ужин сонорской кухни.'],
                    ],
                ],
            ],
            [
                'alias' => 'st-joseph',
                'pagetitle' => 'Сент-Джозеф',
                'longtitle' => 'Сент-Джозеф и дюны озера Мичиган — США',
                'introtext' => 'Знаменитые маяки на пирсе, песчаные дюны и камерные винодельни у озера.',
                'content' => '<p>Уютный курортный городок на высоком берегу озера Мичиган: широкие пляжи, исторические маяки и семейные винодельни прохладного климата в 15 минутах от воды.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/popular/img-4.webp',
                    'price_usd' => 260,
                    'rating' => '4.8',
                    'region' => 'usa',
                    'country' => 'США',
                    'location_label' => 'Мичиган, США',
                    'duration' => '2 дня',
                    'activity_type' => 'Relax',
                    'card_tags' => 'Дюны,Маяки,Винодельни',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => 'День 1', 'title' => 'Пляж Сильвер-Бич и маяк', 'desc' => 'Прогулка по пирсу и пикник на закате у воды.'],
                        ['MIGX_id' => 2, 'time' => 'День 2', 'title' => 'Винная дорога Мичигана', 'desc' => 'Частная дегустация в трёх семейных поместьях региона.'],
                    ],
                ],
            ],
            [
                'alias' => 'madrid',
                'pagetitle' => 'Мадрид',
                'longtitle' => 'Мадрид: искусство, архитектура и тапас — Испания',
                'introtext' => 'Музей Прадо, солнечный парк Ретиро и вечерние гастрономические маршруты.',
                'content' => '<p>Мадрид очаровывает величественными бульварами, мировыми шедеврами в музеях Прадо и Рейна София и живой атмосферой тапас-баров в кварталах Ла-Латина и Чуэка. В наш 6-дневный тур входят закрытые экскурсии с искусствоведом и выезд в средневековый Толедо.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/popular/img-5.webp',
                    'price_usd' => 480,
                    'rating' => '4.95',
                    'region' => 'europe',
                    'country' => 'Испания',
                    'location_label' => 'Мадрид, Испания',
                    'duration' => '6 дней',
                    'activity_type' => 'Culture',
                    'card_tags' => 'Искусство и тапас,Архитектура,Музеи',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => 'День 1', 'title' => 'Гран-Виа и аперитив на крыше', 'desc' => 'Заселение в бутик-отель и закат на террасе Círculo de Bellas Artes.'],
                        ['MIGX_id' => 2, 'time' => 'День 2', 'title' => 'Музей Прадо и парк Ретиро', 'desc' => 'Авторская экскурсия с искусствоведом и прогулка на лодках по озеру.'],
                        ['MIGX_id' => 3, 'time' => 'День 3', 'title' => 'Тапас-тур по Ла-Латине и фламенко', 'desc' => 'Пять аутентичных баров и камерное вечернее выступление фламенко.'],
                    ],
                ],
            ],
            [
                'alias' => 'amalfi-coast',
                'pagetitle' => 'Амальфитанское побережье',
                'longtitle' => 'Амальфитанское побережье: Позитано, Равелло и море — Италия',
                'introtext' => 'Террасные лимонные сады, улочки Позитано, виллы Равелло и морские прогулки на катере.',
                'content' => '<p>Высеченное в отвесных известняковых скалах над Тирренским морем, Амальфитанское побережье — самая кинематографичная береговая линия Италии. Перемещайтесь между Позитано, Амальфи и Капри на частном деревянном катере gozzo, минуя горные серпантины.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/popular/amalfi-coast.webp',
                    'price_usd' => 520,
                    'rating' => '4.96',
                    'region' => 'europe',
                    'country' => 'Италия',
                    'location_label' => 'Амальфи, Италия',
                    'duration' => '5 дней',
                    'activity_type' => 'Relax',
                    'card_tags' => 'Средиземноморье,Яхты,Мишлен',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => 'День 1', 'title' => 'Позитано и закатный аперитив', 'desc' => 'Морской трансфер из Неаполя и ужин с видом на Спьяджа-Гранде.'],
                        ['MIGX_id' => 2, 'time' => 'День 2', 'title' => 'Равелло и лимонные террасы', 'desc' => 'Вилла Чимброне, «Терраса бесконечности» и семейная лимонная ферма.'],
                        ['MIGX_id' => 3, 'time' => 'День 3', 'title' => 'Круиз на Капри и скалы Фаральони', 'desc' => 'Весь день на деревянном катере с купанием в бирюзовых гротах.'],
                    ],
                ],
            ],
            [
                'alias' => 'udaipur',
                'pagetitle' => 'Удайпур',
                'longtitle' => 'Удайпур — город озёр и дворцов Раджастхана — Индия',
                'introtext' => 'Мраморные дворцы на озере Пичола, закатные лодки шикара и королевская аюрведа.',
                'content' => '<p>Окружённый древними холмами Аравалли, Удайпур завораживает белоснежными дворцами, отражающимися в глади озера Пичола, лабиринтами мастерских миниатюрной живописи и тёплым светом фонарей во дворах исторических хавели.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/hotels/Udaipur, India.webp',
                    'price_usd' => 410,
                    'rating' => '4.92',
                    'region' => 'asia',
                    'country' => 'Индия',
                    'location_label' => 'Раджастхан, Индия',
                    'duration' => '4 дня',
                    'activity_type' => 'Culture',
                    'card_tags' => 'Дворцы,Озёра,Аюрведа',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => 'День 1', 'title' => 'Закатная лодка по озеру Пичола', 'desc' => 'Прогулка мимо дворцов Джаг-Мандир и Лейк-Пэлас в золотых лучах.'],
                        ['MIGX_id' => 2, 'time' => 'День 2', 'title' => 'Городской дворец и старый базар', 'desc' => 'Экскурсия с историком по королевским залам и прогулка по лавкам специй.'],
                        ['MIGX_id' => 3, 'time' => 'День 3', 'title' => 'Дворец Муссонов и аюрведа', 'desc' => 'Панорама озёр с вершины холма и традиционный спа-ритуал.'],
                    ],
                ],
            ],
        ],
        'hotels_page' => [
            'pagetitle' => 'Отели и рестораны',
            'longtitle' => 'Отборные бутик-отели и рестораны',
            'introtext' => 'Проверенные спа-монастыри на скалах, дворцы на озере Комо, индийские резиденции и люксы в Беверли-Хиллз.',
            'alias' => 'hotels',
            'template' => 'hotels',
            'isfolder' => 1,
            'menuindex' => 2,
            'tvs' => ['hero_image' => '/assets/templates/2rism/image/hotels/Monastero.webp'],
        ],
        'hotels' => [
            [
                'alias' => 'monastero-santa-rosa',
                'pagetitle' => 'Monastero Santa Rosa Hotel & Spa',
                'introtext' => 'Восстановленный монастырь XVII века на Амальфитанском побережье с инфинити-бассейном.',
                'content' => '<p>Парящий между скалами и морем над заливом Салерно, Monastero Santa Rosa объединяет тишину старинного монастыря с подогреваемым инфинити-бассейном на краю утёса, сводчатым термальным спа и рестораном со звездой Мишлен.</p><p>Каждый из 20 номеров открывает панорамный вид на Тирренское море и террасные сады средиземноморских трав.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/hotels/Monastero.webp',
                    'price_usd' => 680,
                    'rating' => '5.0',
                    'reviews_count' => 214,
                    'region' => 'europe',
                    'country' => 'Италия',
                    'location_label' => 'Салерно, Италия',
                    'badge' => 'Лучший спа',
                    'perk' => 'Инфинити-бассейн на скале · Ресторан Мишлен · Вид на море',
                    'amenities_migx' => [
                        ['MIGX_id' => 1, 'title' => 'Подогреваемый инфинити-бассейн'],
                        ['MIGX_id' => 2, 'title' => 'Панорамные люксы с видом на море'],
                        ['MIGX_id' => 3, 'title' => 'Ресторан со звездой Мишлен'],
                        ['MIGX_id' => 4, 'title' => 'Термальный спа-комплекс'],
                        ['MIGX_id' => 5, 'title' => 'Частный морской трансфер'],
                    ],
                ],
            ],
            [
                'alias' => 'grand-hotel-tremezzo',
                'pagetitle' => 'Grand Hotel Tremezzo',
                'introtext' => 'Дворец в стиле ар-нуво на озере Комо с плавучим бассейном и вековым парком.',
                'content' => '<p>Легендарный дворец эпохи Belle Époque на западном берегу озера Комо напротив Белладжио. К услугам гостей три бассейна — включая знаменитый плавучий бассейн прямо в озере, венецианский катер-лимузин и панорамный T Spa.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/hotels/Grand Hotel.webp',
                    'price_usd' => 820,
                    'rating' => '4.9',
                    'reviews_count' => 189,
                    'region' => 'europe',
                    'country' => 'Италия',
                    'location_label' => 'Озеро Комо, Италия',
                    'badge' => 'Легенда Комо',
                    'perk' => 'Плавучий бассейн · Столетний парк · Частный катер',
                    'amenities_migx' => [
                        ['MIGX_id' => 1, 'title' => 'Плавучий бассейн на озере Комо'],
                        ['MIGX_id' => 2, 'title' => 'Террасы с видом на Белладжио'],
                        ['MIGX_id' => 3, 'title' => 'Венецианский водный лимузин'],
                        ['MIGX_id' => 4, 'title' => 'Исторический парк 100+ лет'],
                        ['MIGX_id' => 5, 'title' => 'Спа-центр T Spa'],
                    ],
                ],
            ],
            [
                'alias' => 'the-oberoi-udaivilas',
                'pagetitle' => 'The Oberoi Udaivilas, Удайпур',
                'introtext' => 'Королевский дворец-курорт на озере Пичола с приватными бассейнами и куполами.',
                'content' => '<p>Раскинувшийся на 20 гектарах цветущих садов на берегу озера Пичола, The Oberoi Udaivilas воссоздаёт романтику королевского Раджастхана: купольные залы, ручная роспись, полуприватные бассейны у люксов и прибытие на лодке на закате.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/hotels/Udaipur, India.webp',
                    'price_usd' => 540,
                    'rating' => '4.9',
                    'reviews_count' => 162,
                    'region' => 'asia',
                    'country' => 'Индия',
                    'location_label' => 'Удайпур, Индия',
                    'badge' => 'Дворец-наследие',
                    'perk' => 'Приватные дворики · Лодочный трансфер · Аюрведический спа',
                    'amenities_migx' => [
                        ['MIGX_id' => 1, 'title' => 'Полуприватные бассейны у номеров'],
                        ['MIGX_id' => 2, 'title' => 'Прибытие на лодке по озеру Пичола'],
                        ['MIGX_id' => 3, 'title' => 'Королевский аюрведический спа'],
                        ['MIGX_id' => 4, 'title' => 'Сады с павлинами'],
                    ],
                ],
            ],
            [
                'alias' => 'aka-beverly-hills',
                'pagetitle' => 'AKA Beverly Hills',
                'introtext' => 'Современные резиденции-люксы в двух шагах от Родео-Драйв с личными террасами.',
                'content' => '<p>Идеальный выбор для тех, кто ценит приватность резиденции в самом сердце Лос-Анджелеса: солнечные балконы с видом на Голливудские холмы, дизайнерские кухни и круглосуточный персональный консьерж.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/hotels/AKA Beverly Hills.webp',
                    'price_usd' => 490,
                    'rating' => '4.8',
                    'reviews_count' => 143,
                    'region' => 'usa',
                    'country' => 'США',
                    'location_label' => 'Лос-Анджелес, США',
                    'badge' => 'Городской люкс',
                    'perk' => 'Приватные террасы · Рядом с Родео-Драйв · Лаунж на крыше',
                    'amenities_migx' => [
                        ['MIGX_id' => 1, 'title' => 'Терраса с видом на Голливуд'],
                        ['MIGX_id' => 2, 'title' => 'В шаге от Родео-Драйв'],
                        ['MIGX_id' => 3, 'title' => 'Консьерж 24/7'],
                        ['MIGX_id' => 4, 'title' => 'Дизайнерская кухня в номере'],
                    ],
                ],
            ],
            [
                'alias' => 'post-ranch-inn',
                'pagetitle' => 'Post Ranch Inn, Биг-Сур',
                'introtext' => 'Архитектурные виллы среди секвой на высоте 360 метров над Тихим океаном.',
                'content' => '<p>Расположенный на высоком хребте Биг-Сура, Post Ranch Inn создан из натурального дерева, стекла и камня. Просыпайтесь над тихоокеанским туманом, отдыхайте в горячих бассейнах на утёсе и ужинайте в панорамном ресторане Sierra Mar.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/hotels/post-ranch-inn.webp',
                    'price_usd' => 790,
                    'rating' => '5.0',
                    'reviews_count' => 176,
                    'region' => 'usa',
                    'country' => 'США',
                    'location_label' => 'Биг-Сур, США',
                    'badge' => 'Эко-люкс',
                    'perk' => 'Горячие бассейны на утёсе · Наблюдение за звёздами · Ресторан Sierra Mar',
                    'amenities_migx' => [
                        ['MIGX_id' => 1, 'title' => 'Подогреваемые бассейны на обрыве'],
                        ['MIGX_id' => 2, 'title' => 'Виллы на деревьях из секвойи'],
                        ['MIGX_id' => 3, 'title' => 'Вечерние сеансы с астрономом'],
                        ['MIGX_id' => 4, 'title' => 'Авторский завтрак включён'],
                    ],
                ],
            ],
            [
                'alias' => 'palacio-de-los-duques',
                'pagetitle' => 'Palacio de los Duques, Мадрид',
                'introtext' => 'Аристократический дворец XIX века со скрытым садом и бассейном на крыше.',
                'content' => '<p>В паре минут ходьбы от Королевского дворца и Оперы Мадрида: интерьеры по мотивам полотен Веласкеса, собственный исторический сад площадью 1000 м² и терраса с бассейном с видом на крыши старого города.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/hotels/palacio-de-los-duques.webp',
                    'price_usd' => 440,
                    'rating' => '4.85',
                    'reviews_count' => 154,
                    'region' => 'europe',
                    'country' => 'Испания',
                    'location_label' => 'Мадрид, Испания',
                    'badge' => 'Дворец XIX века',
                    'perk' => 'Секретный сад 1000 м² · Бассейн на крыше · Рядом с Королевским дворцом',
                    'amenities_migx' => [
                        ['MIGX_id' => 1, 'title' => 'Исторический частный сад 1000 м²'],
                        ['MIGX_id' => 2, 'title' => 'Бассейн и бар на крыше'],
                        ['MIGX_id' => 3, 'title' => 'Спа-центр Thai Room'],
                        ['MIGX_id' => 4, 'title' => '2 минуты до Королевского дворца'],
                    ],
                ],
            ],
        ],
        'guides_page' => [
            'pagetitle' => 'Гайды',
            'longtitle' => 'Советы, истории и пошаговые маршруты',
            'introtext' => 'Авторские прогулки по районам, гастрономические маршруты и лучшие фототочки от местных экспертов.',
            'alias' => 'guides',
            'template' => 'guides',
            'isfolder' => 1,
            'menuindex' => 3,
            'tvs' => ['hero_image' => '/assets/templates/2rism/image/travel/Brooklyn Bridge.webp'],
        ],
        'guides' => [
            [
                'alias' => 'east-village-ice-cream-crawl',
                'pagetitle' => 'Гастро-маршрут по джелатериям Ист-Виллидж',
                'introtext' => 'Пять легендарных авторских кафе-мороженых на пешем маршруте длиной 2,5 км по Манхэттену.',
                'content' => '<p>В нью-йоркском Ист-Виллидж скрыта одна из самых интересных коллекций крафтовых джелатерий в мире. От классического французского сливочного вкуса до азиатских ботанических сочетаний — маршрут идеально расписан по часам.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/travel/East Village.webp',
                    'badge' => 'Гастро и культура',
                    'read_time' => '4 мин чтения',
                    'author_name' => 'Мария Филипс',
                    'reviews_count' => 12,
                    'duration' => 'Длительность: ~3.5 часа · Дистанция: 2.5 км · 5 остановок',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => '13:00', 'title' => "Morgenstern's Finest Ice Cream", 'desc' => 'Начинаем с французского заварного мороженого — обязательно попробуйте Raw Milk и жжёный мёд.'],
                        ['MIGX_id' => 2, 'time' => '14:00', 'title' => 'Van Leeuwen Artisan Scoop Shop', 'desc' => 'Прогулка по St. Marks Place ради сицилийской фисташки и нежных веганских вкусов.'],
                        ['MIGX_id' => 3, 'time' => '15:15', 'title' => 'Sundaes and Cones', 'desc' => 'Любимое место местных со вкусами таро, чёрного кунжута и васаби.'],
                        ['MIGX_id' => 4, 'time' => '16:30', 'title' => "Ray's Candy Store и Томпкинс-Сквер", 'desc' => 'Финальная остановка с классическими бейнетами и кофе в тени парка.'],
                    ],
                ],
            ],
            [
                'alias' => 'brooklyn-bridge-photo-walk',
                'pagetitle' => 'Кинематографичная фотопрогулка по Бруклинскому мосту',
                'introtext' => 'Как поймать «золотой час» от брусчатки ДАМБО до готических арок и панорамы Манхэттена.',
                'content' => '<p>На Бруклинском мосту свет и время решают всё. Стартуйте на рассвете в районе ДАМБО до прихода туристических групп, поднимитесь на пешеходный променад в тёплых лучах и завершите прогулку эспрессо на пирсе №1.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/travel/Brooklyn Bridge.webp',
                    'badge' => 'Фотография',
                    'read_time' => '6 мин чтения',
                    'author_name' => 'Джеймс Кальцони',
                    'reviews_count' => 17,
                    'duration' => 'Длительность: ~4.5 часа · Дистанция: 4.5 км · 4 локации',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => '06:30', 'title' => 'Washington St & Water St (DUMBO)', 'desc' => 'Знаменитый кадр с опорой Манхэттенского моста между кирпичными складами.'],
                        ['MIGX_id' => 2, 'time' => '07:45', 'title' => 'Пешеходный променад Бруклинского моста', 'desc' => 'Снимайте ритм стальных вант и готические каменные арки на 35 мм.'],
                        ['MIGX_id' => 3, 'time' => '09:15', 'title' => 'Кофейная пауза у Fulton Ferry Landing', 'desc' => 'Открытая панорама Нижнего Манхэттена и свежая выпечка.'],
                        ['MIGX_id' => 4, 'time' => '10:30', 'title' => 'Brooklyn Bridge Park Pier 1', 'desc' => 'Спокойный финал с видом на гавань и остров Говернорс.'],
                    ],
                ],
            ],
            [
                'alias' => 'amalfi-coast-villages',
                'pagetitle' => 'Деревни Амальфи и тропа лимонных террас',
                'introtext' => 'Неспешный маршрут от садов Равелло сквозь ароматные лимонные рощи к бирюзовым бухтам.',
                'content' => '<p>Забудьте о пробках на трассе SS163 и откройте Амальфи так, как его знают местные: по старинным каменным тропам, спускающимся из высокогорного Равелло сквозь лимонные сады прямо к воде.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/hotels/Monastero.webp',
                    'badge' => 'Морской маршрут',
                    'read_time' => '5 мин чтения',
                    'author_name' => 'София Моретти',
                    'reviews_count' => 24,
                    'duration' => 'Длительность: целый день · Дистанция: 6.5 км · 4 локации',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => '09:00', 'title' => 'Сады виллы Чимброне (Равелло)', 'desc' => 'Приходите к открытию, чтобы застать «Террасу бесконечности» в тишине.'],
                        ['MIGX_id' => 2, 'time' => '11:30', 'title' => 'Тропа лимонов (Sentiero dei Limoni)', 'desc' => 'Спуск по тенистым каменным ступеням среди рощ Майори и Минори.'],
                        ['MIGX_id' => 3, 'time' => '14:00', 'title' => 'Обед у моря в Конка-дей-Марини', 'desc' => 'Свежая паста шалатьелли с морепродуктами в тихой рыбацкой бухте.'],
                        ['MIGX_id' => 4, 'time' => '18:00', 'title' => 'Возвращение в Позитано по воде', 'desc' => 'Закатный вид на огни Позитано с борта катера с бокалом франчакорты.'],
                    ],
                ],
            ],
            [
                'alias' => 'madrid-48-hours',
                'pagetitle' => '48 часов в Мадриде: музеи, крыши и тапас',
                'introtext' => 'Как соединить шедевры Прадо, прогулку по Ретиро, вермутерии и закат над Гран-Виа.',
                'content' => '<p>Мадрид раскрывается тем, кто принимает его неспешный ритм: утренние музеи без спешки, тенистый парк Ретиро днём, вермут в Литературном квартале и долгий ужин в тапас-барах Ла-Латины.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/popular/img-5.webp',
                    'badge' => 'Уикенд в городе',
                    'read_time' => '5 мин чтения',
                    'author_name' => 'Диего Наварро',
                    'reviews_count' => 19,
                    'duration' => 'Длительность: 2 дня · Пеший центр · 4 района',
                    'itinerary_migx' => [
                        ['MIGX_id' => 1, 'time' => '10:00', 'title' => 'Музей Прадо и квартал Литераторов', 'desc' => 'Залы Веласкеса и Гойи, затем прогулка по старинным улочкам центра.'],
                        ['MIGX_id' => 2, 'time' => '14:00', 'title' => 'Хрустальный дворец и озеро Ретиро', 'desc' => 'Отдых в тенистом парке и кофе с видом на стеклянный павильон.'],
                        ['MIGX_id' => 3, 'time' => '19:30', 'title' => 'Терраса Círculo de Bellas Artes', 'desc' => 'Панорама 360° на купола Гран-Виа в лучах заката.'],
                        ['MIGX_id' => 4, 'time' => '21:30', 'title' => 'Тапас-маршрут по улице Cava Baja', 'desc' => 'Хамон иберико, крокеты и риоха в трёх исторических тавернах.'],
                    ],
                ],
            ],
        ],
        'activities_page' => [
            'pagetitle' => 'Активности',
            'longtitle' => 'Подборка активных приключений',
            'introtext' => 'Морские регаты, альпийское скалолазание, горнолыжные сафари и живописные треки.',
            'alias' => 'activities',
            'template' => 'activities',
            'isfolder' => 1,
            'menuindex' => 4,
            'tvs' => ['hero_image' => '/assets/templates/2rism/image/activities/Sailing.webp'],
        ],
        'activities' => [
            [
                'alias' => 'sailing',
                'pagetitle' => 'Яхтинг',
                'introtext' => 'Регаты, закатные круизы и переходы между островами.',
                'content' => '<p>Частные катамараны и классические парусные яхты с опытным шкипером: от тихих бухт Флориды до скалистого побережья Амальфи.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/activities/Sailing.webp',
                    'exp_count' => '18 экспедиций',
                    'activity_type' => 'Extreme',
                ],
            ],
            [
                'alias' => 'climbing',
                'pagetitle' => 'Скалолазание',
                'introtext' => 'Альпийские вершины, виа-ферраты и скальные каньоны с сертифицированными гидами.',
                'content' => '<p>Маршруты для разных уровней подготовки в сопровождении сертифицированных горных гидов IFMGA и с проживанием в дизайнерских лоджах.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/activities/Climbing.webp',
                    'exp_count' => '12 маршрутов',
                    'activity_type' => 'Sport',
                ],
            ],
            [
                'alias' => 'skiing',
                'pagetitle' => 'Горные лыжи',
                'introtext' => 'Пухляк, ски-сафари и камерные шале в Альпах и Скалистых горах.',
                'content' => '<p>Шале формата ski-in/ski-out, гиды по фрирайду, гастрономические рестораны на склонах и вечерний отдых в термальных спа.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/activities/Skiing.webp',
                    'exp_count' => '24 курорта',
                    'activity_type' => 'Extreme',
                ],
            ],
            [
                'alias' => 'hiking',
                'pagetitle' => 'Треккинг',
                'introtext' => 'Национальные парки, рощи секвой, горные хребты и озёрные петли.',
                'content' => '<p>Неизбитые тропы и главные национальные парки мира с локальными натуралистами, трансферами и продуманным комфортом на каждом этапе.</p>',
                'tvs' => [
                    'hero_image' => '/assets/templates/2rism/image/activities/Hiking.webp',
                    'exp_count' => '36 маршрутов',
                    'activity_type' => 'Sport',
                ],
            ],
        ],
        'about' => [
            'pagetitle' => 'О нас',
            'longtitle' => 'Создаём аутентичные путешествия с 2014 года',
            'introtext' => 'В 2rism мы верим, что путешествие — это не просто смена локации, а живая связь с культурой, природой и людьми.',
            'content' => '<p>Основанное независимыми архитекторами путешествий в 2014 году, агентство 2rism лично инспектирует каждый бутик-отель, горного гида и городской гастрономический маршрут в каталоге.</p><p>Мы работаем напрямую с семейными отелями и сертифицированными специалистами, чтобы ваша поездка была безупречной от первой заявки до возвращения домой.</p>',
            'alias' => 'about',
            'template' => 'about',
            'menuindex' => 5,
            'tvs' => [
                'hero_image' => '/assets/templates/2rism/image/about/about.webp',
                'stats_migx' => [
                    ['MIGX_id' => 1, 'value' => '150+', 'label' => 'Авторских направлений'],
                    ['MIGX_id' => 2, 'value' => '42k+', 'label' => 'Довольных клиентов'],
                    ['MIGX_id' => 3, 'value' => '99.2%', 'label' => 'Индекс рекомендаций'],
                    ['MIGX_id' => 4, 'value' => '24/7', 'label' => 'Консьерж-поддержка'],
                ],
            ],
        ],
        'contact' => [
            'pagetitle' => 'Контакты',
            'longtitle' => 'Свяжитесь со специалистами 2rism',
            'introtext' => 'Поможем собрать индивидуальный маршрут, забронировать бутик-отель или организовать консьерж-сопровождение.',
            'alias' => 'contact',
            'template' => 'contact',
            'menuindex' => 6,
        ],
        'search' => [
            'pagetitle' => 'Поиск',
            'longtitle' => 'Поиск направлений, отелей и гайдов',
            'introtext' => 'Найдите идеальный маршрут, отель или активность по всему миру.',
            'alias' => 'search',
            'template' => 'search',
            'hidemenu' => 1,
            'searchable' => 0,
            'tvs' => ['seo_noindex' => '1'],
        ],
        'my_trips' => [
            'pagetitle' => 'Мои поездки',
            'longtitle' => 'Мои поездки и избранное',
            'introtext' => 'Сохранённые направления, маршруты из гайдов и подтверждённые бронирования отелей.',
            'alias' => 'my-trips',
            'template' => 'my_trips',
            'hidemenu' => 1,
            'searchable' => 0,
            'tvs' => ['seo_noindex' => '1'],
        ],
        '404' => [
            'pagetitle' => 'Страница не найдена',
            'longtitle' => '404 — Страница не найдена',
            'introtext' => 'Запрашиваемая страница не найдена.',
            'alias' => '404',
            'template' => '404',
            'hidemenu' => 1,
            'searchable' => 0,
            'tvs' => ['seo_noindex' => '1'],
        ],
    ],
];

// 12. Seed Both Contexts & Track Resource Keys for EN <-> RU Linking
$createdIds = ['web' => [], 'ru' => []];

foreach ($datasets as $ctx => $ds) {
    $homeRes = $upsertResource($ctx, 0, $ds['home']);
    $createdIds[$ctx]['home'] = (int) $homeRes->get('id');

    $destContainer = $upsertResource($ctx, 0, $ds['destinations_page'], $ds['destinations_page']['tvs'] ?? []);
    $createdIds[$ctx]['destinations'] = (int) $destContainer->get('id');
    foreach ($ds['destinations'] as $idx => $item) {
        $r = $upsertResource($ctx, (int) $destContainer->get('id'), [
            'pagetitle' => $item['pagetitle'],
            'longtitle' => $item['longtitle'],
            'introtext' => $item['introtext'],
            'content' => $item['content'],
            'alias' => $item['alias'],
            'template' => 'destination_detail',
            'menuindex' => $idx,
        ], $item['tvs']);
        $createdIds[$ctx]['dest:' . $item['alias']] = (int) $r->get('id');
    }

    $hotelContainer = $upsertResource($ctx, 0, $ds['hotels_page'], $ds['hotels_page']['tvs'] ?? []);
    $createdIds[$ctx]['hotels'] = (int) $hotelContainer->get('id');
    foreach ($ds['hotels'] as $idx => $item) {
        $r = $upsertResource($ctx, (int) $hotelContainer->get('id'), [
            'pagetitle' => $item['pagetitle'],
            'longtitle' => $item['pagetitle'],
            'introtext' => $item['introtext'],
            'content' => $item['content'],
            'alias' => $item['alias'],
            'template' => 'hotel_detail',
            'menuindex' => $idx,
        ], $item['tvs']);
        $createdIds[$ctx]['hotel:' . $item['alias']] = (int) $r->get('id');
    }

    $guideContainer = $upsertResource($ctx, 0, $ds['guides_page'], $ds['guides_page']['tvs'] ?? []);
    $createdIds[$ctx]['guides'] = (int) $guideContainer->get('id');
    foreach ($ds['guides'] as $idx => $item) {
        $r = $upsertResource($ctx, (int) $guideContainer->get('id'), [
            'pagetitle' => $item['pagetitle'],
            'longtitle' => $item['pagetitle'],
            'introtext' => $item['introtext'],
            'content' => $item['content'],
            'alias' => $item['alias'],
            'template' => 'guide_detail',
            'menuindex' => $idx,
        ], $item['tvs']);
        $createdIds[$ctx]['guide:' . $item['alias']] = (int) $r->get('id');
    }

    $actContainer = $upsertResource($ctx, 0, $ds['activities_page'], $ds['activities_page']['tvs'] ?? []);
    $createdIds[$ctx]['activities'] = (int) $actContainer->get('id');
    foreach ($ds['activities'] as $idx => $item) {
        $r = $upsertResource($ctx, (int) $actContainer->get('id'), [
            'pagetitle' => $item['pagetitle'],
            'longtitle' => $item['pagetitle'],
            'introtext' => $item['introtext'],
            'content' => $item['content'],
            'alias' => $item['alias'],
            'template' => 'activity_detail',
            'menuindex' => $idx,
        ], $item['tvs']);
        $createdIds[$ctx]['act:' . $item['alias']] = (int) $r->get('id');
    }

    foreach (['about', 'contact', 'search', 'my_trips', '404'] as $singleKey) {
        $r = $upsertResource($ctx, 0, $ds[$singleKey], $ds[$singleKey]['tvs'] ?? []);
        $createdIds[$ctx][$singleKey] = (int) $r->get('id');
    }

    // Bind site_start & error_page per context
    $setContextSetting($ctx, 'site_start', (string) $createdIds[$ctx]['home']);
    $setContextSetting($ctx, 'error_page', (string) $createdIds[$ctx]['404']);
}

// Also set global error_page
$errSetting = $modx->getObject(modSystemSetting::class, ['key' => 'error_page']);
if ($errSetting) {
    $errSetting->set('value', (string) $createdIds['web']['404']);
    $errSetting->save();
}

// 13. XML Sitemap Resource (/sitemap.xml)
$xmlCt = $modx->getObject(modContentType::class, ['mime_type' => 'text/xml']);
$upsertResource('web', 0, [
    'pagetitle' => 'XML Sitemap',
    'alias' => 'sitemap',
    'template' => 'sitemap',
    'hidemenu' => 1,
    'searchable' => 0,
    'content_type' => $xmlCt ? (int) $xmlCt->get('id') : 2,
    'uri_override' => 1,
    'uri' => 'sitemap.xml',
]);

// 14. Cross-link EVERY EN <-> RU Resource via linked_resource_id TV (for hreflang & language switch)
foreach ($createdIds['web'] as $slugKey => $enId) {
    $ruId = $createdIds['ru'][$slugKey] ?? 0;
    if ($ruId > 0) {
        $enRes = $modx->getObject(modResource::class, $enId);
        $ruRes = $modx->getObject(modResource::class, $ruId);
        if ($enRes && $ruRes) {
            $enRes->setTVValue('linked_resource_id', (string) $ruId);
            $ruRes->setTVValue('linked_resource_id', (string) $enId);
        }
    }
}

// 15. Seed Initial Demo Reviews & Booking (only if empty)
$prefix = (string) $modx->getOption('table_prefix', null, 'modx_');
$existingComments = (int) $modx->query("SELECT COUNT(*) FROM `{$prefix}tworism_comments`")->fetchColumn();
if ($existingComments === 0) {
    $bookingService->addComment([
        'resource_id' => $createdIds['web']['hotel:monastero-santa-rosa'],
        'author_name' => 'Elena Rostova',
        'rating' => 5,
        'body' => 'The cliffside infinity pool at sunrise is unforgettable. Impeccable concierge service and Michelin dinner.',
    ]);
    $bookingService->addComment([
        'resource_id' => $createdIds['ru']['hotel:monastero-santa-rosa'],
        'author_name' => 'Анна Соколова',
        'rating' => 5,
        'body' => 'Инфинити-бассейн на рассвете над морем — абсолютный восторг. Потрясающий спа и ресторан Мишлен.',
    ]);
    $bookingService->addComment([
        'resource_id' => $createdIds['web']['guide:brooklyn-bridge-photo-walk'],
        'author_name' => 'Marcus Vance',
        'rating' => 5,
        'body' => 'Followed the 6:30 AM timing exactly — got completely empty bridge shots and the best espresso in DUMBO.',
    ]);
}

$existingBookings = (int) $modx->query("SELECT COUNT(*) FROM `{$prefix}tworism_bookings`")->fetchColumn();
if ($existingBookings === 0) {
    $bookingService->createBooking([
        'hotel_id' => $createdIds['web']['hotel:monastero-santa-rosa'],
        'guest_name' => 'Demo Explorer',
        'guest_email' => 'explorer@2rism.travel',
        'checkin_date' => '2027-06-14',
        'nights' => 3,
        'guests' => 2,
        'currency' => 'USD',
        'notes' => 'Ocean view terrace suite preferred',
        'lang' => 'en',
    ]);
}

// Refresh MODX cache so all routes and context maps update cleanly
$modx->getCacheManager()->refresh();
echo "[seed] 2rism MODX 3 seed completed: " . count($createdIds['web']) . " EN + " . count($createdIds['ru']) . " RU resources linked.\n";
