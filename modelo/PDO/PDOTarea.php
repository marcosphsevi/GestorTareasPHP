<?php

interface PDOTarea {
    public function create(Tarea $object);
    public function read(int $id): Tarea;
    public function readAll (): array;
    public function update(int $id);
    public function update(int $id, \Tarea $object);
}

