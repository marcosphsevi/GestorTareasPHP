<?php

require_once "modelo/Tarea.php";
require_once "modelo/PDO/PDOTarea.php";
require_once "config/conexion.php";

class PDOTareaImpl implements PDOTarea {

    #[\Override]
    public function create(\tareaPOJO $object) {
        try {
            $pdo = Conexion::conectar();
            $sql = "INSERT INTO tareas (asignado, titulo, descripcion, fecha_creacion) VALUES (:asignado, :titulo, :descripcion, :fecha_creacion)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(":asignado", $object->getAsignado(), PDO::PARAM_STR);
            $stmt->bindValue(":titulo", $object->getTitulo(), PDO::PARAM_STR);
            $stmt->bindValue(":descripcion", $object->getDescripcion(), PDO::PARAM_STR);
            $stmt->bindValue(":fecha_creacion", $object->getFecha_creacion()->format('Y-m-d H:i:s'), PDO::PARAM_STR);
            $stmt->execute();
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }

    #[\Override]
    public function delete(int $id) {
        try {
            $pdo = Conexion::conectar();
            $sql = "DELETE FROM tareas WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }

    #[\Override]
    public function read(int $id): ?\tareaPOJO {
        try{    
            $pdo = Conexion::conectar();
            $sql = "SELECT id, asignado, titulo, descripcion, fecha_creacion FROM tareas WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            $fila = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if(!$fila){
                return null;
            }
            
            $tarea = new \tareaPOJO($fila['asignado'], $fila['titulo'], $fila['descripcion'], new DateTime($fila['fecha_creacion']));
            $tarea->setId((int)$fila["id"]);
            return $tarea;
        }catch (PDOException $e){
            die($e->getMessage());
        }
    }

    #[\Override]
    public function readAll(): array {
        try {
            $pdo = Conexion::conectar();
            $sql = "SELECT id, asignado, titulo, descripcion, fecha_creacion FROM tareas";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            $tareas = [];

            while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $tarea = new \tareaPOJO($fila['asignado'], $fila['titulo'], $fila['descripcion'], new DateTime($fila['fecha_creacion']));
                $tarea->setId((int) $fila['id']);
                $tareas[] = $tarea;
            }

            return $tareas;
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }

    #[\Override]
    public function update(int $id, \tareaPOJO $object) {
        try {
            $pdo = Conexion::conectar();
            $sql = "UPDATE tareas SET asignado = :asignado, titulo = :titulo, descripcion = :descripcion WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(":asignado", $object->getAsignado(), PDO::PARAM_STR);
            $stmt->bindValue(":titulo", $object->getTitulo(), PDO::PARAM_STR);
            $stmt->bindValue(":descripcion", $object->getDescripcion(), PDO::PARAM_STR);
            $stmt->bindValue(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
}
