<?php
include '../../CONEX/db_connect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombres       = mysqli_real_escape_string($conn, $_POST['nombres']);
    $apellidos     = mysqli_real_escape_string($conn, $_POST['apellidos']);
    $tipoDocumento = mysqli_real_escape_string($conn, $_POST['id_tipoDocumento']);
    $nroDocumento  = mysqli_real_escape_string($conn, $_POST['nro_Documento']);
    $ciudad        = mysqli_real_escape_string($conn, $_POST['id_Ciudad']);
    $email         = mysqli_real_escape_string($conn, $_POST['email']);
    $password      = mysqli_real_escape_string($conn, $_POST['contraseña']);
    $rol           = mysqli_real_escape_string($conn, $_POST['rol']);

    // Encriptar contraseña
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Insertar en tabla usuario
    $sqlUsuario = "INSERT INTO usuario (nombres, apellidos, id_TipoDocumento, n_Documento, id_Ciudad, email, contraseña)
                   VALUES ('$nombres', '$apellidos', '$tipoDocumento', '$nroDocumento', '$ciudad', '$email', '$passwordHash')";

    if (mysqli_query($conn, $sqlUsuario)) {
        $idUsuario = mysqli_insert_id($conn);

        // Obtener id_rol desde tabla Rol
        $sqlRol = "SELECT id_Rol FROM Rol WHERE rol = '$rol' LIMIT 1";
        $resultRol = mysqli_query($conn, $sqlRol);

        if (mysqli_num_rows($resultRol) > 0) {
            $rolData = mysqli_fetch_assoc($resultRol);
            $idRol = $rolData['id_Rol'];

            // Insertar relación en usuariorol
            $sqlUsuarioRol = "INSERT INTO usuariorol (id_usuario, id_rol) VALUES ('$idUsuario', '$idRol')";
            mysqli_query($conn, $sqlUsuarioRol);
        }

        header("Location: usuarios_Admin.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>