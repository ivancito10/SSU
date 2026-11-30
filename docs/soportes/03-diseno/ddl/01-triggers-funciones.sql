-- =====================================================================
-- SIGHO / Módulo de Soportes — Funciones y triggers (as-is)
-- =====================================================================
-- Requiere haber ejecutado 00-baseline.sql.
-- Este trigger es OBLIGATORIO: si no existe, `codigo_ticket` queda nulo
-- y toda inserción en soporte_solicitudes falla por NOT NULL.
-- =====================================================================

BEGIN;

-- ---------------------------------------------------------------------
-- Función: administracion.generar_codigo_ticket_diario()
-- ---------------------------------------------------------------------
-- Genera un código con formato SOP-YYYYMMDD-NNN usando un contador por
-- fecha. La concurrencia se resuelve con INSERT ... ON CONFLICT sobre la
-- PK de soporte_contadores_diarios (fecha).
--
-- Si la solicitud ya trae codigo_ticket no vacío, no hace nada.
-- ---------------------------------------------------------------------
CREATE OR REPLACE FUNCTION administracion.generar_codigo_ticket_diario()
RETURNS trigger
LANGUAGE plpgsql
AS $$
DECLARE
  fecha_ticket  DATE;
  numero_ticket INTEGER;
BEGIN
  IF NEW.codigo_ticket IS NULL OR BTRIM(NEW.codigo_ticket) = '' THEN
    fecha_ticket := COALESCE(NEW.created_at::date, CURRENT_DATE);

    INSERT INTO administracion.soporte_contadores_diarios (fecha, ultimo_numero)
    VALUES (fecha_ticket, 1)
    ON CONFLICT (fecha) DO UPDATE
      SET ultimo_numero = administracion.soporte_contadores_diarios.ultimo_numero + 1
    RETURNING ultimo_numero INTO numero_ticket;

    NEW.codigo_ticket :=
      'SOP-' || TO_CHAR(fecha_ticket, 'YYYYMMDD') || '-' || LPAD(numero_ticket::text, 3, '0');
  END IF;

  RETURN NEW;
END;
$$;

-- ---------------------------------------------------------------------
-- Trigger: trg_generar_codigo_ticket_diario
-- ---------------------------------------------------------------------
DROP TRIGGER IF EXISTS trg_generar_codigo_ticket_diario
    ON administracion.soporte_solicitudes;

CREATE TRIGGER trg_generar_codigo_ticket_diario
    BEFORE INSERT ON administracion.soporte_solicitudes
    FOR EACH ROW
    EXECUTE FUNCTION administracion.generar_codigo_ticket_diario();

COMMIT;

-- =====================================================================
-- Verificación rápida
-- =====================================================================
-- SELECT tgname, tgrelid::regclass, tgenabled
-- FROM pg_trigger
-- WHERE tgname = 'trg_generar_codigo_ticket_diario';
--
-- Prueba funcional (en una transacción de prueba):
--   BEGIN;
--   INSERT INTO administracion.soporte_solicitudes (id_usuario, codigo_ticket)
--   VALUES (<id_valido>, '');
--   SELECT codigo_ticket FROM administracion.soporte_solicitudes
--    WHERE id = currval('administracion.soporte_solicitudes_id_seq');
--   ROLLBACK;
-- =====================================================================
