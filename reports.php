<?php
require 'conexion.php';
require 'seguridad.php';
require 'header.php';

// ensure tareas table exists
$conn->query("CREATE TABLE IF NOT EXISTS tareas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255),
    descripcion TEXT,
    asignado_a VARCHAR(255),
    estado VARCHAR(50),
    fecha DATE
) ENGINE=INNODB");

$where = [];
if (!empty($_GET['desde'])) $where[] = "fecha >= '" . $conn->real_escape_string($_GET['desde']) . "'";
if (!empty($_GET['hasta'])) $where[] = "fecha <= '" . $conn->real_escape_string($_GET['hasta']) . "'";
if (!empty($_GET['estado'])) $where[] = "estado = '" . $conn->real_escape_string($_GET['estado']) . "'";
$q = "SELECT * FROM tareas" . (count($where)? ' WHERE '.implode(' AND ',$where): '') . " ORDER BY fecha DESC";
$res = $conn->query($q);
?>
<h2>Reportes - Tareas</h2>
<form method="GET" class="row g-2 mb-3">
  <div class="col-auto">Desde: <input class="form-control" type="date" name="desde" value="<?=htmlspecialchars($_GET['desde'] ?? '')?>"></div>
  <div class="col-auto">Hasta: <input class="form-control" type="date" name="hasta" value="<?=htmlspecialchars($_GET['hasta'] ?? '')?>"></div>
  <div class="col-auto">Estado:
    <select name="estado" class="form-select">
      <option value="">--Todos--</option>
      <option<?= (($_GET['estado']??'')=='Pendiente'?' selected':'')?>>Pendiente</option>
      <option<?= (($_GET['estado']??'')=='En progreso'?' selected':'')?>>En progreso</option>
      <option<?= (($_GET['estado']??'')=='Finalizada'?' selected':'')?>>Finalizada</option>
    </select>
  </div>
  <div class="col-auto"><button class="btn btn-primary">Filtrar</button></div>
</form>
<table class="table">
<thead><tr><th>ID</th><th>Título</th><th>Asignado</th><th>Estado</th><th>Fecha</th></tr></thead>
<tbody>
<?php while($row = $res->fetch_assoc()): ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= htmlspecialchars($row['titulo']) ?></td>
  <td><?= htmlspecialchars($row['asignado_a']) ?></td>
  <td><?= htmlspecialchars($row['estado']) ?></td>
  <td><?= htmlspecialchars($row['fecha']) ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
<?php require 'footer.php'; ?>