<?php
session_start();

//Elimina todo lo de la sesion
session_unset();

//Elimina la sesion
session_destroy();

//Redirige al login
header("Location: login.php");
exit;