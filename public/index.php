<?php
session_start();

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    if (str_starts_with($class, $prefix)) {
        $relative = substr($class, strlen($prefix));
        $path = __DIR__ . '/../app/' . str_replace('\\', '/', $relative) . '.php';
        if (file_exists($path)) require $path;
    }
});

use App\Core\Env;
use App\Controllers\AuthController;
use App\Controllers\WorkspaceController;
use App\Controllers\ProjectController;
use App\Controllers\TableController;

Env::load(__DIR__ . '/../.env');
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($path === '/login' && $method === 'GET') (new AuthController())->loginForm();
    elseif ($path === '/login' && $method === 'POST') (new AuthController())->login();
    elseif ($path === '/logout') (new AuthController())->logout();
    elseif ($path === '/' && $method === 'GET') (new WorkspaceController())->index();
    elseif ($path === '/workspaces' && $method === 'POST') (new WorkspaceController())->create();
    elseif ($path === '/workspace' && $method === 'GET') (new WorkspaceController())->show();
    elseif ($path === '/projects' && $method === 'POST') (new ProjectController())->create();
    elseif ($path === '/project' && $method === 'GET') (new ProjectController())->show();
    elseif ($path === '/tables/import' && $method === 'POST') (new ProjectController())->import();
    elseif ($path === '/table' && $method === 'GET') (new TableController())->show();
    elseif ($path === '/annotations' && $method === 'POST') (new TableController())->annotate();
    elseif ($path === '/annotations/status' && $method === 'GET') (new TableController())->status();
    elseif ($path === '/export' && $method === 'GET') (new TableController())->export();
    elseif ($path === '/rollback' && $method === 'GET') (new TableController())->rollback();
    else { http_response_code(404); echo '404 Not Found'; }
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Application error</h1><pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
}
