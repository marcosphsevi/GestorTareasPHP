<?php
session_start();

if (isset($_SESSION["usuario"])) {
    //Nos envia directamente a la pagina de privado si ya ha iniciado
    header("Location: lista_tareas.php");
    exit;
}

//Si existe la cookie rellena los datos automaticamente
$usuarioRecordado = "";
if (isset($_COOKIE["usuario"])) {
    //htmlspecialchars para hacer 
    $usuarioRecordado = htmlspecialchars($_COOKIE["usuario"]);
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Inicio de Sesion</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/EstiloLogin.css">
    </head>
    <body class="<?php echo $tema; ?>">
        <h2>Inicio de Sesion</h2>
        <?php
        //Si hay error nos trae aqui
        if (isset($_GET["error"])) {
            if ($_GET["error"] == "credenciales") {
                echo '<p class="error">Usuario o contrase&ntilde;a incorrectos.</p>';
            }
        }
        ?>
        <form action="validar.php" method="POST">
            <div>
                <label for="usuario">Usuario:</label>
                <input type="text" id="usuario" name="usuario" value="<?php echo $usuarioRecordado; ?>" required>
            </div>
            <div>
                <label for="contrasenya">Contraseña:</label>
                <input type="text" id="contrasenya" name="contrasenya" required>
            </div>
            <div>
                <!-- Si ya habia cookie se marca automaticamente -->
                <label for="recordar">Recordar usuario</label>
                <input type="checkbox" id="recordar" name="recordar" <?php if ($usuarioRecordado !== "") {
            echo "checked";
        } ?>>
                </div>
            <button type="submit">Enviar</button>
        </form>
    </body>
</html>