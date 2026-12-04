<?php

class Conexion {
    private static string $dsn = "mysql:host=localhost;dbname=GestorTareas;charset=utf8mb4";
    private static string $user = "GestorTareas";
    private static string $pass = "getor.tareas12340!";
    private static array $opciones = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false];
    
    public static function conectar(): PDO{
        try {
            return new PDO(self::$dsn, self::$user, self::$pass, self::$opciones);
        } catch (PDOException $e){
            die($e->getMessage());
        }
    } 
}