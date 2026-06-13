<?php

class Alumno
{
    public $Nombre;
    public $Apellido;
    public $DeporteAPracticar;

    public function MostrarAlumno()
    {
        echo "Nombre: " . $this->Nombre . "<br>";
        echo "Apellido: " . $this->Apellido . "<br>";
        echo "Deporte a practicar: " . $this->DeporteAPracticar . "<br><br>";
    }
}