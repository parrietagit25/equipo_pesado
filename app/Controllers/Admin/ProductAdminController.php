<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Upload;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\SiteConfig;

final class ProductAdminController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();
        $res = (new Product())->search(['admin' => true, 'page' => 1, 'per' => 200]);
        $cfg = new SiteConfig();
        $this->view('admin/products/index', [
            'title' => 'Productos',
            'config' => $cfg->all(),
            'rows' => $res['rows'],
            'flash_ok' => flash('admin_ok'),
            'flash_err' => flash('admin_err'),
        ], 'admin');
    }

    public function create(): void
    {
        Auth::requireAuth();
        $cfg = new SiteConfig();
        $this->view('admin/products/form', [
            'title' => 'Nuevo producto',
            'config' => $cfg->all(),
            'product' => null,
            'images' => [],
            'categories' => (new Category())->allForAdmin(),
            'brands' => (new Brand())->allForAdmin(),
        ], 'admin');
    }

    public function store(): void
    {
        Auth::requireAuth();
        if (!verify_csrf()) {
            flash('admin_err', 'Token inválido.');
            redirect(base_url('admin/productos'));
        }
        $d = $this->collectProductPost();
        $up = Upload::storeImage('imagen_principal', 'products');
        if ($up['ok'] ?? false) {
            $d['imagen_principal'] = (string) ($up['path'] ?? '');
        }
        if ($d['imagen_principal'] === '') {
            flash('admin_err', 'Debe subir una imagen principal o pegar una URL de imagen.');
            redirect(base_url('admin/productos/nuevo'));
        }
        $id = (new Product())->create($d);
        $this->storeGallery($id);
        flash('admin_ok', 'Producto creado.');
        redirect(base_url('admin/productos'));
    }

    public function edit(int $id): void
    {
        Auth::requireAuth();
        $p = (new Product())->findAdmin($id);
        if (!$p) {
            flash('admin_err', 'Producto no encontrado.');
            redirect(base_url('admin/productos'));
        }
        $cfg = new SiteConfig();
        $this->view('admin/products/form', [
            'title' => 'Editar producto',
            'config' => $cfg->all(),
            'product' => $p,
            'images' => (new ProductImage())->forProduct($id),
            'categories' => (new Category())->allForAdmin(),
            'brands' => (new Brand())->allForAdmin(),
        ], 'admin');
    }

    public function update(int $id): void
    {
        Auth::requireAuth();
        if (!verify_csrf()) {
            flash('admin_err', 'Token inválido.');
            redirect(base_url('admin/productos'));
        }
        $old = (new Product())->findAdmin($id);
        if (!$old) {
            flash('admin_err', 'Producto no encontrado.');
            redirect(base_url('admin/productos'));
        }
        $d = $this->collectProductPost();
        $up = Upload::storeImage('imagen_principal', 'products');
        if ($up['ok'] ?? false) {
            Upload::deletePublicFile((string) $old['imagen_principal']);
            $d['imagen_principal'] = (string) ($up['path'] ?? '');
        } else {
            $url = trim((string) ($_POST['imagen_principal_url'] ?? ''));
            $d['imagen_principal'] = $url !== '' ? $url : (string) $old['imagen_principal'];
        }
        (new Product())->update($id, $d);
        $this->storeGallery($id);
        flash('admin_ok', 'Producto actualizado.');
        redirect(base_url('admin/productos/editar/' . $id));
    }

    public function deleteImage(int $imageId): void
    {
        Auth::requireAuth();
        if (!verify_csrf()) {
            flash('admin_err', 'Token inválido.');
            redirect(base_url('admin/productos'));
        }
        $pdo = \App\Core\Database::pdo();
        $st = $pdo->prepare(
            'SELECT pi.* FROM producto_imagenes pi INNER JOIN productos p ON p.id = pi.producto_id WHERE pi.id = ? LIMIT 1'
        );
        $st->execute([$imageId]);
        $row = $st->fetch(\PDO::FETCH_ASSOC);
        if ($row) {
            Upload::deletePublicFile((string) $row['ruta']);
            (new ProductImage())->delete($imageId);
            flash('admin_ok', 'Imagen eliminada.');
            redirect(base_url('admin/productos/editar/' . (int) $row['producto_id']));
        }
        flash('admin_err', 'Imagen no encontrada.');
        redirect(base_url('admin/productos'));
    }

    public function delete(int $id): void
    {
        Auth::requireAuth();
        if (!verify_csrf()) {
            flash('admin_err', 'Token inválido.');
            redirect(base_url('admin/productos'));
        }
        $old = (new Product())->findAdmin($id);
        if ($old) {
            Upload::deletePublicFile((string) $old['imagen_principal']);
            foreach ((new ProductImage())->forProduct($id) as $im) {
                Upload::deletePublicFile((string) $im['ruta']);
            }
        }
        (new Product())->delete($id);
        flash('admin_ok', 'Producto eliminado.');
        redirect(base_url('admin/productos'));
    }

    /** @return array<string,mixed> */
    private function collectProductPost(): array
    {
        return [
            'nombre' => trim((string) ($_POST['nombre'] ?? '')),
            'codigo_interno' => trim((string) ($_POST['codigo_interno'] ?? '')),
            'categoria_id' => (int) ($_POST['categoria_id'] ?? 0),
            'marca_id' => (int) ($_POST['marca_id'] ?? 0),
            'modelo' => trim((string) ($_POST['modelo'] ?? '')),
            'anio' => $_POST['anio'] ?? null,
            'estado_condicion' => (string) ($_POST['estado_condicion'] ?? 'usado'),
            'precio' => $_POST['precio'] ?? null,
            'mostrar_precio' => isset($_POST['mostrar_precio']) ? 1 : 0,
            'ubicacion' => trim((string) ($_POST['ubicacion'] ?? '')),
            'disponibilidad' => (string) ($_POST['disponibilidad'] ?? 'disponible'),
            'descripcion_corta' => trim((string) ($_POST['descripcion_corta'] ?? '')),
            'descripcion_completa' => trim((string) ($_POST['descripcion_completa'] ?? '')),
            'especificaciones' => trim((string) ($_POST['especificaciones'] ?? '')),
            'imagen_principal' => trim((string) ($_POST['imagen_principal_url'] ?? '')),
            'destacado' => isset($_POST['destacado']) ? 1 : 0,
            'orden_visualizacion' => (int) ($_POST['orden_visualizacion'] ?? 0),
            'activo' => isset($_POST['activo']) ? 1 : 0,
        ];
    }

    private function storeGallery(int $productId): void
    {
        if (empty($_FILES['galeria']) || !isset($_FILES['galeria']['name']) || !is_array($_FILES['galeria']['name'])) {
            return;
        }
        $names = $_FILES['galeria']['name'];
        $count = count($names);
        $imgModel = new ProductImage();
        $orden = 100;
        for ($i = 0; $i < $count; $i++) {
            if (($names[$i] ?? '') === '') {
                continue;
            }
            $_FILES['_g_single'] = [
                'name' => $_FILES['galeria']['name'][$i],
                'type' => $_FILES['galeria']['type'][$i],
                'tmp_name' => $_FILES['galeria']['tmp_name'][$i],
                'error' => $_FILES['galeria']['error'][$i],
                'size' => $_FILES['galeria']['size'][$i],
            ];
            $up = Upload::storeImage('_g_single', 'products');
            unset($_FILES['_g_single']);
            if ($up['ok'] ?? false) {
                $imgModel->add($productId, (string) $up['path'], $orden++);
            }
        }
    }
}
