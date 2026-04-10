<?php
include '../../CONEX/db_connect.php';
session_start();

// Verificar que se reciba el ID
if (isset($_GET['id_inventario'])) {
    $id = $_GET['id_inventario'];

    // Consultar datos actuales del ítem
    $resultado = mysqli_query($conn, "SELECT * FROM inventario WHERE id_inventario = $id");
    $item = mysqli_fetch_assoc($resultado);

    // Si se envía el formulario de actualización
    if (isset($_POST['actualizar'])) {
        $nombre = $_POST['nombre'];
        $referencia = $_POST['referencia'];
        $estado = $_POST['estado'];

        $sql = "UPDATE inventario 
                SET nombre='$nombre', referencia='$referencia', estado='$estado' 
                WHERE id_inventario=$id";

        if (mysqli_query($conn, $sql)) {
            header("Location: inventario_Admin.php"); // Redirige al listado
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
} else {
    echo "ID de inventario no especificado.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Inventario</title>
    <link rel="stylesheet" href="../../CSS/admin.css">
</head>
<body>
    <header>
        <h1>Editar Ítem de Inventario</h1>
    </header>

    <main>
        <div class="form-container">
            <form method="POST">
                <label for="nombre">Nombre del Ítem</label>
                <input type="text" id="nombre" name="nombre" 
                       value="<?php echo $item['nombre']; ?>" required>

                <label for="referencia">Referencia</label>
                <input type="text" id="referencia" name="referencia" 
                       value="<?php echo $item['referencia']; ?>" required>

                <label for="estado">Estado</label>
                <select id="estado" name="estado" required>
                    <option value="Bueno" <?php if($item['estado']=="Bueno") echo "selected"; ?>>Bueno</option>
                    <option value="Deteriorado" <?php if($item['estado']=="Deteriorado") echo "selected"; ?>>Deteriorado</option>
                    <option value="En reparación" <?php if($item['estado']=="En reparación") echo "selected"; ?>>En reparación</option>
                </select>

                <button type="submit" name="actualizar" class="btn">Guardar Cambios</button>
                <a href="inventario_Admin.php" class="btn-warning">Cancelar</a>
            </form>
        </div>
    </main>
</body>
</html>