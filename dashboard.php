<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - MindfulTrack</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <nav class="navbar navbar-dark bg-dark p-3">
    <div class="container">
      <span class="navbar-brand">Bienvenido, <?= $_SESSION['usuario'] ?></span>
      <a href="logout.php" class="btn btn-danger">Cerrar sesión</a>
    </div>
  </nav>

  <div class="container mt-5 text-center">
    <h1>Panel Principal</h1>
    <p>Aquí puedes acceder a tus rutinas, estadísticas y CRUD de empleados.</p>
    <a href="crud_empleados/index.php" class="btn btn-primary">Gestión de Empleados</a>
  </div>

</body>
</html>
