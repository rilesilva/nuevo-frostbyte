<?php
// admin/clientes.php

require_once 'session.php';
require_login();

// Incluir el archivo de conexiÃ³n
require_once '../conexion.php';

$page_title = 'GestiÃ³n de Clientes - Admin';
$mensaje = '';

// --- LÃ“GICA PARA CREAR UN NUEVO CLIENTE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_cliente'])) {
    $nombre = $_POST['nombre'] ?? '';
    $email_referencia = $_POST['email_referencia'] ?? '';
    $observaciones = $_POST['observaciones'] ?? '';

    if (!empty($nombre)) {
        // Generar un token pÃºblico Ãºnico
        $token_publico = bin2hex(random_bytes(16));

        // Preparar la consulta para evitar inyecciÃ³n SQL
        $stmt = $conexion->prepare("INSERT INTO clientes (nombre, email_referencia, observaciones, token_publico) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nombre, $email_referencia, $observaciones, $token_publico);

        if ($stmt->execute()) {
            $mensaje = "<p style='color: green;'>Cliente creado exitosamente.</p>";
        } else {
            $mensaje = "<p style='color: red;'>Error al crear el cliente: " . $stmt->error . "</p>";
        }
        $stmt->close();
    } else {
        $mensaje = "<p style='color: red;'>El nombre del cliente es obligatorio.</p>";
    }
}

// --- LÃ“GICA PARA LEER LOS CLIENTES EXISTENTES ---
$clientes = [];
$resultado = $conexion->query("SELECT id, nombre, token_publico, estado, fecha_creacion FROM clientes ORDER BY fecha_creacion DESC");
if ($resultado) {
    while ($fila = $resultado->fetch_assoc()) {
        $clientes[] = $fila;
    }
}

// Incluir la cabecera de la pÃ¡gina
include_once '../templates/header.php';

?>

<h1>GestiÃ³n de Clientes</h1>

<?php echo $mensaje; // Muestra mensajes de Ã©xito o error ?>

<div class="form-container" style="margin-bottom: 2rem; padding: 1rem; border: 1px solid #ccc; border-radius: 10px;">
    <h2>Crear Nuevo Cliente</h2>
    <form action="clientes.php" method="POST">
        <input type="hidden" name="crear_cliente" value="1">
        <div style="margin-bottom: 10px;">
            <label for="nombre">Nombre del Cliente:</label><br>
            <input type="text" id="nombre" name="nombre" required style="width: 300px;">
        </div>
        <div style="margin-bottom: 10px;">
            <label for="email_referencia">Email de Referencia:</label><br>
            <input type="email" id="email_referencia" name="email_referencia" style="width: 300px;">
        </div>
        <div style="margin-bottom: 10px;">
            <label for="observaciones">Observaciones:</label><br>
            <textarea id="observaciones" name="observaciones" rows="3" style="width: 300px;"></textarea>
        </div>
        <button type="submit">Crear Cliente</button>
    </form>
</div>

<div class="table-container">
    <h2>Listado de Clientes</h2>
    <table border="1" cellpadding="5" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Token PÃºblico</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($clientes)): ?>
                <tr>
                    <td colspan="5">No hay clientes registrados aÃºn.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($clientes as $cliente): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($cliente['id']); ?></td>
                        <td><?php echo htmlspecialchars($cliente['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($cliente['token_publico']); ?></td>
                        <td><?php echo htmlspecialchars($cliente['estado']); ?></td>
                        <td>
                            <a href="#">Editar</a> |
                            <a href="cuartos_frios.php?cliente_id=<?php echo $cliente['id']; ?>">Asignar Cuartos</a> |
                            <a href="../dashboard.php?token=<?php echo $cliente['token_publico']; ?>" target="_blank">Ver Dashboard</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php

include_once '../templates/footer.php';

// Cerrar la conexiÃ³n al final del script
$conexion->close();

?>