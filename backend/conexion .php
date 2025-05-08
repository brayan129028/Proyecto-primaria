<?php
require '../vendor/autoload.php'; 

$cliente = new MongoDB\Client("mongodb+srv://administrador:1234567890@primaria.d7bbdxu.mongodb.net/");
$bd = $cliente->selectDatabase("primaria");
$coleccion = $bd->alumnos;



?>