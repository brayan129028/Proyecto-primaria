<?php
require __DIR__ . '../backend/conexion.php'; // conexión MongoDB

$coleccion = $bd->alumnos;

// 1. Eliminar (o mover) a los de sexto grado
$graduados = $coleccion->find(['grado' => '6']);

// Opcional: mover a otra colección antes de eliminarlos
foreach ($graduados as $alumno) {
    $bd->egresados->insertOne($alumno); // copia a 'egresados'
    $coleccion->deleteOne(['_id' => $alumno['_id']]); // elimina del grupo activo
}

// 2. Promover los grados de 1 a 5 → 2 a 6
for ($grado = 5; $grado >= 1; $grado--) {
    $nuevoGrado = (string)($grado + 1);
    $coleccion->updateMany(
        ['grado' => (string)$grado],
        ['$set' => ['grado' => $nuevoGrado]]
    );
}

echo "✅ Promoción de alumnos completada.\n";
?>
