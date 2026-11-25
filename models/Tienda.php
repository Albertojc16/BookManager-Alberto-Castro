<?php

declare(strict_types=1);

final class Tienda
{
    public function __construct(private PDO $db)
    {
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT id_tienda, nombre_tienda FROM tiendas ORDER BY id_tienda'
        );
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(string $nombre): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO tiendas (nombre_tienda) VALUES (:nombre)'
        );
        $stmt->execute(['nombre' => $nombre]);
    }
    public function getById(int $id): ?array
{
    $stmt = $this->db->prepare(
        'SELECT id_tienda, nombre_tienda FROM tiendas WHERE id_tienda = :id'
    );
    $stmt->execute(['id' => $id]);

    $tienda = $stmt->fetch(PDO::FETCH_ASSOC);

    return $tienda === false ? null : $tienda;
}

public function update(int $id, string $nombre): void
{
    $stmt = $this->db->prepare(
        'UPDATE tiendas SET nombre_tienda = :nombre WHERE id_tienda = :id'
    );
    $stmt->execute(['nombre' => $nombre, 'id' => $id]);
}
public function delete(int $id): void
{
    $stmt = $this->db->prepare(
        'DELETE FROM tiendas WHERE id_tienda = :id'
    );
    $stmt->execute(['id' => $id]);
}
}