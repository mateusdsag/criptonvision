<?php
/**
 * CryptoVision — Controller de Perfil do Utilizador
 */
declare(strict_types=1);

class UserController
{
    private $userModel;
    private  $histModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->histModel = new HistoryModel();
    }

    /** PUT /api/user/profile */
    public function updateProfile(): void
    {
        AuthMiddleware::require();
        $data = Sanitizer::body();

        $allowed = ['nome', 'idioma', 'tema'];
        $clean   = [];
        foreach ($allowed as $k) {
            if (isset($data[$k])) {
                $clean[$k] = Sanitizer::string($data[$k]);
            }
        }

        if (empty($clean)) {
            Response::error('Nenhum campo para actualizar.');
            return;
        }

        $this->userModel->updateProfile(AuthMiddleware::currentUserId(), $clean);
        Response::success(null, 'Perfil actualizado.');
    }

    /** GET /api/user/history */
    public function history(): void
    {
        AuthMiddleware::require();
        $limit = Sanitizer::int($_GET['limit'] ?? 30);
        Response::success($this->histModel->listByUser(AuthMiddleware::currentUserId(), $limit));
    }

    /** DELETE /api/user/history */
    public function clearHistory(): void
    {
        AuthMiddleware::require();
        $this->histModel->clearByUser(AuthMiddleware::currentUserId());
        Response::success(null, 'Histórico limpo.');
    }
}