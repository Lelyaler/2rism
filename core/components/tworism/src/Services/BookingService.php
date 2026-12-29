<?php

declare(strict_types=1);

namespace Tworism\Services;

use MODX\Revolution\modResource;
use MODX\Revolution\modX;
use PDO;

final class BookingService
{
    private string $prefix;

    public function __construct(
        private readonly modX $modx,
        private readonly CurrencyService $currency
    ) {
        $this->prefix = (string) $this->modx->getOption('table_prefix', null, 'modx_');
    }

    public function ensureTables(): void
    {
        $sqls = [
            "CREATE TABLE IF NOT EXISTS `{$this->prefix}tworism_bookings` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `booking_ref` VARCHAR(20) NOT NULL UNIQUE,
                `hotel_id` INT UNSIGNED NOT NULL,
                `hotel_title` VARCHAR(255) NOT NULL,
                `guest_name` VARCHAR(120) NOT NULL,
                `guest_email` VARCHAR(190) NOT NULL,
                `checkin_date` VARCHAR(32) NOT NULL DEFAULT '',
                `nights` TINYINT UNSIGNED NOT NULL DEFAULT 3,
                `guests` TINYINT UNSIGNED NOT NULL DEFAULT 2,
                `currency` VARCHAR(8) NOT NULL DEFAULT 'USD',
                `total_amount` INT UNSIGNED NOT NULL DEFAULT 0,
                `total_formatted` VARCHAR(40) NOT NULL DEFAULT '',
                `notes` TEXT NULL,
                `lang` VARCHAR(8) NOT NULL DEFAULT 'en',
                `status` VARCHAR(24) NOT NULL DEFAULT 'confirmed',
                `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX `idx_hotel` (`hotel_id`),
                INDEX `idx_created` (`created_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS `{$this->prefix}tworism_inquiries` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(120) NOT NULL,
                `email` VARCHAR(190) NOT NULL,
                `topic` VARCHAR(80) NOT NULL DEFAULT 'General',
                `message` TEXT NOT NULL,
                `lang` VARCHAR(8) NOT NULL DEFAULT 'en',
                `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX `idx_created` (`created_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS `{$this->prefix}tworism_subscribers` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `email` VARCHAR(190) NOT NULL UNIQUE,
                `lang` VARCHAR(8) NOT NULL DEFAULT 'en',
                `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS `{$this->prefix}tworism_comments` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `resource_id` INT UNSIGNED NOT NULL,
                `author_name` VARCHAR(120) NOT NULL,
                `author_email` VARCHAR(190) NOT NULL DEFAULT '',
                `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
                `body` TEXT NOT NULL,
                `approved` TINYINT(1) NOT NULL DEFAULT 1,
                `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX `idx_resource` (`resource_id`, `approved`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        ];

        foreach ($sqls as $sql) {
            $this->modx->exec($sql);
        }
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function createBooking(array $data): array
    {
        $hotelId = (int) ($data['hotel_id'] ?? 0);
        $guestName = trim((string) ($data['guest_name'] ?? ''));
        $guestEmail = trim((string) ($data['guest_email'] ?? ''));
        $checkin = trim((string) ($data['checkin_date'] ?? ''));
        $nights = max(1, min(30, (int) ($data['nights'] ?? 3)));
        $guests = max(1, min(10, (int) ($data['guests'] ?? 2)));
        $notes = trim((string) ($data['notes'] ?? ''));
        $lang = (($data['lang'] ?? 'en') === 'ru') ? 'ru' : 'en';
        $curr = strtoupper(trim((string) ($data['currency'] ?? 'USD')));

        if ($hotelId <= 0 || $guestName === '' || !filter_var($guestEmail, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'error' => $lang === 'ru' ? 'Проверьте имя, email и выбранный отель.' : 'Please provide a valid name, email, and hotel.'];
        }

        /** @var modResource|null $hotel */
        $hotel = $this->modx->getObject(modResource::class, ['id' => $hotelId, 'published' => 1, 'deleted' => 0]);
        if (!$hotel) {
            return ['ok' => false, 'error' => $lang === 'ru' ? 'Отель не найден.' : 'Selected hotel not found.'];
        }

        // Authoritative server-side price calculation (never trust client totals)
        $priceStmt = $this->modx->prepare(
            "SELECT cv.value FROM `{$this->prefix}site_tmplvar_contentvalues` cv
             INNER JOIN `{$this->prefix}site_tmplvars` tv ON tv.id = cv.tmplvarid
             WHERE cv.contentid = ? AND tv.name = 'price_usd' LIMIT 1"
        );
        $rawPrice = ($priceStmt && $priceStmt->execute([$hotelId])) ? (int) $priceStmt->fetchColumn() : 0;
        $baseUsd = max(100, $rawPrice);
        $totalUsd = $baseUsd * $nights;
        $totalAmount = $this->currency->convert($totalUsd, $curr);
        $totalFormatted = $this->currency->format($totalUsd, $curr);
        $bookingRef = '#TRV-' . random_int(1000, 9999);
        $hotelTitle = (string) $hotel->get('pagetitle');

        $stmt = $this->modx->prepare(
            "INSERT INTO `{$this->prefix}tworism_bookings`
            (booking_ref, hotel_id, hotel_title, guest_name, guest_email, checkin_date, nights, guests, currency, total_amount, total_formatted, notes, lang)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $bookingRef,
            $hotelId,
            $hotelTitle,
            mb_substr($guestName, 0, 120),
            mb_substr($guestEmail, 0, 190),
            mb_substr($checkin, 0, 32),
            $nights,
            $guests,
            in_array($curr, ['USD', 'EUR', 'GBP'], true) ? $curr : 'USD',
            $totalAmount,
            $totalFormatted,
            mb_substr($notes, 0, 1000),
            $lang,
        ]);

        return [
            'ok' => true,
            'booking' => [
                'ref' => $bookingRef,
                'hotel_id' => $hotelId,
                'hotel' => $hotelTitle,
                'guest_name' => $guestName,
                'checkin_date' => $checkin,
                'nights' => $nights,
                'guests' => $guests,
                'currency' => $curr,
                'total' => $totalFormatted,
                'date' => date('Y-m-d'),
            ],
        ];
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function createInquiry(array $data): array
    {
        $name = trim((string) ($data['name'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));
        $topic = trim((string) ($data['topic'] ?? 'General'));
        $message = trim((string) ($data['message'] ?? ''));
        $lang = (($data['lang'] ?? 'en') === 'ru') ? 'ru' : 'en';

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($message) < 5) {
            return ['ok' => false, 'error' => $lang === 'ru' ? 'Заполните имя, корректный email и сообщение (от 5 символов).' : 'Please fill in your name, a valid email, and a message (min 5 characters).'];
        }

        $stmt = $this->modx->prepare(
            "INSERT INTO `{$this->prefix}tworism_inquiries` (name, email, topic, message, lang) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            mb_substr($name, 0, 120),
            mb_substr($email, 0, 190),
            mb_substr($topic, 0, 80),
            mb_substr($message, 0, 3000),
            $lang,
        ]);

        return ['ok' => true, 'id' => (int) $this->modx->lastInsertId()];
    }

    /**
     * @return array<string, mixed>
     */
    public function subscribe(string $email, string $lang = 'en'): array
    {
        $cleanEmail = trim($email);
        $lang = $lang === 'ru' ? 'ru' : 'en';
        if (!filter_var($cleanEmail, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'error' => $lang === 'ru' ? 'Введите корректный email.' : 'Please enter a valid email address.'];
        }

        $stmt = $this->modx->prepare(
            "INSERT IGNORE INTO `{$this->prefix}tworism_subscribers` (email, lang) VALUES (?, ?)"
        );
        $stmt->execute([mb_substr($cleanEmail, 0, 190), $lang]);

        return [
            'ok' => true,
            'message' => $lang === 'ru'
                ? '✓ Вы подписаны! Проверьте почту — мы отправили подборку секретных отелей.'
                : '✓ Subscribed! Check your inbox for our latest secret hotel guide.',
        ];
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function addComment(array $data): array
    {
        $resourceId = (int) ($data['resource_id'] ?? 0);
        $author = trim((string) ($data['author_name'] ?? ''));
        $email = trim((string) ($data['author_email'] ?? ''));
        $rating = max(1, min(5, (int) ($data['rating'] ?? 5)));
        $body = trim((string) ($data['body'] ?? ''));
        $lang = (($data['lang'] ?? 'en') === 'ru') ? 'ru' : 'en';

        if ($resourceId <= 0 || $author === '' || mb_strlen($body) < 4) {
            return ['ok' => false, 'error' => $lang === 'ru' ? 'Укажите имя и текст отзыва.' : 'Please enter your name and review text.'];
        }

        $stmt = $this->modx->prepare(
            "INSERT INTO `{$this->prefix}tworism_comments` (resource_id, author_name, author_email, rating, body) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $resourceId,
            mb_substr($author, 0, 120),
            mb_substr($email, 0, 190),
            $rating,
            mb_substr($body, 0, 2000),
        ]);

        return [
            'ok' => true,
            'comment' => [
                'id' => (int) $this->modx->lastInsertId(),
                'author_name' => $author,
                'rating' => $rating,
                'body' => $body,
                'created_at' => date('Y-m-d H:i'),
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getComments(int $resourceId): array
    {
        $stmt = $this->modx->prepare(
            "SELECT id, author_name, rating, body, created_at
             FROM `{$this->prefix}tworism_comments`
             WHERE resource_id = ? AND approved = 1
             ORDER BY created_at DESC LIMIT 30"
        );
        if (!$stmt || !$stmt->execute([$resourceId])) {
            return [];
        }
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        foreach ($rows as &$row) {
            $r = max(1, min(5, (int) ($row['rating'] ?? 5)));
            $row['stars'] = str_repeat('★', $r) . str_repeat('☆', 5 - $r);
        }
        unset($row);
        return $rows;
    }

    /**
     * Used by the custom MODX Manager Dashboard Widget.
     *
     * @return array{bookings: array<int, array<string, mixed>>, inquiries: array<int, array<string, mixed>>, subscribers_count: int}
     */
    public function getDashboardStats(): array
    {
        $bookings = [];
        $inquiries = [];
        $subsCount = 0;

        $stmt1 = $this->modx->query("SELECT booking_ref, hotel_title, guest_name, guest_email, nights, total_formatted, created_at FROM `{$this->prefix}tworism_bookings` ORDER BY created_at DESC LIMIT 8");
        if ($stmt1) {
            $bookings = $stmt1->fetchAll(PDO::FETCH_ASSOC) ?: [];
        }

        $stmt2 = $this->modx->query("SELECT name, email, topic, created_at FROM `{$this->prefix}tworism_inquiries` ORDER BY created_at DESC LIMIT 6");
        if ($stmt2) {
            $inquiries = $stmt2->fetchAll(PDO::FETCH_ASSOC) ?: [];
        }

        $stmt3 = $this->modx->query("SELECT COUNT(*) FROM `{$this->prefix}tworism_subscribers`");
        if ($stmt3) {
            $subsCount = (int) $stmt3->fetchColumn();
        }

        return [
            'bookings' => $bookings,
            'inquiries' => $inquiries,
            'subscribers_count' => $subsCount,
        ];
    }
}
