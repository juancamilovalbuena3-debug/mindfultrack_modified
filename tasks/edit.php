<?php
require_once __DIR__ . '/../conexion.php';
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../header.php';

$id = intval($_GET['id'] ?? 0);
$row = null;
if ($id) {
    $res = $conn->query("SELECT * FROM tareas WHERE id=$id");
    $row = $res->fetch_assoc();
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $conn->real_escape_string($_POST['titulo']);
    $descripcion = $conn->real_escape_string($_POST['descripcion']);
    $asignado = $conn->real_escape_string($_POST['asignado']);
    $estado = $conn->real_escape_string($_POST['estado']);
    $fecha = $_POST['fecha'];
    $conn->query("UPDATE tareas SET titulo='$titulo', descripcion='$descripcion', asignado_a='$asignado', estado='$estado', fecha='$fecha' WHERE id=$id");
    header('Location: index.php');
    exit;
}
?>
<h2>Editar tarea</h2>
<form method="POST">
  <div class="mb-2">Título: <input class="form-control" name="titulo" required value="<?= htmlspecialchars($row['titulo'] ?? '') ?>"></div>
  <div class="mb-2">Descripción: <textarea class="form-control" name="descripcion"><?= htmlspecialchars($row['descripcion'] ?? '') ?></textarea></div>
  <div class="mb-2">Asignado a: <input class="form-control" name="asignado" value="<?= htmlspecialchars($row['asignado_a'] ?? '') ?>"></div>
  <div class="mb-2">Estado: <select class="form-select" name="estado"><option<?= ( ($row['estado']??'')=='Pendiente'? ' selected':'') ?>>Pendiente</option><option<?= ( ($row['estado']??'')=='En progreso'? ' selected':'') ?>>En progreso</option><option<?= ( ($row['estado']??'')=='Finalizada'? ' selected':'') ?>>Finalizada</option></select></div>
  <div class="mb-2">Fecha: <input class="form-control" type="date" name="fecha" required value="<?= htmlspecialchars($row['fecha'] ?? '') ?>"></div>
  <button class="btn btn-primary" type="submit">Guardar</button>
</form>
<?php require_once __DIR__ . '/../footer.php'; ?>