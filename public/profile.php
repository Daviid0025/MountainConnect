<?php
include('../includes/header.php');
include('../config/config.php');

// Si no está logueado, redirigimos
if (!usuarioLogueado()) {
    redirigir('login.php');
}

$user = $_SESSION['user'];
?>

<div class="container text-center mt-5">
    <div class="card shadow-lg border-0 mx-auto" style="max-width: 500px;">
        <div class="card-body">
            <img src="https://cdn-icons-png.flaticon.com/512/1946/1946429.png" 
                 alt="Avatar" 
                 class="rounded-circle mb-3"
                 style="width: 120px; height: 120px; object-fit: cover;">

            <h3 class="fw-bold text-success mb-0"><?= htmlspecialchars($user['username']) ?></h3>
            <p class="text-muted">@<?= strtolower(htmlspecialchars($user['username'])) ?></p>

            <hr>

            <p><strong>Email:</strong> <?= htmlspecialchars($user['email'] ?? 'No especificado') ?></p>
            <p><strong>Miembro desde:</strong> <?= date('d/m/Y', $user['fecha_registro'] ?? time()) ?></p>

            <div class="mt-4">
                <a href="routes/list.php" class="btn btn-outline-success mx-2 px-4">Ver mis rutas</a>
                <a href="logout.php" class="btn btn-danger mx-2 px-4">Cerrar sesión</a>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>

