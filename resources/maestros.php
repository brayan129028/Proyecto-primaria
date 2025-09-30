<?php
require '../vendor/autoload.php'; // Asegúrate de que Composer haya generado este archivo

// Reemplaza con tu URI de MongoDB Atlas
$uri = "mongodb+srv://administrador:1234567890@primaria.d7bbdxu.mongodb.net/";

// Crear el cliente
$client = new MongoDB\Client($uri);

// Seleccionar base de datos y colección
$collection = $client->primaria->tutores;

// Lista de tutores
$tutores = [
    ['nombre' => 'Laura Patricia Barragán Vicente', 'grupo' => '1A', 'correo' => 'laura.barragan.1a@escuela.edu.mx', 'password' => 'Tutor1A@2025'],
    ['nombre' => 'Lilia Verónica Sánchez Romero', 'grupo' => '1B', 'correo' => 'lilia.sanchez.1b@escuela.edu.mx', 'password' => 'Tutor1B@2025'],
    ['nombre' => 'Luz del Carmen Hernández Román', 'grupo' => '2A', 'correo' => 'luz.hernandez.2a@escuela.edu.mx', 'password' => 'Tutor2A@2025'],
    ['nombre' => 'María Magdalena Santos Lúa', 'grupo' => '2B', 'correo' => 'magdalena.santos.2b@escuela.edu.mx', 'password' => 'Tutor2B@2025'],
    ['nombre' => 'César Carlos Hernández Navarro', 'grupo' => '3A', 'correo' => 'cesar.hernandez.3a@escuela.edu.mx', 'password' => 'Tutor3A@2025'],
    ['nombre' => 'María del Rosario Flores Hernández', 'grupo' => '3B', 'correo' => 'rosario.flores.3b@escuela.edu.mx', 'password' => 'Tutor3B@2025'],
    ['nombre' => 'Verónica Palomino Flores', 'grupo' => '4A', 'correo' => 'veronica.palomino.4a@escuela.edu.mx', 'password' => 'Tutor4A@2025'],
    ['nombre' => 'Carlos Hernández Vega', 'grupo' => '4B', 'correo' => 'carlos.hernandez.4b@escuela.edu.mx', 'password' => 'Tutor4B@2025'],
    ['nombre' => 'Ulises Torres Jiménez', 'grupo' => '5A', 'correo' => 'ulises.torres.5a@escuela.edu.mx', 'password' => 'Tutor5A@2025'],
    ['nombre' => 'Rocío González Cruz', 'grupo' => '5B', 'correo' => 'rocio.gonzalez.5b@escuela.edu.mx', 'password' => 'Tutor5B@2025'],
    ['nombre' => 'Jorge Patricio González Melgarejo', 'grupo' => '6A', 'correo' => 'jorge.gonzalez.6a@escuela.edu.mx', 'password' => 'Tutor6A@2025'],
    ['nombre' => 'Sandro Oscar García Mesa', 'grupo' => '6B', 'correo' => 'sandro.garcia.6b@escuela.edu.mx', 'password' => 'Tutor6B@2025'],
];

// Insertar los documentos en la colección
$result = $collection->insertMany($tutores);

if ($collection->countDocuments() === 0) {
    $result = $collection->insertMany($tutores);
    echo count($result->getInsertedIds()) . " tutores insertados con éxito.\n";
} else {
    echo "Los tutores ya han sido insertados previamente.\n";
}
