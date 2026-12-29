<?php
/**
 * Custom MODX 3 Manager Dashboard Widget:
 * Displays latest 2rism Hotel Bookings, Contact Inquiries, and Newsletter Subscribers.
 */
declare(strict_types=1);

require_once MODX_CORE_PATH . 'components/tworism/bootstrap.php';

use Tworism\Services\BookingService;
use Tworism\Services\CurrencyService;

$service = new BookingService($modx, new CurrencyService($modx));
$stats = $service->getDashboardStats();

$out = '<div style="font-family:sans-serif;font-size:13px;line-height:1.5;">';
$out .= '<div style="display:flex;gap:14px;margin-bottom:14px;">';
$out .= '<div style="flex:1;padding:10px 14px;background:#f5f3ff;border-radius:8px;border:1px solid #ddd6fe;"><strong>Bookings:</strong> ' . count($stats['bookings']) . '</div>';
$out .= '<div style="flex:1;padding:10px 14px;background:#ecfdf5;border-radius:8px;border:1px solid #a7f3d0;"><strong>Inquiries:</strong> ' . count($stats['inquiries']) . '</div>';
$out .= '<div style="flex:1;padding:10px 14px;background:#fff7ed;border-radius:8px;border:1px solid #fed7aa;"><strong>Subscribers:</strong> ' . (int) $stats['subscribers_count'] . '</div>';
$out .= '</div>';

$out .= '<h4 style="margin:8px 0 6px;">Recent Hotel Bookings</h4>';
if ($stats['bookings'] === []) {
    $out .= '<p style="color:#64748b;">No bookings yet.</p>';
} else {
    $out .= '<table style="width:100%;border-collapse:collapse;font-size:12px;">';
    $out .= '<tr style="text-align:left;border-bottom:1px solid #e2e8f0;"><th>Ref</th><th>Hotel</th><th>Guest</th><th>Nights</th><th>Total</th></tr>';
    foreach ($stats['bookings'] as $b) {
        $out .= '<tr style="border-bottom:1px solid #f1f5f9;">';
        $out .= '<td style="padding:5px 4px;font-weight:700;color:#5243c2;">' . tworism_esc($b['booking_ref']) . '</td>';
        $out .= '<td style="padding:5px 4px;">' . tworism_esc($b['hotel_title']) . '</td>';
        $out .= '<td style="padding:5px 4px;">' . tworism_esc($b['guest_name']) . '</td>';
        $out .= '<td style="padding:5px 4px;">' . (int) $b['nights'] . '</td>';
        $out .= '<td style="padding:5px 4px;font-weight:600;">' . tworism_esc($b['total_formatted']) . '</td>';
        $out .= '</tr>';
    }
    $out .= '</table>';
}

$out .= '<h4 style="margin:14px 0 6px;">Recent Contact Inquiries</h4>';
if ($stats['inquiries'] === []) {
    $out .= '<p style="color:#64748b;">No inquiries yet.</p>';
} else {
    $out .= '<ul style="margin:0;padding-left:16px;">';
    foreach ($stats['inquiries'] as $inq) {
        $out .= '<li><strong>' . tworism_esc($inq['name']) . '</strong> (' . tworism_esc($inq['topic']) . ') — ' . tworism_esc($inq['email']) . '</li>';
    }
    $out .= '</ul>';
}
$out .= '</div>';

return $out;
