<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ContactMessage;
use App\Models\SiteConfig;

final class ContactController extends Controller
{
    public function index(): void
    {
        $cfg = new SiteConfig();
        $this->view('contact/index', [
            'title' => 'Contacto',
            'config' => $cfg->all(),
            'error' => flash('contact_error'),
            'success' => flash('contact_ok'),
        ]);
    }

    public function submit(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('contacto'));
        }
        if (!verify_csrf()) {
            flash('contact_error', 'Sesión expirada. Intente de nuevo.');
            redirect(base_url('contacto'));
        }
        $nombre = trim((string) ($_POST['nombre'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $telefono = trim((string) ($_POST['telefono'] ?? ''));
        $asunto = trim((string) ($_POST['asunto'] ?? ''));
        $mensaje = trim((string) ($_POST['mensaje'] ?? ''));

        if ($nombre === '' || $email === '' || $mensaje === '') {
            flash('contact_error', 'Complete nombre, correo y mensaje.');
            redirect(base_url('contacto'));
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('contact_error', 'Correo electrónico no válido.');
            redirect(base_url('contacto'));
        }
        (new ContactMessage())->create([
            'nombre' => $nombre,
            'email' => $email,
            'telefono' => $telefono,
            'asunto' => $asunto,
            'mensaje' => $mensaje,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
        flash('contact_ok', 'Gracias. Hemos recibido su mensaje y nos pondremos en contacto pronto.');
        redirect(base_url('contacto'));
    }
}
