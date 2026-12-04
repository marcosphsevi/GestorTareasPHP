<?php
require_once "modelo/Tarea.php";
require_once "modelo/PDO/PDOImpl/PDOTareaImpl.php";
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = new PDOTareaImpl();
    $asignado = trim($_POST['asignado'] ?? '');
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');

    if ($asignado !== '' && $titulo !== '' && $descripcion !== '') {
        $tarea = new Tarea($asignado, $titulo, $descripcion, new DateTime());
        $pdo->create($tarea);
    }
}

header('Location: lista_tareas.php');
exit;