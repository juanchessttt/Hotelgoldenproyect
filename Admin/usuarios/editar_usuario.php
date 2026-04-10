<?php
include '../../CONEX/db_connect.php';
session_start();

if (isset($_GET['id_usuario'])) {
    $id_usuario = $_GET['id_usuario'];

    // Consultar datos del usuario
    $query = "SELECT u.*, td.tipoDocumento, c.ciudad, r.rol AS nombreRol
              FROM usuario u
              INNER JOIN TipoDocumento td ON u.id_TipoDocumento = td.id_TipoDocumento
              INNER JOIN Ciudad c ON u.id_Ciudad = c.id_Ciudad
              INNER JOIN usuariorol ur ON u.id_Usuario = ur.id_usuario
              INNER JOIN Rol r ON ur.id_rol = r.id_Rol
              WHERE u.id_Usuario = $id_usuario";

    $resultado = mysqli_query($conn, $query);
    $usuario = mysqli_fetch_assoc($resultado);

    // Si se envía el formulario
    if (isset($_POST['actualizar'])) {
        $nombres       = $_POST['nombres'];
        $apellidos     = $_POST['apellidos'];
        $tipoDocumento = $_POST['id_tipoDocumento'];
        $nroDocumento  = $_POST['nro_Documento'];
        $ciudad        = $_POST['id_Ciudad'];
        $email         = $_POST['email'];
        $rol           = $_POST['rol'];

        // Actualizar datos en usuario
        $sqlUsuario = "UPDATE usuario 
                       SET nombres='$nombres', apellidos='$apellidos', id_TipoDocumento='$tipoDocumento',
                           n_Documento='$nroDocumento', id_Ciudad='$ciudad', email='$email'
                       WHERE id_Usuario=$id_usuario";
        mysqli_query($conn, $sqlUsuario);

        // Actualizar rol
        $consultaRol = mysqli_query($conn, "SELECT id_Rol FROM Rol WHERE rol='$rol' LIMIT 1");
        $rolData = mysqli_fetch_assoc($consultaRol);
        $id_rol = $rolData['id_Rol'];

        $sqlRol = "UPDATE usuariorol SET id_rol='$id_rol' WHERE id_usuario=$id_usuario";
        mysqli_query($conn, $sqlRol);

        header("Location: usuarios_Admin.php");
        exit();
    }
} else {
    echo "ID de usuario no especificado.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="../../CSS/admin.css">
</head>
<body>
    <header>
        <h1>Editar Usuario</h1>
    </header>

    <main>
        <div class="form-container">
            <form method="POST">
                <label for="nombres">Nombres</label>
                <input type="text" id="nombres" name="nombres" value="<?php echo $usuario['nombres']; ?>" required>

                <label for="apellidos">Apellidos</label>
                <input type="text" id="apellidos" name="apellidos" value="<?php echo $usuario['apellidos']; ?>" required>

                <label for="tipoDocumento">Tipo de Documento</label>
                <select id="tipoDocumento" name="id_tipoDocumento" required>
                    <option value="1" <?php if($usuario['id_TipoDocumento']==1) echo "selected"; ?>>Cédula</option>
                    <option value="2" <?php if($usuario['id_TipoDocumento']==2) echo "selected"; ?>>Pasaporte</option>
                    <option value="3" <?php if($usuario['id_TipoDocumento']==3) echo "selected"; ?>>Tarjeta de Identidad</option>
                </select>

                <label for="nroDocumento">Número de Documento</label>
                <input type="text" id="nroDocumento" name="nro_Documento" value="<?php echo $usuario['n_Documento']; ?>" required>

                <label for="ciudad">Ciudad</label>
                <select id="ciudad" name="id_Ciudad" required>
                    <option value="1" <?php if($usuario['id_Ciudad']==1) echo "selected"; ?>>Manizales</option>
                    <option value="2" <?php if($usuario['id_Ciudad']==2) echo "selected"; ?>>La Dorada</option>
                    <option value="3" <?php if($usuario['id_Ciudad']==3) echo "selected"; ?>>Bogotá</option>
                </select>

                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" value="<?php echo $usuario['email']; ?>" required>

                <label for="rol">Rol</label>
                <select id="rol" name="rol" required>
                    <option value="Admin" <?php if($usuario['nombreRol']=="Admin") echo "selected"; ?>>Administrador</option>
                    <option value="Recepcionista" <?php if($usuario['nombreRol']=="Recepcionista") echo "selected"; ?>>Recepcionista</option>
                    <option value="Huesped" <?php if($usuario['nombreRol']=="Huesped") echo "selected"; ?>>Huésped</option>
                </select>

                <button type="submit" name="actualizar" class="btn">Guardar Cambios</button>
                <a href="usuarios_Admin.php" class="btn-warning">Cancelar</a>
            </form>
        </div>
    </main>
</body>
</html>