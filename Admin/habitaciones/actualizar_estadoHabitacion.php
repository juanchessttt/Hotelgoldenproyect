<?php
include '../../CONEX/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $estado = $_POST['estado'];

    $sql = "UPDATE habitaciones SET estado='$estado' WHERE id_habitacion=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: habitaciones_Admin.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
