<?php
session_start();
session_unset();
session_destroy();
header("Location: ../index.php");  // Ajusta la ruta si tu login.php está en la raíz
exit;
