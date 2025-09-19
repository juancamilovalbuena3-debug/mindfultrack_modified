<?php
include("../db.php");

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$cargo = $_POST['cargo'];
$salario = $_POST['salario'];

$sql = "INSERT INTO empleados (nombre, correo, cargo, salario) 
        VALUES ('$nombre', '$correo', '$cargo', '$salario')";

if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
} else {
    echo "Error: " . $conn->error;
}
?>
