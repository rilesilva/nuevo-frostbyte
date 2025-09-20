<?php
// admin/crear_admin.php
// Herramienta de un solo uso para crear el primer administrador.
// !! IMPORTANTE: Borrar este archivo despuÃ©s de usarlo !!

require_once '../conexion.php';

// --- CONFIGURACIÃ“N DEL ADMINISTRADOR ---
// 1. Cambia el email si lo deseas.
$admin_email = 'admin@frostbyte.com';

// 2. !! CAMBIA ESTA CONTRASEÃ‘A por una contraseÃ±a fuerte y segura !!
$admin_password = 'cambiame_por_una_contraseÃ±a_segura';

// --- FIN DE LA CONFIGURACIÃ“N ---


// Verificar si el administrador ya existe
$stmt_check = $conexion->prepare("SELECT id FROM administradores WHERE email = ?");
$stmt_check->bind_param("s", $admin_email);
$stmt_check->execute();
$resultado = $stmt_check->get_result();

if ($resultado->num_rows > 0) {
    echo "<h1>Error</h1>";
    echo "<p>El administrador con el email '<strong>" . htmlspecialchars($admin_email) . "</strong>' ya existe en la base de datos.</p>";
    echo "<p style='color:red; font-weight:bold;'>Por favor, borra este archivo del servidor.</p>";
    $stmt_check->close();
    $conexion->close();
    exit;
}
$stmt_check->close();

// Generar el hash seguro de la contraseÃ±a
$password_hash = password_hash($admin_password, PASSWORD_DEFAULT);

if ($password_hash === false) {
    echo "<h1>Error</h1>";
    echo "<p>No se pudo generar el hash de la contraseÃ±a. Verifica la configuraciÃ³n de PHP.</p>";
    $conexion->close();
    exit;
}

// Insertar el nuevo administrador en la base de datos
$stmt_insert = $conexion->prepare("INSERT INTO administradores (email, password_hash) VALUES (?, ?)");
$stmt_insert->bind_param("ss", $admin_email, $password_hash);

if ($stmt_insert->execute()) {
    echo "<h1>Ã‰xito</h1>";
    echo "<p>El usuario administrador '<strong>" . htmlspecialchars($admin_email) . "</strong>' ha sido creado exitosamente.</p>";
    echo "<p>Ya puedes iniciar sesiÃ³n en la pÃ¡gina de login.</p>";
    echo "<p style='color:red; font-weight:bold;'>Ahora, por favor, borra este archivo (`crear_admin.php`) del servidor.</p>";
} else {
    echo "<h1>Error</h1>";
    echo "<p>No se pudo crear el usuario administrador: " . $stmt_insert->error . "</p>";
}

$stmt_insert->close();
$conexion->close();

?>
