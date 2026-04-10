<?php
include '../../CONEX/db_connect.php';
session_start();

// Obtener lista de usuarios registrados
$usuariosQuery = "SELECT id_Usuario, nombres, apellidos FROM usuario ORDER BY nombres";
$usuariosRes = mysqli_query($conn, $usuariosQuery);

// Obtener lista de habitaciones disponibles
$habitacionesQuery = "SELECT id_habitacion, habitacion FROM habitaciones WHERE estado='disponible'";
$habitacionesRes = mysqli_query($conn, $habitacionesQuery);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipo_huesped = $_POST['tipo_huesped'];
    $id_usuario = !empty($_POST['id_usuario']) ? $_POST['id_usuario'] : NULL;
    $nombre_huesped = $_POST['nombre_huesped'];
    $documento_huesped = $_POST['documento_huesped'];
    $telefono_huesped = $_POST['telefono_huesped'];
    $dia_entrada = $_POST['dia_entrada'];
    $dia_salida = $_POST['dia_salida'];
    $n_personas = $_POST['n_personas'];
    $habitaciones = isset($_POST['habitaciones']) ? $_POST['habitaciones'] : [];

    // Insertar en reservas
    $sqlReserva = "INSERT INTO reservas (id_usuario, nombre_huesped, documento_huesped, telefono_huesped,
                                         dia_entrada, dia_salida, n_personas, estado)
                   VALUES (".($id_usuario ? "'$id_usuario'" : "NULL").", 
                           '$nombre_huesped', '$documento_huesped', '$telefono_huesped',
                           '$dia_entrada', '$dia_salida', '$n_personas', 'Pendiente')";

    if (mysqli_query($conn, $sqlReserva)) {
        $id_reserva = mysqli_insert_id($conn);

        // Insertar habitaciones asociadas
        foreach ($habitaciones as $id_habitacion) {
            $sqlRH = "INSERT INTO reserva_habitaciones (id_reserva, id_habitacion)
                      VALUES ('$id_reserva', '$id_habitacion')";
            mysqli_query($conn, $sqlRH);
        }

        header("Location: reservas_recepcionista.php");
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
    <title>Nueva Reserva</title>
    <link rel="stylesheet" href="../../CSS/admin.css">
</head>
<body>
    <header>
        <h1>Crear Nueva Reserva</h1>
    </header>

    <main>
        <div class="form-container">
            <form method="POST">
                <!-- Tipo de huésped -->
                <label>Tipo de Huésped:</label>
                <select name="tipo_huesped" id="tipo_huesped" onchange="toggleHuespedFields(this.value)" required>
                    <option value="registrado">Registrado</option>
                    <option value="externo">Externo</option>
                </select>

                <!-- Huésped registrado -->
                <div id="registradoFields">
                    <label for="id_usuario">Seleccionar Huésped Registrado:</label>
                    <select name="id_usuario" id="id_usuario">
                        <option value="">Seleccione...</option>
                        <?php while($u = mysqli_fetch_assoc($usuariosRes)) { ?>
                            <option value="<?php echo $u['id_Usuario']; ?>">
                                <?php echo $u['nombres']." ".$u['apellidos']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <!-- Huésped externo -->
                <div id="externoFields" style="display:none;">
                    <label for="nombre_huesped">Nombre:</label>
                    <input type="text" name="nombre_huesped" id="nombre_huesped">

                    <label for="documento_huesped">Documento:</label>
                    <input type="text" name="documento_huesped" id="documento_huesped">

                    <label for="telefono_huesped">Teléfono:</label>
                    <input type="text" name="telefono_huesped" id="telefono_huesped">
                </div>

                <!-- Fechas -->
                <label for="dia_entrada">Fecha Entrada:</label>
                <input type="date" name="dia_entrada" required>

                <label for="dia_salida">Fecha Salida:</label>
                <input type="date" name="dia_salida" required>

                <!-- Número de personas -->
                <label for="n_personas">Número de Personas:</label>
                <input type="number" name="n_personas" min="1" required>

                <!-- Habitaciones -->
                <label for="habitaciones">Habitaciones:</label>
                <select name="habitaciones[]" id="habitaciones" multiple required>
                    <?php while($h = mysqli_fetch_assoc($habitacionesRes)) { ?>
                        <option value="<?php echo $h['id_habitacion']; ?>">
                            Habitación <?php echo $h['habitacion']; ?>
                        </option>
                    <?php } ?>
                </select>
                <small>Puede seleccionar varias habitaciones con CTRL + clic</small>

                <button type="submit" class="btn">Guardar Reserva</button>
                <a href="reservas_recepcionista.php" class="btn-warning">Cancelar</a>
            </form>
        </div>
    </main>

    <script>
        function toggleHuespedFields(tipo) {
            document.getElementById('registradoFields').style.display = (tipo === 'registrado') ? 'block' : 'none';
            document.getElementById('externoFields').style.display = (tipo === 'externo') ? 'block' : 'none';
        }
    </script>
</body>
</html>