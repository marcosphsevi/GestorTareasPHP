<?php
session_start();

$tareas = $_SESSION['tareas'] ?? [];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lista de tareas</title>
    <link rel="stylesheet" href="css/EstiloListar.css">
</head>
<body>
    <div class="contenedor">
        <h1>Mis tareas</h1>

        <form action="nueva_tarea.php" method="POST">
            <input type="text" name="titulo" placeholder="Título" required autofocus>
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
                            <strong><?= htmlspecialchars($tarea['titulo'], ENT_QUOTES, 'UTF-8') ?></strong>
                            <p><?= nl2br(htmlspecialchars($tarea['descripcion'], ENT_QUOTES, 'UTF-8')) ?></p>
                        </div>
                        <div class="tarea-acciones">
                            <form action="eliminar_tarea.php" method="POST">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($tarea['id']) ?>">
                                <button type="submit" class="btn-eliminar">Eliminar</button>
                            </form>
                            <form action="editar_tarea.php" method="POST">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($tarea['id']) ?>">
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