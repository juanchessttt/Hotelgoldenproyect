<?php
session_start();
include("../CONEX/db_connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['contraseña']);

    // Buscar usuario por email
    $sql = "SELECT * FROM Usuario WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        // Verificar contraseña
        if (password_verify($password, $user['contraseña'])) {
            // Obtener rol del usuario
            $sqlRol = "SELECT Rol.rol 
                       FROM usuariorol 
                       INNER JOIN Rol ON usuariorol.id_Rol = Rol.id_Rol 
                       WHERE usuariorol.id_Usuario = '".$user['id_Usuario']."' 
                       LIMIT 1";
            $resultRol = mysqli_query($conn, $sqlRol);
            $rolData = mysqli_fetch_assoc($resultRol);
            $rol = $rolData['rol'];

            // Guardar sesión
            $_SESSION['id_Usuario'] = $user['id_Usuario'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['rol'] = $rol;

            // Redirigir según rol
            if ($rol == "Admin") {
                header("Location: ../dashboard/dashboard_admin.php");
            } elseif ($rol == "Recepcionista") {
                header("Location: ../dashboard/dashboard_recepcionista.php");
            } elseif ($rol == "Huesped") {
                header("Location: ../dashboard/dashboard_huesped.php");
            } else {
                echo "Rol no reconocido.";
            }
            exit();
        } else {
            echo "Contraseña incorrecta.";
        }
    } else {
        echo "Usuario no encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
        <link rel="stylesheet" href="../CSS/login.css">

</head>
<body>
    <div class="login-container">
        <h2>Iniciar Sesión</h2>
        <form action="login.php" method="POST">
            <label for="email">Correo electrónico:</label>
            <input type="email" id="email" name="email" required>

            <label for="contraseña">Contraseña:</label>
            <input type="password" id="contraseña" name="contraseña" required>

            <button type="submit" class="btn">Ingresar</button>
            <a href="../index.html" class="btn-warning">Volver al inicio</a>
        </form>
    </div>
</body>
</html>
