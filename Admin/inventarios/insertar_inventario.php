<?php
include '../../CONEX/db_connect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $referencia = $_POST['referencia'];
    $estado = $_POST['estado'];

    $sql = "INSERT INTO inventario (nombre, referencia, estado) VALUES ('$nombre', '$referencia', '$estado')";

    if (mysqli_query($conn, $sql)) {
        header("Location: inventario_Admin.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>