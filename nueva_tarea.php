<?php
require "modelo/Tarea.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $asignado    = trim($_POST['asignado'] ?? '');
    $titulo      = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');

    if ($asignado !== '' && $titulo !== '' && $descripcion !== '') {
        // Contador para simular el autoincremental de una base de datos
        $_SESSION['ultimo_id'] = ($_SESSION['ultimo_id'] ?? 0) + 1;

        $tarea = new Tarea($asignado, $titulo, $descripcion, new DateTime());
        $tarea->setId($_SESSION['ultimo_id']);

        $_SESSION['tareas'][] = $tarea;
    }
}

header('Location: lista_tareas.php');
exit;