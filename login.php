<?php
require "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST["correo"];
    $contrasena = $_POST["contrasena"];

    // encriptar con md5 para comparar con el hash de la base de datos
    $contrasenaHash = md5($contrasena);

    // consulta a mindfultrack.usuarios
    $sql = "SELECT * FROM mindfultrack.usuarios WHERE email = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $correo, $contrasenaHash);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $usuario = $result->fetch_assoc();

        session_start();
        $_SESSION["usuario"] = $usuario["email"];
        $_SESSION["rol"] = "user"; // si quieres usar roles, deberías añadir ese campo en la tabla

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
}
require "header.php";
?>

<div class="card p-4 mx-auto" style="max-width:420px;">
    <h2>Iniciar sesión</h2>
    <?php if (isset($error)) : ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-2">Correo:
            <input class="form-control" type="email" name="correo" required>
        </div>
        <div class="mb-2">Contraseña:
            <input class="form-control" type="password" name="contrasena" required>
        </div>
        <button class="btn btn-primary w-100" type="submit">Ingresar</button>
    </form>
</div>