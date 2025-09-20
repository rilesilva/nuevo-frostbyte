<?php
// admin/cuartos_frios.php

require_once 'session.php';
require_login();

require_once '../conexion.php';

$page_title = 'GestiÃ³n de Cuartos FrÃ­os - Admin';
$mensaje = '';

// --- LÃ“GICA PARA CREAR UN NUEVO CUARTO FRÃ O ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_cuarto'])) {
    $cliente_id = $_POST['cliente_id'] ?? null;
    $nombre = $_POST['nombre'] ?? '';
    $tipo_aplicacion = $_POST['tipo_aplicacion'] ?? '';
    $observaciones = $_POST['observaciones'] ?? '';

    if (!empty($nombre) && !empty($cliente_id)) {
        $stmt = $conexion->prepare("INSERT INTO cuartos_frios (cliente_id, nombre, tipo_aplicacion, observaciones) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $cliente_id, $nombre, $tipo_aplicacion, $observaciones);

        if ($stmt->execute()) {
            $mensaje = "<p style='color: green;'>Cuarto frÃ­o creado y asignado exitosamente.</p>";
        } else {
            $mensaje = "<p style='color: red;'>Error al crear el cuarto frÃ­o: " . $stmt->error . "</p>";
        }
        $stmt->close();
    } else {
        $mensaje = "<p style='color: red;'>El nombre y el cliente asociado son obligatorios.</p>";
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

// --- LÃ“GICA PARA LEER LOS CUARTOS FRÃ OS EXISTENTES ---
$cuartos_frios = [];
$query_cuartos = "SELECT cf.id, cf.nombre, cf.estado, c.nombre AS cliente_nombre 
                  FROM cuartos_frios cf
                  JOIN clientes c ON cf.cliente_id = c.id
                  ORDER BY c.nombre, cf.nombre ASC";
$resultado_cuartos = $conexion->query($query_cuartos);
if ($resultado_cuartos) {
    while ($fila = $resultado_cuartos->fetch_assoc()) {
        $cuartos_frios[] = $fila;
    }
}

include_once '../templates/header.php';
?>

<h1>GestiÃ³n de Cuartos FrÃ­os</h1>

<?php echo $mensaje; ?>

<div class="form-container" style="margin-bottom: 2rem; padding: 1rem; border: 1px solid #ccc; border-radius: 10px;">
    <h2>Crear y Asignar Nuevo Cuarto FrÃ­o</h2>
    <form action="cuartos_frios.php" method="POST">
        <input type="hidden" name="crear_cuarto" value="1">
        <div style="margin-bottom: 10px;">
            <label for="cliente_id">Asociar al Cliente:</label><br>
            <select id="cliente_id" name="cliente_id" required>
                <option value="">-- Selecciona un Cliente --</option>
                <?php foreach ($clientes_dropdown as $cliente): ?>
                    <option value="<?php echo $cliente['id']; ?>"><?php echo htmlspecialchars($cliente['nombre']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="margin-bottom: 10px;">
            <label for="nombre">Nombre del Cuarto FrÃ­o:</label><br>
            <input type="text" id="nombre" name="nombre" required style="width: 300px;">
        </div>
        <div style="margin-bottom: 10px;">
            <label for="tipo_aplicacion">Tipo de AplicaciÃ³n:</label><br>
            <input type="text" id="tipo_aplicacion" name="tipo_aplicacion" style="width: 300px;" placeholder="Ej. CongelaciÃ³n, RefrigeraciÃ³n">
        </div>
        <div style="margin-bottom: 10px;">
            <label for="observaciones">Observaciones:</label><br>
            <textarea id="observaciones" name="observaciones" rows="3" style="width: 300px;"></textarea>
        </div>
        <button type="submit">Crear Cuarto FrÃ­o</button>
    </form>
</div>

<div class="table-container">
    <h2>Listado de Cuartos FrÃ­os</h2>
    <table border="1" cellpadding="5" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Cliente Asociado</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($cuartos_frios)): ?>
                <tr>
                    <td colspan="5">No hay cuartos frÃ­os registrados.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($cuartos_frios as $cuarto): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($cuarto['id']); ?></td>
                        <td><?php echo htmlspecialchars($cuarto['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($cuarto['cliente_nombre']); ?></td>
                        <td><?php echo htmlspecialchars($cuarto['estado']); ?></td>
                        <td>
                            <a href="#">Editar</a> |
                            <a href="#">Definir Sensores</a>
                        </td>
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