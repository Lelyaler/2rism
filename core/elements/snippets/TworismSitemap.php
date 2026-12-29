<?php
/**
 * TworismSitemap snippet — generates dynamic XML sitemap with hreflang alternates
 * across both EN (web) and RU (ru) MODX contexts.
 */
declare(strict_types=1);

require_once MODX_CORE_PATH . 'components/tworism/bootstrap.php';

use MODX\Revolution\modResource;
use Tworism\Services\LocaleService;

$locale = new LocaleService($modx);
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$origin = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost:8090');

$q = $modx->newQuery(modResource::class);
$q->where([
    'published' => 1,
    'deleted' => 0,
    'searchable' => 1,
    'alias:NOT IN' => ['404', 'search', 'my-trips', 'sitemap'],
]);
$q->sortby('context_key', 'ASC');
$q->sortby('id', 'ASC');

/** @var modResource[] $resources */
$resources = $modx->getCollection(modResource::class, $q);

$xml = ['<?xml version="1.0" encoding="UTF-8"?>'];
$xml[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">';

foreach ($resources as $res) {
    $links = $locale->getLanguageLinks($res);
    $selfPath = $links['current_lang'] === 'ru' ? $links['ru_url'] : $links['en_url'];
    $lastmod = date('Y-m-d', (int) ($res->get('editedon') ?: $res->get('createdon') ?: time()));

    $xml[] = '  <url>';
    $xml[] = '    <loc>' . tworism_esc($origin . $selfPath) . '</loc>';
    $xml[] = '    <xhtml:link rel="alternate" hreflang="en" href="' . tworism_esc($origin . $links['en_url']) . '" />';
    $xml[] = '    <xhtml:link rel="alternate" hreflang="ru" href="' . tworism_esc($origin . $links['ru_url']) . '" />';
    $xml[] = '    <lastmod>' . $lastmod . '</lastmod>';
    $xml[] = '  </url>';
}

$xml[] = '</urlset>';
return implode("\n", $xml);