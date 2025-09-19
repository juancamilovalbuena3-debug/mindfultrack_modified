<?php
require_once __DIR__ . '/../conexion.php';
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../header.php';

// create tasks table if not exists
$conn->query("CREATE TABLE IF NOT EXISTS tareas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255),
    descripcion TEXT,
    asignado_a VARCHAR(255),
    estado VARCHAR(50),
    fecha DATE
) ENGINE=INNODB");

$result = $conn->query("SELECT * FROM tareas ORDER BY fecha DESC");
?>
<h2>Tareas</h2>
<a class="btn btn-primary mb-2" href="create.php">Crear tarea</a>
<table class="table table-striped">
<thead><tr><th>ID</th><th>Título</th><th>Asignado</th><th>Estado</th><th>Fecha</th><th>Acciones</th></tr></thead>
<tbody>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['titulo']) ?></td>
<td><?= htmlspecialchars($row['asignado_a']) ?></td>
<td><?= htmlspecialchars($row['estado']) ?></td>
<td><?= htmlspecialchars($row['fecha']) ?></td>
<td>
  <a class="btn btn-sm btn-secondary" href="edit.php?id=<?= $row['id'] ?>">Editar</a>
  <a class="btn btn-sm btn-danger" href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Eliminar?')">Eliminar</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
<?php require_once __DIR__ . '/../footer.php'; ?>