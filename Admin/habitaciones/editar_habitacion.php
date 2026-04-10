<?php
include '../../CONEX/db_connect.php';
session_start();

// Obtener el ID desde la URL
if (isset($_GET['id_habitacion'])) {
    $id = $_GET['id_habitacion'];

    // Consultar datos actuales de la habitación
    $resultado = mysqli_query($conn, "SELECT * FROM habitaciones WHERE id_habitacion = $id");
    $habitacion = mysqli_fetch_assoc($resultado);

    // Si se envía el formulario de actualización
    if (isset($_POST['actualizar'])) {
        $habitacion_nombre = $_POST['habitacion'];
        $estado = $_POST['estado'];

        $sql = "UPDATE habitaciones SET habitacion='$habitacion_nombre', estado='$estado' WHERE id_habitacion=$id";
        if (mysqli_query($conn, $sql)) {
            header("Location: habitaciones_Admin.php"); // Redirige al listado
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
} else {
    echo "ID de habitación no especificado.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Habitación</title>
    <link rel="stylesheet" href="../../CSS/admin.css">
</head>
<body>
    <header>
        <h1>Editar Habitación</h1>
        <a href="../../dashboard/dashboard_admin.php" class="btn">Volver Inicio</a>
        <a href="../../php/logout.php" class="btn-logout">Cerrar Sesión</a>
    </header>

    <main>
        <div class="form-container">
            <form method="POST">
                <label for="habitacion">Habitación</label>
                <input type="text" id="habitacion" name="habitacion" 
                       value="<?php echo $habitacion['habitacion']; ?>" required>

                <label for="estado">Estado</label>
                <select id="estado" name="estado" required>
                    <option value="Disponible" <?php if($habitacion['estado']=="Disponible") echo "selected"; ?>>Disponible</option>
                    <option value="Ocupada" <?php if($habitacion['estado']=="Ocupada") echo "selected"; ?>>Ocupada</option>
                </select>

                <button type="submit" name="actualizar" class="btn">Guardar Cambios</button>
                <a href="habitaciones_Admin.php" class="btn-warning">Cancelar</a>
            </form>
        </div>
    </main>
</body>
</html>