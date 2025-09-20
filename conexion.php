<?php
// conexion.php

// 1. ConfiguraciÃ³n de la Zona Horaria
date_default_timezone_set('America/Bogota');

// 2. Credenciales de la Base de Datos
// (Obtenidas de la informaciÃ³n proporcionada por el usuario)
define('DB_HOST', 'n8nfrostbyte_mysql_nuevo_frostbyte');
define('DB_PORT', '3306');
define('DB_NAME', 'frostbyte');
define('DB_USER', 'frostbyte');
define('DB_PASSWORD', 'Isabelpizarro74+');

// 3. CreaciÃ³n de la ConexiÃ³n con MySQLi

// Se combina host y puerto para la conexiÃ³n
$host_con_puerto = DB_HOST . ':' . DB_PORT;

$conexion = new mysqli($host_con_puerto, DB_USER, DB_PASSWORD, DB_NAME);

// 4. VerificaciÃ³n de la ConexiÃ³n
if ($conexion->connect_error) {
    // En un entorno de producciÃ³n, no deberÃ­as mostrar errores detallados.
    // PodrÃ­as registrar el error en un archivo de log.
    die("Error de ConexiÃ³n: No se pudo conectar a la base de datos. Por favor, contacta al administrador.");
}

// 5. Asegurar el conjunto de caracteres a UTF-8
if (!$conexion->set_charset("utf8")) {
    // Manejar el error si no se puede establecer el charset
    // printf("Error cargando el conjunto de caracteres utf8: %s\n", $conexion->error);
} else {
    // printf("Conjunto de caracteres actual: %s\n", $conexion->character_set_name());
}

// El objeto $conexion ya estÃ¡ listo para ser usado en otros scripts.
// Ejemplo de cÃ³mo incluir este archivo:
// require_once 'conexion.php';

?>
