<?php

class Gimnasio
{
    public $Nombre;
    public $Direccion;
    public $Alumnos = array();

    public function MostrarGimnasio()
    {
        echo "Gimnasio: " . $this->Nombre . "<br>";
        echo "Direccion: " . $this->Direccion . "<br><br>";

        echo "Listado completo de Alumnos:<br><br>";

        foreach ($this->Alumnos as $a)
        {
    echo $a->Nombre . ", " . $a->Apellido . ", " . $a->DeporteAPracticar . "<br>";
        }
    }
}