<?php
session_start();
date_default_timezone_set('America/Guayaquil');
if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32));
require __DIR__.'/../config/Database.php';
require __DIR__.'/../Models/Restaurante.php';
require __DIR__.'/../Controllers/RestauranteController.php';
require __DIR__.'/../src/helpers.php';
try {
    $controlador=new RestauranteController(new Restaurante(Database::conectar()));
    $controlador->ejecutar();
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    if ((int)($e->errorInfo[1] ?? 0) === 1054 && strpos($e->getMessage(), 'activo') !== false) {
        echo '<h1>Falta actualizar Clientes</h1><p>Importa database/actualizar_clientes.sql en phpMyAdmin y recarga la página.</p>';
    } else {
        echo '<h1>No se pudo completar la consulta</h1><p>Revisa config/Database.php y comprueba que exista la base restaurante con sus cuatro tablas.</p>';
    }
}
