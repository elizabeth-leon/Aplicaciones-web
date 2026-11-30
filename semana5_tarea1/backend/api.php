<?php
// API REST de estudiantes (Angular / PHP / MySQL).
header('Access-Control-Allow-Origin: http://localhost:4200');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

function responder(int $codigo, array $datos): void {
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    require_once __DIR__ . '/estudiante.php';
    $estudiante = new Estudiante();
    $metodo = $_SERVER['REQUEST_METHOD'];
    $estudiante->id = (int)($_GET['id'] ?? 0);

    if ($metodo === 'GET') {
        if ($estudiante->id > 0) {
            $registro = $estudiante->buscar();
            if (!$registro) responder(404, ['mensaje' => 'Estudiante no encontrado.']);
            echo json_encode($registro, JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode($estudiante->listar(), JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    if ($metodo === 'DELETE') {
        if ($estudiante->id <= 0) responder(400, ['mensaje' => 'Identificador inválido.']);
        if (!$estudiante->eliminar()) responder(404, ['mensaje' => 'Estudiante no encontrado.']);
        responder(200, ['estado' => true, 'mensaje' => 'Estudiante eliminado.']);
    }

    if ($metodo !== 'POST' && $metodo !== 'PUT') responder(405, ['mensaje' => 'Método no permitido.']);
    if ($metodo === 'PUT' && $estudiante->id <= 0) responder(400, ['mensaje' => 'Identificador inválido.']);

    $datos = json_decode(file_get_contents('php://input'), true);
    if (!is_array($datos)) responder(400, ['mensaje' => 'Datos JSON inválidos.']);

    foreach (['nombres', 'apellidos', 'cedula', 'correo', 'carrera', 'semestre'] as $campo) {
        if (!isset($datos[$campo]) || trim((string)$datos[$campo]) === '') {
            responder(400, ['mensaje' => 'El campo ' . $campo . ' es obligatorio.']);
        }
    }
    $estudiante->nombres = trim((string)$datos['nombres']);
    $estudiante->apellidos = trim((string)$datos['apellidos']);
    $estudiante->cedula = trim((string)$datos['cedula']);
    $estudiante->correo = trim((string)$datos['correo']);
    $estudiante->carrera = trim((string)$datos['carrera']);
    $semestre = filter_var($datos['semestre'], FILTER_VALIDATE_INT);

    if (!preg_match('/^[0-9]{10}$/', $estudiante->cedula)) responder(400, ['mensaje' => 'La cédula debe tener 10 dígitos numéricos.']);
    if (!filter_var($estudiante->correo, FILTER_VALIDATE_EMAIL)) responder(400, ['mensaje' => 'Correo electrónico inválido.']);
    if ($semestre === false || $semestre < 1 || $semestre > 12) responder(400, ['mensaje' => 'El semestre debe estar entre 1 y 12.']);
    if (mb_strlen($estudiante->nombres) > 100 || mb_strlen($estudiante->apellidos) > 100 || mb_strlen($estudiante->cedula) > 10 || mb_strlen($estudiante->correo) > 150 || mb_strlen($estudiante->carrera) > 100) {
        responder(400, ['mensaje' => 'Uno de los campos supera la longitud permitida.']);
    }
    $estudiante->semestre = $semestre;

    $correcto = $metodo === 'POST' ? $estudiante->insertar() : $estudiante->actualizar();
    if (!$correcto) responder(404, ['mensaje' => 'Estudiante no encontrado.']);
    responder($metodo === 'POST' ? 201 : 200, ['estado' => true, 'mensaje' => 'Registro guardado correctamente.']);
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) responder(409, ['mensaje' => 'Ya existe un estudiante con esa cédula.']);
    error_log($e->getMessage());
    responder(500, ['mensaje' => 'Error en la base de datos. Revise la configuración del servidor.']);
} catch (Throwable $e) {
    error_log($e->getMessage());
    responder(500, ['mensaje' => 'Error interno del servidor.']);
}
