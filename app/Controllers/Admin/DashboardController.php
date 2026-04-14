<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Models\ContactMessage;
use App\Models\Product;
use App\Models\SiteConfig;

final class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();
        $pdo = Database::pdo();
        $stats = [
            'productos' => (int) $pdo->query('SELECT COUNT(*) FROM productos')->fetchColumn(),
            'productos_activos' => (int) $pdo->query('SELECT COUNT(*) FROM productos WHERE activo = 1')->fetchColumn(),
            'categorias' => (int) $pdo->query('SELECT COUNT(*) FROM categorias')->fetchColumn(),
            'marcas' => (int) $pdo->query('SELECT COUNT(*) FROM marcas')->fetchColumn(),
            'mensajes' => (new ContactMessage())->unreadCount(),
        ];
        $recent = (new Product())->search(['admin' => true, 'page' => 1, 'per' => 5]);
        $cfg = new SiteConfig();
        $this->view('admin/dashboard/index', [
            'title' => 'Panel',
            'config' => $cfg->all(),
            'stats' => $stats,
            'recent' => $recent['rows'],
            'flash_ok' => flash('admin_ok'),
            'flash_err' => flash('admin_err'),
        ], 'admin');
    }
}
