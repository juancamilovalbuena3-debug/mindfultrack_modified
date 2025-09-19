<?php
require "conexion.php";

// attempt to add rol column if it doesn't exist (safe)
$check = $conn->query("SHOW COLUMNS FROM usuarios LIKE 'rol'");
if ($check && $check->num_rows == 0) {
    $conn->query("ALTER TABLE usuarios ADD COLUMN rol VARCHAR(50) DEFAULT 'user'");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $conn->real_escape_string($_POST["correo"]);
    $contrasena = password_hash($_POST["contrasena"], PASSWORD_DEFAULT);
    // role can be set via form; default to user
    $rol = isset($_POST['rol']) ? $conn->real_escape_string($_POST['rol']) : 'user';

    $sql = "INSERT INTO usuarios (correo, contrasena, rol) VALUES ('$correo', '$contrasena', '$rol')";
    if ($conn->query($sql)) {
        $msg = "Usuario registrado. <a href='login.php'>Iniciar sesión</a>";
    } else {
        $msg = "Error: " . $conn->error;
    }
}
require "header.php";
?>
<div class="card p-4 mx-auto" style="max-width:520px;">
    <h2>Registro</h2>
    <?php if(isset($msg)): ?><div class="alert alert-info"><?= $msg ?></div><?php endif; ?>
    <form method="POST">
        <div class="mb-2">Correo: <input class="form-control" type="email" name="correo" required></div>
        <div class="mb-2">Contraseña: <input class="form-control" type="password" name="contrasena" required minlength="6"></div>
        <div class="mb-2">Rol:
            <select name="rol" class="form-select">
                <option value="user">Usuario</option>
                <option value="admin">Administrador</option>
            </select>
        </div>
        <button class="btn btn-success" type="submit">Registrarse</button>
    </form>
    <hr>
    <a href="login.php">Ya tengo cuenta</a>
</div>
<?php require "footer.php"; ?>