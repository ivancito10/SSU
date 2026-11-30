-- =====================================================================
-- SIGHO / Módulo de Soportes — Datos semilla de catálogos
-- =====================================================================
-- Reconstruido en UTF-8 a partir de `catalogos-actuales.sql`.
-- El dump original tenía los acentos corruptos (ej. `ofimǭticas`),
-- por lo que los nombres se transcribieron con ortografía correcta.
--
-- Contenido:
--   soporte_tipos          : 4 filas
--   soporte_tipo_opciones  : 13 filas
--   soportes_usuarios_roles: 19 filas (datos operativos, NO semilla)
--
-- Requiere 00-baseline.sql ejecutado.
-- =====================================================================

BEGIN;

-- ---------------------------------------------------------------------
-- 1. Tipos de soporte
-- ---------------------------------------------------------------------
INSERT INTO administracion.soporte_tipos (id, nombre, estado, created_at, updated_at) VALUES
  (1, 'Problema de Hardware',      true, '2026-11-20 10:58:05.348653', '2026-11-20 10:58:05.348653'),
  (2, 'Sistemas Institucionales',  true, '2026-11-20 10:58:05.348653', '2026-11-20 10:58:05.348653'),
  (3, 'Programas y ofimáticas',    true, '2026-11-20 10:58:05.348653', '2026-11-20 10:58:05.348653'),
  (4, 'Redes e Internet',          true, '2026-11-20 10:58:05.348653', '2026-11-20 10:58:05.348653')
ON CONFLICT (id) DO NOTHING;

-- Ajuste de la secuencia tras insertar ids explícitos.
SELECT setval('administracion.soporte_tipos_id_seq', 4, true);

-- ---------------------------------------------------------------------
-- 2. Opciones por tipo
-- ---------------------------------------------------------------------
INSERT INTO administracion.soporte_tipo_opciones
  (id, id_tipo_soporte, nombre, estado, created_at, updated_at) VALUES
  ( 1, 1, 'Monitor',              true, '2026-11-20 18:32:42.986621', '2026-11-20 18:32:42.986621'),
  ( 2, 1, 'Teclado',              true, '2026-11-20 19:03:04.457726', '2026-11-20 19:03:04.457726'),
  ( 3, 1, 'Mouse',                true, '2026-11-20 19:03:24.771023', '2026-11-20 19:03:24.771023'),
  ( 4, 1, 'Otros',                true, '2026-11-20 19:03:30.244578', '2026-11-20 19:03:30.244578'),
  ( 5, 2, 'Sigho V2 Salud',       true, '2026-11-20 19:03:55.794406', '2026-11-20 19:04:08.306396'),
  ( 6, 2, 'Sigho V2 Financiero',  true, '2026-11-20 19:05:33.176359', '2026-11-20 19:05:33.176359'),
  ( 7, 3, 'Word',                 true, '2026-11-20 19:05:48.784079', '2026-11-20 19:05:48.784079'),
  ( 8, 3, 'Excel',                true, '2026-11-20 19:05:56.459450', '2026-11-20 19:05:56.459450'),
  ( 9, 4, 'Sin Internet',         true, '2026-11-20 19:06:15.720451', '2026-11-20 19:06:15.720451'),
  (10, 3, 'Otros',                true, '2026-11-20 19:06:21.394628', '2026-11-20 19:06:21.394628'),
  (11, 2, 'Otros',                true, '2026-11-20 19:06:26.373415', '2026-11-20 19:06:26.373415'),
  (12, 4, 'Otros',                true, '2026-11-20 19:06:32.930663', '2026-11-20 19:06:32.930663'),
  (13, 1, 'Cpu',                  true, '2026-11-24 21:44:20.716599', '2026-11-24 21:44:20.716599')
ON CONFLICT (id) DO NOTHING;

SELECT setval('administracion.soporte_tipo_opciones_id_seq', 13, true);

COMMIT;

-- =====================================================================
-- ANEXO: roles existentes en la base (NO son semilla del módulo)
-- =====================================================================
-- Se listan solo como referencia del estado relevado. No se incluyen en
-- un script de instalación porque dependen de usuarios reales.
--
-- id_usuario | rol_soporte   | estado
-- -----------+---------------+-------
-- 22551      | ADMINISTRADOR | true
-- 22551      | TECNICO       | true
-- 22551      | OPERADOR      | true
-- 22551      | USUARIO       | true
-- 16451      | OPERADOR      | true
-- 16451      | TECNICO       | true
-- 16451      | ADMINISTRADOR | false
-- 48         | TECNICO       | true
-- 15918      | TECNICO       | true
-- 23314      | TECNICO       | false
-- 23314      | OPERADOR      | false
-- 14645      | TECNICO       | true
-- 14645      | OPERADOR      | true
-- 1          | ADMINISTRADOR | true
-- 1          | TECNICO       | true
-- 1          | OPERADOR      | true
-- 1          | USUARIO       | true
-- 11419      | TECNICO       | true
-- 11419      | OPERADOR      | false
-- 32         | USUARIO       | true
-- =====================================================================
