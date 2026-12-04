<?php

class tareaPOJO {
    private ?int $id;
    private ?string $asignado;
    private ?string $titulo;
    private ?string $descripcion;
    private ?DateTime $fecha_creacion;
    
    public function __construct(string $asignado, string $titulo, string $descripcion, DateTime $fecha_creacion) {
        $this->id = null;
        $this->asignado = $asignado;
        $this->titulo = $titulo;
        $this->descripcion = $descripcion;
        $this->fecha_creacion = $fecha_creacion;
    }
    
    public function getId(): ?int {
        return $this->id;
    }

    public function getAsignado(): ?string {
        return $this->asignado;
    }

    public function getTitulo(): ?string {
        return $this->titulo;
    }

    public function getDescripcion(): ?string {
        return $this->descripcion;
    }

    public function getFecha_creacion(): ?DateTime {
        return $this->fecha_creacion;
    }

    public function setId(?int $id): void {
        $this->id = $id;
    }

    public function setAsignado(?string $asignado): void {
        $this->asignado = $asignado;
    }

    public function setTitulo(?string $titulo): void {
        $this->titulo = $titulo;
    }

    public function setDescripcion(?string $descripcion): void {
        $this->descripcion = $descripcion;
    }

    public function setFecha_creacion(?DateTime $fecha_creacion): void {
        $this->fecha_creacion = $fecha_creacion;
    }
}