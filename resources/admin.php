<?php
require '../vendor/autoload.php';

$uri = "mongodb+srv://administrador:1234567890@primaria.d7bbdxu.mongodb.net/";

$client = new MongoDB\Client($uri);
$collection = $client->primaria->administradores;

$admin = [
    'nombre' => 'Directora Dianallely del Carmen Quino Bautista',
    'correo' => 'Dianallely.Quino@primaria.edu.mx',
    'password' => 'Admin2025', // contraseña en texto plano si quieres igual que tutores
];

// Verificar si ya existe la directora
$existe = $collection->findOne(['correo' => $admin['correo']]);

if ($existe) {
    echo "La directora ya está registrada.\n";
} else {
    $result = $collection->insertOne($admin);
    echo "Directora agregada con éxito.\n";
}
