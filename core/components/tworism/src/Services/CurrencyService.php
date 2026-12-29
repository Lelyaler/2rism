<?php

declare(strict_types=1);

namespace Tworism\Services;

use MODX\Revolution\modX;

final class CurrencyService
{
    private const CACHE_KEY = 'tworism/currency_rates';
    private const CACHE_TTL = 3600;

    /**
     * @var array<string, array{code: string, symbol: string, rate: float}>
     */
    private const DEFAULT_RATES = [
        'USD' => ['code' => 'USD', 'symbol' => '$', 'rate' => 1.00],
        'EUR' => ['code' => 'EUR', 'symbol' => '€', 'rate' => 0.92],
        'GBP' => ['code' => 'GBP', 'symbol' => '£', 'rate' => 0.79],
    ];

    public function __construct(private readonly modX $modx)
    {
    }

    /**
     * Returns currency rates cached via MODX modCacheManager.
     *
     * @return array<string, array{code: string, symbol: string, rate: float}>
     */
    public function getRates(): array
    {
        $rates = self::DEFAULT_RATES;
        $cacheManager = $this->modx->getCacheManager();
        if ($cacheManager) {
            $cached = $cacheManager->get(self::CACHE_KEY);
            if (is_array($cached) && isset($cached['USD'])) {
                return $cached;
            }
            $cacheManager->set(self::CACHE_KEY, $rates, self::CACHE_TTL);
        }

        return $rates;
    }

    public function getActiveCurrency(): string
    {
        $raw = $_GET['currency'] ?? $_COOKIE['2rism_currency'] ?? 'USD';
        $code = strtoupper(trim((string) $raw));
        $rates = $this->getRates();
        return isset($rates[$code]) ? $code : 'USD';
    }

    public function convert(float|int $usdAmount, ?string $currency = null): int
    {
        $code = $currency ? strtoupper($currency) : $this->getActiveCurrency();
        $rates = $this->getRates();
        $rate = $rates[$code]['rate'] ?? 1.0;
        return (int) round($usdAmount * $rate);
    }

    public function format(float|int $usdAmount, ?string $currency = null): string
    {
        $code = $currency ? strtoupper($currency) : $this->getActiveCurrency();
        $rates = $this->getRates();
        $cfg = $rates[$code] ?? self::DEFAULT_RATES['USD'];
        $converted = (int) round($usdAmount * $cfg['rate']);
        return $cfg['symbol'] . number_format($converted, 0, '.', ',');
    }
}
