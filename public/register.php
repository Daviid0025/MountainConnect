<?php
include('../includes/header.php');
include('../config/config.php');

$errors = [];
$username = $email = $password = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = limpiar($_POST['username']);
    $email = limpiar($_POST['email']);
    $password = limpiar($_POST['password']);

    if (empty($username) || empty($email) || empty($password)) {
        $errors['register'] = "Todos los campos son obligatorios.";
    } else {
        $_SESSION['user'] = [
            'username' => $username,
            'email' => $email,
            'fecha_registro' => time()
        ];
        redirigir('profile.php');
    }
}
?>

<div class="d-flex justify-content-center align-items-center" style="height:70vh;">
    <div class="card shadow-lg p-4" style="width: 450px;">
        <h3 class="text-center fw-bold text-success mb-3">Crear cuenta</h3>
        <?php if (!empty($errors['register'])) mostrarAlerta($errors['register']); ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Usuario</label>
                <input type="text" name="username" class="form-control" value="<?= $username ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Correo electrónico</label>
                <input type="email" name="email" class="form-control" value="<?= $email ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary w-100">Registrarse</button>
        </form>

        <p class="text-center mt-3 mb-0 small">
            ¿Ya tienes cuenta? <a href="login.php" class="text-success fw-bold">Inicia sesión</a>
        </p>
    </div>
</div>

<?php include('../includes/footer.php'); ?>

