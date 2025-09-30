<?php
session_start();

if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . "/../backend/conexion.php";

$maestros = [
    'LAURA PATRICIA BARRAGAN VICENTE',
    'LILIA VERONICA SANCHEZ ROMERO',
    'LUZ DEL CARMEN HERNANDEZ ROMAN',
    'MARIA MAGDALENA SANTOS LUA',
    'CESAR CARLOS HERNANDEZ NAVARRO',
    'MARIA DEL ROSARIO FLORES HERNANDEZ',
    'VERONICA PALOMINO FLORES',
    'CARLOS HERNANDEZ VEGA',
    'ULISES TORRES JIMENEZ',
    'ROCIO GONZALEZ CRUZ',
    'JORGE PATRICIO GONZALEZ MELGAREJO',
    'SANDRO OSCAR GARCIA MESA',
];

$grados_grupos = [
    '1A',
    '1B',
    '2A',
    '2B',
    '3A',
    '3B',
    '4A',
    '4B',
    '5A',
    '5B',
    '6A',
    '6B'
];

$mensaje = $_GET['mensaje'] ?? '';
$tipo_mensaje = $_GET['tipo'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Asignar Maestro</title>
    <link rel="stylesheet" href="../styles/asignar_maestro.css">
</head>

<body>
    <div class="container">
        <h1>Asignar Maestro a Grupo</h1>
        <?php if ($mensaje): ?>
            <div class="mensaje <?= htmlspecialchars($tipo_mensaje) ?>">
                <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>
        <form action="procesar_asignacion.php" method="POST">
            <div class="form-group">
                <label for="grupo_grado">Selecciona el grupo:</label>
                <select name="grupo_grado" id="grupo_grado" required>
                    <option value="">-- Elige un grupo --</option>
                    <?php foreach ($grados_grupos as $gg): ?>
                        <option value="<?= htmlspecialchars($gg) ?>"><?= htmlspecialchars($gg) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="maestro">Selecciona al maestro:</label>
                <select name="maestro" id="maestro" required>
                    <option value="">-- Elige un maestro --</option>
                    <?php foreach ($maestros as $m): ?>
                        <option value="<?= htmlspecialchars($m) ?>"><?= htmlspecialchars($m) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="button-29 button-blue">
    Asignar Maestro con Grupo
</button>



        </form>
        <br>
        <a href="../adminPanel.php">Regresar al Panel de Administración</a>
    </div>
</body>

</html>