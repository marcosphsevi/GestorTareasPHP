<?php
require_once 'modelo/Tarea.php';
require_once 'modelo/PDO/PDOImpl/PDOTareaImpl.php';
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: lista_tareas.php');
    exit;
}

$id    = (int) ($_POST['id'] ?? 0);
$pdo   = new PDOTareaImpl();
$tarea = $pdo->read($id);

if ($tarea === null) {
    header('Location: lista_tareas.php');
    exit;
}

// Guardar los cambios
if (isset($_POST['guardar'])) {
    $asignado    = trim($_POST['asignado'] ?? '');
    $titulo      = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');

    if ($asignado !== '' && $titulo !== '' && $descripcion !== '') {
        $tarea->setAsignado($asignado);
        $tarea->setTitulo($titulo);
        $tarea->setDescripcion($descripcion);
        $pdo->update($id, $tarea);
    }

    header('Location: lista_tareas.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar tarea</title>
    <link rel="stylesheet" href="css/EstiloLista.css">
</head>
<body>
    <div class="contenedor">
        <h1>Editar tarea</h1>

        <form action="editar_tarea.php" method="POST">
            <input type="hidden" name="id" value="<?= $tarea->getId() ?>">
            <input type="hidden" name="guardar" value="1">

            <input type="text" name="asignado" placeholder="Asignado a" required value="<?= htmlspecialchars($tarea->getAsignado(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="text" name="titulo" placeholder="Título" required value="<?= htmlspecialchars($tarea->getTitulo(), ENT_QUOTES, 'UTF-8') ?>">
            <textarea name="descripcion" placeholder="Descripción" rows="3" required><?= htmlspecialchars($tarea->getDescripcion(), ENT_QUOTES, 'UTF-8') ?></textarea>

            <button type="submit" class="btn-añadir">Guardar cambios</button>
            <a href="lista_tareas.php">Cancelar</a>
        </form>
    </div>
</body>
</html>