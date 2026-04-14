<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\SiteConfig;

final class HomeController extends Controller
{
    public function index(): void
    {
        $cfg = new SiteConfig();
        $config = $cfg->all();
        $products = (new Product())->featured(6);
        $categories = (new Category())->active();
        $this->view('home/index', [
            'title' => $config['empresa_nombre'] ?? 'Inicio',
            'config' => $config,
            'featured' => $products,
            'categories' => $categories,
        ]);
    }

    public function notFound(): void
    {
        http_response_code(404);
        $cfg = new SiteConfig();
        $this->view('errors/404', [
            'title' => 'Página no encontrada',
            'config' => $cfg->all(),
        ]);
    }
}
