<?php

require_once "config/conexion.php";

class CreacionTablas {
    public static function iniciarTablas() {
        try {
            $pdo = Conexion::conectar();
            $sql = "CREATE TABLE IF NOT EXISTS tareas(
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    asignado VARCHAR(100) NOT NULL,
                    titulo VARCHAR(150) NOT NULL,
                    descripcion TEXT NOT NULL,
                    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                );
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
}
