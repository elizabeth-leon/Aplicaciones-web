<?php
class RestauranteController {
    private Restaurante $modelo;
    public function __construct(Restaurante $modelo) { $this->modelo=$modelo; }
    private function campo(string $nombre, int $max): string {
        $v = trim($_POST[$nombre] ?? '');
        if ($v === '' || strlen($v) > $max * 4) throw new DomainException('Complete correctamente los campos requeridos.');
        if (preg_match('/^.{1,'.$max.'}$/us', $v) !== 1) throw new DomainException('Un campo supera la longitud permitida.');
        return $v;
    }
    public function ejecutar(): void {
        $vista = $_GET['vista'] ?? 'inicio';
        if (!in_array($vista, ['inicio','restaurante','menus','clientes','ordenes'], true)) $vista='inicio';
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $accion = $_POST['accion'] ?? '';
            $id = (int)($_POST['id'] ?? 0);
            $destino = $vista;
            $resultado = 'Operación realizada correctamente.';
            try {
                if (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) throw new DomainException('Solicitud inválida. Recargue la página.');
                switch ($accion) {
                    case 'guardar_menu':
                        $precio = trim($_POST['precio'] ?? '');
                        if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/D', $precio)) throw new DomainException('Ingrese un precio válido, con hasta dos decimales.');
                        $this->modelo->guardarMenu($id,$this->campo('nombre',100),$this->campo('descripcion',255),$precio,isset($_POST['disponible'])?1:0);
                        $destino='menus&gestion=1'; break;
                    case 'guardar_cliente':
                        $email=$this->campo('email',150);
                        if (!filter_var($email,FILTER_VALIDATE_EMAIL)) throw new DomainException('Ingrese un correo electrónico válido.');
                        $this->modelo->guardarCliente($id,$this->campo('nombre',80),$this->campo('apellido',80),$email,$this->campo('telefono',25));
                        $destino='clientes'; break;
                    case 'eliminar_menu': $this->modelo->eliminarMenu($id); $destino='menus&gestion=1'; break;
                    case 'eliminar_cliente': $resultado=$this->modelo->eliminarCliente($id); $destino='clientes'; break;
                    case 'reactivar_cliente': $this->modelo->reactivarCliente($id); $resultado='Cliente reactivado correctamente.'; $destino='clientes'; break;
                    case 'crear_orden': $this->modelo->crearOrden((int)($_POST['cliente_id']??0),is_array($_POST['cantidad']??null)?$_POST['cantidad']:[]); $destino='ordenes'; break;
                    case 'estado': $this->modelo->cambiarEstado($id,$_POST['estado']??''); $destino='ordenes'; break;
                    default: throw new DomainException('Acción no reconocida.');
                }
                $_SESSION['mensaje']=$resultado;
                header('Location: index.php?vista='.$destino); exit;
            } catch (DomainException $e) { $error=$e->getMessage(); }
              catch (PDOException $e) {
                error_log($e->getMessage());
                $error = $e->getCode()==='23000' ? 'El registro está asociado a una orden o el correo ya existe.' : 'No se pudo guardar la información.';
              }
        }
        $mensaje=$_SESSION['mensaje']??'';
        unset($_SESSION['mensaje']);
        $menus=$this->modelo->menus();
        $clientes=$this->modelo->clientes();
        $clientesInactivos=$vista==='clientes'?$this->modelo->clientesInactivos():[];
        $ordenes=$this->modelo->ordenes();
        $editar=null; $detalles=[]; $detalleOrden=0;
        if (!empty($_GET['editar'])) {
            if ($vista==='menus') $editar=$this->modelo->menu((int)$_GET['editar']);
            if ($vista==='clientes') $editar=$this->modelo->cliente((int)$_GET['editar']);
        }
        if ($vista==='ordenes' && !empty($_GET['detalle'])) {
            $detalleOrden=(int)$_GET['detalle'];
            $detalles=$this->modelo->detalles($detalleOrden);
        }
        require __DIR__.'/../views/layout.php';
    }
}
