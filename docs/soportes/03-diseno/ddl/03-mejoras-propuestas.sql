-- =====================================================================
-- SIGHO / Módulo de Soportes — Mejoras propuestas de esquema
-- =====================================================================
-- ⚠️  ESTE SCRIPT NO ESTÁ APLICADO EN PRODUCCIÓN.
--
-- Contiene únicamente las correcciones de integridad y rendimiento
-- derivadas de los hallazgos E-01 … E-09. Se entrega como propuesta
-- para una migración futura, no como parte del baseline.
--
-- Antes de aplicarlo:
--   1. Hacer respaldo lógico de las 15 tablas.
--   2. Revisar duplicados existentes en soportes_usuarios_roles.
--   3. Revisar valores de estado/prioridad fuera de dominio.
--   4. Ejecutar en ventana de mantenimiento.
-- =====================================================================

BEGIN;

-- ---------------------------------------------------------------------
-- E-01 / E-02 / E-06 : dominios de estado y prioridad
-- ---------------------------------------------------------------------

-- Normalizar datos previos (por si hubiera valores fuera de dominio).
UPDATE administracion.soporte_solicitudes
   SET estado = 'PENDIENTE'
 WHERE estado IS NULL
    OR estado NOT IN ('PENDIENTE','ASIGNADA','EN_PROCESO','FINALIZADA');

UPDATE administracion.soporte_asignaciones
   SET estado = 'ASIGNADA'
 WHERE estado IS NULL
    OR estado NOT IN ('ASIGNADA','EN_PROCESO','DERIVADA','FINALIZADA');

UPDATE administracion.soporte_asignaciones
   SET prioridad = CASE
         WHEN UPPER(prioridad) IN ('ALTA','URGENTE') THEN 'ALTA'
         WHEN UPPER(prioridad) = 'BAJA'              THEN 'BAJA'
         ELSE 'MEDIA'
       END
 WHERE prioridad IS NULL
    OR UPPER(prioridad) NOT IN ('BAJA','MEDIA','ALTA');

ALTER TABLE administracion.soporte_solicitudes
    ALTER COLUMN estado SET DEFAULT 'PENDIENTE',
    ALTER COLUMN estado SET NOT NULL,
    ADD CONSTRAINT ck_soporte_solicitudes_estado
        CHECK (estado IN ('PENDIENTE','ASIGNADA','EN_PROCESO','FINALIZADA'));

ALTER TABLE administracion.soporte_asignaciones
    ALTER COLUMN estado SET DEFAULT 'ASIGNADA',
    ALTER COLUMN estado SET NOT NULL,
    ADD CONSTRAINT ck_soporte_asignaciones_estado
        CHECK (estado IN ('ASIGNADA','EN_PROCESO','DERIVADA','FINALIZADA')),
    ALTER COLUMN prioridad SET DEFAULT 'MEDIA',
    ADD CONSTRAINT ck_soporte_asignaciones_prioridad
        CHECK (prioridad IN ('BAJA','MEDIA','ALTA'));

-- Eliminar la columna muerta de la cabecera (E-01).
-- La prioridad vive en la asignación.
ALTER TABLE administracion.soporte_solicitudes DROP COLUMN prioridad;

-- ---------------------------------------------------------------------
-- E-03 : PK/UNIQUE y tipo de dato en soportes_usuarios_roles
-- ---------------------------------------------------------------------

-- 1. Eliminar duplicados exactos conservando la fila activa más reciente.
DELETE FROM administracion.soportes_usuarios_roles a
 USING administracion.soportes_usuarios_roles b
 WHERE a.ctid < b.ctid
   AND a.id_usuario = b.id_usuario
   AND a.rol_soporte = b.rol_soporte
   AND a.estado IS NOT DISTINCT FROM b.estado;

-- 2. Alinear el tipo con users.id.
ALTER TABLE administracion.soportes_usuarios_roles
    ALTER COLUMN id_usuario TYPE bigint;

-- 3. Restricciones.
ALTER TABLE administracion.soportes_usuarios_roles
    ALTER COLUMN estado SET DEFAULT true,
    ALTER COLUMN estado SET NOT NULL,
    ADD CONSTRAINT ck_soportes_usuarios_roles_rol
        CHECK (rol_soporte IN ('USUARIO','OPERADOR','TECNICO','ADMINISTRADOR')),
    ADD CONSTRAINT uq_soportes_usuarios_roles_usuario_rol
        UNIQUE (id_usuario, rol_soporte),
    ADD CONSTRAINT fk_soportes_usuarios_roles_usuario
        FOREIGN KEY (id_usuario) REFERENCES administracion.users(id) ON DELETE CASCADE;

-- ---------------------------------------------------------------------
-- E-04 : tamaños y nulos alineados con el código
-- ---------------------------------------------------------------------
ALTER TABLE administracion.soporte_solicitudes
    ALTER COLUMN created_at SET NOT NULL,
    ALTER COLUMN updated_at SET NOT NULL;

ALTER TABLE administracion.soporte_solicitud_items
    ALTER COLUMN descripcion SET NOT NULL,
    ALTER COLUMN created_at SET NOT NULL;

ALTER TABLE administracion.soporte_asignaciones
    ALTER COLUMN fecha_asignacion SET NOT NULL,
    ALTER COLUMN prioridad SET NOT NULL;

ALTER TABLE administracion.soporte_archivos_actas
    ALTER COLUMN created_at SET NOT NULL;

-- ---------------------------------------------------------------------
-- E-08 : unicidad del token FCM
-- ---------------------------------------------------------------------
-- Limpiar tokens duplicados dejando el más reciente por usuario.
DELETE FROM administracion.soporte_fcm_tokens a
 USING administracion.soporte_fcm_tokens b
 WHERE a.id < b.id
   AND a.token_dispositivo = b.token_dispositivo;

ALTER TABLE administracion.soporte_fcm_tokens
    ADD CONSTRAINT uq_soporte_fcm_tokens_token UNIQUE (token_dispositivo);

-- ---------------------------------------------------------------------
-- E-09 : FK de notificaciones
-- ---------------------------------------------------------------------
-- Solo si no existen huérfanas.
DELETE FROM administracion.soporte_notificaciones n
 WHERE NOT EXISTS (
   SELECT 1 FROM administracion.users u WHERE u.id = n.id_usuario
 );

ALTER TABLE administracion.soporte_notificaciones
    ADD CONSTRAINT fk_soporte_notificaciones_usuario
        FOREIGN KEY (id_usuario) REFERENCES administracion.users(id) ON DELETE CASCADE;

-- ---------------------------------------------------------------------
-- E-07 : índices faltantes en claves foráneas y filtros de bandeja
-- ---------------------------------------------------------------------
CREATE INDEX idx_soporte_solicitudes_usuario_created
    ON administracion.soporte_solicitudes (id_usuario, created_at DESC);

CREATE INDEX idx_soporte_solicitudes_estado_created
    ON administracion.soporte_solicitudes (estado, created_at DESC);

CREATE INDEX idx_soporte_items_solicitud
    ON administracion.soporte_solicitud_items (id_solicitud);

CREATE INDEX idx_soporte_asignaciones_item
    ON administracion.soporte_asignaciones (id_solicitud_item);

CREATE INDEX idx_soporte_asignaciones_soporte_estado
    ON administracion.soporte_asignaciones (id_soporte, estado);

CREATE INDEX idx_soporte_asignaciones_estado
    ON administracion.soporte_asignaciones (estado);

CREATE INDEX idx_soporte_re_solicitudes_solicitud
    ON administracion.soporte_re_solicitudes (id_solicitud);

CREATE INDEX idx_soporte_reasignaciones_asignacion
    ON administracion.soporte_reasignaciones (id_asignacion);

CREATE INDEX idx_soporte_actas_asignacion
    ON administracion.soporte_archivos_actas (id_asignacion);

-- ---------------------------------------------------------------------
-- E-05 : homogeneizar zonas horarias (opcional, requiere análisis)
-- ---------------------------------------------------------------------
-- Convertir las columnas operativas a timestamptz asumiendo la zona
-- institucional. Descomentar solo tras validar la zona con el DBA.
--
-- ALTER TABLE administracion.soporte_solicitudes
--     ALTER COLUMN created_at TYPE timestamptz USING created_at AT TIME ZONE 'America/La_Paz',
--     ALTER COLUMN updated_at TYPE timestamptz USING updated_at AT TIME ZONE 'America/La_Paz';

-- ---------------------------------------------------------------------
-- N-01 : una sola asignación activa por solicitud
-- ---------------------------------------------------------------------
-- No se puede expresar con un UNIQUE simple porque la asignación cuelga
-- del ítem, no de la solicitud. Se propone un índice único parcial por
-- (ítem) mientras la asignación esté activa. Requiere primero decidir si
-- el negocio permite varias asignaciones simultáneas por ítem.
--
-- CREATE UNIQUE INDEX uq_soporte_asignacion_activa_por_item
--     ON administracion.soporte_asignaciones (id_solicitud_item)
--     WHERE estado IN ('ASIGNADA','EN_PROCESO');

COMMIT;

-- =====================================================================
-- Nota: estas mejoras NO se aplicaron. El sistema documentado sigue
-- operando con el esquema de 00-baseline.sql.
-- =====================================================================
