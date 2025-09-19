<?php
include("../db.php");

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM empleados WHERE id=$id");
$empleado = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $cargo  = $_POST['cargo'];
    $salario = $_POST['salario'];

    $sql = "UPDATE empleados 
            SET nombre='$nombre', correo='$correo', cargo='$cargo', salario='$salario'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Empleado</title>
</head>
<body>
    <h2>Editar Empleado</h2>
    <form method="POST">
        Nombre: <input type="text" name="nombre" value="<?= $empleado['nombre'] ?>" required><br><br>
        Correo: <input type="email" name="correo" value="<?= $empleado['correo'] ?>" required><br><br>
        Cargo: <input type="text" name="cargo" value="<?= $empleado['cargo'] ?>" required><br><br>
        Salario: <input type="number" name="salario" value="<?= $empleado['salario'] ?>" required><br><br>
        <button type="submit">Actualizar</button>
    </form>
    <br>
    <a href="index.php">⬅️ Volver</a>
</body>
</html>
