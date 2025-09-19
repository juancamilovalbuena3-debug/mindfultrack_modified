<?php
$servername = "localhost";
$username   = "root";      
$password   = "";          
$database   = "gaes2_db";   // tu BD

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

session_start(); // iniciamos sesión global
?>