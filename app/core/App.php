<?php

declare(strict_types=1);

namespace App\Core;

final class App
{
    public function run(): void
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $uri = str_replace('\\', '/', (string) $uri);
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $scriptDir = rtrim($scriptDir, '/');
        if ($scriptDir !== '' && str_starts_with($uri, $scriptDir)) {
            $uri = substr($uri, strlen($scriptDir)) ?: '/';
        }
        $uri = trim($uri, '/');
        $segments = $uri === '' ? [] : explode('/', $uri);
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        // --- Rutas públicas ---
        if ($segments === [] || $segments[0] === '') {
            (new \App\Controllers\HomeController())->index();
            return;
        }
        if ($segments[0] === 'catalogo') {
            (new \App\Controllers\CatalogController())->index();
            return;
        }
        if ($segments[0] === 'producto' && isset($segments[1]) && ctype_digit($segments[1])) {
            (new \App\Controllers\ProductController())->show((int) $segments[1]);
            return;
        }
        if ($segments[0] === 'contacto') {
            $c = new \App\Controllers\ContactController();
            if ($method === 'POST') {
                $c->submit();
            } else {
                $c->index();
            }
            return;
        }

        // --- Admin ---
        if (($segments[0] ?? '') === 'admin') {
            $this->routeAdmin($segments, $method);
            return;
        }

        http_response_code(404);
        (new \App\Controllers\HomeController())->notFound();
    }

    private function routeAdmin(array $segments, string $method): void
    {
        $sec = $segments[1] ?? 'dashboard';

        if ($sec === 'login') {
            $c = new \App\Controllers\Admin\AuthController();
            if ($method === 'POST') {
                $c->loginPost();
            } else {
                $c->loginForm();
            }
            return;
        }
        if ($sec === 'logout') {
            (new \App\Controllers\Admin\AuthController())->logout();
            return;
        }

        Auth::requireAuth();

        match ($sec) {
            'dashboard' => (new \App\Controllers\Admin\DashboardController())->index(),
            'productos' => $this->routeAdminProductos($segments, $method),
            'categorias' => $this->routeAdminCategorias($segments, $method),
            'marcas' => $this->routeAdminMarcas($segments, $method),
            'configuracion' => (new \App\Controllers\Admin\ConfigController())->index($method),
            'contactos' => $this->routeAdminContactos($segments, $method),
            default => (new \App\Controllers\HomeController())->notFound(),
        };
    }

    private function routeAdminProductos(array $segments, string $method): void
    {
        $c = new \App\Controllers\Admin\ProductAdminController();
        $act = $segments[2] ?? 'index';
        if ($act === 'nuevo') {
            $method === 'POST' ? $c->store() : $c->create();
            return;
        }
        if ($act === 'eliminar-imagen' && isset($segments[3]) && ctype_digit($segments[3])) {
            $c->deleteImage((int) $segments[3]);
            return;
        }
        if ($act === 'editar' && isset($segments[3]) && ctype_digit($segments[3])) {
            $id = (int) $segments[3];
            $method === 'POST' ? $c->update($id) : $c->edit($id);
            return;
        }
        if ($act === 'eliminar' && isset($segments[3]) && ctype_digit($segments[3])) {
            $c->delete((int) $segments[3]);
            return;
        }
        $c->index();
    }

    private function routeAdminCategorias(array $segments, string $method): void
    {
        $c = new \App\Controllers\Admin\CategoryController();
        $act = $segments[2] ?? 'index';
        if ($act === 'nuevo') {
            $method === 'POST' ? $c->store() : $c->create();
            return;
        }
        if ($act === 'editar' && isset($segments[3]) && ctype_digit($segments[3])) {
            $id = (int) $segments[3];
            $method === 'POST' ? $c->update($id) : $c->edit($id);
            return;
        }
        if ($act === 'eliminar' && isset($segments[3]) && ctype_digit($segments[3])) {
            $c->delete((int) $segments[3]);
            return;
        }
        $c->index();
    }

    private function routeAdminMarcas(array $segments, string $method): void
    {
        $c = new \App\Controllers\Admin\BrandController();
        $act = $segments[2] ?? 'index';
        if ($act === 'nuevo') {
            $method === 'POST' ? $c->store() : $c->create();
            return;
        }
        if ($act === 'editar' && isset($segments[3]) && ctype_digit($segments[3])) {
            $id = (int) $segments[3];
            $method === 'POST' ? $c->update($id) : $c->edit($id);
            return;
        }
        if ($act === 'eliminar' && isset($segments[3]) && ctype_digit($segments[3])) {
            $c->delete((int) $segments[3]);
            return;
        }
        $c->index();
    }

    private function routeAdminContactos(array $segments, string $method): void
    {
        $c = new \App\Controllers\Admin\ContactAdminController();
        if (($segments[2] ?? '') === 'ver' && isset($segments[3]) && ctype_digit($segments[3])) {
            $c->show((int) $segments[3]);
            return;
        }
        if (($segments[2] ?? '') === 'marcar-leido' && $method === 'POST') {
            $c->markRead();
            return;
        }
        $c->index();
    }
}
