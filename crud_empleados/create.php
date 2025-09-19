<?php
// index.php - menú principal
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>MindfulTrack - Menú Principal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            text-align: center;
            padding: 50px;
        }
        h1 {
            color: #333;
        }
        .menu {
            margin: 30px auto;
            display: flex;
            justify-content: center;
            gap: 30px;
        }
        .menu a {
            text-decoration: none;
            padding: 15px 30px;
            background: #007BFF;
            color: #fff;
            border-radius: 8px;
            font-size: 18px;
            transition: 0.3s;
        }
        .menu a:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <h1>Bienvenido a MindfulTrack</h1>
    <p>Selecciona un módulo para gestionar:</p>
    
    <div class="menu">
        <a href="crud_empleados/index.php">👥 Empleados</a>
        <a href="crud_tareas/index.php">📝 Tareas</a>
    </div>
</body>
</html>
