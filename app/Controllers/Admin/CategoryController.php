<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Category as CatModel;
use App\Models\SiteConfig;
use PDOException;

final class CategoryController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();
        $cfg = new SiteConfig();
        $this->view('admin/categories/index', [
            'title' => 'Categorías',
            'config' => $cfg->all(),
            'rows' => (new CatModel())->allForAdmin(),
            'flash_ok' => flash('admin_ok'),
            'flash_err' => flash('admin_err'),
        ], 'admin');
    }

    public function create(): void
    {
        Auth::requireAuth();
        $cfg = new SiteConfig();
        $this->view('admin/categories/form', [
            'title' => 'Nueva categoría',
            'config' => $cfg->all(),
            'row' => null,
        ], 'admin');
    }

    public function store(): void
    {
        Auth::requireAuth();
        if (!verify_csrf()) {
            flash('admin_err', 'Token inválido.');
            redirect(base_url('admin/categorias'));
        }
        (new CatModel())->create($this->collect());
        flash('admin_ok', 'Categoría creada.');
        redirect(base_url('admin/categorias'));
    }

    public function edit(int $id): void
    {
        Auth::requireAuth();
        $row = (new CatModel())->find($id);
        if (!$row) {
            flash('admin_err', 'Categoría no encontrada.');
            redirect(base_url('admin/categorias'));
        }
        $cfg = new SiteConfig();
        $this->view('admin/categories/form', [
            'title' => 'Editar categoría',
            'config' => $cfg->all(),
            'row' => $row,
        ], 'admin');
    }

    public function update(int $id): void
    {
        Auth::requireAuth();
        if (!verify_csrf()) {
            flash('admin_err', 'Token inválido.');
            redirect(base_url('admin/categorias'));
        }
        (new CatModel())->update($id, $this->collect());
        flash('admin_ok', 'Categoría actualizada.');
        redirect(base_url('admin/categorias'));
    }

    public function delete(int $id): void
    {
        Auth::requireAuth();
        if (!verify_csrf()) {
            flash('admin_err', 'Token inválido.');
            redirect(base_url('admin/categorias'));
        }
        try {
            (new CatModel())->delete($id);
            flash('admin_ok', 'Categoría eliminada.');
        } catch (PDOException) {
            flash('admin_err', 'No se puede eliminar: existen productos vinculados.');
        }
        redirect(base_url('admin/categorias'));
    }

    /** @return array{nombre:string,slug:string,descripcion:?string,activo:int,orden:int} */
    private function collect(): array
    {
        return [
            'nombre' => trim((string) ($_POST['nombre'] ?? '')),
            'slug' => trim((string) ($_POST['slug'] ?? '')),
            'descripcion' => trim((string) ($_POST['descripcion'] ?? '')) ?: null,
            'activo' => isset($_POST['activo']) ? 1 : 0,
            'orden' => (int) ($_POST['orden'] ?? 0),
        ];
    }
}
