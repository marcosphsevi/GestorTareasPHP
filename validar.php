<?php

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    //htmlspecialchars para seguridad
    $usuario = htmlspecialchars(trim($_POST['usuario']));
    $password = htmlspecialchars(trim($_POST['contrasenya']));

    if ($usuario === "admin" && $password === "admin") {

        // Cambiamos el id de la sesion al hacer login por seguridad
        // Guardamos los datos del usuario en la sesion
        $_SESSION["usuario"] = $usuario;

        //Si se marca recordar usuario se crea la Cookie
        if (isset($_POST["recordar"])) {
            //Lo de (7*24*60*60) Son los 7 dias que dura la cookie
            setcookie("usuario", $usuario, time() + (7 * 24 * 60 * 60));
        } else {
            //Si no lo ha marcado borro la cookie
            setcookie("usuario", "", time() - 3600);
        }

        header("Location: lista_tareas.php");
        exit;
    } else {
        //En caso de usuario y contraseña incorrecto te manda otra vez a la pagina principal
        header("Location: login.php?error=credenciales");
        exit;
    }
} else {
    //Si entran a esta pagina sin haberle dado al login lo devolvemos al inicio
    header("Location: login.php");
    exit;
}