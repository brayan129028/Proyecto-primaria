<?php
require __DIR__ . '/../vendor/autoload.php';

// Crear el cliente de MongoDB
$cliente = new MongoDB\Client("mongodb+srv://administrador:1234567890@primaria.d7bbdxu.mongodb.net/");

// Seleccionar la base de datos
$bd = $cliente->primaria;

// Puedes crear colecciones específicas así si las vas a usar directamente:
$coleccionTutores = $bd->tutores;
$coleccionAdministradores = $bd->administradores;
$coleccionGrados = $bd->grados;
$coleccion = $bd->alumnos;
?>
