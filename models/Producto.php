<?php

declare(strict_types=1);

class Producto
{
    public function __construct(
        public int $id,
        public string $nombre,
        public string $descripcion,
        public float $precio,
        public int $stock,
        public string $created_at
    ) {
    }

    public static function all(PDO $pdo): array
    {
        $stmt = $pdo->query('SELECT id, nombre, descripcion, precio, stock, created_at FROM productos ORDER BY id');
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map([self::class, 'fromArray'], $rows);
    }

    public static function find(PDO $pdo, int $id): ?Producto
    {
        $stmt = $pdo->prepare('SELECT id, nombre, descripcion, precio, stock, created_at FROM productos WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? self::fromArray($row) : null;
    }

    public static function fromArray(array $row): Producto
    {
        return new self(
            (int) $row['id'],
            $row['nombre'],
            $row['descripcion'] ?? '',
            (float) $row['precio'],
            (int) $row['stock'],
            $row['created_at'] ?? ''
        );
    }

    public static function create(PDO $pdo, array $data): int
    {
        $stmt = $pdo->prepare('INSERT INTO productos (nombre, descripcion, precio, stock) VALUES (?, ?, ?, ?)');
        $stmt->execute([
            $data['nombre'],
            $data['descripcion'] ?? '',
            (float) $data['precio'],
            (int) ($data['stock'] ?? 0),
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(PDO $pdo, int $id, array $data): bool
    {
        $stmt = $pdo->prepare('UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, stock = ? WHERE id = ?');
        return $stmt->execute([
            $data['nombre'],
            $data['descripcion'] ?? '',
            (float) $data['precio'],
            (int) ($data['stock'] ?? 0),
            $id,
        ]);
    }

    public static function delete(PDO $pdo, int $id): bool
    {
        $stmt = $pdo->prepare('DELETE FROM productos WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
