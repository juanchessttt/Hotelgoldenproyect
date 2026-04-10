<?php
include '../../CONEX/db_connect.php';
session_start();

$resultado = mysqli_query($conn, "SELECT * FROM inventario");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Inventario</title>
    <link rel="stylesheet" href="../../CSS/admin.css">
</head>
<body>
    <header>
        <h1>Gestión de Inventario</h1>
        <nav>
            <a href="../../dashboard/dashboard_admin.php" class="btn">Volver Inicio</a>
            <a href="nuevo_inventario.php" class="btn">Ingresar Nuevo Ítem</a>
            <a href="../logout.php" class="btn-logout">Cerrar Sesión</a>
        </nav>
    </header>

    <main>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>referencia</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($resultado)) { ?>
                <tr>
                    <td><?php echo $row['id_inventario']; ?></td>
                    <td><?php echo $row['nombre']; ?></td>
                    <td><?php echo $row['referencia']; ?></td>
                    <td>
                        <form method="POST" action="actualizar_estado_inventario.php" class="estado-form">
                            <input type="hidden" name="id_inventario" value="<?php echo $row['id_inventario']; ?>">
                            <select name="estado">
                                <option value="Bueno" <?php if($row['estado']=="Bueno") echo "selected"; ?>>Bueno</option>
                                <option value="Deteriorado" <?php if($row['estado']=="Deteriorado") echo "selected"; ?>>Deteriorado</option>
                                <option value="En reparación" <?php if($row['estado']=="En reparación") echo "selected"; ?>>En reparación</option>
                            </select>
                            <button type="submit">Actualizar</button>
                        </form>
                    </td>
                    <td>
                        <a href="editar_inventario.php?id_inventario=<?php echo $row['id_inventario']; ?>" class="btn-warning">Editar</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </main>
</body>
</html>