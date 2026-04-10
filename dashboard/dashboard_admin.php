<?php
session_start();
if ($_SESSION['rol'] != "Admin") {
    header("Location: PHP/login.php");
    exit();
}
//include("includes/header.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrador</title>
    <link rel="stylesheet" href="css/admin.css">
    <style>
        body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 0;
}
.inicio1{
    width: 100%;
    height: 500px;
    border-radius: 20px;
}
h1 {
    text-align: center;
    margin: 30px 0;
    color: #2c3e50;
    font-weight: bold;
    letter-spacing: 1px;
}

/* Estilo general del menú */
.dashboard-menu {
    background: linear-gradient(135deg, #2c3e50, #34495e);
    padding: 15px 0;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.dashboard-menu ul {
    list-style: none;
    display: flex;
    justify-content: center;
    margin: 0;
    padding: 0;
}

.dashboard-menu li {
    margin: 0 20px;
}

.dashboard-menu a {
    text-decoration: none;
    color: #ecf0f1;
    font-weight: 600;
    font-size: 16px;
    padding: 10px 15px;
    border-radius: 8px;
    transition: all 0.3s ease;
}

/* Hover elegante */
.dashboard-menu a:hover {
    background: #1abc9c;
    color: #fff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    transform: translateY(-2px);
}

/* Animación activa */
.dashboard-menu a:active {
    background: #16a085;
    transform: scale(0.95);
}
    </style>
</head>
<body>
             <div class="imagenes123">
            <img class="inicio1" src="../IMAGENES/img1.jpg" alt="">
        </div>
    <h1>Bienvenido Administrador</h1>
    <nav class="dashboard-menu">

        <ul>
            <li><a href="../Admin/habitaciones/habitaciones_Admin.php">Gestión de Habitaciones</a></li>
            <li><a href="../Admin/inventarios/inventario_admin.php">Inventario</a></li>
            <li><a href="../Admin/usuarios/usuarios_admin.php">Gestión de Usuarios</a></li>
            <li><a href="admin/facturas.php">Facturas</a></li>
            <li><a href="recepcionista/reservas.php">Reservas</a></li>
            <li><a href="../PHP/logout.php">Cerrar Sesión</a></li>
        </ul>
    </nav>
</body>
</html>

<?php// include("includes/footer.php"); ?>