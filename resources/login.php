<?php
session_start();
require_once "../backend/conexion.php";  // Aquí defines $coleccionAdministradores y $coleccionTutores

$mensajeError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = $_POST["correo"] ?? '';
    $password = $_POST["password"] ?? '';

    if (!empty($correo) && !empty($password)) {
        // Buscar admin
        $admin = $coleccionAdministradores->findOne(['correo' => $correo]);

        if ($admin && $admin['password'] === $password) {
            // Login admin
            $_SESSION["usuario_tipo"] = "admin";
            $_SESSION["usuario_id"] = (string)$admin["_id"];
            $_SESSION["usuario_nombre"] = $admin["nombre"];
            $_SESSION["usuario_correo"] = $correo;

            header("Location: ../adminPanel.php");  // Ajusta la ruta si adminPanel.php está en otro lugar
            exit;
        }

        // Buscar tutor
        $tutor = $coleccionTutores->findOne(['correo' => $correo]);

        if ($tutor && $tutor['password'] === $password) {
            // Login tutor
            $_SESSION["usuario_tipo"] = "tutor";
            $_SESSION["id_maestro"] = (string)$tutor["_id"];
            $_SESSION["usuario_nombre"] = $tutor["nombre"];
            $_SESSION["usuario_correo"] = $correo;
            $_SESSION["grupo"] = strtoupper($tutor["grupo"]);

            // Redirigir a su grupo dentro de resources/
            $archivoGrupo = '../resources/' . $_SESSION["grupo"] . '.php';
            header("Location: $archivoGrupo");
            exit;
        }

        $mensajeError = "Correo o contraseña incorrectos.";
    } else {
        $mensajeError = "Por favor completa todos los campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <title>Iniciar Sesión - Escuela Benito Juárez</title>
    <link rel="stylesheet" href="../styles/login.css" />
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <div class="login-wrapper">
        <div class="login-container">
            <a href="../index.php" class="btn-back" style="display:inline-flex;align-items:center;text-decoration:none;color:#333;font-size:16px;margin-bottom:18px;">
                <i class="fas fa-arrow-left" style="margin-right:8px;"></i> Regresar
            </a>
            <h2>Iniciar Sesión</h2>
            <?php if (!empty($mensajeError)): ?>
                <p class="error"><?= htmlspecialchars($mensajeError) ?></p>
            <?php endif; ?>
            <form method="POST" action="">
                <label for="correo">Correo institucional:</label>
                <div class="input-icon">
                    <i class="fas fa-user icon-fa"></i>
                    <input type="email" id="correo" name="correo" placeholder="Correo institucional" required />
                </div>

                <label for="password">Contraseña:</label>
                <div class="input-icon">
                    <i class="fas fa-lock icon-fa"></i>
                    <input type="password" id="password" name="password" placeholder="Contraseña" required />
                </div>

                <button type="submit" class="css-button-sliding-to-top--grey">Ingresar</button>

            </form>
        </div>
    </div>
</body>

</html>