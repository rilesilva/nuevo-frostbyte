<?php
// admin/index.php (Login Page)

require_once '../conexion.php';
require_once 'session.php';

$page_title = 'Login - Admin';
$error_mensaje = '';

// 1. GestiÃ³n del Logout
if (isset($_GET['logout']) && $_GET['logout'] == 'true') {
    logout();
    // Redirigir a la misma pÃ¡gina para limpiar la URL
    header('Location: index.php');
    exit();
}

// 2. Si ya estÃ¡ logueado, redirigir al dashboard
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit();
}

// 3. GestiÃ³n del envÃ­o del formulario de login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error_mensaje = "El email y la contraseÃ±a son obligatorios.";
    } else {
        $stmt = $conexion->prepare("SELECT id, email, password_hash FROM administradores WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 1) {
            $admin = $resultado->fetch_assoc();
            // Verificar la contraseÃ±a
            if (password_verify($password, $admin['password_hash'])) {
                // Ã‰xito: Regenerar sesiÃ³n y guardar datos
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_email'] = $admin['email'];
                
                // Redirigir al dashboard
                header('Location: dashboard.php');
                exit();
            } else {
                $error_mensaje = "La contraseÃ±a es incorrecta.";
            }
        } else {
            $error_mensaje = "No se encontrÃ³ un administrador con ese email.";
        }
        $stmt->close();
    }
}

$conexion->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
        }
        .login-container {
            padding: 2rem;
            border: 1px solid #ccc;
            border-radius: 10px;
            background-color: white;
            width: 350px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .login-container h1 {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .login-container input {
            width: 100%;
            padding: 10px;
            margin-bottom: 1rem;
            box-sizing: border-box;
        }
        .login-container button {
            width: 100%;
            padding: 10px;
            background-color: #021244;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .error-mensaje {
            color: red;
            text-align: center;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <h1>Acceso Administrador</h1>
        <?php if (!empty($error_mensaje)): ?>
            <p class="error-mensaje"><?php echo $error_mensaje; ?></p>
        <?php endif; ?>
        <form action="index.php" method="POST">
            <div>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($email ?? ''); ?>">
            </div>
            <div>
                <label for="password">ContraseÃ±a:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Entrar</button>
        </form>
    </div>

</body>
</html>