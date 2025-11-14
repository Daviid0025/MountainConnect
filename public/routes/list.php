<?php
include('../../includes/header.php');
include('../../config/config.php');

// Solo permitir acceso si está logueado (opcional)
if (!usuarioLogueado()) {
    redirigir('../login.php');
}

$rutas = $_SESSION['routes'] ?? [];
?>

<h2 class="text-center mb-4 fw-bold text-success">Mis rutas</h2>

<?php if (empty($rutas)): ?>
    <div class="alert alert-info text-center">
        No hay rutas registradas aún. <a href="create.php" class="alert-link">Crea una nueva</a>.
    </div>
<?php else: ?>
    <div class="row mt-4">
        <?php foreach ($rutas as $ruta): ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0">
                    <?php if (!empty($ruta['fotos'])): ?>
                        <img src="../../uploads/photos/<?= htmlspecialchars($ruta['fotos'][0]) ?>" 
                             class="card-img-top" 
                             alt="Foto de la ruta"
                             style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=60"
                             class="card-img-top"
                             style="height: 200px; object-fit: cover;"
                             alt="Ruta genérica">
                    <?php endif; ?>

                    <div class="card-body">
                        <h5 class="card-title fw-bold text-success"><?= htmlspecialchars($ruta['nombre']) ?></h5>
                        <p class="card-text small mb-1"><strong>Dificultad:</strong> <?= htmlspecialchars($ruta['dificultad']) ?></p>
                        <p class="card-text small mb-1"><strong>Distancia:</strong> <?= htmlspecialchars($ruta['distancia']) ?> km</p>
                        <p class="card-text small mb-1"><strong>Provincia:</strong> <?= htmlspecialchars($ruta['provincia']) ?></p>
                        <p class="card-text small"><strong>Época:</strong> <?= implode(', ', $ruta['epoca']) ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include('../../includes/footer.php'); ?>
