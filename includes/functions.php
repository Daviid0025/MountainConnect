<?php
// ---------------------------------------------------------
// FUNCIONES AUXILIARES DE MOUNTAINCONNECT
// ---------------------------------------------------------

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
    if (is_array($texto)) {
        return array_map('limpiar', $texto);
    }
    return htmlspecialchars(trim((string)$texto), ENT_QUOTES, 'UTF-8');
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

function subirFoto($file, $carpetaDestino = "../../uploads/photos/") {
    if (!is_dir($carpetaDestino)) {
        mkdir($carpetaDestino, 0777, true);
    }

    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    if (!extensionValida($file['name'])) return false;

    $nuevoNombre = uniqid('foto_') . '.' . $extension;
    $destino = $carpetaDestino . $nuevoNombre;

    if (move_uploaded_file($file['tmp_name'], $destino)) {
        return $nuevoNombre;
    } else {
        return false;
    }
}

function mostrarAlerta($mensaje, $tipo = 'danger') {
    echo "<div class='alert alert-$tipo mt-3'>$mensaje</div>";
}
?>
