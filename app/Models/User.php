<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class User
{
    public function findByUsername(string $u): ?array
    {
        $st = Database::pdo()->prepare('SELECT * FROM usuarios_admin WHERE usuario = ? AND activo = 1 LIMIT 1');
        $st->execute([$u]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public function findById(int $id): ?array
    {
        $st = Database::pdo()->prepare('SELECT id, usuario, nombre, email FROM usuarios_admin WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        $r = $st->fetch();
        return $r ?: null;
    }
}
