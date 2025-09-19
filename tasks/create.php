<?php
require_once __DIR__ . '/../conexion.php';
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $conn->real_escape_string($_POST['titulo']);
    $descripcion = $conn->real_escape_string($_POST['descripcion']);
    $asignado = $conn->real_escape_string($_POST['asignado']);
    $estado = $conn->real_escape_string($_POST['estado']);
    $fecha = $_POST['fecha'];

    // basic validation
    if (empty($titulo) || empty($fecha)) {
        $error = 'Título y fecha son obligatorios.';
    } else {
        $conn->query("INSERT INTO tareas (titulo, descripcion, asignado_a, estado, fecha) VALUES ('$titulo','$descripcion','$asignado','$estado','$fecha')");
        header('Location: index.php');
        exit;
    }
}
?>
<h2>Crear tarea</h2>
<?php if(isset($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<form method="POST">
  <div class="mb-2">Título: <input class="form-control" name="titulo" required></div>
  <div class="mb-2">Descripción: <textarea class="form-control" name="descripcion"></textarea></div>
  <div class="mb-2">Asignado a: <input class="form-control" name="asignado"></div>
  <div class="mb-2">Estado: <select class="form-select" name="estado"><option>Pendiente</option><option>En progreso</option><option>Finalizada</option></select></div>
  <div class="mb-2">Fecha: <input class="form-control" type="date" name="fecha" required></div>
  <button class="btn btn-success" type="submit">Guardar</button>
</form>
<?php require_once __DIR__ . '/../footer.php'; ?>