<?php

declare(strict_types=1);

/**
 * Configuración general de la aplicación.
 * Ajuste BASE_URL si despliega en subcarpeta (ej. http://localhost/venta_pesada/public/)
 */
return [
    'name' => 'Equipo Pesado Pro',
    'env' => 'local',
    'url' => '', // se calcula en bootstrap si queda vacío
    'timezone' => 'America/Caracas',
    'session_name' => 'vp_sess',
    'csrf_key' => '_csrf',
    'upload_max_mb' => 5,
    'allowed_image_mimes' => ['image/jpeg', 'image/png', 'image/webp'],
    'items_per_page' => 9,
];
