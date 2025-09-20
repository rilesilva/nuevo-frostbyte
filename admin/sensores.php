<?php
// admin/sensores.php

require_once 'session.php';
require_login();

require_once '../conexion.php';

$page_title = 'GestiÃ³n de Sensores - Admin';
$mensaje = '';

// Obtener el ID del cuarto frÃ­o seleccionado (si existe)
$cuarto_frio_id_seleccionado = isset($_GET['cuarto_frio_id']) ? (int)$_GET['cuarto_frio_id'] : null;

// --- LÃ“GICA PARA CREAR UN NUEVO SENSOR ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_sensor'])) {
    // ValidaciÃ³n de datos (simplificada)
    $cuarto_frio_id = $_POST['cuarto_frio_id'];
    $nombre = $_POST['nombre'];
    $tipo_variable = $_POST['tipo_variable'];
    // ... (recoger todos los demÃ¡s campos del formulario)

    $stmt = $conexion->prepare("INSERT INTO sensores (cuarto_frio_id, nombre, tipo_variable) VALUES (?, ?, ?)"); // AÃ±adir mÃ¡s campos segÃºn se recojan
    $stmt->bind_param("iss", $cuarto_frio_id, $nombre, $tipo_variable);
    
    if ($stmt->execute()) {
        $mensaje = "<p style='color: green;'>Sensor aÃ±adido exitosamente.</p>";
        // Actualizar el ID seleccionado para recargar la pÃ¡gina correctamente
        $cuarto_frio_id_seleccionado = $cuarto_frio_id;
    } else {
        $mensaje = "<p style='color: red;'>Error al aÃ±adir el sensor: " . $stmt->error . "</p>";
    }
    $stmt->close();
}

// --- LÃ“GICA DE LECTURA ---
// Leer todos los cuartos frÃ­os para el menÃº desplegable
$cuartos_frios_dropdown = [];
$resultado_cuartos = $conexion->query("SELECT id, nombre FROM cuartos_frios ORDER BY nombre ASC");
if ($resultado_cuartos) {
    while ($fila = $resultado_cuartos->fetch_assoc()) {
        $cuartos_frios_dropdown[] = $fila;
    }
}

// Leer los sensores del cuarto frÃ­o seleccionado
$sensores_existentes = [];
if ($cuarto_frio_id_seleccionado) {
    $stmt_sensores = $conexion->prepare("SELECT * FROM sensores WHERE cuarto_frio_id = ? ORDER BY orden_visual ASC");
    $stmt_sensores->bind_param("i", $cuarto_frio_id_seleccionado);
    $stmt_sensores->execute();
    $resultado_sensores = $stmt_sensores->get_result();
    if ($resultado_sensores) {
        while ($fila = $resultado_sensores->fetch_assoc()) {
            $sensores_existentes[] = $fila;
        }
    }
    $stmt_sensores->close();
}

include_once '../templates/header.php';
?>

<h1>GestiÃ³n de Sensores</h1>

<?php echo $mensaje; ?>

<div class="selector-container" style="margin-bottom: 2rem;">
    <form action="sensores.php" method="GET">
        <label for="cuarto_frio_id">Selecciona un Cuarto FrÃ­o para gestionar sus sensores:</label><br>
        <select id="cuarto_frio_id" name="cuarto_frio_id" onchange="this.form.submit()">
            <option value="">-- Elige un cuarto frÃ­o --</option>
            <?php foreach ($cuartos_frios_dropdown as $cuarto): ?>
                <option value="<?php echo $cuarto['id']; ?>" <?php echo ($cuarto_frio_id_seleccionado == $cuarto['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cuarto['nombre']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<?php if ($cuarto_frio_id_seleccionado): ?>
    <hr>
    <div class="form-container" style="margin-bottom: 2rem; padding: 1rem; border: 1px solid #ccc; border-radius: 10px;">
        <h2>AÃ±adir Nuevo Sensor</h2>
        <form action="sensores.php?cuarto_frio_id=<?php echo $cuarto_frio_id_seleccionado; ?>" method="POST">
            <input type="hidden" name="crear_sensor" value="1">
            <input type="hidden" name="cuarto_frio_id" value="<?php echo $cuarto_frio_id_seleccionado; ?>">
            
            <div style="margin-bottom: 10px;">
                <label>Nombre del Sensor:</label><br>
                <input type="text" name="nombre" required placeholder="Ej: Temp. Puerta">
            </div>
            <div style="margin-bottom: 10px;">
                <label>Tipo de Variable:</label><br>
                <input type="text" name="tipo_variable" required placeholder="Ej: Temperatura">
            </div>
            <!-- AquÃ­ irÃ­an todos los campos de rangos, etc. -->
            
            <button type="submit">Guardar Sensor</button>
        </form>
    </div>

    <div class="table-container">
        <h2>Sensores Existentes</h2>
        <table border="1" cellpadding="5" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Tipo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($sensores_existentes)): ?>
                    <tr><td colspan="4">Este cuarto frÃ­o aÃºn no tiene sensores definidos.</td></tr>
                <?php else: ?>
                    <?php foreach ($sensores_existentes as $sensor): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($sensor['id']); ?></td>
                            <td><?php echo htmlspecialchars($sensor['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($sensor['tipo_variable']); ?></td>
                            <td><a href="#">Editar</a> | <a href="#">Eliminar</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php
include_once '../templates/footer.php';
$conexion->close();
?>
