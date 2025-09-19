<?php
include("../db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $cargo  = $_POST['cargo'];
    $salario = $_POST['salario'];

    $sql = "INSERT INTO empleados (nombre, correo, cargo, salario) 
            VALUES ('$nombre', '$correo', '$cargo', '$salario')";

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
    <title>Crear Empleado</title>
</head>
<body>
    <h2>Agregar Empleado</h2>
    <form method="POST">
        Nombre: <input type="text" name="nombre" required><br><br>
        Correo: <input type="email" name="correo" required><br><br>
        Cargo: <input type="text" name="cargo" required><br><br>
        Salario: <input type="number" name="salario" required><br><br>
        <button type="submit">Guardar</button>
    </form>
    <br>
    <a href="index.php">⬅️ Volver</a>
</body>
</html>
