<?php

declare(strict_types=1);

final class Titulo
{
    public function __construct(private PDO $db)
    {
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.id_titulo, t.titulo, t.precio, p.nombre_pub
             FROM titulos AS t
             JOIN publicadores AS p ON p.id_pub = t.id_pub
             ORDER BY t.id_titulo'
        );
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPublicadores(): array
    {
        $stmt = $this->db->prepare(
            'SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub'
        );
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(string $titulo, string $precio, int $idPub): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO titulos (titulo, precio, id_pub)
             VALUES (:titulo, :precio, :id_pub)'
        );
        $stmt->execute([
            'titulo' => $titulo,
            'precio' => $precio,
            'id_pub' => $idPub,
        ]);
    }
    public function getById(int $id): ?array
{
    $stmt = $this->db->prepare(
        'SELECT id_titulo, titulo, precio, id_pub
         FROM titulos WHERE id_titulo = :id'
    );
    $stmt->execute(['id' => $id]);

    $libro = $stmt->fetch(PDO::FETCH_ASSOC);
    return $libro === false ? null : $libro;
}

public function update(int $id, string $titulo, string $precio, int $idPub): void
{
    $stmt = $this->db->prepare(
        'UPDATE titulos
         SET titulo = :titulo, precio = :precio, id_pub = :id_pub
         WHERE id_titulo = :id'
    );
    $stmt->execute([
        'id' => $id,
        'titulo' => $titulo,
        'precio' => $precio,
        'id_pub' => $idPub,
    ]);
}
public function delete(int $id): void
{
    $stmt = $this->db->prepare(
        'DELETE FROM titulos WHERE id_titulo = :id'
    );
    $stmt->execute(['id' => $id]);
}
}