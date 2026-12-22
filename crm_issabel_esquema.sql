-- CRM académico integrado con Issabel. Estructura verificada en MariaDB 10.3.39.
-- Crear únicamente en una instancia de pruebas, en una base vacía.
-- No incluye registros ni credenciales. La vista toma el ejecutor como definidor.
SET NAMES utf8mb4;

CREATE DATABASE crm_issabel_demo
  CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE crm_issabel_demo;

CREATE TABLE `agentes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `codigo_agente` varchar(50) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `extension` varchar(20) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo_agente` (`codigo_agente`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `especialidades` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `activa` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre` (`nombre`),
  KEY `idx_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `medicos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `especialidad_id` int(11) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_nombre` (`nombre`),
  KEY `especialidad_id` (`especialidad_id`),
  CONSTRAINT `medicos_ibfk_1` FOREIGN KEY (`especialidad_id`)
    REFERENCES `especialidades` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `sedes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `activa` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `pacientes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tipo_documento` varchar(20) NOT NULL,
  `documento_identificacion` varchar(30) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `genero` enum('M','F','O') DEFAULT 'O',
  `telefono_principal` varchar(20) NOT NULL,
  `telefono_adicional` varchar(20) DEFAULT NULL,
  `ciudad` varchar(100) DEFAULT 'CIUDAD DE PRUEBA 1',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `documento_identificacion` (`documento_identificacion`),
  KEY `idx_nombre` (`nombre`),
  KEY `idx_telefono` (`telefono_principal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `llamadas_pacientes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `paciente_id` int(11) DEFAULT NULL,
  `telefono` varchar(20) NOT NULL,
  `llamada_id` varchar(50) NOT NULL,
  `agente` varchar(50) DEFAULT NULL,
  `fecha_llamada` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` varchar(20) DEFAULT 'ATENDIDA',
  `observaciones` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `llamada_id` (`llamada_id`),
  KEY `idx_paciente` (`paciente_id`),
  KEY `idx_llamada` (`llamada_id`),
  CONSTRAINT `llamadas_pacientes_ibfk_1` FOREIGN KEY (`paciente_id`)
    REFERENCES `pacientes` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `campañas_registros` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tipo_documento` varchar(20) NOT NULL,
  `documento_identificacion` varchar(30) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `genero` enum('M','F','O') DEFAULT 'O',
  `telefono` varchar(20) NOT NULL,
  `telefono_adicional` varchar(20) DEFAULT NULL,
  `fecha_asignacion_cita` date DEFAULT NULL,
  `hora_asignacion_cita` time DEFAULT NULL,
  `especialidad` varchar(100) DEFAULT NULL,
  `medico` varchar(100) DEFAULT NULL,
  `sede` varchar(100) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `llamada_id` varchar(50) DEFAULT NULL,
  `agente` varchar(50) DEFAULT NULL,
  `paciente_id` int(11) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `tipificacion` varchar(100) DEFAULT NULL,
  `cita_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_telefono` (`telefono`),
  KEY `idx_documento` (`documento_identificacion`),
  KEY `idx_paciente` (`paciente_id`),
  KEY `idx_tipificacion` (`tipificacion`),
  KEY `idx_cita_id` (`cita_id`),
  CONSTRAINT `campañas_registros_ibfk_1` FOREIGN KEY (`paciente_id`)
    REFERENCES `pacientes` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `historial_citas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `paciente_id` int(11) NOT NULL,
  `fecha_asignacion_cita` date NOT NULL,
  `hora_asignacion_cita` time NOT NULL,
  `especialidad` varchar(100) NOT NULL,
  `medico` varchar(100) NOT NULL,
  `sede` varchar(100) NOT NULL,
  `estado` enum('PENDIENTE','CONFIRMADA','COMPLETADA','CANCELADA')
    DEFAULT 'PENDIENTE',
  `observaciones` text DEFAULT NULL,
  `llamada_id` varchar(50) DEFAULT NULL,
  `registro_llamada_id` int(11) DEFAULT NULL,
  `agente` varchar(50) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_paciente` (`paciente_id`),
  KEY `idx_fecha` (`fecha_asignacion_cita`),
  KEY `idx_estado` (`estado`),
  KEY `idx_registro_llamada` (`registro_llamada_id`),
  CONSTRAINT `historial_citas_ibfk_1` FOREIGN KEY (`paciente_id`)
    REFERENCES `pacientes` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `vista_citas_pacientes` AS
select
    concat(`p`.`nombre`,' ',`p`.`apellido`) AS `paciente`,
    `p`.`tipo_documento` AS `tipo_documento`,
    `p`.`documento_identificacion` AS `cedula`,
    `p`.`telefono_principal` AS `telefono`,
    `hc`.`fecha_asignacion_cita` AS `fecha_cita`,
    `hc`.`hora_asignacion_cita` AS `hora_cita`,
    `hc`.`especialidad` AS `especialidad`,
    `hc`.`medico` AS `medico`,
    `hc`.`sede` AS `sede`
from (`pacientes` `p`
    join `historial_citas` `hc` on(`p`.`id` = `hc`.`paciente_id`))
order by `p`.`nombre`,`hc`.`fecha_asignacion_cita` desc;
