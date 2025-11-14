
<?php
include('../includes/header.php');
include('../config/config.php');
?>

<div class="text-center mt-5">
    <?php if (!isset($_SESSION['user'])): ?>
        <h1 class="display-4 fw-bold text-success mb-3">Bienvenido a MountainConnect 🏔️</h1>
        <p class="lead text-secondary mb-4">Únete a nuestra comunidad de montañeros y comparte tus aventuras.</p>
        <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=900&q=60" 
             class="img-fluid rounded shadow mb-4" 
             alt="Montañas" style="max-width: 600px;">
        <div class="mt-4">
            <a href="register.php" class="btn btn-primary btn-lg px-4 mx-2">Registrarse</a>
            <a href="login.php" class="btn btn-outline-dark btn-lg px-4 mx-2">Iniciar sesión</a>
        </div>
    <?php else: ?>
        <h1 class="display-5 fw-bold text-success">¡Hola, <?= htmlspecialchars($_SESSION['user']['username']) ?>! 👋</h1>
        <p class="lead text-secondary">Explora nuevas rutas o comparte tus propias experiencias.</p>
        <div class="mt-4">
            <a href="routes/create.php" class="btn btn-primary btn-lg mx-2">Crear nueva ruta</a>
            <a href="routes/list.php" class="btn btn-outline-dark btn-lg mx-2">Ver rutas</a>
        </div>
    <?php endif; ?>
</div>

<?php include('../includes/footer.php'); ?>

