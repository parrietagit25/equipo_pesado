<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\ContactMessage;
use App\Models\SiteConfig;

final class ContactAdminController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();
        $cfg = new SiteConfig();
        $this->view('admin/contacts/index', [
            'title' => 'Mensajes de contacto',
            'config' => $cfg->all(),
            'rows' => (new ContactMessage())->allForAdmin(),
            'flash_ok' => flash('admin_ok'),
        ], 'admin');
    }

    public function show(int $id): void
    {
        Auth::requireAuth();
        $row = (new ContactMessage())->find($id);
        if (!$row) {
            flash('admin_err', 'Mensaje no encontrado.');
            redirect(base_url('admin/contactos'));
        }
        (new ContactMessage())->markRead($id);
        $cfg = new SiteConfig();
        $this->view('admin/contacts/show', [
            'title' => 'Mensaje #' . $id,
            'config' => $cfg->all(),
            'row' => $row,
        ], 'admin');
    }

    public function markRead(): void
    {
        Auth::requireAuth();
        if (!verify_csrf()) {
            redirect(base_url('admin/contactos'));
        }
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            (new ContactMessage())->markRead($id);
        }
        redirect(base_url('admin/contactos'));
    }
}
