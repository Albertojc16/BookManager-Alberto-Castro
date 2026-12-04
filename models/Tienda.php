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
            'SELECT * FROM tiendas ORDER BY id_tienda'
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM tiendas WHERE id_tienda = :id'
        );

        $stmt->execute(['id' => $id]);

        $tienda = $stmt->fetch(PDO::FETCH_ASSOC);

        return $tienda === false ? null : $tienda;
    }

    public function create(array $datos): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO tiendas (
                id_tienda, nombre_tienda, direcc_tienda,
                ciudad, estado, pais, cod_postal, terminos
            ) VALUES (
                :id_tienda, :nombre_tienda, :direcc_tienda,
                :ciudad, :estado, :pais, :cod_postal, :terminos
            )'
        );

        $stmt->execute($datos);
    }

    public function update(string $id, array $datos): void
    {
        $stmt = $this->db->prepare(
            'UPDATE tiendas SET
                nombre_tienda = :nombre_tienda,
                direcc_tienda = :direcc_tienda,
                ciudad = :ciudad,
                estado = :estado,
                pais = :pais,
                cod_postal = :cod_postal,
                terminos = :terminos
            WHERE id_tienda = :id'
        );

        unset($datos['id_tienda']);
        $datos['id'] = $id;

        $stmt->execute($datos);
    }

    public function delete(string $id): void
    {
        $stmt = $this->db->prepare(
            'DELETE FROM tiendas WHERE id_tienda = :id'
        );

        $stmt->execute(['id' => $id]);
    }
}