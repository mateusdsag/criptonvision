<?php
/**
 * CryptoVision — Roteador de API REST
 */
declare(strict_types=1);

class Router
{
    private  $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->routes[] = ['GET', $path, $handler];
    }

    public function post(string $path, callable $handler): void
    {
        $this->routes[] = ['POST', $path, $handler];
    }

    public function put(string $path, callable $handler): void
    {
        $this->routes[] = ['PUT', $path, $handler];
    }

    public function delete(string $path, callable $handler): void
    {
        $this->routes[] = ['DELETE', $path, $handler];
    }

    public function dispatch(string $method, string $uri): void
    {
        foreach ($this->routes as [$routeMethod, $routePath, $handler]) {
            $pattern = preg_replace('/\{[a-z_]+\}/', '([^/]+)', $routePath);
            $pattern = "#^{$pattern}$#";

            if ($routeMethod === $method && preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // remove full match
                call_user_func_array($handler, $matches);
                return;
            }
        }
        Response::error('Rota não encontrada.', 404);
    }
}

// -----------------------------------------------------------------------
// Registar rotas
// -----------------------------------------------------------------------
$router = new Router();

// Auth
$router->post('/api/auth/register', function () { return (new AuthController())->register(); });
$router->post('/api/auth/login',    function () { return (new AuthController())->login(); });
$router->post('/api/auth/logout',   function () { return (new AuthController())->logout(); });
$router->get ('/api/auth/me',       function () { return (new AuthController())->me(); });
$router->put ('/api/auth/password', function () { return (new AuthController())->changePassword(); });

// Crypto
$router->get('/api/crypto/markets',        function () { return (new CryptoController())->markets(); });
$router->get('/api/crypto/trending',       function () { return (new CryptoController())->trending(); });
$router->get('/api/crypto/global',         function () { return (new CryptoController())->global(); });
$router->get('/api/crypto/search',         function () { return (new CryptoController())->search(); });
$router->get('/api/crypto/coin/{id}',      function ($id) { return (new CryptoController())->coin($id); });
$router->get('/api/crypto/history/{id}',   function ($id) { return (new CryptoController())->history($id); });

// Favorites
$router->get   ('/api/favorites',       function () { return (new FavoriteController())->index(); });
$router->post  ('/api/favorites',       function () { return (new FavoriteController())->add(); });
$router->delete('/api/favorites/{id}',       function ($id) { return (new FavoriteController())->remove($id); });

// Alerts
$router->get   ('/api/alerts',       function () { return (new AlertController())->index(); });
$router->post  ('/api/alerts',       function () { return (new AlertController())->create(); });
$router->delete('/api/alerts/{id}',  function ($id) { return (new AlertController())->cancel((int)$id); });

// User
$router->put   ('/api/user/profile', function () { return (new UserController())->updateProfile(); });
$router->get   ('/api/user/history', function () { return (new UserController())->history(); });
$router->delete('/api/user/history', function () { return (new UserController())->clearHistory(); });

return $router;