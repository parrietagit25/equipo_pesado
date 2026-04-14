<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Upload;
use App\Models\SiteConfig;

final class ConfigController extends Controller
{
    public function index(string $method): void
    {
        Auth::requireAuth();
        $cfg = new SiteConfig();
        if ($method === 'POST') {
            $this->save($cfg);
            redirect(base_url('admin/configuracion'));
        }
        $this->view('admin/config/index', [
            'title' => 'Configuración del sitio',
            'config' => $cfg->all(),
            'flash_ok' => flash('admin_ok'),
            'flash_err' => flash('admin_err'),
        ], 'admin');
    }

    private function save(SiteConfig $cfg): void
    {
        if (!verify_csrf()) {
            flash('admin_err', 'Token inválido.');
            return;
        }
        $keys = [
            'empresa_nombre', 'empresa_tagline', 'telefono', 'whatsapp_numero', 'whatsapp_mensaje',
            'email', 'direccion', 'facebook', 'instagram', 'linkedin',
            'hero_titulo', 'hero_subtitulo', 'hero_boton_catalogo', 'hero_boton_whatsapp',
            'mapa_embed', 'meta_descripcion',
        ];
        $pairs = [];
        foreach ($keys as $k) {
            $pairs[$k] = trim((string) ($_POST[$k] ?? ''));
        }
        $current = $cfg->all();
        $pairs['logo_ruta'] = $current['logo_ruta'] ?? '';
        $pairs['banner_hero_ruta'] = $current['banner_hero_ruta'] ?? '';

        $logo = Upload::storeImage('logo', 'site');
        if ($logo['ok'] ?? false) {
            Upload::deletePublicFile($pairs['logo_ruta']);
            $pairs['logo_ruta'] = (string) $logo['path'];
        }
        $banner = Upload::storeImage('banner_hero', 'site');
        if ($banner['ok'] ?? false) {
            Upload::deletePublicFile($pairs['banner_hero_ruta']);
            $pairs['banner_hero_ruta'] = (string) $banner['path'];
        }

        $cfg->setMany($pairs);
        flash('admin_ok', 'Configuración guardada.');
    }
}
