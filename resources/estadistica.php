<?php
require '../backend/conexion.php';

// Obtiene los parámetros del URL
$grado = $_GET['grado'] ?? '';
$grupo = $_GET['grupo'] ?? '';
$turno = $_GET['turno'] ?? '';
$maestro = urldecode($_GET['maestro'] ?? '');

if ($grado === '' || $grupo === '' || $turno === '' || $maestro === '') {
    die("Faltan los parámetros para generar la estadística.");
}

// Crea la pipeline de agregación para MongoDB
$pipeline = [
    ['$match' => [
        'grado' => $grado,
        'grupo' => $grupo
    ]],
    ['$group' => [
        '_id' => [
            'sexo' => '$sexo',
            'edad' => '$edad'
        ],
        'nuevo_ingreso' => ['$sum' => ['$cond' => [['$eq' => ['$estatus_inicio', 'Nuevo Ingreso']], 1, 0]]],
        'repetidor' => ['$sum' => ['$cond' => [['$eq' => ['$estatus_inicio', 'Repetidor']], 1, 0]]],
        'altas' => ['$sum' => ['$cond' => [['$eq' => ['$estatus_inicio', 'Alta']], 1, 0]]],
        'bajas' => ['$sum' => ['$cond' => [['$eq' => ['$estatus_fin', 'Baja']], 1, 0]]],
        'aprobados' => ['$sum' => ['$cond' => [['$eq' => ['$estatus_fin', 'Aprobado']], 1, 0]]],
    ]],
    ['$project' => [
        '_id' => 0,
        'sexo' => '$_id.sexo',
        'edad' => '$_id.edad',
        'nuevo_ingreso' => 1,
        'repetidor' => 1,
        'altas' => 1,
        'bajas' => 1,
        'aprobados' => 1,
        'total_inicio_curso' => ['$sum' => ['$nuevo_ingreso', '$repetidor']],
        'inscripcion_total' => ['$sum' => ['$nuevo_ingreso', '$repetidor', '$altas']],
    ]],
    ['$project' => [
        'sexo' => 1,
        'edad' => 1,
        'nuevo_ingreso' => 1,
        'repetidor' => 1,
        'altas' => 1,
        'bajas' => 1,
        'aprobados' => 1,
        'total_inicio_curso' => 1,
        'inscripcion_total' => 1,
        'existencia' => ['$subtract' => ['$inscripcion_total', '$bajas']],
    ]]
];

$estadisticas = $coleccion->aggregate($pipeline)->toArray();

$datos = [
    'Hombres' => [],
    'Mujeres' => []
];

foreach ($estadisticas as $est) {
    $sexo = $est['sexo'] ?? '';
    $edad = $est['edad'] ?? '';
    
    if ($sexo === 'M') {
        $datos['Hombres'][$edad] = (array) $est;
    } elseif ($sexo === 'F') {
        $datos['Mujeres'][$edad] = (array) $est;
    }
}

function calcularSubtotales($datosPorSexo) {
    $subtotal = [
        'nuevo_ingreso' => 0, 'repetidor' => 0, 'total_inicio_curso' => 0,
        'altas' => 0, 'inscripcion_total' => 0, 'bajas' => 0,
        'existencia' => 0, 'aprobados' => 0
    ];
    foreach ($datosPorSexo as $edadData) {
        $subtotal['nuevo_ingreso'] += $edadData['nuevo_ingreso'];
        $subtotal['repetidor'] += $edadData['repetidor'];
        $subtotal['total_inicio_curso'] += $edadData['total_inicio_curso'];
        $subtotal['altas'] += $edadData['altas'];
        $subtotal['inscripcion_total'] += $edadData['inscripcion_total'];
        $subtotal['bajas'] += $edadData['bajas'];
        $subtotal['existencia'] += $edadData['existencia'];
        $subtotal['aprobados'] += $edadData['aprobados'];
    }
    return $subtotal;
}

$subtotalHombres = calcularSubtotales($datos['Hombres']);
$subtotalMujeres = calcularSubtotales($datos['Mujeres']);

$edades = range(5, 16);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Estadística <?= $grado ?>º <?= $grupo ?></title>
    <link rel="stylesheet" href="../styles/estadistica.css">
</head>
<body>
    <div class="estadistica-container">
        <h2 style="text-align: center; text-transform: uppercase;">Estadística Inicial y de Fin de Cursos</h2>
        <p>
            **ESCUELA:** BENITO JUÁREZ<br>
            **CICLO ESCOLAR:** 2024-2025<br>
            **GDO. Y GPO.:** <?= $grado ?>º <?= $grupo ?><br>
            **CLAVE:** 30EPR0510S<br>
            **MAESTRO(A) DE GRUPO:** <?= $maestro ?><br>
        </p>

        <table>
            <thead>
                <tr>
                    <th rowspan="2">SEXO</th>
                    <th rowspan="2">EDAD</th>
                    <th colspan="3">INICIO DE CURSOS</th>
                    <th rowspan="2">ALTAS</th>
                    <th rowspan="2">INSCRIPCION TOTAL</th>
                    <th colspan="3">FIN DE CURSOS</th>
                </tr>
                <tr>
                    <th>NUEVO INGRESO</th>
                    <th>REPETIDOR</th>
                    <th>TOTAL</th>
                    <th>BAJAS</th>
                    <th>EXISTENCIA</th>
                    <th>APROBADOS</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $numEdades = count($edades);
                foreach ($edades as $index => $edad): 
                    $data = $datos['Hombres'][$edad] ?? null;
                ?>
                    <tr>
                        <?php if ($index === 0): ?>
                            <td rowspan="<?= $numEdades + 1 ?>">HOMBRES</td>
                        <?php endif; ?>
                        <td><?= $edad ?></td>
                        <td><?= $data['nuevo_ingreso'] ?? '' ?></td>
                        <td><?= $data['repetidor'] ?? '' ?></td>
                        <td><?= $data['total_inicio_curso'] ?? '' ?></td>
                        <td><?= $data['altas'] ?? '' ?></td>
                        <td><?= $data['inscripcion_total'] ?? '' ?></td>
                        <td><?= $data['bajas'] ?? '' ?></td>
                        <td><?= $data['existencia'] ?? '' ?></td>
                        <td><?= $data['aprobados'] ?? '' ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr style="font-weight: bold;">
                    <td>SUBTOTAL</td>
                    <td><?= $subtotalHombres['nuevo_ingreso'] ?></td>
                    <td><?= $subtotalHombres['repetidor'] ?></td>
                    <td><?= $subtotalHombres['total_inicio_curso'] ?></td>
                    <td><?= $subtotalHombres['altas'] ?></td>
                    <td><?= $subtotalHombres['inscripcion_total'] ?></td>
                    <td><?= $subtotalHombres['bajas'] ?></td>
                    <td><?= $subtotalHombres['existencia'] ?></td>
                    <td><?= $subtotalHombres['aprobados'] ?></td>
                </tr>
                
                <?php 
                foreach ($edades as $index => $edad): 
                    $data = $datos['Mujeres'][$edad] ?? null;
                ?>
                    <tr>
                        <?php if ($index === 0): ?>
                            <td rowspan="<?= $numEdades + 1 ?>">MUJERES</td>
                        <?php endif; ?>
                        <td><?= $edad ?></td>
                        <td><?= $data['nuevo_ingreso'] ?? '' ?></td>
                        <td><?= $data['repetidor'] ?? '' ?></td>
                        <td><?= $data['total_inicio_curso'] ?? '' ?></td>
                        <td><?= $data['altas'] ?? '' ?></td>
                        <td><?= $data['inscripcion_total'] ?? '' ?></td>
                        <td><?= $data['bajas'] ?? '' ?></td>
                        <td><?= $data['existencia'] ?? '' ?></td>
                        <td><?= $data['aprobados'] ?? '' ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr style="font-weight: bold;">
                    <td>SUBTOTAL</td>
                    <td><?= $subtotalMujeres['nuevo_ingreso'] ?></td>
                    <td><?= $subtotalMujeres['repetidor'] ?></td>
                    <td><?= $subtotalMujeres['total_inicio_curso'] ?></td>
                    <td><?= $subtotalMujeres['altas'] ?></td>
                    <td><?= $subtotalMujeres['inscripcion_total'] ?></td>
                    <td><?= $subtotalMujeres['bajas'] ?></td>
                    <td><?= $subtotalMujeres['existencia'] ?></td>
                    <td><?= $subtotalMujeres['aprobados'] ?></td>
                </tr>
            </tbody>
        </table>
        
        <p style="margin-top: 40px; text-align: right;">Vo. Bo.</p>
        <p style="text-align: right;">**EL DIRECTOR DE LA ESCUELA**</p>
    </div>
    
    <a href="generar_pdf.php?grado=<?= $grado ?>&grupo=<?= $grupo ?>&turno=<?= $turno ?>&maestro=<?= urlencode($maestro) ?>" class="btn-descargar">
        Descargar Reporte en PDF
    </a>
</body>
</html>