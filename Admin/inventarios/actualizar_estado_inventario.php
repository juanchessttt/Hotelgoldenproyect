<?php
include '../../CONEX/db_connect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['id_inventario']) && isset($_POST['estado'])) {
        $id = $_POST['id_inventario'];
        $estado = $_POST['estado'];

        $sql = "UPDATE inventario SET estado='$estado' WHERE id_inventario=$id";

        if (mysqli_query($conn, $sql)) {
            // Redirige de nuevo al listado
            header("Location: inventario_Admin.php");
            exit();
        } else {
            echo "Error al actualizar: " . mysqli_error($conn);
        }
    } else {
        echo "Datos incompletos para actualizar el estado.";
    }
} else {
    echo "Acceso no válido.";
}
?>