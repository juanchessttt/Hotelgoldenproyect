<?php
include '../../CONEX/db_connect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $habitacion = $_POST['habitacion'];
    $estado = $_POST['estado'];

    // Insertar nueva habitación
    $sql = "INSERT INTO habitaciones (habitacion, estado) VALUES ('$habitacion', '$estado')";

    if (mysqli_query($conn, $sql)) {
        // Redirige al listado principal
        header("Location: habitaciones_Admin.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Habitación</title>
    <link rel="stylesheet" href="../../CSS/admin.css">
</head>
<body>
    <header>
        <h1>Registrar Nueva Habitación</h1>
        <a href="../../dashboard/dashboard_admin.php" class="btn">Volver Inicio</a>
        <a href="../../php/logout.php" class="btn-logout">Cerrar Sesión</a>
    </header>

    <main>
        <div class="form-container">
            <form method="POST" action="insertar_habitacion.php">
                <label for="habitacion">Número / Nombre de Habitación</label>
                <input type="text" id="habitacion" name="habitacion" required>

                <label for="estado">Estado</label>
                <select id="estado" name="estado" required>
                    <option value="Disponible">Disponible</option>
                    <option value="Ocupada">Ocupada</option>
                </select>

                <button type="submit" class="btn">Guardar Habitación</button>
                <a href="habitaciones_Admin.php" class="btn-warning">Cancelar</a>
            </form>
        </div>
    </main>
</body>
</html>