<?php
include '../../CONEX/db_connect.php';
session_start();

// Filtros
$filtroEstado = isset($_GET['estado']) ? mysqli_real_escape_string($conn, $_GET['estado']) : '';
$filtroNombre = isset($_GET['nombre']) ? mysqli_real_escape_string($conn, $_GET['nombre']) : '';

$query = "SELECT r.id_reserva, r.id_usuario, r.nombre_huesped, r.documento_huesped, r.telefono_huesped,
                 r.dia_entrada, r.dia_salida, r.n_personas, r.estado, r.fecha_reserva,
                 u.nombres, u.apellidos, u.email
          FROM reservas r
          LEFT JOIN usuario u ON r.id_usuario = u.id_Usuario
          WHERE 1=1";

if ($filtroEstado != '') {
    $query .= " AND r.estado='$filtroEstado'";
}
if ($filtroNombre != '') {
    $query .= " AND (u.nombres LIKE '%$filtroNombre%' OR u.apellidos LIKE '%$filtroNombre%' 
                     OR r.nombre_huesped LIKE '%$filtroNombre%')";
}

$resultado = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Reservas - Recepcionista</title>
    <link rel="stylesheet" href="../../CSS/admin.css">
</head>
<body>
    <header>
        <h1>Gestión de Reservas</h1>
        <nav>
            <a href="nueva_reserva.php" class="btn">Crear Nueva Reserva</a>
            <a href="../logout.php" class="btn-logout">Cerrar Sesión</a>
        </nav>
    </header>

    <main>
        <!-- Filtros -->
        <form method="GET" class="form-container">
            <label for="estado">Filtrar por Estado:</label>
            <select name="estado" id="estado">
                <option value="">Todos</option>
                <option value="Pendiente" <?php if($filtroEstado=="Pendiente") echo "selected"; ?>>Pendiente</option>
                <option value="Confirmada" <?php if($filtroEstado=="Confirmada") echo "selected"; ?>>Confirmada</option>
                <option value="Anulada" <?php if($filtroEstado=="Anulada") echo "selected"; ?>>Anulada</option>
                <option value="Convertida" <?php if($filtroEstado=="Convertida") echo "selected"; ?>>Convertida</option>
            </select>

            <label for="nombre">Filtrar por Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo $filtroNombre; ?>">

            <button type="submit" class="btn">Aplicar Filtros</button>
        </form>

        <!-- Listado -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Huésped</th>
                    <th>Documento</th>
                    <th>Contacto</th>
                    <th>Entrada</th>
                    <th>Salida</th>
                    <th>Personas</th>
                    <th>Habitaciones</th>
                    <th>Estado</th>
                    <th>Fecha Reserva</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($resultado)) { ?>
                <tr>
                    <td><?php echo $row['id_reserva']; ?></td>
                    <td>
                        <?php 
                        if ($row['id_usuario']) {
                            echo $row['nombres']." ".$row['apellidos'];
                        } else {
                            echo $row['nombre_huesped']." (externo)";
                        }
                        ?>
                    </td>
                    <td>
                        <?php 
                        if ($row['id_usuario']) {
                            echo $row['email']; // puedes mostrar documento si lo tienes en usuario
                        } else {
                            echo $row['documento_huesped'];
                        }
                        ?>
                    </td>
                    <td>
                        <?php 
                        if ($row['id_usuario']) {
                            echo $row['email'];
                        } else {
                            echo $row['telefono_huesped'];
                        }
                        ?>
                    </td>
                    <td><?php echo $row['dia_entrada']; ?></td>
                    <td><?php echo $row['dia_salida']; ?></td>
                    <td><?php echo $row['n_personas']; ?></td>
                    <td>
                        <?php
                        $habitacionesQuery = "SELECT h.numero_habitacion 
                                              FROM reserva_habitaciones rh
                                              INNER JOIN habitaciones h ON rh.id_habitacion = h.id_habitacion
                                              WHERE rh.id_reserva=".$row['id_reserva'];
                        $habitacionesRes = mysqli_query($conn, $habitacionesQuery);
                        $habitaciones = [];
                        while($hab = mysqli_fetch_assoc($habitacionesRes)) {
                            $habitaciones[] = $hab['numero_habitacion'];
                        }
                        echo implode(", ", $habitaciones);
                        ?>
                    </td>
                    <td><?php echo $row['estado']; ?></td>
                    <td><?php echo $row['fecha_reserva']; ?></td>
                    <td>
                        <?php if($row['estado']=="Pendiente") { ?>
                            <!-- Confirmar -->
                            <form method="POST" action="actualizar_estado_reserva.php" style="display:inline;">
                                <input type="hidden" name="id_reserva" value="<?php echo $row['id_reserva']; ?>">
                                <input type="hidden" name="estado" value="Confirmada">
                                <button type="submit" class="btn">Confirmar</button>
                            </form>
                            <!-- Anular -->
                            <form method="POST" action="actualizar_estado_reserva.php" style="display:inline;">
                                <input type="hidden" name="id_reserva" value="<?php echo $row['id_reserva']; ?>">
                                <input type="hidden" name="estado" value="Anulada">
                                <button type="submit" class="btn-warning">Anular</button>
                            </form>
                        <?php } elseif($row['estado']=="Confirmada") { ?>
                            <!-- Convertir -->
                            <form method="POST" action="convertir_hospedaje.php" style="display:inline;">
                                <input type="hidden" name="id_reserva" value="<?php echo $row['id_reserva']; ?>">
                                <button type="submit" class="btn-success">Convertir</button>
                            </form>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </main>
</body>
</html>