<?php
class Restaurante {
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }
    private function consultar(string $sql, array $params = []): PDOStatement {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
    public function menus(): array {
        return $this->consultar('SELECT * FROM Menus ORDER BY menu_id DESC')->fetchAll();
    }
    public function clientes(): array {
        return $this->consultar('SELECT * FROM Clientes WHERE activo=1 ORDER BY cliente_id DESC')->fetchAll();
    }
    public function clientesInactivos(): array {
        return $this->consultar('SELECT * FROM Clientes WHERE activo=0 ORDER BY cliente_id DESC')->fetchAll();
    }
    public function reactivarCliente(int $id): void {
        $this->consultar('UPDATE Clientes SET activo=1 WHERE cliente_id=?', [$id]);
    }
    public function menu(int $id) {
        return $this->consultar('SELECT * FROM Menus WHERE menu_id=?', [$id])->fetch();
    }
    public function cliente(int $id) {
        return $this->consultar('SELECT * FROM Clientes WHERE cliente_id=? AND activo=1', [$id])->fetch();
    }
    public function guardarMenu(int $id, string $nombre, string $descripcion, string $precio, int $disponible): void {
        $datos = [$nombre, $descripcion, $precio, $disponible];
        if ($id) {
            $datos[] = $id;
            $this->consultar('UPDATE Menus SET nombre=?, descripcion=?, precio=?, disponible=? WHERE menu_id=?', $datos);
        } else {
            $this->consultar('INSERT INTO Menus (nombre,descripcion,precio,disponible) VALUES (?,?,?,?)', $datos);
        }
    }
    public function guardarCliente(int $id, string $nombre, string $apellido, string $email, string $telefono): void {
        $datos = [$nombre, $apellido, $email, $telefono];
        if ($id) {
            $datos[] = $id;
            $this->consultar('UPDATE Clientes SET nombre=?, apellido=?, email=?, telefono=? WHERE cliente_id=? AND activo=1', $datos);
        } else {
            $this->consultar('INSERT INTO Clientes (nombre,apellido,email,telefono) VALUES (?,?,?,?)', $datos);
        }
    }
    public function eliminarMenu(int $id): void {
        $this->consultar('DELETE FROM Menus WHERE menu_id=?', [$id]);
    }
    public function eliminarCliente(int $id): string {
        $this->db->beginTransaction();
        try {
            $cliente = $this->consultar('SELECT cliente_id, activo FROM Clientes WHERE cliente_id=? FOR UPDATE', [$id])->fetch();
            if (!$cliente || !$cliente['activo']) throw new DomainException('El cliente no está registrado como activo.');
            $activas = $this->consultar("SELECT orden_id FROM Ordenes WHERE cliente_id=? AND estado IN ('Pendiente','En preparación') FOR UPDATE", [$id])->fetch();
            if ($activas) throw new DomainException('El cliente tiene órdenes pendientes o en preparación. Finalícelas o cancélelas primero.');
            $historial = $this->consultar('SELECT orden_id FROM Ordenes WHERE cliente_id=? LIMIT 1 FOR UPDATE', [$id])->fetch();
            if ($historial) {
                $this->consultar('UPDATE Clientes SET activo=0 WHERE cliente_id=?', [$id]);
                $mensaje = 'Cliente retirado de los registros activos. Se conservó el historial de órdenes.';
            } else {
                $this->consultar('DELETE FROM Clientes WHERE cliente_id=?', [$id]);
                $mensaje = 'Cliente eliminado correctamente.';
            }
            $this->db->commit();
            return $mensaje;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
    public function ordenes(): array {
        return $this->consultar("SELECT o.*, CONCAT(c.nombre,' ',c.apellido) AS cliente,
          COALESCE((SELECT SUM(d.cantidad*d.precio_unitario) FROM DetallesOrden d WHERE d.orden_id=o.orden_id),0) AS total
          FROM Ordenes o JOIN Clientes c ON o.cliente_id=c.cliente_id ORDER BY o.orden_id DESC")->fetchAll();
    }
    public function detalles(int $id): array {
        return $this->consultar('SELECT d.*, m.nombre, d.cantidad*d.precio_unitario AS subtotal FROM DetallesOrden d JOIN Menus m ON m.menu_id=d.menu_id WHERE d.orden_id=? ORDER BY d.detalle_id', [$id])->fetchAll();
    }
    public function crearOrden(int $cliente, array $cantidades): int {
        $this->db->beginTransaction();
        try {
            if (!$this->consultar('SELECT cliente_id FROM Clientes WHERE cliente_id=? AND activo=1 FOR UPDATE', [$cliente])->fetch()) throw new DomainException('Seleccione un cliente activo y válido.');
            $this->consultar('INSERT INTO Ordenes (cliente_id) VALUES (?)', [$cliente]);
            $id = (int)$this->db->lastInsertId();
            $lineas = 0;
            foreach ($cantidades as $menuId => $cantidad) {
                if ($cantidad === '' || $cantidad === '0' || $cantidad === 0) continue;
                $qty = filter_var($cantidad, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>100]]);
                if ($qty === false) throw new DomainException('La cantidad debe ser un entero entre 1 y 100.');
                $menu = $this->consultar('SELECT precio, disponible FROM Menus WHERE menu_id=? FOR UPDATE', [(int)$menuId])->fetch();
                if (!$menu || !$menu['disponible']) throw new DomainException('Un producto seleccionado ya no está disponible.');
                $this->consultar('INSERT INTO DetallesOrden (orden_id,menu_id,cantidad,precio_unitario) VALUES (?,?,?,?)', [$id,(int)$menuId,$qty,$menu['precio']]);
                $lineas++;
            }
            if (!$lineas) throw new DomainException('Seleccione al menos un menú y su cantidad.');
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    public function cambiarEstado(int $id, string $estado): void {
        if (!in_array($estado, ['Pendiente','En preparación','Entregada','Cancelada'], true)) throw new DomainException('Estado inválido.');
        $this->db->beginTransaction();
        try {
            $orden = $this->consultar('SELECT cliente_id FROM Ordenes WHERE orden_id=?', [$id])->fetch();
            if (!$orden) throw new DomainException('La orden no existe.');
            $cliente = $this->consultar('SELECT activo FROM Clientes WHERE cliente_id=? FOR UPDATE', [$orden['cliente_id']])->fetch();
            if (in_array($estado, ['Pendiente','En preparación'], true) && (!$cliente || !$cliente['activo'])) {
                throw new DomainException('Reactive al cliente antes de reabrir la orden.');
            }
            $this->consultar('UPDATE Ordenes SET estado=? WHERE orden_id=?', [$estado,$id]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
}
