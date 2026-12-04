<?php

interface PDOTarea {
    public function create(tareaPOJO $object);
    public function delete(int $id); 
    public function read(int $id): ?tareaPOJO;
    public function readAll (): array;
    public function update(int $id, \tareaPOJO $object);
}

