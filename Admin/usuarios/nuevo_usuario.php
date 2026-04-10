<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Usuario</title>
    <link rel="stylesheet" href="../../CSS/admin.css">
</head>
<body>
    <header>
        <h1>Registrar Nuevo Usuario</h1>
    </header>

    <main>
        <div class="form-container">
            <form method="POST" action="insertar_usuario.php">
                <!-- Nombres -->
                <label for="nombres">Nombres</label>
                <input type="text" id="nombres" name="nombres" required>

                <!-- Apellidos -->
                <label for="apellidos">Apellidos</label>
                <input type="text" id="apellidos" name="apellidos" required>

                <!-- Tipo de Documento -->
                <label for="tipoDocumento">Tipo de Documento</label>
                <select id="tipoDocumento" name="id_tipoDocumento" required>
                    <option value="">Seleccione...</option>
                    <option value="1">Cédula</option>
                    <option value="2">Pasaporte</option>
                    <option value="3">Tarjeta de Identidad</option>
                </select>

                <!-- Número de Documento -->
                <label for="nroDocumento">Número de Documento</label>
                <input type="text" id="nroDocumento" name="nro_Documento" required>

                <!-- Ciudad -->
                <label for="ciudad">Ciudad</label>
                <select id="ciudad" name="id_Ciudad" required>
                    <option value="">Seleccione...</option>
                    <option value="1">Manizales</option>
                    <option value="2">La Dorada</option>
                    <option value="3">Bogotá</option>
                </select>

                <!-- Email -->
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" required>

                <!-- Contraseña -->
                <label for="contraseña">Contraseña</label>
                <input type="password" id="contraseña" name="contraseña" required>

                <!-- Rol -->
                <label for="rol">Rol</label>
                <select id="rol" name="rol" required>
                    <option value="Admin">Administrador</option>
                    <option value="Recepcionista">Recepcionista</option>
                    <option value="Huésped">Huésped</option>
                </select>

                <button type="submit" class="btn">Guardar Usuario</button>
                <a href="usuarios_Admin.php" class="btn-warning">Cancelar</a>
            </form>
        </div>
    </main>
</body>
</html>