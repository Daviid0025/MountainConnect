<?php
// CONFIG.PHP robusto para MountainConnect
// Intenta incluir functions.php desde varias ubicaciones plausibles
// Si no lo encuentra, define funciones mínimas para que la web no muera en blanco.

// Mostrar todos los errores (solo en desarrollo)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Rutas posibles donde podría estar functions.php
$possible_paths = [
    __DIR__ . '/../includes/functions/functions.php',
    __DIR__ . '/../includes/functions.php',
    __DIR__ . '/../functions/functions.php',
    __DIR__ . '/../includes/functions/functions.php' // redundante, pero por seguridad
];

$included = false;
foreach ($possible_paths as $p) {
    if (file_exists($p)) {
        include_once $p;
        $included = true;
        break;
    }
}

// Si no se ha incluido el archivo de funciones, definimos funciones básicas
if (!function_exists('mostrarErrores')) {
    // Aviso en el log / pantalla (no fatal)
    trigger_error("Aviso: no se ha encontrado 'includes/functions/functions.php'. Comprueba que existe en: includes/functions/functions.php", E_USER_WARNING);

    function mostrarErrores() {
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
    }

    function iniciarSesion() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    function redirigir($url) {
        header("Location: $url");
        exit;
    }

    function limpiar($texto) {
        return htmlspecialchars(trim($texto), ENT_QUOTES, 'UTF-8');
    }

    function usuarioLogueado() {
        return isset($_SESSION['user']);
    }

    function nombreUsuario() {
        return $_SESSION['user']['username'] ?? 'Invitado';
    }

    function extensionValida($nombreArchivo) {
        $ext = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));
        $permitidas = ['jpg', 'jpeg', 'png'];
        return in_array($ext, $permitidas);
    }

    function subirFoto($file, $carpetaDestino = __DIR__ . "/../uploads/photos/") {
        if (!is_dir($carpetaDestino)) {
            mkdir($carpetaDestino, 0777, true);
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        if (!extensionValida($file['name'])) return false;

        $nuevoNombre = uniqid('foto_') . '.' . $extension;
        $destino = rtrim($carpetaDestino, '/') . '/' . $nuevoNombre;

        if (move_uploaded_file($file['tmp_name'], $destino)) {
            return $nuevoNombre;
        } else {
            return false;
        }
    }

    function mostrarAlerta($mensaje, $tipo = 'danger') {
        echo "<div class='alert alert-$tipo mt-3'>$mensaje</div>";
    }
}

// Ejecutar utilidades iniciales
mostrarErrores();
iniciarSesion();

// Zona horaria
date_default_timezone_set('Europe/Madrid');

// Opcional: constantes DB (las dejamos comentadas si no usas MySQL ahora)
// define('DB_HOST', 'localhost');
// define('DB_USER', 'root');
// define('DB_PASS', '');
// define('DB_NAME', 'mountainconnect');

// FIN config.php
