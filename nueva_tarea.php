<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo      = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');

    if ($titulo !== '' && $descripcion !== '') {
        $_SESSION['tareas'][] = [
            'id'          => uniqid(),
            'titulo'      => $titulo,
            'descripcion' => $descripcion,
        ];
    }
}

header('Location: lista_tareas.php');
exit;