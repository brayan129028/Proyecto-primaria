<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../backend/conexion.php';
use Dompdf\Dompdf;
use Dompdf\Options;

// Obtiene los parámetros del URL
$grado = $_GET['grado'] ?? '';
$grupo = $_GET['grupo'] ?? '';
$turno = $_GET['turno'] ?? '';
$maestro = urldecode($_GET['maestro'] ?? '');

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

// Se carga el contenido de la plantilla HTML en una variable
ob_start();
include 'estadistica_html.php';
$html = ob_get_clean();

// Crea una instancia de Dompdf con opciones para manejar CSS externos
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isPhpEnabled', true); // Habilita PHP en el HTML
$options->set('isRemoteEnabled', true); // Habilita la carga de archivos externos
$dompdf = new Dompdf($options);

// Se carga el HTML en Dompdf
$dompdf->loadHtml($html);

// Define el tamaño del papel y la orientación
$dompdf->setPaper('A4', 'landscape');

// Renderiza el HTML como PDF
$dompdf->render();

// Genera un nombre de archivo
$filename = "Estadistica_" . $grado . $grupo . "_" . date('Y-m-d') . ".pdf";

// Envía el PDF al navegador para su descarga
$dompdf->stream($filename, ["Attachment" => true]);
?>