<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Estadística <?= $grado ?>º <?= $grupo ?></title>
    <link rel="stylesheet" href="../styles/grupos.css">
    <style>
        body { font-family: Arial, sans-serif; }
        .estadistica-container {
            width: 100%;
            margin: 0 auto;
            padding: 0;
            border: none;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px; /* Tamaño de fuente más pequeño para que quepa */
        }
        th, td {
            border: 1px solid black;
            padding: 2px; /* Reducimos el relleno de las celdas */
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        @page {
            size: A4 landscape;
            margin: 1cm;
        }
    </style>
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
                $edades = range(5, 16);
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
</body>
</html>