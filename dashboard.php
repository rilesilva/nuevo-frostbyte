<?php
// dashboard.php (PÃ¡gina PÃºblica del Cliente)

require_once 'conexion.php';

$page_title = 'Dashboard - Monitoreo';
$cards_data = [];
$error_dashboard = '';

// 1. Obtener el token de la URL
$token = $_GET['token'] ?? null;

if (!$token) {
    $error_dashboard = "Token de acceso no proporcionado. La URL no es vÃ¡lida.";
} else {
    // 2. Buscar el cliente asociado al token
    $stmt_cliente = $conexion->prepare("SELECT id, nombre FROM clientes WHERE token_publico = ? AND estado = 'activo'");
    $stmt_cliente->bind_param("s", $token);
    $stmt_cliente->execute();
    $resultado_cliente = $stmt_cliente->get_result();
    $cliente = $resultado_cliente->fetch_assoc();
    $stmt_cliente->close();

    if (!$cliente) {
        $error_dashboard = "El dashboard solicitado no existe o no estÃ¡ activo.";
    } else {
        $cliente_id = $cliente['id'];
        $page_title = $cliente['nombre']; // Personalizar el tÃ­tulo de la pÃ¡gina

        // 3. Query para obtener los datos de las cards
        // Esta query compleja obtiene el Ãºltimo dato de cada sensor principal de cada cuarto frÃ­o del cliente.
        $query = "
            SELECT 
                cf.nombre AS cuarto_nombre,
                s.id AS sensor_id,
                s.rango_normal_min, s.rango_normal_max,
                s.rango_advertencia_min, s.rango_advertencia_max,
                s.rango_critico_min, s.rango_critico_max,
                (SELECT ds.valor FROM datos_sensores ds WHERE ds.sensor_id = s.id ORDER BY ds.fecha DESC LIMIT 1) AS ultimo_valor,
                (SELECT ds.fecha FROM datos_sensores ds WHERE ds.sensor_id = s.id ORDER BY ds.fecha DESC LIMIT 1) AS ultima_fecha
            FROM cuartos_frios cf
            JOIN sensores s ON cf.id = s.cuarto_frio_id
            WHERE cf.cliente_id = ?
            -- AquÃ­ podrÃ­amos tener una lÃ³gica para seleccionar solo el sensor 'principal' de cada cuarto
            GROUP BY cf.id, s.id
            ORDER BY cf.nombre, s.orden_visual;
        ";

        $stmt_data = $conexion->prepare($query);
        $stmt_data->bind_param("i", $cliente_id);
        $stmt_data->execute();
        $resultado_data = $stmt_data->get_result();

        while ($row = $resultado_data->fetch_assoc()) {
            $color = '#E2E2E2'; // Gris por defecto (sin datos)
            $valor = $row['ultimo_valor'];

            if ($valor !== null) {
                // LÃ³gica de colores
                if (($valor >= $row['rango_critico_min'] && $valor <= $row['rango_critico_max'])) {
                    $color = '#F8CECC'; // Rojo (crÃ­tico)
                } elseif (($valor >= $row['rango_advertencia_min'] && $valor <= $row['rango_advertencia_max'])) {
                    $color = '#FFE699'; // Amarillo (advertencia)
                } else {
                    $color = '#C6E0B4'; // Verde (normal)
                }
            }

            $cards_data[] = [
                'title' => $row['cuarto_nombre'],
                'temperature' => $valor ?? 'N/A',
                'last_update' => $row['ultima_fecha'] ?? 'Nunca',
                'color' => $color
            ];
        }
        $stmt_data->close();
    }
}

$conexion->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link rel="stylesheet" href="assets/css/estilos.css">
    <style>
        body { background-color: #f0f2f5; display: block; }
        .dashboard-header { background-color: white; padding: 1rem 2rem; box-shadow: 0 2px 4px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; }
        .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 2rem; padding: 2rem; max-width: 1920px; margin: auto; }
        .error-container { text-align: center; padding: 4rem; font-size: 1.2rem; color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; border-radius: .25rem; margin: 2rem; }
    </style>
</head>
<body>

    <header class="dashboard-header">
        <div class="logo"> 
            <img src="" alt="Frostbyte Logo" style="height: 40px;">
        </div>
        <div class="date-time">
            <span><?php echo date('l, d F, Y h:i A'); ?></span>
        </div>
    </header>

    <div class="main-container">
        <?php if (!empty($error_dashboard)): ?>
            <div class="error-container">
                <h2>Error de Acceso</h2>
                <p><?php echo htmlspecialchars($error_dashboard); ?></p>
            </div>
        <?php elseif (empty($cards_data)): ?>
             <div class="error-container" style="color: #0c5460; background-color: #d1ecf1; border-color: #bee5eb;">
                <h2>Dashboard VacÃ­o</h2>
                <p>Este dashboard estÃ¡ activo pero aÃºn no tiene cuartos frÃ­os o sensores configurados.</p>
            </div>
        <?php else: ?>
            <div class="dashboard-grid">
                <?php foreach ($cards_data as $card): ?>
                    <?php 
                        $title = $card['title'];
                        $temperature = $card['temperature'];
                        $last_update = $card['last_update'];
                        $color = $card['color'];
                        include 'templates/card_template.php'; 
                    ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>