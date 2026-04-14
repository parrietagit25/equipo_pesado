<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class ProductImage
{
    /** @return list<array<string,mixed>> */
    public function forProduct(int $productId): array
    {
        $st = Database::pdo()->prepare(
            'SELECT * FROM producto_imagenes WHERE producto_id = ? ORDER BY orden ASC, id ASC'
        );
        $st->execute([$productId]);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add(int $productId, string $ruta, int $orden = 0): void
    {
        $st = Database::pdo()->prepare(
            'INSERT INTO producto_imagenes (producto_id, ruta, orden) VALUES (?,?,?)'
        );
        $st->execute([$productId, $ruta, $orden]);
    }

    public function delete(int $id): void
    {
        Database::pdo()->prepare('DELETE FROM producto_imagenes WHERE id = ?')->execute([$id]);
    }

    public function deleteByProduct(int $productId): void
    {
        Database::pdo()->prepare('DELETE FROM producto_imagenes WHERE producto_id = ?')->execute([$productId]);
    }
}
