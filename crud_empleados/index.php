<?php
include("../db.php");
$result = $conn->query("SELECT * FROM empleados");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Empleados</title>
</head>
<body>
    <h2>Lista de Empleados</h2>
    <a href="crear.php">➕ Agregar empleado</a>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Cargo</th>
            <th>Salario</th>
            <th>Acciones</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['nombre'] ?></td>
            <td><?= $row['correo'] ?></td>
            <td><?= $row['cargo'] ?></td>
            <td><?= number_format($row['salario'], 2) ?></td>
            <td>
                <a href="editar.php?id=<?= $row['id'] ?>">✏️ Editar</a> | 
                <a href="eliminar.php?id=<?= $row['id'] ?>" onclick="return confirm('¿Eliminar este empleado?')">🗑️ Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
