<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class SiteConfig
{
    /** @var array<string,string>|null */
    private static ?array $cache = null;

    /** @return array<string,string> */
    public function all(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }
        $st = Database::pdo()->query('SELECT clave, valor FROM configuracion_web');
        self::$cache = [];
        while ($row = $st->fetch(PDO::FETCH_ASSOC)) {
            self::$cache[(string) $row['clave']] = (string) $row['valor'];
        }
        return self::$cache;
    }

    public function get(string $key, string $default = ''): string
    {
        $a = $this->all();
        return $a[$key] ?? $default;
    }

    public function set(string $key, string $value): void
    {
        $sql = 'INSERT INTO configuracion_web (clave, valor) VALUES (?, ?)
                ON DUPLICATE KEY UPDATE valor = VALUES(valor)';
        Database::pdo()->prepare($sql)->execute([$key, $value]);
        self::$cache = null;
    }

    public function setMany(array $pairs): void
    {
        $pdo = Database::pdo();
        $sql = 'INSERT INTO configuracion_web (clave, valor) VALUES (?, ?)
                ON DUPLICATE KEY UPDATE valor = VALUES(valor)';
        $st = $pdo->prepare($sql);
        foreach ($pairs as $k => $v) {
            $st->execute([(string) $k, (string) $v]);
        }
        self::$cache = null;
    }
}
