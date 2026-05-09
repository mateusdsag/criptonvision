<?php
/**
 * CryptoVision — Serviço de integração CoinGecko API
 * Inclui cache simples em ficheiro e fallback.
 */
declare(strict_types=1);

class CoinGeckoService
{
    private  $base;
    private  $cacheTtl;
    private  $cacheDir;

    public function __construct()
    {
        $this->base     = env('COINGECKO_BASE', 'https://api.coingecko.com/api/v3');
        $this->cacheTtl = (int) env('COINGECKO_CACHE_TTL', 120);
        $this->cacheDir = __DIR__ . '/../storage/cache/';
        if (!is_dir($this->cacheDir)) {
            mkdir($this->cacheDir, 0755, true);
        }
    }

    /** Lista top N moedas */
    public function getMarkets(int $perPage = 50, int $page = 1, string $currency = 'usd'): array
    {
        $url = "{$this->base}/coins/markets?vs_currency={$currency}&order=market_cap_desc"
             . "&per_page={$perPage}&page={$page}&sparkline=false&price_change_percentage=24h";
        return $this->fetch($url, "markets_{$currency}_{$perPage}_{$page}");
    }

    /** Detalhes de uma moeda específica */
    public function getCoin(string $coinId): array
    {
        $url = "{$this->base}/coins/{$coinId}?localization=false&tickers=false&market_data=true&community_data=false&developer_data=false";
        return $this->fetch($url, "coin_{$coinId}");
    }

    /** Histórico de preços (dias) */
    public function getCoinHistory(string $coinId, int $days = 7, string $currency = 'usd'): array
    {
        $url = "{$this->base}/coins/{$coinId}/market_chart?vs_currency={$currency}&days={$days}";
        return $this->fetch($url, "history_{$coinId}_{$days}_{$currency}", 300);
    }

    /** Pesquisa */
    public function search(string $query): array
    {
        $url = "{$this->base}/search?query=" . urlencode($query);
        return $this->fetch($url, 'search_' . md5($query), 60);
    }

    /** Tendências globais */
    public function getTrending(): array
    {
        return $this->fetch("{$this->base}/search/trending", 'trending', 300);
    }

    /** Global market data */
    public function getGlobal(): array
    {
        return $this->fetch("{$this->base}/global", 'global', 120);
    }

    // ------------------------------------------------------------------
    // Internos
    // ------------------------------------------------------------------

    private function fetch(string $url, string $cacheKey, int $ttl = 0): array
    {
        $ttl  = $ttl ?: $this->cacheTtl;
        $file = $this->cacheDir . md5($cacheKey) . '.json';

        // Cache hit
        if (file_exists($file) && (time() - filemtime($file)) < $ttl) {
            $cached = file_get_contents($file);
            return json_decode($cached ?: '[]', true) ?? [];
        }

        $ctx = stream_context_create([
            'http' => [
                'timeout'       => 10,
                'ignore_errors' => true,
                'header'        => "Accept: application/json\r\nUser-Agent: CryptoVision/1.0\r\n",
            ],
        ]);

        $raw = @file_get_contents($url, false, $ctx);

        if ($raw === false) {
            Logger::warn("CoinGecko unreachable: $url");
            return file_exists($file) ? (json_decode(file_get_contents($file) ?: '[]', true) ?? []) : [];
        }

        $data = json_decode($raw, true) ?? [];
        file_put_contents($file, json_encode($data), LOCK_EX);
        return $data;
    }
}