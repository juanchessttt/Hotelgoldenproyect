<?php
include '../../CONEX/db_connect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_usuario = $_POST['id_usuario'];
    $rol = $_POST['rol'];

    // Obtener id_rol desde la tabla Rol
    $consultaRol = mysqli_query($conn, "SELECT id_Rol FROM Rol WHERE rol='$rol' LIMIT 1");
    $rolData = mysqli_fetch_assoc($consultaRol);
    $id_rol = $rolData['id_Rol'];

    // Actualizar en usuariorol
    $sql = "UPDATE usuariorol SET id_rol='$id_rol' WHERE id_usuario=$id_usuario";

    if (mysqli_query($conn, $sql)) {
        header("Location: usuarios_Admin.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>