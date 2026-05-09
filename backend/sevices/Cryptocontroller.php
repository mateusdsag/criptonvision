<?php
/**
 * CryptoVision — Controller de Criptomoedas
 */
declare(strict_types=1);

class CryptoController
{
    private $gecko;

    public function __construct()
    {
        $this->gecko = new CoinGeckoService();
    }

    /** GET /api/crypto/markets */
    public function markets(): void
    {
        $page     = Sanitizer::int($_GET['page']     ?? 1);
        $perPage  = Sanitizer::int($_GET['per_page'] ?? 50);
        $currency = Sanitizer::string($_GET['currency'] ?? 'usd');

        $page    = max(1, min($page, 50));
        $perPage = max(10, min($perPage, 100));

        $data = $this->gecko->getMarkets($perPage, $page, $currency);
        Response::success($data);
    }

    /** GET /api/crypto/coin/{id} */
    public function coin(string $id): void
    {
        $id   = Sanitizer::string($id);
        $data = $this->gecko->getCoin($id);

        if (empty($data)) {
            Response::error('Moeda não encontrada.', 404);
            return;
        }

        // Registar no histórico se autenticado
        $userId = AuthMiddleware::optionalUser();
        if ($userId) {
            (new HistoryModel())->add($userId, $id, 'view');
        }

        Response::success($data);
    }

    /** GET /api/crypto/history/{id} */
    public function history(string $id): void
    {
        $id   = Sanitizer::string($id);
        $days = Sanitizer::int($_GET['days'] ?? 7);
        $cur  = Sanitizer::string($_GET['currency'] ?? 'usd');
        $days = in_array($days, [1, 7, 14, 30, 90, 365], true) ? $days : 7;

        $data = $this->gecko->getCoinHistory($id, $days, $cur);
        Response::success($data);
    }

    /** GET /api/crypto/search */
    public function search(): void
    {
        $q = Sanitizer::string($_GET['q'] ?? '');
        if (strlen($q) < 2) {
            Response::error('Termo de pesquisa muito curto.');
            return;
        }
        $data = $this->gecko->search($q);
        Response::success($data);
    }

    /** GET /api/crypto/trending */
    public function trending(): void
    {
        Response::success($this->gecko->getTrending());
    }

    /** GET /api/crypto/global */
    public function global(): void
    {
        Response::success($this->gecko->getGlobal());
    }
}