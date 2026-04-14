<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class Product
{
    /**
     * @param array{q?:string,categoria?:int,marca?:int,estado?:string,disponibilidad?:string,page?:int,per?:int,admin?:bool} $filters
     * @return array{rows: list<array<string,mixed>>, total: int}
     */
    public function search(array $filters): array
    {
        $where = ['1=1'];
        $params = [];
        if (empty($filters['admin'])) {
            $where[] = 'p.activo = 1';
        }
        if (!empty($filters['q'])) {
            $where[] = '(p.nombre LIKE ? OR p.modelo LIKE ? OR p.codigo_interno LIKE ? OR p.descripcion_corta LIKE ?)';
            $q = '%' . $filters['q'] . '%';
            array_push($params, $q, $q, $q, $q);
        }
        if (!empty($filters['categoria'])) {
            $where[] = 'p.categoria_id = ?';
            $params[] = (int) $filters['categoria'];
        }
        if (!empty($filters['marca'])) {
            $where[] = 'p.marca_id = ?';
            $params[] = (int) $filters['marca'];
        }
        if (!empty($filters['estado'])) {
            $where[] = 'p.estado_condicion = ?';
            $params[] = $filters['estado'];
        }
        if (!empty($filters['disponibilidad'])) {
            $where[] = 'p.disponibilidad = ?';
            $params[] = $filters['disponibilidad'];
        }
        $sqlWhere = implode(' AND ', $where);
        $pdo = Database::pdo();

        $stc = $pdo->prepare("SELECT COUNT(*) FROM productos p WHERE $sqlWhere");
        $stc->execute($params);
        $total = (int) $stc->fetchColumn();

        $per = max(1, min(48, (int) ($filters['per'] ?? 9)));
        $page = max(1, (int) ($filters['page'] ?? 1));
        $off = ($page - 1) * $per;

        $sql = "SELECT p.*, c.nombre AS categoria_nombre, m.nombre AS marca_nombre
                FROM productos p
                INNER JOIN categorias c ON c.id = p.categoria_id
                INNER JOIN marcas m ON m.id = p.marca_id
                WHERE $sqlWhere
                ORDER BY p.destacado DESC, p.orden_visualizacion ASC, p.id DESC
                LIMIT $per OFFSET $off";
        $st = $pdo->prepare($sql);
        $st->execute($params);
        $rows = $st->fetchAll(PDO::FETCH_ASSOC);

        return ['rows' => $rows, 'total' => $total];
    }

    /** @return list<array<string,mixed>> */
    public function featured(int $limit = 6): array
    {
        $st = Database::pdo()->prepare(
            "SELECT p.*, c.nombre AS categoria_nombre, m.nombre AS marca_nombre
             FROM productos p
             INNER JOIN categorias c ON c.id = p.categoria_id AND c.activo = 1
             INNER JOIN marcas m ON m.id = p.marca_id AND m.activo = 1
             WHERE p.activo = 1 AND p.destacado = 1
             ORDER BY p.orden_visualizacion ASC, p.id DESC
             LIMIT $limit"
        );
        $st->execute();
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findPublic(int $id): ?array
    {
        $st = Database::pdo()->prepare(
            "SELECT p.*, c.nombre AS categoria_nombre, c.slug AS categoria_slug, m.nombre AS marca_nombre
             FROM productos p
             INNER JOIN categorias c ON c.id = p.categoria_id
             INNER JOIN marcas m ON m.id = p.marca_id
             WHERE p.id = ? AND p.activo = 1 LIMIT 1"
        );
        $st->execute([$id]);
        $r = $st->fetch(PDO::FETCH_ASSOC);
        return $r ?: null;
    }

    public function findAdmin(int $id): ?array
    {
        $st = Database::pdo()->prepare(
            "SELECT p.*, c.nombre AS categoria_nombre, m.nombre AS marca_nombre
             FROM productos p
             INNER JOIN categorias c ON c.id = p.categoria_id
             INNER JOIN marcas m ON m.id = p.marca_id
             WHERE p.id = ? LIMIT 1"
        );
        $st->execute([$id]);
        $r = $st->fetch(PDO::FETCH_ASSOC);
        return $r ?: null;
    }

    /** @return list<array<string,mixed>> */
    public function related(int $categoriaId, int $excludeId, int $limit = 4): array
    {
        $st = Database::pdo()->prepare(
            "SELECT p.*, c.nombre AS categoria_nombre, m.nombre AS marca_nombre
             FROM productos p
             INNER JOIN categorias c ON c.id = p.categoria_id
             INNER JOIN marcas m ON m.id = p.marca_id
             WHERE p.activo = 1 AND p.categoria_id = ? AND p.id <> ?
             ORDER BY p.destacado DESC, p.id DESC
             LIMIT $limit"
        );
        $st->execute([$categoriaId, $excludeId]);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(array $d): int
    {
        $st = Database::pdo()->prepare(
            'INSERT INTO productos (
                nombre, codigo_interno, categoria_id, marca_id, modelo, anio, estado_condicion,
                precio, mostrar_precio, ubicacion, disponibilidad, descripcion_corta, descripcion_completa,
                especificaciones, imagen_principal, destacado, orden_visualizacion, activo
            ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
        );
        $st->execute([
            $d['nombre'],
            $d['codigo_interno'] !== '' ? $d['codigo_interno'] : null,
            (int) $d['categoria_id'],
            (int) $d['marca_id'],
            $d['modelo'],
            $d['anio'] !== null && $d['anio'] !== '' ? (int) $d['anio'] : null,
            $d['estado_condicion'],
            $d['precio'] !== null && $d['precio'] !== '' ? (float) $d['precio'] : null,
            (int) ($d['mostrar_precio'] ?? 0),
            $d['ubicacion'],
            $d['disponibilidad'],
            $d['descripcion_corta'],
            $d['descripcion_completa'] ?? null,
            $d['especificaciones'] ?? null,
            $d['imagen_principal'],
            (int) ($d['destacado'] ?? 0),
            (int) ($d['orden_visualizacion'] ?? 0),
            (int) ($d['activo'] ?? 1),
        ]);
        return (int) Database::pdo()->lastInsertId();
    }

    public function update(int $id, array $d): void
    {
        $st = Database::pdo()->prepare(
            'UPDATE productos SET
                nombre=?, codigo_interno=?, categoria_id=?, marca_id=?, modelo=?, anio=?, estado_condicion=?,
                precio=?, mostrar_precio=?, ubicacion=?, disponibilidad=?, descripcion_corta=?, descripcion_completa=?,
                especificaciones=?, imagen_principal=?, destacado=?, orden_visualizacion=?, activo=?
             WHERE id=?'
        );
        $st->execute([
            $d['nombre'],
            $d['codigo_interno'] !== '' ? $d['codigo_interno'] : null,
            (int) $d['categoria_id'],
            (int) $d['marca_id'],
            $d['modelo'],
            $d['anio'] !== null && $d['anio'] !== '' ? (int) $d['anio'] : null,
            $d['estado_condicion'],
            $d['precio'] !== null && $d['precio'] !== '' ? (float) $d['precio'] : null,
            (int) ($d['mostrar_precio'] ?? 0),
            $d['ubicacion'],
            $d['disponibilidad'],
            $d['descripcion_corta'],
            $d['descripcion_completa'] ?? null,
            $d['especificaciones'] ?? null,
            $d['imagen_principal'],
            (int) ($d['destacado'] ?? 0),
            (int) ($d['orden_visualizacion'] ?? 0),
            (int) ($d['activo'] ?? 1),
            $id,
        ]);
    }

    public function delete(int $id): void
    {
        Database::pdo()->prepare('DELETE FROM productos WHERE id = ?')->execute([$id]);
    }
}
