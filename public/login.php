<?php
include('../includes/header.php');
include('../config/config.php');

$errors = [];
$username = $password = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = limpiar($_POST['username']);
    $password = limpiar($_POST['password']);

    if (empty($username) || empty($password)) {
        $errors['login'] = "Por favor, completa todos los campos.";
    } else {
        // Simulación de login (sin base de datos todavía)
        if ($username === 'demo' && $password === '1234') {
            $_SESSION['user'] = [
                'username' => $username,
                'email' => 'demo@mountainconnect.com',
                'fecha_registro' => time()
            ];
            redirigir('profile.php');
        } else {
            $errors['login'] = "Usuario o contraseña incorrectos.";
        }
    }
}
?>

<div class="d-flex justify-content-center align-items-center" style="height:70vh;">
    <div class="card shadow-lg p-4" style="width: 400px;">
        <h3 class="text-center fw-bold text-success mb-3">Iniciar sesión</h3>
        <?php if (!empty($errors['login'])) mostrarAlerta($errors['login']); ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Usuario</label>
                <input type="text" name="username" class="form-control" value="<?= $username ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control">
            </div>
            <button type="submit" class="btn btn-success w-100">Entrar</button>
        </form>

        <p class="text-center mt-3 mb-0 small">
            ¿No tienes cuenta? <a href="register.php" class="text-success fw-bold">Regístrate</a>
        </p>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
