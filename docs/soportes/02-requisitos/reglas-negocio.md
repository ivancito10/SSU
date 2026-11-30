# 6. Reglas de negocio

Las reglas se derivan del código y del esquema. Cuando la base no las impone, se indica expresamente.

## 6.1 Identificación y creación

| ID | Regla | Implementación |
|---|---|---|
| RN-01 | Toda solicitud tiene un código legible único con formato `SOP-YYYYMMDD-NNN`. | Trigger `trg_generar_codigo_ticket_diario` + `soporte_contadores_diarios` + unique index. |
| RN-02 | El contador es diario y consecutivo; se reinicia cada día. | `INSERT ... ON CONFLICT (fecha) DO UPDATE` en la función del trigger. |
| RN-03 | Toda solicitud nace en estado `PENDIENTE`. | `estado` default y asignación explícita en el caso de uso. |
| RN-04 | Una solicitud debe tener al menos un ítem para poder asignarse. | `CreateSolicitudDto.items` es obligatorio; si un ticket antiguo no tiene ítems, la asignación crea uno genérico con tipo 1. |
| RN-05 | El ítem referencia un tipo de soporte activo del catálogo. | FK a `soporte_tipos`; el catálogo seed tiene ids 1–4. |
| RN-06 | La opción elegida por el usuario no se guarda como FK; se concatena a la descripción como `Opción: <nombre>`. | `CrearSolicitudScreen` + `soporte_solicitud_items.descripcion`. |
| RN-07 | El soporte manual nace `EN_PROCESO`, con `es_manual = true`, sin operador. | `crearSoporteManual`. |
| RN-08 | El soporte manual usa el tipo de soporte 1 y una asignación al propio técnico. | `INSERT ... id_tipo_soporte = 1`; asignación `EN_PROCESO`. |

## 6.2 Estados y transiciones

| ID | Regla |
|---|---|
| RN-09 | La solicitud solo puede estar en `PENDIENTE`, `ASIGNADA`, `EN_PROCESO` o `FINALIZADA`. |
| RN-10 | La asignación solo puede estar en `ASIGNADA`, `EN_PROCESO`, `DERIVADA` o `FINALIZADA`. |
| RN-11 | `PENDIENTE → ASIGNADA` al asignar un técnico. |
| RN-12 | `ASIGNADA → EN_PROCESO` cuando el técnico inicia la atención. |
| RN-13 | `ASIGNADA/EN_PROCESO → FINALIZADA` al cerrar con acta. |
| RN-14 | `ASIGNADA/EN_PROCESO → DERIVADA` al derivar o reasignar; se crea una nueva asignación `ASIGNADA` y la solicitud vuelve a `ASIGNADA`. |
| RN-15 | La solicitud **no** pasa a `DERIVADA`; ese estado solo existe en la asignación y en el historial. |
| RN-16 | La base no impone estos estados: no hay `CHECK` ni enum. |

## 6.3 Asignación

| ID | Regla | Implementación |
|---|---|---|
| RN-17 | Solo puede existir una asignación activa (`ASIGNADA` o `EN_PROCESO`) por solicitud. | Verificación con `FOR UPDATE` + consulta de asignación activa; no hay constraint. |
| RN-18 | La asignación se hace sobre **un ítem**, no sobre la cabecera. | `soporte_asignaciones.id_solicitud_item` NOT NULL. |
| RN-19 | Si el operador envía la cabecera, se toma el **primer ítem** (`ORDER BY id ASC LIMIT 1`). | `asignarSoporteTransaccional`. |
| RN-20 | No se puede asignar una solicitud que no esté `PENDIENTE` o que ya tenga asignación activa. | `ConflictException` 409. |
| RN-21 | El técnico destino debe existir como usuario; **no se valida que tenga rol TECNICO**. | Hallazgo `S-02`. |
| RN-22 | La prioridad se normaliza a `BAJA`, `MEDIA` o `ALTA`; cualquier otro valor cae en `MEDIA`. | `normalizarPrioridad`. |
| RN-23 | Las indicaciones del operador se guardan en `instrucciones_tecnico`, separadas del diagnóstico del técnico. | Columna agregada por script. |
| RN-24 | La reasignación exige justificación y técnico distinto. | DTO + validación en controlador/repositorio. |
| RN-25 | Solo se puede derivar una asignación `ASIGNADA` o `EN_PROCESO`. | Verificación en `reasignarSoporteTransaccional`. |
| RN-26 | El técnico solo puede actuar sobre asignaciones propias (`id_soporte = usuario`). | Filtros en en camino, llegada, en proceso, derivar y finalizar. |

## 6.4 Atención y cierre

| ID | Regla |
|---|---|
| RN-27 | “En camino” puede registrarse mientras la asignación esté `ASIGNADA` o `EN_PROCESO`; guarda la primera marca y coordenadas. |
| RN-28 | “Llegada” exige que exista `fecha_en_camino`; guarda la primera marca y coordenadas. |
| RN-29 | Las coordenadas deben estar en rango: latitud −90..90, longitud −180..180. |
| RN-30 | Finalizar exige archivo de acta y diagnóstico no vacío. |
| RN-31 | El acta admite JPG, JPEG, PNG o PDF de hasta 5 MB. |
| RN-32 | Al finalizar se marca la asignación y **toda la solicitud** como `FINALIZADA`. |
| RN-33 | Si el técnico no registró “en camino”, la finalización no inventa `fecha_llegada`. |
| RN-34 | Finalizar no exige que la asignación esté activa; solo rechaza si ya está `FINALIZADA`. |
| RN-35 | Se permite más de un acta por asignación (no hay restricción de unicidad). |

## 6.5 Participación del usuario

| ID | Regla |
|---|---|
| RN-36 | El usuario solo puede re-solicitar sus propias solicitudes y nunca una `FINALIZADA`. |
| RN-37 | El motivo de insistencia es obligatorio a nivel de base; si viene vacío se usa “El usuario está pidiendo atención nuevamente.”. |
| RN-38 | La insistencia notifica a los operadores activos y al técnico asignado (si tiene token). |
| RN-39 | La calificación es única por solicitud, solo del dueño y solo si está `FINALIZADA`. |
| RN-40 | Valores de calificación: `MUY_BIEN`, `BIEN`, `MAL`. No se puede modificar después de registrada. |
| RN-41 | El usuario solo puede adjuntar imágenes a solicitudes propias. |
| RN-42 | Los adjuntos admiten JPG, PNG, WebP, HEIC y HEIF de hasta 5 MB. |

## 6.6 Roles y administración

| ID | Regla |
|---|---|
| RN-43 | Un usuario puede tener varios roles activos simultáneamente. |
| RN-44 | El rol principal se resuelve por prioridad `OPERADOR > ADMINISTRADOR > TECNICO > USUARIO`. |
| RN-45 | Solo un `ADMINISTRADOR` puede listar, asignar y quitar roles. |
| RN-46 | El administrador no puede quitarse a sí mismo el rol `ADMINISTRADOR`. |
| RN-47 | Asignar un rol ya existente lo reactiva (`estado = true`). |
| RN-48 | Quitar un rol lo desactiva (`estado = false`); no lo elimina. |
| RN-49 | Si se quita el último rol, el usuario queda `SIN_ROL` y la app muestra la pantalla informativa. |
| RN-50 | El catálogo de opciones exige nombre único por tipo (`UNIQUE(id_tipo_soporte, nombre)`). |

## 6.7 Notificaciones y reportes

| ID | Regla |
|---|---|
| RN-51 | La campanita solo lista notificaciones **no leídas**, máximo 50, ordenadas por fecha descendente. |
| RN-52 | Marcar como leída setea `leida = true` y `leida_en` solo la primera vez. |
| RN-53 | El push se envía a tokens FCM; si el usuario no tiene token, solo queda la notificación interna. |
| RN-54 | Un fallo de push o de notificación interna no revierte la operación de negocio. |
| RN-55 | El reporte Excel solo lo pueden generar usuarios con rol activo `OPERADOR` o `TECNICO`. |
| RN-56 | El enlace de descarga es un JWT de 2 minutos, de un solo propósito (`excel_download`). |
| RN-57 | El reporte incluye únicamente solicitudes `FINALIZADA` y asignaciones `FINALIZADA`. |
| RN-58 | El reporte tiene 14 columnas y una fila de total. |
