<?php
/**
 * CryptoVision — Controller de Favoritos
 */
declare(strict_types=1);

class FavoriteController
{
    private $model;

    public function __construct()
    {
        $this->model = new FavoriteModel();
    }

    /** GET /api/favorites */
    public function index(): void
    {
        AuthMiddleware::require();
        $userId = AuthMiddleware::currentUserId();
        Response::success($this->model->listByUser($userId));
    }

    /** POST /api/favorites */
    public function add(): void
    {
        AuthMiddleware::require();
        $userId   = AuthMiddleware::currentUserId();
        $data     = Sanitizer::body();
        $cryptoId = Sanitizer::string($data['crypto_id'] ?? '');

        if (empty($cryptoId)) {
            Response::error('crypto_id obrigatório.');
            return;
        }

        if ($this->model->exists($userId, $cryptoId)) {
            Response::error('Já está nos favoritos.', 409);
            return;
        }

        $this->model->add($userId, $cryptoId);
        (new HistoryModel())->add($userId, $cryptoId, 'favorite');
        Response::success(null, 'Adicionado aos favoritos.', 201);
    }

    /** DELETE /api/favorites/{crypto_id} */
    public function remove(string $cryptoId): void
    {
        AuthMiddleware::require();
        $userId   = AuthMiddleware::currentUserId();
        $cryptoId = Sanitizer::string($cryptoId);

        if (empty($cryptoId)) {
            Response::error('crypto_id obrigatório.');
            return;
        }

        $this->model->remove($userId, $cryptoId);
        Response::success(null, 'Removido dos favoritos.');
    }
}