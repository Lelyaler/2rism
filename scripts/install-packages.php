<?php
/**
 * Installs pdoTools 3 (modstore.pro) and MIGX 3 (modx.com) into MODX Revolution 3
 * using MODX's official Transport Provider API.
 */
declare(strict_types=1);

define('MODX_API_MODE', true);
require_once '/var/www/html/index.php';

use MODX\Revolution\modSystemSetting;
use MODX\Revolution\Transport\modTransportPackage;
use MODX\Revolution\Transport\modTransportProvider;

$modx->getService('error', 'error.modError');
$modx->setLogLevel(\xPDO\xPDO::LOG_LEVEL_INFO);
$modx->setLogTarget('ECHO');

// Ensure modstore.pro provider exists for pdoTools 3
$modstore = $modx->getObject(modTransportProvider::class, ['service_url:LIKE' => '%modstore.pro%']);
if (!$modstore) {
    $modstore = $modx->newObject(modTransportProvider::class);
    $modstore->fromArray([
        'name' => 'modstore.pro',
        'description' => 'Repository for pdoTools 3 and Fenom extras',
        'service_url' => 'https://modstore.pro/extras/',
        'username' => '',
        'api_key' => '',
        'active' => 1,
        'priority' => 5,
    ]);
    $modstore->save();
    echo "[packages] Added modstore.pro provider.\n";
}

$modxOrg = $modx->getObject(modTransportProvider::class, ['id' => 1]);

$installPackage = static function ($provider, string $query, string $packageName) use ($modx): bool {
    if (!$provider) {
        echo "[packages] Provider missing for {$packageName}\n";
        return false;
    }

    // Check if already installed
    $existing = $modx->getObject(modTransportPackage::class, ['package_name' => $packageName]);
    if ($existing && $existing->get('installed')) {
        echo "[packages] {$packageName} already installed.\n";
        return true;
    }

    echo "[packages] Searching {$packageName} on {$provider->get('name')}...\n";
    $results = $provider->find(['query' => $query]);
    if (!is_array($results) || empty($results[1])) {
        echo "[packages] {$packageName} not found on {$provider->get('name')}.\n";
        return false;
    }

    $signature = null;
    foreach ($results[1] as $item) {
        if (strcasecmp((string) ($item['name'] ?? ''), $packageName) === 0) {
            $signature = (string) ($item['signature'] ?? '');
            break;
        }
    }

    if (!$signature) {
        echo "[packages] Could not resolve signature for {$packageName}.\n";
        return false;
    }

    echo "[packages] Downloading {$signature}...\n";
    $pkg = $provider->transfer($signature);
    if (!$pkg) {
        echo "[packages] Transfer failed for {$signature}.\n";
        return false;
    }

    echo "[packages] Installing {$signature}...\n";
    $installed = $pkg->install();
    echo "[packages] {$signature} install result: " . ($installed ? 'OK' : 'WARN') . "\n";
    return (bool) $installed;
};

$installPackage($modstore, 'pdoTools', 'pdoTools');
$installPackage($modxOrg, 'migx', 'MIGX');

// Configure pdoTools Fenom settings
$fenomSettings = [
    'pdotools_fenom_parser' => ['value' => '1', 'namespace' => 'pdotools', 'area' => 'pdotools_main'],
    'pdotools_fenom_modx' => ['value' => '1', 'namespace' => 'pdotools', 'area' => 'pdotools_main'],
    'pdotools_fenom_default' => ['value' => '1', 'namespace' => 'pdotools', 'area' => 'pdotools_main'],
    'pdotools_fenom_php' => ['value' => '0', 'namespace' => 'pdotools', 'area' => 'pdotools_main'],
    'pdotools_elements_path' => ['value' => '{core_path}elements/', 'namespace' => 'pdotools', 'area' => 'pdotools_main'],
];

foreach ($fenomSettings as $key => $cfg) {
    $setting = $modx->getObject(modSystemSetting::class, ['key' => $key]);
    if (!$setting) {
        $setting = $modx->newObject(modSystemSetting::class);
        $setting->set('key', $key);
        $setting->set('xtype', 'textfield');
        $setting->set('namespace', $cfg['namespace']);
        $setting->set('area', $cfg['area']);
    }
    $setting->set('value', $cfg['value']);
    $setting->save();
}

$modx->getCacheManager()->refresh();
echo "[packages] Finished package setup.\n";
