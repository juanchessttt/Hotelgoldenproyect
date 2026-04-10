<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Ítem de Inventario</title>
    <link rel="stylesheet" href="../../CSS/admin.css">
</head>
<body>
    <header>
        <h1>Registrar Nuevo Ítem</h1>
    </header>

    <main>
        <div class="form-container">
            <form method="POST" action="insertar_inventario.php">
                <label for="nombre">Nombre del Ítem</label>
                <input type="text" id="nombre" name="nombre" required>

                <label for="cantidad">Referencia</label>
                <input type="text" id="referencia" name="referencia" required>

                <label for="estado">Estado</label>
                <select id="estado" name="estado" required>
                    <option value="Bueno">Bueno</option>
                    <option value="Deteriorado">Deteriorado</option>
                    <option value="En reparación">En reparación</option>
                </select>

                <button type="submit" class="btn">Guardar Ítem</button>
                <a href="inventario_Admin.php" class="btn-warning">Cancelar</a>
            </form>
        </div>
    </main>
</body>
</html>