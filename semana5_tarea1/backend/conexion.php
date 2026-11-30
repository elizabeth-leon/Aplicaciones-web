<?php
class Conexion {
    private string $servidor = '127.0.0.1';
    private string $usuario = 'root';
    private string $password = '';
    private string $baseDatos = 'sexto';
    private int $puerto = 8889; 

    public function conectar(): mysqli {
        $conexion = new mysqli($this->servidor, $this->usuario, $this->password, $this->baseDatos, $this->puerto);
        $conexion->set_charset('utf8mb4');
        return $conexion;
    }
}
