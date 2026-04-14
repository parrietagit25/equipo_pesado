<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Brand as BrandModel;
use App\Models\SiteConfig;
use PDOException;

final class BrandController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();
        $cfg = new SiteConfig();
        $this->view('admin/brands/index', [
            'title' => 'Marcas',
            'config' => $cfg->all(),
            'rows' => (new BrandModel())->allForAdmin(),
            'flash_ok' => flash('admin_ok'),
            'flash_err' => flash('admin_err'),
        ], 'admin');
    }

    public function create(): void
    {
        Auth::requireAuth();
        $cfg = new SiteConfig();
        $this->view('admin/brands/form', [
            'title' => 'Nueva marca',
            'config' => $cfg->all(),
            'row' => null,
        ], 'admin');
    }

    public function store(): void
    {
        Auth::requireAuth();
        if (!verify_csrf()) {
            flash('admin_err', 'Token inválido.');
            redirect(base_url('admin/marcas'));
        }
        (new BrandModel())->create($this->collect());
        flash('admin_ok', 'Marca creada.');
        redirect(base_url('admin/marcas'));
    }

    public function edit(int $id): void
    {
        Auth::requireAuth();
        $row = (new BrandModel())->find($id);
        if (!$row) {
            flash('admin_err', 'Marca no encontrada.');
            redirect(base_url('admin/marcas'));
        }
        $cfg = new SiteConfig();
        $this->view('admin/brands/form', [
            'title' => 'Editar marca',
            'config' => $cfg->all(),
            'row' => $row,
        ], 'admin');
    }

    public function update(int $id): void
    {
        Auth::requireAuth();
        if (!verify_csrf()) {
            flash('admin_err', 'Token inválido.');
            redirect(base_url('admin/marcas'));
        }
        (new BrandModel())->update($id, $this->collect());
        flash('admin_ok', 'Marca actualizada.');
        redirect(base_url('admin/marcas'));
    }

    public function delete(int $id): void
    {
        Auth::requireAuth();
        if (!verify_csrf()) {
            flash('admin_err', 'Token inválido.');
            redirect(base_url('admin/marcas'));
        }
        try {
            (new BrandModel())->delete($id);
            flash('admin_ok', 'Marca eliminada.');
        } catch (PDOException) {
            flash('admin_err', 'No se puede eliminar: existen productos vinculados.');
        }
        redirect(base_url('admin/marcas'));
    }

    /** @return array{nombre:string,slug:string,activo:int,orden:int} */
    private function collect(): array
    {
        return [
            'nombre' => trim((string) ($_POST['nombre'] ?? '')),
            'slug' => trim((string) ($_POST['slug'] ?? '')),
            'activo' => isset($_POST['activo']) ? 1 : 0,
            'orden' => (int) ($_POST['orden'] ?? 0),
        ];
    }
}
