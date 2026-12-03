<?php
require __DIR__ . '/../../includes/inicio.php';
$modelo = new Titulo($db);
$base = '../../';
$seccion = 'Títulos';
$pagina = 'Editar título';
$editar = true;
$datos = registroActual($modelo);
$id = $datos['id_titulo'];
$editoriales = $modelo->getEditoriales();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobarToken();
    $datos = $_POST;
    $datos['id_titulo'] = $id;
    try {
        $modelo->update($id, $datos);
        volverAlListado('Título actualizado.');
    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    } catch (PDOException $e) {
        if ($e->getCode() !== '23000') {
            throw $e;
        }
        $error = 'Revisa los datos relacionados.';
    }
}
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/formulario.php';
require __DIR__ . '/../../includes/footer.php';
