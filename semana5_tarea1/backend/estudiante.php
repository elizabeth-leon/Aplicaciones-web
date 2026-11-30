<?php
require_once __DIR__ . '/conexion.php';

class Estudiante {
    private mysqli $conexion;
    public int $id = 0;
    public string $nombres = '';
    public string $apellidos = '';
    public string $cedula = '';
    public string $correo = '';
    public string $carrera = '';
    public int $semestre = 1;

    public function __construct() {
        $this->conexion = (new Conexion())->conectar();
    }

    public function listar(): array {
        $resultado = $this->conexion->query('SELECT id, nombres, apellidos, cedula, correo, carrera, semestre FROM estudiantes ORDER BY id DESC');
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function buscar(): ?array {
        $stmt = $this->conexion->prepare('SELECT id, nombres, apellidos, cedula, correo, carrera, semestre FROM estudiantes WHERE id = ?');
        $stmt->bind_param('i', $this->id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function insertar(): bool {
        $stmt = $this->conexion->prepare('INSERT INTO estudiantes (nombres, apellidos, cedula, correo, carrera, semestre) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('sssssi', $this->nombres, $this->apellidos, $this->cedula, $this->correo, $this->carrera, $this->semestre);
        return $stmt->execute();
    }

    public function actualizar(): bool {
        $stmt = $this->conexion->prepare('UPDATE estudiantes SET nombres = ?, apellidos = ?, cedula = ?, correo = ?, carrera = ?, semestre = ? WHERE id = ?');
        $stmt->bind_param('sssssii', $this->nombres, $this->apellidos, $this->cedula, $this->correo, $this->carrera, $this->semestre, $this->id);
        $stmt->execute();
        return $stmt->affected_rows > 0 || $this->buscar() !== null;
    }

    public function eliminar(): bool {
        $stmt = $this->conexion->prepare('DELETE FROM estudiantes WHERE id = ?');
        $stmt->bind_param('i', $this->id);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }
}
