<?php
/**
 * CryptoVision — Controller de Alertas
 */
declare(strict_types=1);

class AlertController
{
    private $model;

    public function __construct()
    {
        $this->model = new AlertModel();
    }

    /** GET /api/alerts */
    public function index(): void
    {
        AuthMiddleware::require();
        Response::success($this->model->listByUser(AuthMiddleware::currentUserId()));
    }

    /** POST /api/alerts */
    public function create(): void
    {
        AuthMiddleware::require();
        $userId = AuthMiddleware::currentUserId();
        $data   = Sanitizer::body();

        $cryptoId = Sanitizer::string($data['crypto_id'] ?? '');
        $tipo     = Sanitizer::string($data['tipo']      ?? '');
        $valor    = Sanitizer::float($data['valor']      ?? 0);

        if (empty($cryptoId) || !in_array($tipo, ['above', 'below'], true) || $valor <= 0) {
            Response::error('Dados inválidos para criar alerta.');
            return;
        }

        $id = $this->model->create($userId, $cryptoId, $tipo, $valor);
        (new HistoryModel())->add($userId, $cryptoId, 'alert');
        Response::success(['id' => $id], 'Alerta criado.', 201);
    }

    /** DELETE /api/alerts/{id} */
    public function cancel(int $alertId): void
    {
        AuthMiddleware::require();
        $this->model->cancel($alertId, AuthMiddleware::currentUserId());
        Response::success(null, 'Alerta cancelado.');
    }
}