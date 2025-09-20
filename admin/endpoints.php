<?php
// admin/endpoints.php

require_once 'session.php';
require_login();

require_once '../conexion.php';

$page_title = 'Generador de Endpoints - Admin';
$mensaje = '';

// --- LÃ“GICA PARA GENERAR EL ARCHIVO DE ENDPOINT ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generar_endpoint'])) {
    $cliente_id = isset($_POST['cliente_id']) ? (int)$_POST['cliente_id'] : null;

    if ($cliente_id) {
        // 1. Obtener informaciÃ³n del cliente (para el nombre del archivo)
        $stmt_cliente = $conexion->prepare("SELECT token_publico FROM clientes WHERE id = ?");
        $stmt_cliente->bind_param("i", $cliente_id);
        $stmt_cliente->execute();
        $resultado_cliente = $stmt_cliente->get_result();
        $cliente_info = $resultado_cliente->fetch_assoc();
        $stmt_cliente->close();

        if ($cliente_info) {
            $token = $cliente_info['token_publico'];
            $file_path = '../endpoints/endpoint_' . $token . '.php';

            // 2. Obtener todos los sensores para este cliente
            $query_sensores = "SELECT s.id FROM sensores s JOIN cuartos_frios cf ON s.cuarto_frio_id = cf.id WHERE cf.cliente_id = ?";
            $stmt_sensores = $conexion->prepare($query_sensores);
            $stmt_sensores->bind_param("i", $cliente_id);
            $stmt_sensores->execute();
            $resultado_sensores = $stmt_sensores->get_result();
            
            $sensor_map = [];
            while ($sensor = $resultado_sensores->fetch_assoc()) {
                // El alias serÃ¡ 's_' seguido del ID del sensor. Ej: s_101, s_102
                $alias = 's_' . $sensor['id'];
                $sensor_map[$alias] = $sensor['id'];
            }
            $stmt_sensores->close();

            // 3. Generar el cÃ³digo PHP del endpoint como un string
            $php_code = "<?php\n// Endpoint autogenerado para el cliente con token: $token\n\n";
            $php_code .= "require_once '../conexion.php';\n\n";
            $php_code .= "// Mapa de alias de POST a ID de sensor\n";
            $php_code .= "\$sensor_map = " . var_export($sensor_map, true) . ";\n\n";
            $php_code .= "\$datos_recibidos = 0;\n";
            $php_code .= "foreach (\$_POST as \$alias => \$valor) {\n";
            $php_code .= "    if (array_key_exists(\$alias, \$sensor_map)) {\n";
            $php_code .= "        \$sensor_id = \$sensor_map[\$alias];\n";
            $php_code .= "        \$stmt = \$conexion->prepare(\"INSERT INTO datos_sensores (sensor_id, fecha, valor) VALUES (?, NOW(), ?)\");\n";
            $php_code .= "        \$stmt->bind_param(\"id\", \$sensor_id, \$valor);\n";
            $php_code .= "        if (\$stmt->execute()) { \$datos_recibidos++; }\n";
            $php_code .= "        \$stmt->close();\n";
            $php_code .= "    }\n";
            $php_code .= "}\n\n";
            $php_code .= "header('Content-Type: application/json');\n";
            $php_code .= "if (\$datos_recibidos > 0) {\n";
            $php_code .= "    echo json_encode(['status' => 'ok', 'message' => \"Datos recibidos: \$datos_recibidos\"]);\n";
            $php_code .= "} else {\n";
            $php_code .= "    http_response_code(400);\n";
            $php_code .= "    echo json_encode(['status' => 'error', 'message' => 'No se recibieron datos vÃ¡lidos o ningÃºn campo coincide.']);\n";
            $php_code .= "}\n\n";
            $php_code .= "\$conexion->close();\n";
            $php_code .= "?>";

            // 4. Escribir el archivo (usando rutas relativas desde la perspectiva del script)
            if (file_put_contents(dirname(__FILE__) . '/' . $file_path, $php_code)) {
                $mensaje = "<p style='color: green;'>Endpoint generado/actualizado exitosamente en: <strong>$file_path</strong></p>";

                // 5. Registrar en la base de datos
                $stmt_registro = $conexion->prepare("INSERT INTO endpoints_generados (cliente_id, ruta_archivo_php) VALUES (?, ?) ON DUPLICATE KEY UPDATE ruta_archivo_php = VALUES(ruta_archivo_php)");
                $db_path = 'endpoints/endpoint_' . $token . '.php'; // Ruta relativa desde la raÃ­z del proyecto
                $stmt_registro->bind_param("is", $cliente_id, $db_path);
                $stmt_registro->execute();
                $stmt_registro->close();

            } else {
                $mensaje = "<p style='color: red;'>Error: No se pudo escribir el archivo del endpoint. Verifica los permisos.</p>";
            }

        } else {
            $mensaje = "<p style='color: red;'>Error: No se encontrÃ³ el cliente seleccionado.</p>";
        }
    } else {
        $mensaje = "<p style='color: red;'>No se seleccionÃ³ ningÃºn cliente.</p>";
    }
}

// --- LÃ“GICA PARA LEER LOS CLIENTES (para el dropdown) ---
$clientes_dropdown = [];
$resultado_clientes = $conexion->query("SELECT id, nombre FROM clientes WHERE estado = 'activo' ORDER BY nombre ASC");
if ($resultado_clientes) {
    while ($fila = $resultado_clientes->fetch_assoc()) {
        $clientes_dropdown[] = $fila;
    }
}

// --- LÃ“GICA PARA LEER ENDPOINTS EXISTENTES ---
$endpoints_existentes = [];
$query_endpoints = "SELECT ep.id, ep.ruta_archivo_php, c.nombre AS cliente_nombre, ep.ultima_modificacion
                    FROM endpoints_generados ep
                    JOIN clientes c ON ep.cliente_id = c.id
                    ORDER BY c.nombre ASC";
$resultado_endpoints = $conexion->query($query_endpoints);
if ($resultado_endpoints) {
    while ($fila = $resultado_endpoints->fetch_assoc()) {
        $endpoints_existentes[] = $fila;
    }
}


include_once '../templates/header.php';
?>

<h1>Generador de Endpoints de Ingesta</h1>

<?php echo $mensaje; ?>

<div class="form-container" style="margin-bottom: 2rem; padding: 1rem; border: 1px solid #ccc; border-radius: 10px;">
    <h2>Generar o Actualizar Endpoint para un Cliente</h2>
    <p>Selecciona un cliente para generar su archivo .php de ingesta. Si el archivo ya existe, serÃ¡ sobreescrito con la configuraciÃ³n mÃ¡s reciente de sus sensores.</p>
    <form action="endpoints.php" method="POST">
        <input type="hidden" name="generar_endpoint" value="1">
        <div style="margin-bottom: 10px;">
            <label for="cliente_id">Cliente:</label><br>
            <select id="cliente_id" name="cliente_id" required>
                <option value="">-- Selecciona un Cliente --</option>
                <?php foreach ($clientes_dropdown as $cliente): ?>
                    <option value="<?php echo $cliente['id']; ?>"><?php echo htmlspecialchars($cliente['nombre']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit">Generar / Actualizar Endpoint</button>
    </form>
</div>

<div class="table-container">
    <h2>Endpoints Generados</h2>
    <table border="1" cellpadding="5" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Ruta del Archivo</th>
                <th>Ãšltima ModificaciÃ³n</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($endpoints_existentes)): ?>
                <tr><td colspan="3">No se han generado endpoints aÃºn.</td></tr>
            <?php else: ?>
                <?php foreach ($endpoints_existentes as $endpoint): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($endpoint['cliente_nombre']); ?></td>
                        <td><a href="../endpoints/<?php echo basename($endpoint['ruta_archivo_php']); ?>" target="_blank"><?php echo htmlspecialchars($endpoint['ruta_archivo_php']); ?></a></td>
                        <td><?php echo htmlspecialchars($endpoint['ultima_modificacion']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>


<?php
include_once '../templates/footer.php';
$conexion->close();
?>
