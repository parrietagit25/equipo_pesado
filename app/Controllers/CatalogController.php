<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\SiteConfig;

final class CatalogController extends Controller
{
    public function index(): void
    {
        global $APP_CONFIG;
        $per = (int) ($APP_CONFIG['items_per_page'] ?? 9);
        $page = max(1, (int) ($_GET['p'] ?? 1));
        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'categoria' => (int) ($_GET['categoria'] ?? 0),
            'marca' => (int) ($_GET['marca'] ?? 0),
            'estado' => trim((string) ($_GET['estado'] ?? '')),
            'disponibilidad' => trim((string) ($_GET['disponibilidad'] ?? '')),
            'page' => $page,
            'per' => $per,
        ];
        $result = (new Product())->search($filters);
        $total = $result['total'];
        $pages = (int) max(1, ceil($total / $per));

        $cfg = new SiteConfig();
        $this->view('catalog/index', [
            'title' => 'Catálogo de equipos',
            'config' => $cfg->all(),
            'rows' => $result['rows'],
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
            'filters' => $filters,
            'categories' => (new Category())->active(),
            'brands' => (new Brand())->active(),
        ]);
    }
}
