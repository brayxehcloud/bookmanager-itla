<?php
class Tienda
{
    private PDO $db;
    private string $id_tienda;
    private string $nombre_tienda;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas ORDER BY nombre_tienda, id_tienda');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas WHERE id_tienda = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    private function valores(array $datos): array
    {
        $this->nombre_tienda = Formulario::texto($datos, 'nombre_tienda', 'Nombre', 40);
        return [
            $this->nombre_tienda,
            Formulario::texto($datos, 'direcc_tienda', 'Dirección', 40),
            Formulario::texto($datos, 'ciudad', 'Ciudad', 15),
            Formulario::texto($datos, 'estado', 'Provincia o estado', 2),
            Formulario::texto($datos, 'pais', 'País', 3),
            Formulario::texto($datos, 'cod_postal', 'Código postal', 5),
            Formulario::texto($datos, 'terminos', 'Condición de pago', 6)
        ];
    }

    public function create(array $datos): void
    {
        $this->id_tienda = Formulario::codigo($datos, 'id_tienda', 4);
        $stmt = $this->db->prepare('INSERT INTO tiendas
            (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute(array_merge([$this->id_tienda], $this->valores($datos)));
    }

    public function update(string $id, array $datos): void
    {
        $stmt = $this->db->prepare('UPDATE tiendas SET nombre_tienda = ?, direcc_tienda = ?,
            ciudad = ?, estado = ?, pais = ?, cod_postal = ?, terminos = ? WHERE id_tienda = ?');
        $stmt->execute(array_merge($this->valores($datos), [$id]));
    }

    public function delete(string $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = ?');
        $stmt->execute([$id]);
    }
}
