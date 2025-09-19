<?php
require_once __DIR__ . '/../conexion.php';
require_once __DIR__ . '/../seguridad.php';
$id = intval($_GET['id'] ?? 0);
if ($id) {
    $conn->query("DELETE FROM tareas WHERE id=$id");
}
header('Location: index.php');
exit;
?>