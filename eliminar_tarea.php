<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['tareas'])) {
    $id = $_POST['id'] ?? '';

    $_SESSION['tareas'] = array_values(array_filter(
        $_SESSION['tareas'],
        fn($t) => $t['id'] !== $id
    ));
}

header('Location: lista_tareas.php');
exit;