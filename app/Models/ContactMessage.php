<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class ContactMessage
{
    public function create(array $d): void
    {
        $st = Database::pdo()->prepare(
            'INSERT INTO contactos_recibidos (nombre, email, telefono, asunto, mensaje, leido, ip_origen)
             VALUES (?,?,?,?,?,?,?)'
        );
        $st->execute([
            $d['nombre'],
            $d['email'],
            $d['telefono'],
            $d['asunto'],
            $d['mensaje'],
            0,
            $d['ip'] ?? null,
        ]);
    }

    /** @return list<array<string,mixed>> */
    public function allForAdmin(): array
    {
        $st = Database::pdo()->query(
            'SELECT * FROM contactos_recibidos ORDER BY creado_en DESC'
        );
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array
    {
        $st = Database::pdo()->prepare('SELECT * FROM contactos_recibidos WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        $r = $st->fetch(PDO::FETCH_ASSOC);
        return $r ?: null;
    }

    public function markRead(int $id): void
    {
        Database::pdo()->prepare('UPDATE contactos_recibidos SET leido = 1 WHERE id = ?')->execute([$id]);
    }

    public function unreadCount(): int
    {
        return (int) Database::pdo()->query(
            'SELECT COUNT(*) FROM contactos_recibidos WHERE leido = 0'
        )->fetchColumn();
    }
}
