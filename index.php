<?php

require_once 'modelo/alumno.php';
require_once 'modelo/gimnasio.php';

if ($_POST)
{
    $g = new Gimnasio();
    $g->Nombre = $_POST["nombre"];
    $g->Direccion = $_POST["direccion"];

    $a1 = new Alumno();
    $a1->Nombre = "Juan";
    $a1->Apellido = "Perez";
    $a1->DeporteAPracticar = "Futbol";

    $a2 = new Alumno();
    $a2->Nombre = "Maria";
    $a2->Apellido = "Lopez";
    $a2->DeporteAPracticar = "Natacion";

    $a3 = new Alumno();
    $a3->Nombre = "Carlos";
    $a3->Apellido = "Gomez";
    $a3->DeporteAPracticar = "Basquet";

    $g->Alumnos[] = $a1;
    $g->Alumnos[] = $a2;
    $g->Alumnos[] = $a3;

    $g->MostrarGimnasio();
}
else
{
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gimnasio</title>
</head>
<body>

<h1>Nuevo Gimnasio</h1>

<form action="" method="post">
    Nombre <br>
    <input type="text" name="nombre"> <br>

    Direccion <br>
    <input type="text" name="direccion"> <br>

    <input type="submit" value="agregar">
</form>

</body>
</html>
<?php
}
?>