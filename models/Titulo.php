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
            'SELECT t.*, p.nombre_pub
             FROM titulos AS t
             LEFT JOIN publicadores AS p ON p.id_pub = t.id_pub
             ORDER BY t.id_titulo'
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM titulos WHERE id_titulo = :id'
        );

        $stmt->execute(['id' => $id]);

        $libro = $stmt->fetch(PDO::FETCH_ASSOC);

        return $libro === false ? null : $libro;
    }

    public function getPublicadores(): array
    {
        $stmt = $this->db->prepare(
            'SELECT id_pub, nombre_pub
             FROM publicadores
             ORDER BY nombre_pub'
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(array $datos): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO titulos (
                id_titulo, titulo, tipo, id_pub, precio,
                avance, total_ventas, notas, fecha_pub, contrato
            ) VALUES (
                :id_titulo, :titulo, :tipo, :id_pub, :precio,
                :avance, :total_ventas, :notas, :fecha_pub, :contrato
            )'
        );

        $stmt->execute($datos);
    }

    public function update(string $id, array $datos): void
    {
        $stmt = $this->db->prepare(
            'UPDATE titulos SET
                titulo = :titulo,
                tipo = :tipo,
                id_pub = :id_pub,
                precio = :precio,
                avance = :avance,
                total_ventas = :total_ventas,
                notas = :notas,
                fecha_pub = :fecha_pub,
                contrato = :contrato
             WHERE id_titulo = :id'
        );

        unset($datos['id_titulo']);
        $datos['id'] = $id;

        $stmt->execute($datos);
    }

    public function delete(string $id): void
    {
        $stmt = $this->db->prepare(
            'DELETE FROM titulos WHERE id_titulo = :id'
        );

        $stmt->execute(['id' => $id]);
    }
}