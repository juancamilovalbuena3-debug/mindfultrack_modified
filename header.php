<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>MindfulTrack</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">MindfulTrack</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php">Empleados</a></li>
        <li class="nav-item"><a class="nav-link" href="tasks/index.php">Tareas</a></li>
        <li class="nav-item"><a class="nav-link" href="reports.php">Reportes</a></li>
      </ul>
      <span class="navbar-text">
        <?php if(isset($_SESSION['usuario'])): ?>
          <?= htmlspecialchars($_SESSION['usuario']) ?> (<?= htmlspecialchars($_SESSION['rol'] ?? 'user') ?>) |
          <a href="logout.php">Salir</a>
        <?php else: ?>
          <a href="login.php">Ingresar</a>
        <?php endif; ?>
      </span>
    </div>
  </div>
</nav>
<div class="container">
