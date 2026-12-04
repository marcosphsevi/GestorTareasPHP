<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}
require_once "modelo/Tarea.php";
require_once "modelo/PDO/PDOImpl/PDOTareaImpl.php";
require_once "controlador/CreacionTablas.php";

CreacionTablas::iniciarTablas();
$pdo = new PDOTareaImpl();
$tareas = $pdo->readAll();
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Lista de tareas</title>
        <link rel="stylesheet" href="css/EstiloLista.css">
    </head>
    <body>
        <div class="contenedor">
            <h1>Mis tareas</h1>

            <form action="logout.php" method="POST" class="form-sesion">
                <button type="submit" class="btn-cerrar">Cerrar sesión</button>
            </form>

            <form action="nueva_tarea.php" method="POST">
                <input type="text" name="asignado" placeholder="Asignado a" required autofocus>
                <input type="text" name="titulo" placeholder="Título" required>
                <textarea name="descripcion" placeholder="Descripción" rows="3" required></textarea>
                <button type="submit" class="btn-añadir">Añadir</button>
            </form>

            <?php if (empty($tareas)): ?>
                <p class="vacio">No hay tareas. ¡Añade la primera!</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($tareas as $tarea): ?>
                        <li>
                            <div class="tarea-info">
                                <strong><?= htmlspecialchars($tarea->getTitulo(), ENT_QUOTES, 'UTF-8') ?></strong>
                                <small>
                                    Asignado a: <?= htmlspecialchars($tarea->getAsignado(), ENT_QUOTES, 'UTF-8') ?>
                                    · <?= $tarea->getFecha_creacion()->format('d/m/Y H:i') ?>
                                </small>
                                <p><?= nl2br(htmlspecialchars($tarea->getDescripcion(), ENT_QUOTES, 'UTF-8')) ?></p>
                            </div>
                            <div class="tarea-acciones">
                                <form action="eliminar_tarea.php" method="POST">
                                    <input type="hidden" name="id" value="<?= $tarea->getId() ?>">
                                    <button type="submit" class="btn-eliminar">Eliminar</button>
                                </form>
                                <form action="editar_tarea.php" method="POST">
                                    <input type="hidden" name="id" value="<?= $tarea->getId() ?>">
                                    <button type="submit" class="btn-editar">Editar</button>
                                </form>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </body>
</html>