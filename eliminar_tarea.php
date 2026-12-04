<?php
require_once "modelo/Tarea.php";
require_once "modelo/PDO/PDOImpl/PDOTareaImpl.php";
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id > 0) {
        $pdo = new PDOTareaImpl();
        $pdo->delete($id);
    }
}
header('Location: lista_tareas.php');
exit;