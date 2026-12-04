<?php

class Conexion {
    private string $dsn = null;
    private string $user = null;
    private string $pass = null;
    private string $opciones = null;
    
    public static function conectar(): PDO{
        try {
            return new PDO();
        } catch (PDOException $e){
            
        }
    } 
}