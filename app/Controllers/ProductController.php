<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\SiteConfig;

final class ProductController extends Controller
{
    public function show(int $id): void
    {
        $p = (new Product())->findPublic($id);
        if (!$p) {
            (new HomeController())->notFound();
            return;
        }
        $images = (new ProductImage())->forProduct($id);
        $related = (new Product())->related((int) $p['categoria_id'], $id, 4);
        $cfg = new SiteConfig();
        $this->view('product/show', [
            'title' => $p['nombre'],
            'config' => $cfg->all(),
            'product' => $p,
            'images' => $images,
            'related' => $related,
        ]);
    }
}
