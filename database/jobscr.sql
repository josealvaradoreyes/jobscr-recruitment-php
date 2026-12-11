-- =====================================================================
--  JobsCR | jobscr.sql
--  Motor: MySQL 8.0 / MariaDB 10.4+
--  Crea la base "jobscr" con sus 3 tablas y datos de demostración.
--  Todos los datos personales son ficticios.
--
--  Cuentas de demostración:
--    Administrador:  admin01    / Admin123!
--    Candidatos:     101110001 (y demás) / Demo123!
-- =====================================================================

SET NAMES utf8mb4;

DROP DATABASE IF EXISTS jobscr;
CREATE DATABASE jobscr CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jobscr;

-- Usuarios del sistema (candidatos y administradores)
CREATE TABLE usuarios (
  identificacion     VARCHAR(20)  NOT NULL,
  contrasena         VARCHAR(255) NOT NULL,             -- hash bcrypt (password_hash)
  nombre             VARCHAR(50)  NOT NULL,
  primer_apellido    VARCHAR(50)  NOT NULL,
  segundo_apellido   VARCHAR(50)  NOT NULL,
  correo             VARCHAR(100) NOT NULL,
  telefono           VARCHAR(20)  NOT NULL,
  tipo_usuario       VARCHAR(20)  NOT NULL DEFAULT 'candidato',
  fecha_registro     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  mensaje_candidato  VARCHAR(255) DEFAULT NULL,
  estado_candidato   VARCHAR(30)  DEFAULT 'Pendiente',
  siguiente_ronda    VARCHAR(5)   DEFAULT 'No',
  PRIMARY KEY (identificacion),
  UNIQUE KEY uq_usuarios_correo (correo),
  CONSTRAINT chk_tipo_usuario CHECK (tipo_usuario IN ('candidato', 'admin')),
  CONSTRAINT chk_estado_candidato CHECK (estado_candidato IN ('Pendiente', 'Aceptado', 'Descartado'))
) ENGINE=InnoDB;

-- Postulación de cada candidato (una por usuario)
CREATE TABLE reclutamiento (
  id                      INT          NOT NULL AUTO_INCREMENT,
  identificacion_usuario  VARCHAR(20)  NOT NULL,
  nombre_completo         VARCHAR(120) NOT NULL,
  tipo_identificacion     VARCHAR(30)  NOT NULL,
  numero_identificacion   VARCHAR(20)  NOT NULL,
  correo_electronico      VARCHAR(100) NOT NULL,
  telefono                VARCHAR(20)  NOT NULL,
  provincia               VARCHAR(50)  NOT NULL,
  direccion_exacta        VARCHAR(255) DEFAULT NULL,
  modalidad_trabajo       VARCHAR(20)  NOT NULL,
  disponibilidad_horaria  VARCHAR(100) NOT NULL,
  tipo_jornada            VARCHAR(30)  NOT NULL,
  nivel_academico         VARCHAR(50)  NOT NULL,
  titulo_carrera          VARCHAR(100) NOT NULL,
  anio_finalizacion       VARCHAR(20)  NOT NULL,
  anios_experiencia       INT          NOT NULL,
  ultimo_cargo            VARCHAR(100) NOT NULL,
  nombre_empresa          VARCHAR(100) NOT NULL,
  telefono_empresa        VARCHAR(20)  NOT NULL,
  fecha_registro          TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  fecha_actualizacion     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_reclutamiento_usuario (identificacion_usuario),
  KEY idx_reclutamiento_provincia (provincia),
  CONSTRAINT fk_reclutamiento_usuario FOREIGN KEY (identificacion_usuario)
    REFERENCES usuarios (identificacion) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT chk_experiencia CHECK (anios_experiencia BETWEEN 0 AND 60)
) ENGINE=InnoDB;

-- Entrevistas programadas para candidatos aceptados
CREATE TABLE entrevistas (
  id                      INT          NOT NULL AUTO_INCREMENT,
  identificacion_usuario  VARCHAR(20)  NOT NULL,
  fecha_entrevista        DATE         NOT NULL,
  hora_entrevista         TIME         NOT NULL,
  modalidad               VARCHAR(20)  NOT NULL,
  observaciones           VARCHAR(255) DEFAULT NULL,
  fecha_registro          TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_entrevistas_fecha (fecha_entrevista),
  CONSTRAINT fk_entrevista_usuario FOREIGN KEY (identificacion_usuario)
    REFERENCES usuarios (identificacion) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Datos de demostración (ficticios)
-- ---------------------------------------------------------------------

INSERT INTO usuarios (identificacion, contrasena, nombre, primer_apellido, segundo_apellido, correo, telefono, tipo_usuario, mensaje_candidato, estado_candidato, siguiente_ronda) VALUES
('admin01', '$2y$10$.hyAcZAvQ51vbtdPNCFSJ.zHUAeXcyoKqEVrAOyOmULZ04XSPYNOu', 'Administrador', 'Principal', 'Sistema', 'admin@jobscr.example', '2222-0000', 'admin', NULL, 'Pendiente', 'No'),
('101110001', '$2y$10$UQL.JMB/uuVYk/5uDcr/XO03PR61BrE7CNN.OcnNOBVLioWpr7ZRm', 'Valeria', 'Solano', 'Quesada', 'valeria.solano@example.com', '8000-0001', 'candidato', 'Has pasado a la siguiente ronda de selección. Pronto serás contactado(a) por tus contratantes.', 'Aceptado', 'Si'),
('201110002', '$2y$10$UQL.JMB/uuVYk/5uDcr/XO03PR61BrE7CNN.OcnNOBVLioWpr7ZRm', 'Andrés', 'Mora', 'Castro', 'andres.mora@example.com', '8000-0002', 'candidato', 'Has pasado a la siguiente ronda de selección. Pronto serás contactado(a) por tus contratantes.', 'Aceptado', 'Si'),
('301110003', '$2y$10$UQL.JMB/uuVYk/5uDcr/XO03PR61BrE7CNN.OcnNOBVLioWpr7ZRm', 'Daniela', 'Jiménez', 'Rojas', 'daniela.jimenez@example.com', '8000-0003', 'candidato', 'Has pasado a la siguiente ronda de selección. Pronto serás contactado(a) por tus contratantes.', 'Aceptado', 'Si'),
('401110004', '$2y$10$UQL.JMB/uuVYk/5uDcr/XO03PR61BrE7CNN.OcnNOBVLioWpr7ZRm', 'Mauricio', 'Vargas', 'Chacón', 'mauricio.vargas@example.com', '8000-0004', 'candidato', 'Felicidades, tu perfil fue aceptado para continuar en el proceso de selección.', 'Aceptado', 'No'),
('501110005', '$2y$10$UQL.JMB/uuVYk/5uDcr/XO03PR61BrE7CNN.OcnNOBVLioWpr7ZRm', 'Sofía', 'Hernández', 'Araya', 'sofia.hernandez@example.com', '8000-0005', 'candidato', 'Tu perfil fue revisado, pero en esta ocasión no continúas en el proceso de selección.', 'Descartado', 'No'),
('601110006', '$2y$10$UQL.JMB/uuVYk/5uDcr/XO03PR61BrE7CNN.OcnNOBVLioWpr7ZRm', 'Gabriel', 'Rodríguez', 'Salas', 'gabriel.rodriguez@example.com', '8000-0006', 'candidato', 'Tu perfil fue revisado, pero en esta ocasión no continúas en el proceso de selección.', 'Descartado', 'No'),
('701110007', '$2y$10$UQL.JMB/uuVYk/5uDcr/XO03PR61BrE7CNN.OcnNOBVLioWpr7ZRm', 'Camila', 'Navarro', 'Brenes', 'camila.navarro@example.com', '8000-0007', 'candidato', NULL, 'Pendiente', 'No'),
('102220008', '$2y$10$UQL.JMB/uuVYk/5uDcr/XO03PR61BrE7CNN.OcnNOBVLioWpr7ZRm', 'Esteban', 'Quirós', 'Méndez', 'esteban.quiros@example.com', '8000-0008', 'candidato', NULL, 'Pendiente', 'No'),
('202220009', '$2y$10$UQL.JMB/uuVYk/5uDcr/XO03PR61BrE7CNN.OcnNOBVLioWpr7ZRm', 'Mariana', 'Ureña', 'Calderón', 'mariana.urena@example.com', '8000-0009', 'candidato', 'Tu perfil fue revisado, pero en esta ocasión no continúas en el proceso de selección.', 'Descartado', 'No'),
('402220010', '$2y$10$UQL.JMB/uuVYk/5uDcr/XO03PR61BrE7CNN.OcnNOBVLioWpr7ZRm', 'Felipe', 'Arias', 'Zúñiga', 'felipe.arias@example.com', '8000-0010', 'candidato', NULL, 'Pendiente', 'No'),
('302220011', '$2y$10$UQL.JMB/uuVYk/5uDcr/XO03PR61BrE7CNN.OcnNOBVLioWpr7ZRm', 'Natalia', 'Campos', 'Soto', 'natalia.campos@example.com', '8000-0011', 'candidato', NULL, 'Pendiente', 'No'),
('112220012', '$2y$10$UQL.JMB/uuVYk/5uDcr/XO03PR61BrE7CNN.OcnNOBVLioWpr7ZRm', 'Diego', 'Porras', 'Fallas', 'diego.porras@example.com', '8000-0012', 'candidato', NULL, 'Pendiente', 'No');

INSERT INTO reclutamiento (identificacion_usuario, nombre_completo, tipo_identificacion, numero_identificacion, correo_electronico, telefono, provincia, direccion_exacta, modalidad_trabajo, disponibilidad_horaria, tipo_jornada, nivel_academico, titulo_carrera, anio_finalizacion, anios_experiencia, ultimo_cargo, nombre_empresa, telefono_empresa) VALUES
('101110001', 'Valeria Solano Quesada', 'Cédula', '101110001', 'valeria.solano@example.com', '8000-0001', 'San José', 'Dirección de ejemplo, San José', 'Remoto', 'Lunes a viernes, 8:00 a 17:00', 'Tiempo completo', 'Bachillerato', 'Ingeniería en Sistemas', '2024', 2, 'Analista de datos jr.', 'Datos Andinos S.A.', '2200-0001'),
('201110002', 'Andrés Mora Castro', 'Cédula', '201110002', 'andres.mora@example.com', '8000-0002', 'Alajuela', 'Dirección de ejemplo, Alajuela', 'Híbrido', 'Lunes a viernes, horario flexible', 'Tiempo completo', 'Licenciatura', 'Administración de Empresas', '2021', 4, 'Coordinador de operaciones', 'Logística del Valle', '2200-0002'),
('301110003', 'Daniela Jiménez Rojas', 'Cédula', '301110003', 'daniela.jimenez@example.com', '8000-0003', 'Cartago', 'Dirección de ejemplo, Cartago', 'Presencial', 'Lunes a sábado, 7:00 a 16:00', 'Tiempo completo', 'Técnico', 'Técnico en Redes', '2022', 3, 'Soporte técnico', 'TecnoServicios CR', '2200-0003'),
('401110004', 'Mauricio Vargas Chacón', 'Cédula', '401110004', 'mauricio.vargas@example.com', '8000-0004', 'Heredia', 'Dirección de ejemplo, Heredia', 'Remoto', 'Lunes a viernes, 8:00 a 17:00', 'Medio tiempo', 'Bachillerato', 'Diseño Gráfico', '2023', 1, 'Diseñador junior', 'Estudio Creativo Norte', '2200-0004'),
('501110005', 'Sofía Hernández Araya', 'Cédula', '501110005', 'sofia.hernandez@example.com', '8000-0005', 'Guanacaste', 'Dirección de ejemplo, Guanacaste', 'Presencial', 'Lunes a sábado, 7:00 a 16:00', 'Por proyecto', 'Secundaria', 'Bachillerato en Educación Media', '2019', 2, 'Asistente administrativa', 'Hotel Playa Azul', '2200-0005'),
('601110006', 'Gabriel Rodríguez Salas', 'Cédula', '601110006', 'gabriel.rodriguez@example.com', '8000-0006', 'Puntarenas', 'Dirección de ejemplo, Puntarenas', 'Híbrido', 'Lunes a viernes, horario flexible', 'Tiempo completo', 'Técnico', 'Técnico en Contabilidad', '2020', 5, 'Auxiliar contable', 'Pesquera del Pacífico', '2200-0006'),
('701110007', 'Camila Navarro Brenes', 'Cédula', '701110007', 'camila.navarro@example.com', '8000-0007', 'Limón', 'Dirección de ejemplo, Limón', 'Remoto', 'Lunes a viernes, 8:00 a 17:00', 'Tiempo completo', 'Licenciatura', 'Ingeniería Industrial', '2018', 7, 'Analista de procesos', 'Puerto Caribe Logística', '2200-0007'),
('102220008', 'Esteban Quirós Méndez', 'Cédula', '102220008', 'esteban.quiros@example.com', '8000-0008', 'San José', 'Dirección de ejemplo, San José', 'Híbrido', 'Lunes a viernes, horario flexible', 'Tiempo completo', 'Maestría', 'Ciencia de Datos', '2023', 6, 'Analista BI', 'Banco Central Ficticio', '2200-0008'),
('202220009', 'Mariana Ureña Calderón', 'Cédula', '202220009', 'mariana.urena@example.com', '8000-0009', 'Alajuela', 'Dirección de ejemplo, Alajuela', 'Presencial', 'Lunes a sábado, 7:00 a 16:00', 'Medio tiempo', 'Bachillerato', 'Psicología', '2022', 1, 'Reclutadora', 'Talento Humano CR', '2200-0009'),
('402220010', 'Felipe Arias Zúñiga', 'Cédula', '402220010', 'felipe.arias@example.com', '8000-0010', 'Heredia', 'Dirección de ejemplo, Heredia', 'Remoto', 'Lunes a viernes, 8:00 a 17:00', 'Por proyecto', 'Bachillerato', 'Ingeniería en Software', '2025', 0, 'Practicante de desarrollo', 'Código Verde', '2200-0010');

-- Fechas relativas a hoy para que siempre haya entrevistas pasadas y próximas
INSERT INTO entrevistas (identificacion_usuario, fecha_entrevista, hora_entrevista, modalidad, observaciones) VALUES
('101110001', DATE_ADD(CURDATE(), INTERVAL 3 DAY), '09:00:00', 'Virtual', 'Presentarse con 10 minutos de anticipación'),
('201110002', DATE_ADD(CURDATE(), INTERVAL 5 DAY), '14:30:00', 'Presencial', 'Presentarse con 10 minutos de anticipación'),
('301110003', DATE_ADD(CURDATE(), INTERVAL -4 DAY), '10:00:00', 'Telefónica', 'Presentarse con 10 minutos de anticipación');
