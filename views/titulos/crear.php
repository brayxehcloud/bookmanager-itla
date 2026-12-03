<?php
require __DIR__ . '/../../includes/inicio.php';
$modelo = new Titulo($db);
$base = '../../';
$seccion = 'Títulos';
$pagina = 'Nuevo título';
$editar = false;
$datos = [];
$editoriales = $modelo->getEditoriales();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobarToken();
    $datos = $_POST;
    try {
        $modelo->create($datos);
        volverAlListado('Título creado.');
    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    } catch (PDOException $e) {
        if ($e->getCode() !== '23000') {
            throw $e;
        }
        $error = 'Ese código ya está registrado. Elige otro.';
    }
}
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/formulario.php';
require __DIR__ . '/../../includes/footer.php';
