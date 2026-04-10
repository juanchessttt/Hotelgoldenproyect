<?php
include '../../CONEX/db_connect.php';
session_start();

// Consulta de habitaciones
$query = "SELECT * FROM habitaciones";
$resultado = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Habitaciones</title>
    <link rel="stylesheet" href="../../CSS/admin.css">
</head>
<body>
    <header>
        <h1>Gestión de Habitaciones</h1>
        <nav>
            <a href="../../dashboard/dashboard_admin.php" class="btn">Volver Inicio</a>
            <a href="insertar_habitacion.php" class="btn">Ingresar Nueva Habitación</a>
            <a href="../../php/logout.php" class="btn-logout">Cerrar Sesión</a>

        </nav>
    </header>

    <main>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>habitacion</th>
                    <th>estado</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($resultado)) { ?>
                <tr>
                    <td><?php echo $row['id_habitacion']; ?></td>
                    <td><?php echo $row['habitacion']; ?></td>
                    <td>
                        <form method="POST" action="actualizar_estadoHabitacion.php" class="estado-form">
                            <input type="hidden" name="id" value="<?php echo $row['id_habitacion']; ?>">
                            <select name="estado">
                                <option value="Disponible" <?php if($row['estado']=="Disponible") echo "selected"; ?>>Disponible</option>
                                <option value="Ocupada" <?php if($row['estado']=="Ocupada") echo "selected"; ?>>Ocupada</option>
                            </select>
                            <button type="submit">Actualizar</button>
                        </form>
                    </td>
                    <td>
                        <a href="editar_habitacion.php?id_habitacion=<?php echo $row['id_habitacion']; ?>" class="btn-warning">Editar</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </main>
</body>
</html>