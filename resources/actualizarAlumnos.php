<?php
session_start();

if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    echo "No autorizado";
    exit;
}

require_once __DIR__ . "/../backend/conexion.php";

echo "<h2>Iniciando la promoción de alumnos...</h2>";

// Eliminar a los alumnos de último grado (6° A y B)
$deleteResult = $coleccion->deleteMany([
    'grado' => '6',
]);
echo "Alumnos de 6° grado eliminados: " . $deleteResult->getDeletedCount() . "<br>";

// Promover a los alumnos restantes al siguiente grado
// Nota: Recorremos los grados de mayor a menor para evitar promover al mismo alumno varias veces.
$grados_a_promover = range(5, 1); // Del grado 5 al 1

foreach ($grados_a_promover as $grado_actual) {
    $grado_nuevo = $grado_actual + 1;

    // Alumnos que reprobaron se quedan en el mismo grado y son 'Repetidores'
    $updateReprobados = $coleccion->updateMany(
        ['grado' => strval($grado_actual), 'estatus_fin' => 'Reprobado'],
        ['$set' => ['estatus_inicio' => 'Repetidor', 'estatus_fin' => 'En Curso']]
    );

    // Alumnos que aprobaron se promueven y son 'Nuevos Ingresos' en el siguiente grado
    $updateAprobados = $coleccion->updateMany(
        ['grado' => strval($grado_actual), 'estatus_fin' => 'Aprobado'],
        ['$set' => ['grado' => strval($grado_nuevo), 'estatus_inicio' => 'Nuevo Ingreso', 'estatus_fin' => 'En Curso']]
    );

    echo "Procesando grado $grado_actual... Reprobados actualizados: " . $updateReprobados->getModifiedCount() . " | Aprobados promovidos: " . $updateAprobados->getModifiedCount() . "<br>";
}

echo "Proceso de promoción de alumnos finalizado.";
exit;
