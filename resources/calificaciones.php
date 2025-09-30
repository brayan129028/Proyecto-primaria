<?php
require '../backend/conexion.php';

$grado = $_GET['grado'] ?? '';
$grupo = $_GET['grupo'] ?? '';

if ($grado === '' || $grupo === '') {
    die("Faltan los parámetros de grado y grupo.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['calificacion'] as $curp => $materias) {
        $alumno = $coleccion->findOne(['curp' => $curp]);
        $calificaciones_actuales = $alumno['calificaciones'] ?? [];
        $update = [];

        $promedios_materias = [];

        // Procesar cada materia y calcular su promedio
        foreach ($materias as $clave => $periodos) {
            $p1 = isset($periodos['p1']) && $periodos['p1'] !== '' ? floatval($periodos['p1']) : ($calificaciones_actuales[$clave]['p1'] ?? 0);
            $p2 = isset($periodos['p2']) && $periodos['p2'] !== '' ? floatval($periodos['p2']) : ($calificaciones_actuales[$clave]['p2'] ?? 0);
            $p3 = isset($periodos['p3']) && $periodos['p3'] !== '' ? floatval($periodos['p3']) : ($calificaciones_actuales[$clave]['p3'] ?? 0);

            $valores = array_filter([$p1, $p2, $p3], fn($v) => $v !== null);
            $promedio = count($valores) ? round(array_sum($valores) / count($valores), 1) : 0;

            $update["calificaciones.$clave"] = ['p1' => $p1, 'p2' => $p2, 'p3' => $p3, 'promedio' => $promedio];

            $promedios_materias[] = $promedio; // Guardamos el promedio de cada materia
        }

        // Promedio general: suma de promedios de materias / número de materias
        $promedio_general = count($promedios_materias) ? round(array_sum($promedios_materias) / count($promedios_materias), 2) : 0;

        $update['promedio_general'] = $promedio_general;
        $update['estatus_fin'] = $promedio_general >= 5 ? 'Acredita' : 'No acredita';

        $coleccion->updateOne(['curp' => $curp], ['$set' => $update]);
    }

    header("Location: calificaciones.php?grado=$grado&grupo=$grupo");
    exit;
}

$materias = [
    'lenguajes' => 'LENGUAJES',
    'saberes_cientificos' => 'SABERES Y PENSAMIENTO CIENTÍFICO',
    'etica_naturaleza' => 'ÉTICA, NATURALEZA Y SOCIEDADES',
    'humano_comunitario' => 'DE LO HUMANO Y LO COMUNITARIO'
];

$alumnos = $coleccion->find(
    ['grado' => $grado, 'grupo' => strtoupper($grupo)],
    ['sort' => ['primerApellido' => 1, 'segundoApellido' => 1, 'nombre' => 1]]
)->toArray();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Captura de Calificaciones <?= $grado ?>º <?= strtoupper($grupo) ?></title>
    <link rel="stylesheet" href="../styles/calificaciones.css">
    <style>
        .acredita {
            color: green;
            font-weight: bold;
        }

        .no-acredita {
            color: red;
            font-weight: bold;
        }

        .prom-general {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <nav>
        <div class="logo">Escuela Primaria Benito Juárez</div>
        <div class="nav-links"><a href="../index.php">Inicio</a></div>
    </nav>

    <h1>Captura de Calificaciones - <?= $grado ?>º <?= strtoupper($grupo) ?></h1>

    <form method="POST">
        <div class="contenedor">
            <table>
                <thead>
                    <tr>
                        <th rowspan="2">Alumno</th>
                        <?php foreach ($materias as $nombre): ?>
                            <th colspan="4"><?= $nombre ?></th>
                        <?php endforeach; ?>
                        <th rowspan="2">Promedio General</th>
                        <th rowspan="2">Estatus Final</th>
                    </tr>
                    <tr>
                        <?php foreach ($materias as $clave => $nombre): ?>
                            <th>P1</th>
                            <th>P2</th>
                            <th>P3</th>
                            <th>Prom</th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alumnos as $a):
                        $curp = $a['curp'];
                        $nombre = strtoupper($a['nombre'] . ' ' . $a['primerApellido'] . ' ' . $a['segundoApellido']);
                        $cal = $a['calificaciones'] ?? [];
                        $prom_general = $a['promedio_general'] ?? 0;
                        $estatus_actual = $a['estatus_fin'] ?? 'No definido';
                        $estatus_class = $prom_general >= 5 ? 'acredita' : 'no-acredita';
                    ?>
                        <tr>
                            <td style="text-align:left;font-weight:bold;"><?= $nombre ?></td>
                            <?php foreach ($materias as $clave => $nombre):
                                $p1 = $cal[$clave]['p1'] ?? 0;
                                $p2 = $cal[$clave]['p2'] ?? 0;
                                $p3 = $cal[$clave]['p3'] ?? 0;
                                $prom = $cal[$clave]['promedio'] ?? 0;
                            ?>
                                <td><input name="calificacion[<?= $curp ?>][<?= $clave ?>][p1]" type="number" min="0" max="10" step="0.1" value="<?= $p1 ?>"></td>
                                <td><input name="calificacion[<?= $curp ?>][<?= $clave ?>][p2]" type="number" min="0" max="10" step="0.1" value="<?= $p2 ?>"></td>
                                <td><input name="calificacion[<?= $curp ?>][<?= $clave ?>][p3]" type="number" min="0" max="10" step="0.1" value="<?= $p3 ?>"></td>
                                <td class="promedio"><input type="text" value="<?= $prom ?>" readonly></td>
                            <?php endforeach; ?>
                            <td class="prom-general"><?= $prom_general ?></td>
                            <td class="<?= $estatus_class ?>"><?= $estatus_actual ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="btns">

            <a href="rubrica.php?grado=<?= $grado ?>&grupo=<?= strtoupper($grupo) ?>" class="btn-rubrica">📊 Rúbrica</a>

        </div>
    </form>

    <script>
        document.querySelectorAll('input[type="number"]').forEach(input => {
            input.addEventListener('input', () => {
                const row = input.closest('tr');
                const tds = row.querySelectorAll('td');
                let sumaProm = 0;
                const numMaterias = <?= count($materias) ?>;
                for (let i = 1; i < tds.length - 2; i += 4) {
                    const p1 = parseFloat(tds[i]?.querySelector('input')?.value) || 0;
                    const p2 = parseFloat(tds[i + 1]?.querySelector('input')?.value) || 0;
                    const p3 = parseFloat(tds[i + 2]?.querySelector('input')?.value) || 0;
                    const prom = ((p1 + p2 + p3) / 3).toFixed(1);
                    if (tds[i + 3]) tds[i + 3].querySelector('input').value = prom;
                    sumaProm += parseFloat(prom);
                }
                const promGeneral = (sumaProm / numMaterias).toFixed(2);
                row.querySelector('.prom-general').textContent = promGeneral;
                const estatusCell = row.querySelector('td:last-child');
                if (promGeneral >= 5) {
                    estatusCell.textContent = 'Acredita';
                    estatusCell.className = 'acredita';
                } else {
                    estatusCell.textContent = 'No acredita';
                    estatusCell.className = 'no-acredita';
                }
            });
        });
    </script>

</body>

</html>