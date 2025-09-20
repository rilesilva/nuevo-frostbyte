<?php
// header.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Monitoreo de Frío'; ?></title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
    <style>
        /* Estilos adicionales para el layout del admin */
        body {
            display: block;
            height: auto;
        }
        .admin-nav {
            background-color: #021244;
            padding: 1rem;
            color: white;
        }
        .admin-nav a {
            color: white;
            margin: 0 15px;
            text-decoration: none;
        }
        .admin-nav a:hover {
            text-decoration: underline;
        }
        .main-content {
            padding: 2rem;
        }
    </style>
</head>
<body>

<header class="admin-nav">
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="clientes.php">Clientes</a>
        <a href="cuartos_frios.php">Cuartos FrÃ­os</a>
        <a href="sensores.php">Sensores</a>
        <a href="endpoints.php">Endpoints</a>
        <a href="index.php?logout=true" style="float: right;">Cerrar Sesión</a>
    </nav>
</header>

<main class="main-content">
