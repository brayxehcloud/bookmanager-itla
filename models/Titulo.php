<?php
class Titulo
{
    private PDO $db;
    private string $id_titulo;
    private string $titulo;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT t.*, p.nombre_pub FROM titulos t
            LEFT JOIN publicadores p ON p.id_pub = t.id_pub ORDER BY t.titulo, t.id_titulo');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM titulos WHERE id_titulo = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function getEditoriales(): array
    {
        $stmt = $this->db->prepare('SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub, id_pub');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function valores(array $datos): array
    {
        $editorial = Formulario::texto($datos, 'id_pub', 'Editorial', 4);
        $stmt = $this->db->prepare('SELECT id_pub FROM publicadores WHERE id_pub = ?');
        $stmt->execute([$editorial]);
        if ($stmt->fetch() === false) {
            throw new InvalidArgumentException('Selecciona una editorial de la lista.');
        }
        $fecha = Formulario::texto($datos, 'fecha_pub', 'Fecha de publicación', 19);
        $fecha = str_replace('T', ' ', $fecha);
        if (strlen($fecha) === 16) {
            $fecha .= ':00';
        }
        $dia = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $fecha);
        if (!$dia || $dia->format('Y-m-d H:i:s') !== $fecha || (int)$dia->format('Y') < 1000) {
            throw new InvalidArgumentException('Escribe una fecha de publicación válida.');
        }
        $contrato = $datos['contrato'] ?? '';
        if (!in_array($contrato, ['0', '1'], true)) {
            throw new InvalidArgumentException('Selecciona el estado del contrato.');
        }
        $this->titulo = Formulario::texto($datos, 'titulo', 'Título', 60);
        return [
            $this->titulo,
            Formulario::texto($datos, 'tipo', 'Género', 15),
            $editorial,
            Formulario::numero($datos, 'precio', 'Precio'),
            Formulario::numero($datos, 'avance', 'Anticipo'),
            Formulario::numero($datos, 'total_ventas', 'Unidades vendidas', true),
            Formulario::texto($datos, 'notas', 'Notas', 255, false),
            $fecha,
            $contrato
        ];
    }

    public function create(array $datos): void
    {
        $this->id_titulo = Formulario::codigo($datos, 'id_titulo', 6);
        $stmt = $this->db->prepare('INSERT INTO titulos
            (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute(array_merge([$this->id_titulo], $this->valores($datos)));
    }

    public function update(string $id, array $datos): void
    {
        $stmt = $this->db->prepare('UPDATE titulos SET titulo = ?, tipo = ?, id_pub = ?, precio = ?,
            avance = ?, total_ventas = ?, notas = ?, fecha_pub = ?, contrato = ? WHERE id_titulo = ?');
        $stmt->execute(array_merge($this->valores($datos), [$id]));
    }

    public function delete(string $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM titulos WHERE id_titulo = ?');
        $stmt->execute([$id]);
    }
}
