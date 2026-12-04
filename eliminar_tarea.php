<?php
require_once "modelo/Tarea.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['tareas'])) {
    $id = (int) ($_POST['id'] ?? 0);

    $_SESSION['tareas'] = array_values(array_filter(
        $_SESSION['tareas'],
        fn(tareaPOJO $t) => $t->getId() !== $id
    ));
}
header('Location: lista_tareas.php');
exit;