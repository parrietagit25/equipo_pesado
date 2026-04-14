<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class Category
{
    /** @return list<array<string,mixed>> */
    public function allForAdmin(): array
    {
        $st = Database::pdo()->query('SELECT * FROM categorias ORDER BY orden ASC, nombre ASC');
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    /** @return list<array<string,mixed>> */
    public function active(): array
    {
        $st = Database::pdo()->query('SELECT * FROM categorias WHERE activo = 1 ORDER BY orden ASC, nombre ASC');
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array
    {
        $st = Database::pdo()->prepare('SELECT * FROM categorias WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        $r = $st->fetch(PDO::FETCH_ASSOC);
        return $r ?: null;
    }

    public function create(array $d): int
    {
        $slug = $d['slug'] !== '' ? $d['slug'] : slugify($d['nombre']);
        $st = Database::pdo()->prepare(
            'INSERT INTO categorias (nombre, slug, descripcion, activo, orden) VALUES (?,?,?,?,?)'
        );
        $st->execute([
            $d['nombre'],
            $slug,
            $d['descripcion'] ?? null,
            (int) ($d['activo'] ?? 1),
            (int) ($d['orden'] ?? 0),
        ]);
        return (int) Database::pdo()->lastInsertId();
    }

    public function update(int $id, array $d): void
    {
        $slug = $d['slug'] !== '' ? $d['slug'] : slugify($d['nombre']);
        $st = Database::pdo()->prepare(
            'UPDATE categorias SET nombre=?, slug=?, descripcion=?, activo=?, orden=? WHERE id=?'
        );
        $st->execute([
            $d['nombre'],
            $slug,
            $d['descripcion'] ?? null,
            (int) ($d['activo'] ?? 1),
            (int) ($d['orden'] ?? 0),
            $id,
        ]);
    }

    public function delete(int $id): void
    {
        Database::pdo()->prepare('DELETE FROM categorias WHERE id = ?')->execute([$id]);
    }
}
