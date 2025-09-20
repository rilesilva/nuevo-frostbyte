-- Script para crear la estructura de la base de datos 'frostbyte'
-- Versión 2, basada en el documento de arquitectura.

-- Tabla para los administradores de la plataforma
CREATE TABLE `administradores` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `fecha_creacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla para los clientes (empresas que contratan el servicio)
CREATE TABLE `clientes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(255) NOT NULL,
  `email_referencia` VARCHAR(255),
  `token_publico` VARCHAR(100) NOT NULL UNIQUE,
  `estado` ENUM('activo', 'inactivo') DEFAULT 'activo',
  `observaciones` TEXT,
  `fecha_creacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla para los cuartos fríos, asociados a un cliente
CREATE TABLE `cuartos_frios` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `cliente_id` INT NOT NULL,
  `nombre` VARCHAR(255) NOT NULL,
  `tipo_aplicacion` VARCHAR(100),
  `ubicacion` VARCHAR(255),
  `observaciones` TEXT,
  `estado` ENUM('activo', 'inactivo', 'mantenimiento') DEFAULT 'activo',
  `fecha_creacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`cliente_id`) REFERENCES `clientes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla para los sensores, asociados a un cuarto frío
CREATE TABLE `sensores` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `cuarto_frio_id` INT NOT NULL,
  `nombre` VARCHAR(100) NOT NULL,
  `tipo_variable` VARCHAR(50) NOT NULL COMMENT 'Ej: Temperatura, Humedad, Corriente',
  `unidad_medida` VARCHAR(20) COMMENT 'Ej: °C, %, A',
  `precision_decimales` TINYINT DEFAULT 2,
  `orden_visual` INT DEFAULT 0,
  `rango_normal_min` DECIMAL(10, 2),
  `rango_normal_max` DECIMAL(10, 2),
  `rango_advertencia_min` DECIMAL(10, 2),
  `rango_advertencia_max` DECIMAL(10, 2),
  `rango_critico_min` DECIMAL(10, 2),
  `rango_critico_max` DECIMAL(10, 2),
  `estado` ENUM('activo', 'inactivo') DEFAULT 'activo',
  FOREIGN KEY (`cuarto_frio_id`) REFERENCES `cuartos_frios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla central para almacenar todos los datos recibidos de los sensores
CREATE TABLE `datos_sensores` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `sensor_id` INT NOT NULL,
  `fecha` TIMESTAMP NOT NULL,
  `valor` DECIMAL(10, 2) NOT NULL,
  `origen` VARCHAR(50),
  FOREIGN KEY (`sensor_id`) REFERENCES `sensores`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Índices para optimizar las consultas de datos de sensores
CREATE INDEX `idx_sensor_fecha_desc` ON `datos_sensores` (`sensor_id`, `fecha` DESC);
CREATE INDEX `idx_fecha` ON `datos_sensores` (`fecha`);

-- Tabla para registrar los archivos de endpoint generados para cada cliente
CREATE TABLE `endpoints_generados` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `cliente_id` INT NOT NULL,
  `ruta_archivo_php` VARCHAR(255) NOT NULL,
  `ultima_modificacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`cliente_id`) REFERENCES `clientes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Opcional: Insertar un administrador por defecto para poder iniciar sesión.
-- Recuerda cambiar 'tu_email@dominio.com' y 'tu_contraseña_segura'.
-- La contraseña se guarda con hash. En la Fase 3 crearemos un script para generar este hash.
-- INSERT INTO `administradores` (`email`, `password_hash`) VALUES ('admin@frostbyte.com', '$2y$10$...');
