<?php
include '../../CONEX/db_connect.php';
session_start();

// Filtros
$filtroRol = isset($_GET['rol']) ? $_GET['rol'] : '';
$filtroNombre = isset($_GET['nombre']) ? $_GET['nombre'] : '';

$query = "SELECT u.id_Usuario, u.nombres, u.apellidos, td.tipoDocumento, u.n_Documento, 
                 c.ciudad, u.email, r.rol AS nombreRol
          FROM usuario u
          INNER JOIN TipoDocumento td ON u.id_TipoDocumento = td.id_TipoDocumento
          INNER JOIN Ciudad c ON u.id_Ciudad = c.id_Ciudad
          INNER JOIN usuariorol ur ON u.id_Usuario = ur.id_usuario
          INNER JOIN Rol r ON ur.id_rol = r.id_Rol
          WHERE 1=1";

if ($filtroRol != '') {
    $query .= " AND r.rol='$filtroRol'";
}
if ($filtroNombre != '') {
    $query .= " AND u.nombres LIKE '%$filtroNombre%'";
}

$resultado = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios</title>
    <link rel="stylesheet" href="../../CSS/admin.css">
</head>
<body>
    <header>
        <h1>Gestión de Usuarios</h1>
        <nav>
            <a href="../../dashboard/dashboard_admin.php" class="btn">Volver Inicio</a>
            <a href="nuevo_usuario.php" class="btn">Ingresar Nuevo Usuario</a>
            <a href="../../PHP/logout.php" class="btn-logout">Cerrar Sesión</a>
        </nav>
    </header>

    <main>
        <!-- Filtros -->
        <form method="GET" class="form-container">
            <label for="rol">Filtrar por Rol:</label>
            <select name="rol" id="rol">
                <option value="">Todos</option>
                <option value="Admin" <?php if($filtroRol=="Admin") echo "selected"; ?>>Administrador</option>
                <option value="Recepcionista" <?php if($filtroRol=="Recepcionista") echo "selected"; ?>>Recepcionista</option>
                <option value="Huesped" <?php if($filtroRol=="Huesped") echo "selected"; ?>>Huésped</option>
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
                    <th>Nombres</th>
                    <th>Apellidos</th>
                    <th>Tipo Documento</th>
                    <th>Número Documento</th>
                    <th>Ciudad</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($resultado)) { ?>
                <tr>
                    <td><?php echo $row['id_Usuario']; ?></td>
                    <td><?php echo $row['nombres']; ?></td>
                    <td><?php echo $row['apellidos']; ?></td>
                    <td><?php echo $row['tipoDocumento']; ?></td>
                    <td><?php echo $row['n_Documento']; ?></td>
                    <td><?php echo $row['ciudad']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td>
                        <form method="POST" action="actualizar_rol.php" class="estado-form">
                            <input type="hidden" name="id_usuario" value="<?php echo $row['id_Usuario']; ?>">
                            <select name="rol">
                                <option value="Admin" <?php if($row['nombreRol']=="Admin") echo "selected"; ?>>Administrador</option>
                                <option value="Recepcionista" <?php if($row['nombreRol']=="Recepcionista") echo "selected"; ?>>Recepcionista</option>
                                <option value="Huesped" <?php if($row['nombreRol']=="Huesped") echo "selected"; ?>>Huésped</option>
                            </select>
                            <button type="submit">Actualizar</button>
                        </form>
                    </td>
                    <td>
                        <a href="editar_usuario.php?id_usuario=<?php echo $row['id_Usuario']; ?>" class="btn-warning">Editar</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </main>
</body>
</html>