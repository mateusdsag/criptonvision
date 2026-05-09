<?php
/**
 * CryptoVision — Controller de Autenticação
 */
declare(strict_types=1);

class AuthController
{
    /** @var UserModel */
    private $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /** POST /api/auth/register */
    public function register(): void
    {
        $data   = Sanitizer::body();
        $errors = AuthValidator::register($data);

        if (!empty($errors)) {
            Response::error('Dados inválidos.', 422, $errors);
            return;
        }

        if ($this->userModel->findByEmail($data['email'])) {
            Response::error('E-mail já registado.', 409);
            return;
        }

        $hash = password_hash($data['senha'], PASSWORD_BCRYPT, ['cost' => (int) env('BCRYPT_COST', 12)]);
        $id   = $this->userModel->create(
            Sanitizer::string($data['nome']),
            Sanitizer::email($data['email']),
            $hash
        );

        Logger::info("Novo utilizador registado: id=$id");
        Response::success(['id' => $id], 'Conta criada com sucesso.', 201);
    }

    /** POST /api/auth/login */
    public function login(): void
    {
        $data   = Sanitizer::body();
        $errors = AuthValidator::login($data);

        if (!empty($errors)) {
            Response::error('Dados inválidos.', 422, $errors);
            return;
        }

        $user = $this->userModel->findByEmail(Sanitizer::email($data['email']));

        if (!$user || !password_verify($data['senha'], $user['senha'])) {
            Response::error('Credenciais incorrectas.', 401);
            return;
        }

        AuthMiddleware::optionalUser(); // inicia sessão
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_role'] = $user['role'];

        unset($user['senha'], $user['reset_token'], $user['reset_expires']);
        Response::success($user, 'Login efectuado com sucesso.');
    }

    /** POST /api/auth/logout */
    public function logout(): void
    {
        AuthMiddleware::require();
        session_destroy();
        Response::success(null, 'Sessão terminada.');
    }

    /** GET /api/auth/me */
    public function me(): void
    {
        AuthMiddleware::require();
        $user = $this->userModel->findById(AuthMiddleware::currentUserId());
        if (!$user) {
            Response::error('Utilizador não encontrado.', 404);
            return;
        }
        Response::success($user);
    }

    /** PUT /api/auth/password */
    public function changePassword(): void
    {
        AuthMiddleware::require();
        $data = Sanitizer::body();

        if (empty($data['senha_atual']) || empty($data['nova_senha']) || strlen($data['nova_senha']) < 8) {
            Response::error('Dados inválidos para alteração de senha.');
            return;
        }

        $user = $this->userModel->findById(AuthMiddleware::currentUserId());
        if (!$user || !password_verify($data['senha_atual'], $user['senha'])) {
            Response::error('Senha actual incorrecta.', 401);
            return;
        }

        $hash = password_hash($data['nova_senha'], PASSWORD_BCRYPT, ['cost' => (int) env('BCRYPT_COST', 12)]);
        $this->userModel->updatePassword($user['id'], $hash);
        Response::success(null, 'Senha alterada com sucesso.');
    }
}