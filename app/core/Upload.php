<?php

declare(strict_types=1);

namespace App\Core;

final class Upload
{
    /**
     * @return array{ok:bool, path?:string, error?:string}
     */
    public static function storeImage(string $field, string $subfolder): array
    {
        global $APP_CONFIG;
        if (empty($_FILES[$field]) || !isset($_FILES[$field]['error']) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
            return ['ok' => false, 'error' => 'no_file'];
        }
        if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'upload_error'];
        }
        $max = ((int) ($APP_CONFIG['upload_max_mb'] ?? 5)) * 1024 * 1024;
        if ($_FILES[$field]['size'] > $max) {
            return ['ok' => false, 'error' => 'too_large'];
        }
        $tmp = (string) $_FILES[$field]['tmp_name'];
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmp) ?: '';
        $allowed = $APP_CONFIG['allowed_image_mimes'] ?? ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($mime, $allowed, true)) {
            return ['ok' => false, 'error' => 'invalid_type'];
        }
        $ext = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'bin',
        };
        $dir = UPLOAD_PATH . DIRECTORY_SEPARATOR . $subfolder;
        if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
            return ['ok' => false, 'error' => 'mkdir'];
        }
        $name = bin2hex(random_bytes(16)) . '.' . $ext;
        $dest = $dir . DIRECTORY_SEPARATOR . $name;
        if (!move_uploaded_file($tmp, $dest)) {
            return ['ok' => false, 'error' => 'move'];
        }
        $web = 'uploads/' . str_replace('\\', '/', $subfolder) . '/' . $name;
        return ['ok' => true, 'path' => $web];
    }

    public static function deletePublicFile(?string $webPath): void
    {
        if (!$webPath || str_contains($webPath, '..')) {
            return;
        }
        if (str_starts_with($webPath, 'http://') || str_starts_with($webPath, 'https://')) {
            return;
        }
        $full = PUBLIC_PATH . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, ltrim($webPath, '/'));
        if (is_file($full)) {
            @unlink($full);
        }
    }
}
