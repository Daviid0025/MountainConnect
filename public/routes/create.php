<?php
include('../../includes/header.php');
include('../../config/config.php');

// Solo permitir acceso si el usuario está logueado (opcional)
if (!usuarioLogueado()) {
    redirigir('../login.php');
}

// Inicializamos el array de rutas si no existe
if (!isset($_SESSION['routes'])) {
    $_SESSION['routes'] = [];
}

$errors = [];
$data = [
    'nombre' => '',
    'dificultad' => '',
    'distancia' => '',
    'desnivel' => '',
    'duracion' => '',
    'provincia' => '',
    'epoca' => [],
    'descripcion' => '',
    'nivel_tecnico' => '',
    'nivel_fisico' => ''
];

// Procesar envío del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($data as $key => $value) {
        if (isset($_POST[$key])) {
            $data[$key] = limpiar($_POST[$key]);
        }
    }

    if (empty($data['nombre'])) $errors['nombre'] = "El nombre de la ruta es obligatorio.";
    if (empty($data['dificultad'])) $errors['dificultad'] = "Selecciona la dificultad.";
    if (empty($data['distancia']) || !is_numeric($data['distancia'])) $errors['distancia'] = "Introduce una distancia válida.";
    if (empty($data['desnivel']) || !is_numeric($data['desnivel'])) $errors['desnivel'] = "Introduce un desnivel válido.";
    if (empty($data['duracion'])) $errors['duracion'] = "Indica la duración estimada.";
    if (empty($data['provincia'])) $errors['provincia'] = "Selecciona una provincia.";
    if (empty($_POST['epoca'])) $errors['epoca'] = "Selecciona al menos una época recomendada.";
    if (empty($data['descripcion'])) $errors['descripcion'] = "Escribe una descripción.";
    if (empty($data['nivel_tecnico'])) $errors['nivel_tecnico'] = "Indica el nivel técnico.";
    if (empty($data['nivel_fisico'])) $errors['nivel_fisico'] = "Indica el nivel físico.";

    // Subida de fotos
    $fotosGuardadas = [];
    if (!empty($_FILES['fotos']['name'][0])) {
        foreach ($_FILES['fotos']['tmp_name'] as $i => $tmpName) {
            $foto = [
                'name' => $_FILES['fotos']['name'][$i],
                'tmp_name' => $_FILES['fotos']['tmp_name'][$i]
            ];

            $nuevoNombre = subirFoto($foto, "../../uploads/photos/");
            if ($nuevoNombre) {
                $fotosGuardadas[] = $nuevoNombre;
            } else {
                $errors['fotos'] = "Alguna imagen tiene formato no permitido (solo JPG o PNG).";
            }
        }
    }

    if (empty($errors)) {
        $_SESSION['routes'][] = [
            'nombre' => $data['nombre'],
            'dificultad' => $data['dificultad'],
            'distancia' => $data['distancia'],
            'desnivel' => $data['desnivel'],
            'duracion' => $data['duracion'],
            'provincia' => $data['provincia'],
            'epoca' => $_POST['epoca'],
            'descripcion' => $data['descripcion'],
            'nivel_tecnico' => $data['nivel_tecnico'],
            'nivel_fisico' => $data['nivel_fisico'],
            'fotos' => $fotosGuardadas
        ];

        redirigir('list.php');
    }
}
?>

<h2 class="text-center mb-4 fw-bold text-success">Crear nueva ruta</h2>

<div class="card shadow-lg p-4 bg-white">
    <form method="POST" enctype="multipart/form-data">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nombre de la ruta</label>
                <input type="text" name="nombre" class="form-control" value="<?= $data['nombre'] ?>">
                <div class="text-danger"><?= $errors['nombre'] ?? '' ?></div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Dificultad</label>
                <select name="dificultad" class="form-select">
                    <option value="">Selecciona...</option>
                    <option value="Fácil">Fácil</option>
                    <option value="Moderada">Moderada</option>
                    <option value="Difícil">Difícil</option>
                    <option value="Muy Difícil">Muy Difícil</option>
                </select>
                <div class="text-danger"><?= $errors['dificultad'] ?? '' ?></div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Distancia (km)</label>
                <input type="text" name="distancia" class="form-control" value="<?= $data['distancia'] ?>">
                <div class="text-danger"><?= $errors['distancia'] ?? '' ?></div>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Desnivel (m)</label>
                <input type="text" name="desnivel" class="form-control" value="<?= $data['desnivel'] ?>">
                <div class="text-danger"><?= $errors['desnivel'] ?? '' ?></div>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Duración (horas)</label>
                <input type="text" name="duracion" class="form-control" value="<?= $data['duracion'] ?>">
                <div class="text-danger"><?= $errors['duracion'] ?? '' ?></div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Provincia</label>
            <select name="provincia" class="form-select">
                <option value="">Selecciona...</option>
                <option>Huesca</option>
                <option>Zaragoza</option>
                <option>Teruel</option>
                <option>Madrid</option>
                <option>Barcelona</option>
            </select>
            <div class="text-danger"><?= $errors['provincia'] ?? '' ?></div>
        </div>

        <div class="mb-3">
            <label class="form-label">Época recomendada</label><br>
            <?php
            $epocas = ['Primavera', 'Verano', 'Otoño', 'Invierno'];
            foreach ($epocas as $epoca) {
                echo "<label class='me-3'><input type='checkbox' name='epoca[]' value='$epoca'> $epoca</label>";
            }
            ?>
            <div class="text-danger"><?= $errors['epoca'] ?? '' ?></div>
        </div>

        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" rows="3"><?= $data['descripcion'] ?></textarea>
            <div class="text-danger"><?= $errors['descripcion'] ?? '' ?></div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nivel técnico (1-5)</label>
                <input type="number" name="nivel_tecnico" min="1" max="5" class="form-control" value="<?= $data['nivel_tecnico'] ?>">
                <div class="text-danger"><?= $errors['nivel_tecnico'] ?? '' ?></div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Nivel físico (1-5)</label>
                <input type="number" name="nivel_fisico" min="1" max="5" class="form-control" value="<?= $data['nivel_fisico'] ?>">
                <div class="text-danger"><?= $errors['nivel_fisico'] ?? '' ?></div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Fotos (opcional)</label>
            <input type="file" name="fotos[]" class="form-control" multiple accept="image/*">
            <div class="text-danger"><?= $errors['fotos'] ?? '' ?></div>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary btn-lg px-5">Guardar ruta</button>
        </div>

    </form>
</div>

<?php include('../../includes/footer.php'); ?>

