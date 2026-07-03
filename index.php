<?php
header("Content-Type: text/html; charset=UTF-8");

require_once "Empleado.php";
require_once "Comercial.php";
require_once "Repartidor.php";

$empleado1 = new Comercial("Malena", 35, 1200, 250);
$empleado2 = new Repartidor("Francisco", 22, 1000, "zona 3");
$empleado3 = new Repartidor("Anka", 28, 1100, "zona 1");

echo "<h3>Antes del PLUS</h3>";
$empleado1->mostrarDatos();
$empleado2->mostrarDatos();
$empleado3->mostrarDatos();

echo "<hr>";

$empleado1->plus();
$empleado2->plus();
$empleado3->plus();

echo "<h3>Después del PLUS</h3>";
$empleado1->mostrarDatos();
$empleado2->mostrarDatos();
$empleado3->mostrarDatos();
