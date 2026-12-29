<?php
/**
 * TworismRouter plugin (OnHandleRequest)
 * 1. Routes /api/v1/* JSON endpoints (booking, contact, newsletter, comment, catalog, rates).
 * 2. Routes /ru/... requests to the 'ru' MODX context while keeping '/' on 'web' (EN).
 */
declare(strict_types=1);

if ($modx->context->get('key') === 'mgr') {
    return;
}

require_once MODX_CORE_PATH . 'components/tworism/bootstrap.php';

use Tworism\Services\BookingService;
use Tworism\Services\CatalogService;
use Tworism\Services\CurrencyService;
use Tworism\Services\LocaleService;

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$q = trim((string) ($_REQUEST['q'] ?? ltrim($requestPath, '/')), '/');

// 1. JSON API Router (/api/v1/*)
if (str_starts_with($q, 'api/v1/')) {
    header('Content-Type: application/json; charset=UTF-8');
    $endpoint = substr($q, strlen('api/v1/'));
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

    $locale = new LocaleService($modx);
    $currency = new CurrencyService($modx);
    $catalog = new CatalogService($modx, $locale);
    $booking = new BookingService($modx, $currency);

    $readJson = static function (): array {
        $raw = file_get_contents('php://input');
        if (is_string($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }
        return $_POST;
    };

    $requireCsrf = static function (array $payload): void {
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($payload['csrf'] ?? null);
        if (!tworism_verify_csrf(is_string($token) ? $token : null)) {
            http_response_code(403);
            echo json_encode(['ok' => false, 'error' => 'Invalid CSRF token'], JSON_UNESCAPED_UNICODE);
            exit;
        }
    };

    if ($endpoint === 'rates' && $method === 'GET') {
        echo json_encode(['ok' => true, 'rates' => $currency->getRates()], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($endpoint === 'catalog' && $method === 'GET') {
        $type = ($_GET['type'] ?? 'destinations') === 'hotels' ? 'hotels' : 'destinations';
        $ctx = ($_GET['lang'] ?? 'en') === 'ru' ? 'ru' : 'web';
        $t = $locale->getStrings($ctx === 'ru' ? 'ru' : 'en');

        $items = $catalog->getItems($type, [
            'region' => $_GET['region'] ?? 'all',
            'q' => $_GET['s'] ?? '',
            'max_price' => $_GET['max_price'] ?? 0,
            'sort' => $_GET['sort'] ?? 'popular',
        ], $ctx);

        $htmlParts = [];
        if ($items === []) {
            $htmlParts[] = '<div class="empty-state" style="grid-column:1/-1;">' . tworism_esc($t['search_empty']) . '</div>';
        } elseif ($type === 'destinations') {
            foreach ($items as $item) {
                $tagsHtml = '';
                foreach (array_slice($item['tags'], 0, 1) as $tag) {
                    $tagsHtml .= '<span class="tag-pill">' . tworism_esc($tag) . '</span>';
                }
                if ($item['duration'] !== '') {
                    $tagsHtml .= '<span class="tag-pill">' . tworism_esc($item['duration']) . '</span>';
                }
                $htmlParts[] = '<article class="section__card" data-region="' . tworism_esc($item['region']) . '">'
                    . '<div class="section__img-wrap">'
                    . '<img class="section__img" src="' . tworism_esc($item['image']) . '" alt="' . tworism_esc($item['pagetitle']) . '" width="400" height="320" loading="lazy">'
                    . '<span class="card__chip" data-price-usd="' . (int) $item['price_usd'] . '" data-price-prefix="' . tworism_esc($t['from_price']) . ' ">' . tworism_esc($t['from_price']) . ' $' . (int) $item['price_usd'] . '</span>'
                    . '<button class="card__btn-favorite" type="button" data-id="' . tworism_esc($item['alias']) . '" data-title="' . tworism_esc($item['pagetitle']) . '" data-url="' . tworism_esc($item['url']) . '" data-location="' . tworism_esc($item['location_label']) . '">'
                    . '<svg class="heart-icon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>'
                    . '</button></div>'
                    . '<div class="section__card-body">'
                    . '<div class="card__meta"><h3 class="section__title">' . tworism_esc($item['pagetitle']) . '</h3><span class="card__rating">★ ' . tworism_esc($item['rating']) . '</span></div>'
                    . '<div class="section__subtitle section__subtitle--nocenter"><img class="subtitle__svg" src="/assets/templates/2rism/image/hotels/location.svg" alt="" width="14" height="14"><span>' . tworism_esc($item['location_label']) . '</span></div>'
                    . '<div class="card__tags">' . $tagsHtml . '</div></div>'
                    . '<a href="' . tworism_esc($item['url']) . '" class="card__link" aria-label="' . tworism_esc($item['pagetitle']) . '"></a></article>';
            }
        } else {
            foreach ($items as $item) {
                $badge = $item['badge'] !== '' ? '<span class="hotel__badge">' . tworism_esc($item['badge']) . '</span>' : '';
                $perk = $item['perk'] !== '' ? '<p class="hotel__perk">' . tworism_esc($item['perk']) . '</p>' : '';
                $htmlParts[] = '<article class="section__card section__card--hotel" data-hotel-id="' . tworism_esc($item['alias']) . '">'
                    . '<div class="hotel__img-wrap">'
                    . '<img class="section__img--hotels" src="' . tworism_esc($item['image']) . '" alt="' . tworism_esc($item['pagetitle']) . '" width="320" height="380" loading="lazy">'
                    . $badge
                    . '<span class="hotel__price" data-price-usd="' . (int) $item['price_usd'] . '" data-price-suffix=" <small>' . tworism_esc($t['per_night']) . '</small>">$' . (int) $item['price_usd'] . ' <small>' . tworism_esc($t['per_night']) . '</small></span>'
                    . '</div><div class="hotel__body">'
                    . '<h3 class="section__title--hotels"><a href="' . tworism_esc($item['url']) . '">' . tworism_esc($item['pagetitle']) . '</a></h3>'
                    . '<div class="card__location"><span class="section__subtitle"><img class="subtitle__svg" src="/assets/templates/2rism/image/hotels/location.svg" alt="" width="14" height="14"><span>' . tworism_esc($item['location_label']) . '</span></span>'
                    . '<div class="rating"><span style="color:#f59e0b;font-weight:600;font-size:14px;">★ ' . tworism_esc($item['rating']) . '</span></div></div>'
                    . $perk
                    . '<a class="card__action-link" href="' . tworism_esc($item['url']) . '">' . tworism_esc($t['view_details']) . '</a>'
                    . '</div></article>';
            }
        }

        echo json_encode(['ok' => true, 'count' => count($items), 'html' => implode("\n", $htmlParts)], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($endpoint === 'booking' && $method === 'POST') {
        $payload = $readJson();
        $requireCsrf($payload);
        echo json_encode($booking->createBooking($payload), JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($endpoint === 'contact' && $method === 'POST') {
        $payload = $readJson();
        $requireCsrf($payload);
        echo json_encode($booking->createInquiry($payload), JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($endpoint === 'newsletter' && $method === 'POST') {
        $payload = $readJson();
        $requireCsrf($payload);
        echo json_encode($booking->subscribe((string) ($payload['email'] ?? ''), (string) ($payload['lang'] ?? 'en')), JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($endpoint === 'comment' && $method === 'POST') {
        $payload = $readJson();
        $requireCsrf($payload);
        echo json_encode($booking->addComment($payload), JSON_UNESCAPED_UNICODE);
        exit;
    }

    http_response_code(404);
    echo json_encode(['ok' => false, 'error' => 'Endpoint not found'], JSON_UNESCAPED_UNICODE);
    exit;
}

// 2. Multilingual Context Router (/ru/... -> 'ru' context)
$rawQ = ltrim((string) ($_REQUEST['q'] ?? ltrim($requestPath, '/')), '/');
if ($rawQ === 'ru' || str_starts_with($rawQ, 'ru/')) {
    $modx->switchContext('ru');
    $stripped = $rawQ === 'ru' ? '' : substr($rawQ, 3);
    $_REQUEST['q'] = $stripped;
    $_GET['q'] = $stripped;
}