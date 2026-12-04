<?php

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    //htmlspecialchars para seguridad
    $usuario = htmlspecialchars(trim($_POST['usuario']));
    $password = htmlspecialchars(trim($_POST['contrasenya']));

    if ($usuario === "admin" && $password === "admin") {

        // Cambiamos el id de la sesion al hacer login por seguridad
        // session_regenerate_id(true);
        // Guardamos los datos del usuario en la sesion
        $_SESSION["usuario"] = $usuario;
        $_SESSION["fecha_login"] = date("d/m/Y H:i:s");
        // Empieza en 0 porque privado.php suma 1 en cada acceso, asi la primera visita sera la 1
        $_SESSION["visitas"] = 0;

        //Leemos fecha del ultimo acceso
        if (isset($_COOKIE["ultimo_acceso"])) {
            $_SESSION["ultimo_acceso"] = htmlspecialchars($_COOKIE["ultimo_acceso"]);
        } else {
            $_SESSION["ultimo_acceso"] = "Es tu primer acceso";
        }
        //Guardamos la fecha
         setcookie("ultimo_acceso", date("d/m/Y H:i:s"), time() + (365 * 24 * 60 * 60));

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