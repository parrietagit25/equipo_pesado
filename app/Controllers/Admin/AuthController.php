<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\User;

final class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (Auth::check()) {
            redirect(base_url('admin/dashboard'));
        }
        $this->view('admin/auth/login', [
            'title' => 'Acceso administrador',
            'error' => flash('admin_login_error'),
        ], 'admin_auth');
    }

    public function loginPost(): void
    {
        if (!verify_csrf()) {
            flash('admin_login_error', 'Token de seguridad inválido.');
            redirect(base_url('admin/login'));
        }
        $u = trim((string) ($_POST['usuario'] ?? ''));
        $p = (string) ($_POST['password'] ?? '');
        if ($u === '' || $p === '') {
            flash('admin_login_error', 'Ingrese usuario y contraseña.');
            redirect(base_url('admin/login'));
        }
        $row = (new User())->findByUsername($u);
        if (!$row || !password_verify($p, (string) $row['password_hash'])) {
            flash('admin_login_error', 'Credenciales incorrectas.');
            redirect(base_url('admin/login'));
        }
        Auth::login((int) $row['id'], (string) $row['usuario']);
        redirect(base_url('admin/dashboard'));
    }

    public function logout(): void
    {
        Auth::logout();
        redirect(base_url('admin/login'));
    }
}
