<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Tienda.php';
require_once __DIR__ . '/../models/Titulo.php';
require_once __DIR__ . '/Formulario.php';
session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(32));

function e($valor): string
{
    return htmlspecialchars(is_scalar($valor) ? (string)$valor : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function salir(int $estado, string $mensaje): void
{
    http_response_code($estado);
    exit('<!doctype html><html lang="es"><meta charset="utf-8"><title>BookManager</title><p>' . e($mensaje) . '</p></html>');
}

function comprobarToken(): void
{
    $token = $_POST['token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['token'], $token)) {
        salir(403, 'El formulario ha caducado. Vuelve a abrirlo e inténtalo otra vez.');
    }
}

function volverAlListado(string $mensaje): void
{
    $_SESSION['aviso'] = $mensaje;
    header('Location: index.php', true, 303);
    exit;
}

function registroActual($modelo): array
{
    $id = $_GET['id'] ?? '';
    $registro = is_string($id) ? $modelo->getById($id) : null;
    if (!$registro) {
        salir(404, 'No se encontró el registro solicitado.');
    }
    return $registro;
}

set_exception_handler(function (Throwable $error) {
    error_log($error->getMessage());
    salir(500, 'No se pudo completar la operación. Comprueba la conexión a la base de datos.');
});

if (!is_file(__DIR__ . '/../config/local.php')) {
    salir(503, 'Falta configurar la conexión. Consulta la instalación en el README del proyecto.');
}
$db = (new Database())->conectar();
