<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>MountainConnect</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        .navbar-brand {
            font-size: 1.6rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: .4rem;
        }
        .navbar {
            background: linear-gradient(90deg, #0a0a0a, #2f2f2f);
        }
        .nav-link {
            font-size: 1.1rem;
            margin-left: 1rem;
        }
        .nav-link:hover {
            color: #00ff8c !important;
        }
    </style>
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark px-4 py-3 shadow-sm">
    <a class="navbar-brand text-success" href="/MountainConnect/public/index.php">
        🏔️ MountainConnect
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">

            <?php if (isset($_SESSION['user'])): ?>

                <li class="nav-item">
                    <a class="nav-link" href="/MountainConnect/public/routes/list.php">
                        Rutas
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-info fw-bold" 
                       href="/MountainConnect/public/profile.php">
                       <?= htmlspecialchars($_SESSION['user']['username']); ?>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-danger fw-bold"
                       href="/MountainConnect/public/logout.php">
                       Salir
                    </a>
                </li>

            <?php else: ?>

                <li class="nav-item">
                    <a class="nav-link" href="/MountainConnect/public/login.php">
                        Iniciar sesión
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/MountainConnect/public/register.php">
                        Registrarse
                    </a>
                </li>

            <?php endif; ?>

        </ul>
    </div>
</nav>

<div class="container mt-4">

