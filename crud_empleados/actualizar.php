<?php
include("../db.php");

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$cargo = $_POST['cargo'];
$salario = $_POST['salario'];

$sql = "UPDATE empleados 
        SET nombre='$nombre', correo='$correo', cargo='$cargo', salario='$salario' 
        WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
} else {
    echo "Error: " . $conn->error;
}
?>
