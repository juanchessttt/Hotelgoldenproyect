<?php
include("../CONEX/db_connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capturar datos del formulario
    $nombres       = mysqli_real_escape_string($conn, $_POST['nombres']);
    $apellidos     = mysqli_real_escape_string($conn, $_POST['apellidos']);
    $tipoDocumento = mysqli_real_escape_string($conn, $_POST['id_tipoDocumento']);
    $nroDocumento  = mysqli_real_escape_string($conn, $_POST['nro_Documento']);
    $ciudad        = mysqli_real_escape_string($conn, $_POST['id_Ciudad']);
    $email         = mysqli_real_escape_string($conn, $_POST['email']);
    $password      = mysqli_real_escape_string($conn, $_POST['contraseña']);

    // Encriptar contraseña
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Insertar en la base de datos
    $sql = "INSERT INTO usuario (nombres, apellidos, id_tipoDocumento, n_Documento, id_Ciudad, email, contraseña)
            VALUES ('$nombres', '$apellidos', '$tipoDocumento', '$nroDocumento', '$ciudad', '$email', '$passwordHash')";

    if (mysqli_query($conn, $sql)) {
        // Obtener el ID del usuario recién insertado
        $idUsuario = mysqli_insert_id($conn);

        // Obtener el ID del rol "Huesped"
        $sqlRol = "SELECT id_Rol FROM Rol WHERE rol = 'Huesped' LIMIT 1";
        $resultRol = mysqli_query($conn, $sqlRol);

        if (mysqli_num_rows($resultRol) > 0) {
            $rolData = mysqli_fetch_assoc($resultRol);
            $idRolHuesped = $rolData['id_Rol'];

            // Insertar en la tabla usuariorol
            $sqlUsuarioRol = "INSERT INTO usuariorol (id_usuario, id_rol) VALUES ('$idUsuario', '$idRolHuesped')";
            mysqli_query($conn, $sqlUsuarioRol);
        }

        echo "<p>Registro exitoso. Ahora puedes <a href='../PHP/login.php'>iniciar sesión</a>.</p>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

}

mysqli_close($conn);
?>
