<?php
/**
 * CryptoVision — Validação de dados de autenticação
 */
declare(strict_types=1);

class AuthValidator
{
    public static function register(array $data): array
    {
        $errors = [];
        if (empty($data['nome']) || strlen($data['nome']) < 2) {
            $errors['nome'] = 'Nome deve ter pelo menos 2 caracteres.';
        }
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'E-mail inválido.';
        }
        if (empty($data['senha']) || strlen($data['senha']) < 8) {
            $errors['senha'] = 'Senha deve ter pelo menos 8 caracteres.';
        }
        return $errors;
    }

    public static function login(array $data): array
    {
        $errors = [];
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'E-mail inválido.';
        }
        if (empty($data['senha'])) {
            $errors['senha'] = 'Senha obrigatória.';
        }
        return $errors;
    }
}