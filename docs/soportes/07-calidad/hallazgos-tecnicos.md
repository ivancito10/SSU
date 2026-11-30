# 22. Hallazgos técnicos

Hallazgos detectados al contrastar **código**, **esquema real** y **diagrama aportado**. Ninguno se corrigió: esta entrega es documental. Cada hallazgo indica evidencia, impacto y recomendación.

## 22.1 Escala de severidad

| Nivel | Criterio |
|---|---|
| **Crítica** | Pérdida de datos, bypass de autorización explotable o corrupción del flujo |
| **Alta** | Regla de negocio central que puede incumplirse sin error visible |
| **Media** | Inconsistencia que degrada mantenibilidad, rendimiento o trazabilidad |
| **Baja** | Detalle cosmético o deuda técnica menor |

## 22.2 Resumen

| Categoría | Cantidad | Críticas | Altas | Medias | Bajas |
|---|---:|---:|---:|---:|---:|
| Esquema (`E-*`) | 10 | 1 | 2 | 5 | 2 |
| Negocio (`N-*`) | 6 | 1 | 3 | 2 | 0 |
| Seguridad (`S-*`) | 4 | 2 | 2 | 0 | 0 |
| UI/UX (`U-*`) | 10 | 0 | 1 | 4 | 5 |
| **Total** | **30** | **4** | **8** | **11** | **7** |

---

## 22.3 Hallazgos de esquema

### E-01 — `soporte_solicitudes.prioridad` es una columna muerta · Media

- **Evidencia:** el dump la crea con `DEFAULT 'NORMAL'` (`esquema-actual.sql` L2345). No aparece en ningún `SELECT`, `INSERT` ni `UPDATE` del repositorio ni de la app.
- **Impacto:** confunde a quien lee el modelo; sugiere una prioridad por cabecera que no existe. Un `INSERT` manual puede dejar un valor que nadie usa.
- **Recomendación:** eliminarla y dejar la prioridad solo en `soporte_asignaciones`. Si se necesita prioridad por ticket, derivarla del ítem/asignación.
- **Esfuerzo:** bajo.

### E-02 — Default y longitud de prioridad inconsistentes · Alta

- **Evidencia:** BD `soporte_asignaciones.prioridad varchar(20) DEFAULT 'NORMAL'` (L2058). Entidad `asignacion.typeorm-entity.ts:35` declara `varchar(30) DEFAULT 'MEDIA'`. El dominio real es `BAJA|MEDIA|ALTA` y `normalizarPrioridad` convierte `NORMAL`/`URGENTE`.
- **Impacto:** el default de BD (`NORMAL`) no pertenece al dominio; el default de la entidad (`MEDIA`) no se aplica porque `synchronize: false`. Una fila insertada sin prioridad queda con un valor que el código no reconoce como canónico.
- **Recomendación:** `DEFAULT 'MEDIA'` + `CHECK (prioridad IN ('BAJA','MEDIA','ALTA'))`; alinear la entidad a `varchar(20)`.
- **Esfuerzo:** bajo.

### E-03 — `soportes_usuarios_roles` sin PK, sin UNIQUE, sin FK y con tipo incorrecto · Crítica

- **Evidencia:** DDL (L2437-2441): `id_usuario integer NOT NULL`, `rol_soporte varchar(20) NOT NULL`, `estado boolean DEFAULT true`, sin constraints. `users.id` es `bigint`. El repositorio intenta eliminar PK/UNIQUE en runtime con `asegurarEsquemaMultiRol`.
- **Impacto:**
  - Roles duplicados e inconsistentes.
  - Roles de usuarios inexistentes.
  - Desbordamiento si `users.id` supera `2^31`.
  - La rutina que “arregla” el esquema en caliente requiere permisos de DDL y no es una migración.
- **Recomendación:** `bigint`, `UNIQUE(id_usuario, rol_soporte)`, `CHECK` de rol, `FK` a `users`, y retirar el parche de runtime.
- **Esfuerzo:** medio (requiere deduplicar).

### E-04 — Metadatos de entidades distintos del DDL · Media

- **Evidencia:**
  - `piso`: BD `varchar(50)`, entidad `varchar(100)`.
  - `created_at` y `fecha_asignacion`: BD nullable, entidad `CreateDateColumn` (no nulo).
  - `items.created_at`, `actas.created_at`: nullable en BD.
  - `asignaciones.prioridad`: `varchar(30)` en entidad vs `varchar(20)` en BD.
- **Impacto:** como `synchronize: false`, la entidad no corrige la BD; pero TypeScript asume no-nulos que pueden ser `null`, y los `varchar` pueden truncar.
- **Recomendación:** alinear entidades al dump o, mejor, generar el esquema desde migraciones y tipar los nulos.
- **Esfuerzo:** bajo.

### E-05 — Zonas horarias mezcladas · Media

- **Evidencia:** la mayoría de columnas son `timestamp without time zone`; `soporte_notificaciones.creado_en/leida_en` y `soporte_calificaciones.created_at` son `timestamptz`.
- **Impacto:** cálculos de tiempos y reportes pueden desviarse si el servidor y la app no comparten zona. Los `timestamptz` se serializan distinto.
- **Recomendación:** homogeneizar a `timestamptz` con zona `America/La_Paz` y documentar la convención.
- **Esfuerzo:** medio.

### E-06 — Estados y prioridades sin `CHECK` · Alta

- **Evidencia:** solo hay checks en calificación, contador y rol de derivación (L2101, L2131, L2247). `soporte_solicitudes.estado`, `soporte_asignaciones.estado`, `soporte_asignaciones.prioridad` y `soportes_usuarios_roles.rol_soporte` no tienen restricción.
- **Impacto:** un bug o un `UPDATE` manual puede dejar estados imposibles; las bandejas y reportes los ignoran o los muestran mal.
- **Recomendación:** agregar `CHECK` (ver `ddl/03-mejoras-propuestas.sql`) y `NOT NULL` en las columnas de control.
- **Esfuerzo:** bajo.

### E-07 — Faltan índices en claves foráneas muy consultadas · Media

- **Evidencia:** solo 6 índices explícitos. No hay índice para `solicitudes.id_usuario`, `solicitudes.estado`, `items.id_solicitud`, `asignaciones.id_solicitud_item`, `asignaciones.id_soporte`, `asignaciones.estado`, `re_solicitudes.id_solicitud`, `reasignaciones.id_asignacion`, `actas.id_asignacion`.
- **Impacto:** las bandejas hacen *sequential scan* al crecer el volumen; los reportes se degradan.
- **Recomendación:** crear los índices de la sección 13.7.
- **Esfuerzo:** bajo.

### E-08 — `soporte_fcm_tokens` sin `UNIQUE(token_dispositivo)` · Media

- **Evidencia:** DDL L2139-2145; el auth hace `DELETE` por token y luego `INSERT` (`postgres-user-auth.repository.ts:56`).
- **Impacto:** dos registros concurrentes pueden duplicar el token; el push se envía dos veces al mismo dispositivo.
- **Recomendación:** `UNIQUE(token_dispositivo)` y `UPSERT` (`ON CONFLICT DO UPDATE`).
- **Esfuerzo:** bajo.

### E-09 — `soporte_notificaciones` sin FK a `users` · Media

- **Evidencia:** FKs L4044-4152; no existe constraint para `soporte_notificaciones.id_usuario`.
- **Impacto:** notificaciones huérfanas si se elimina el usuario; el contador de no leídas queda inconsistente.
- **Recomendación:** FK con `ON DELETE CASCADE` tras limpiar huérfanas.
- **Esfuerzo:** bajo.

### E-10 — Dump con acentos corruptos · Baja

- **Evidencia:** `catalogos-actuales.sql` muestra `ofimǭticas`, `justificaci��n`; el `client_encoding` del dump no preservó UTF-8.
- **Impacto:** si se restauran los seeds tal cual, los nombres quedan mal. Los reportes y la app mostrarían texto corrupto.
- **Recomendación:** usar los seeds reconstruidos en `ddl/02-seed-catalogos.sql`; exportar siempre con `client_encoding = 'UTF8'`.
- **Esfuerzo:** bajo.

---

## 22.4 Hallazgos de negocio

### N-01 — Asignación por ítem, cierre por cabecera · Crítica

- **Evidencia:** `soporte_asignaciones.id_solicitud_item` es NOT NULL; `POST /asignar` toma el primer ítem (`ORDER BY id ASC LIMIT 1`, repositorio L237); `finalizar` marca **toda** la solicitud `FINALIZADA` (L435-438).
- **Impacto:** un ticket con varios problemas queda cerrado aunque solo se haya atendido uno. El usuario no puede volver a insistir porque la cabecera ya está finalizada.
- **Recomendación:** definir el modelo objetivo: (a) un ticket = un ítem, o (b) estado por ítem y estado de cabecera calculado. Mientras tanto, al menos no cerrar la cabecera si quedan ítems sin asignación finalizada.
- **Esfuerzo:** alto.

### N-02 — El estado `DERIVADA` no existe en la solicitud · Alta

- **Evidencia:** la cabecera solo se mueve entre `PENDIENTE`, `ASIGNADA`, `EN_PROCESO`, `FINALIZADA`. `DERIVADA` solo se escribe en `soporte_asignaciones` (L350). La bandeja “Derivadas” usa una consulta aparte con `estado=DERIVADA`.
- **Impacto:** el estado del ticket no refleja que fue derivado; reportes y filtros usan lógicas distintas.
- **Recomendación:** o se agrega `DERIVADA` a la cabecera, o se elimina la tab y se muestra el historial. Documentar la decisión.
- **Esfuerzo:** medio.

### N-03 — `finalizar` no exige estado activo · Alta

- **Evidencia:** el repositorio solo rechaza si `estado === 'FINALIZADA'` (L416-417). Una asignación `DERIVADA` puede finalizarse.
- **Impacto:** un técnico anterior puede cerrar un ticket que ya está siendo atendido por otro; se pisan diagnósticos y actas.
- **Recomendación:** exigir `ASIGNADA` o `EN_PROCESO` y `id_soporte = usuario`.
- **Esfuerzo:** bajo.

### N-04 — Tipo de soporte 1 hardcodeado · Alta

- **Evidencia:** `crearSoporteManual` inserta `id_tipo_soporte = 1`; la asignación crea un ítem genérico con tipo 1 si no hay ítems. La app asocia íconos y textos a los ids 1–4.
- **Impacto:** si se renombra o desactiva el tipo 1, el soporte manual queda mal clasificado y la UI muestra íconos incorrectos.
- **Recomendación:** parámetro configurable o tipo “Otros” por defecto; la app debe leer nombre/ícono del catálogo.
- **Esfuerzo:** medio.

### N-05 — Reutilización de la “primera fila inactiva” al asignar rol · Media

- **Evidencia:** `asignarRolUsuario` busca una fila inactiva del usuario y la reactiva, sin filtrar por rol.
- **Impacto:** puede reactivar un rol distinto al solicitado y mezclar el historial de roles.
- **Recomendación:** reactivar solo la fila `(id_usuario, rol_soporte)` coincidente; si no existe, insertar.
- **Esfuerzo:** bajo.

### N-06 — Múltiples actas por asignación · Media

- **Evidencia:** `soporte_archivos_actas` no tiene `UNIQUE(id_asignacion)`; el endpoint de finalización puede llamarse dos veces si la primera respuesta se pierde.
- **Impacto:** actas duplicadas; el detalle muestra una u otra según el `ORDER BY`.
- **Recomendación:** `UNIQUE(id_asignacion)` o una tabla de versiones con `es_vigente`.
- **Esfuerzo:** bajo.

---

## 22.5 Hallazgos de seguridad y autorización

### S-01 — La bandeja confía en el rol de la query · Crítica

- **Evidencia:** `GET /soportes/bandeja?rol=...` pasa el rol del cliente al caso de uso sin contrastarlo con el JWT (`soportes.controller.ts:142-156`). La app, si no recibe rol, asume `OPERADOR` (`BandejaScreen.tsx:189`).
- **Impacto:** cualquier usuario autenticado puede listar la cola completa de operador o las tareas de un técnico, con nombres, CI, ubicación y estados.
- **Recomendación:** derivar el rol del JWT/BD, ignorar el query o rechazarlo si no coincide.
- **Esfuerzo:** bajo.

### S-02 — Asignación y reasignación sin validar rol · Crítica

- **Evidencia:** `POST /asignar` y `POST /solicitud/:id/reasignar-operador` no verifican `OPERADOR`; tampoco validan que el destino tenga `TECNICO`.
- **Impacto:** cualquier autenticado puede asignar o mover tickets; se puede asignar a un usuario sin rol técnico, que nunca verá la tarea.
- **Recomendación:** guard de rol y verificación del rol del destino.
- **Esfuerzo:** bajo.

### S-03 — IDOR en ítems, historial y acta · Alta

- **Evidencia:** `GET /solicitud/:id/items`, `POST /solicitud/:id/items`, `GET /solicitud/:id/historial-tecnicos` y `GET /solicitud/:id/acta` no reciben `req.user` ni validan pertenencia (`soportes.controller.ts:279-309`).
- **Impacto:** lectura y modificación de tickets ajenos con solo conocer el id; el acta puede contener datos personales.
- **Recomendación:** validar dueño o rol (operador/técnico asignado) en cada endpoint.
- **Esfuerzo:** bajo.

### S-04 — La app asume OPERADOR si falta el rol · Alta

- **Evidencia:** `BandejaScreen.tsx:189` usa `rol || 'OPERADOR'`.
- **Impacto:** amplifica `S-01`; un fallo de red o un estado incompleto hace que un usuario vea la bandeja equivocada.
- **Recomendación:** fallar cerrado (mostrar `SIN_ROL` o error), nunca asumir un rol privilegiado.
- **Esfuerzo:** bajo.

---

## 22.6 Hallazgos de UI/UX

| ID | Hallazgo | Severidad | Recomendación |
|---|---|---|---|
| U-01 | Conviven `Alert` nativo, `AlertaGlobalModal` y texto inline | Media | Unificar en un solo componente |
| U-02 | Exportar deshabilitado sin explicación | Media | Tooltip o texto con el motivo |
| U-03 | «Derivadas» usa otra consulta | Alta | Alinear con el modelo de estados (N-02) |
| U-04 | Detalle con todas las acciones juntas | Media | Agrupar por rol/etapa y usar acciones primarias |
| U-05 | Cierre de ticket sin confirmación | Media | Confirmación explícita con resumen |
| U-06 | Insistencia con motivo opcional | Baja | Hacer el motivo obligatorio |
| U-07 | El rol mostrado es local, no el efectivo del backend | Media | Mostrar el rol resuelto por `mis-roles` |
| U-08 | Sin indicador de conectividad | Baja | Banner offline |
| U-09 | Nombres legacy con acentos corruptos | Baja | Normalizar datos y exportar en UTF-8 |
| U-10 | Calendario permite fechas futuras | Baja | Limitar a hoy |

---

## 22.7 Reconciliación del modelo

Contraste entre el **diagrama ER aportado**, el **dump real** y el **código**.

| Elemento del diagrama | Estado real | Diferencia |
|---|---|---|
| 15 tablas (`soporte_*` + `soportes_usuarios_roles`) | Existen las 14 del módulo + `users` y `persona` | El diagrama incluye `users` como parte del modelo; el módulo solo la referencia |
| `soporte_solicitudes.prioridad` | Existe, sin uso | El diagrama la muestra como atributo activo |
| `soporte_asignaciones.prioridad` | Existe; dominio `BAJA/MEDIA/ALTA` | El diagrama no fija el dominio |
| `soporte_calificaciones.id_asignacion` | FK real | Algunos scripts históricos no la creaban |
| `soporte_calificaciones` `UNIQUE(id_solicitud)` | Existe | El script `soporte-calificaciones.sql` está desactualizado |
| `soporte_tipo_opciones` | Catálogo sin FK desde ítems | El diagrama sugiere una relación ítem–opción que no existe |
| `soportes_usuarios_roles` | Sin PK/UNIQUE/FK | El diagrama lo muestra como tabla puente normal |
| `soporte_notificaciones.id_usuario` | Sin FK | El diagrama lo muestra como FK |
| Estados de solicitud | 4, sin `DERIVADA` | El diagrama incluye `DERIVADA` en la cabecera |
| `codigo_ticket` | `NOT NULL` + trigger | El diagrama no muestra el trigger ni el contador |
| Zona horaria | Mixta | El diagrama no la distingue |

**Conclusión:** el diagrama es correcto en la estructura general, pero **no describe** el trigger del código, el multi-rol sin restricciones, la opción como texto, ni la asimetría ítem/asignación/cabecera. El modelo documentado en `03-diseno/` prevalece.

---

## 22.8 Priorización de corrección

| Orden | Hallazgo | Motivo |
|---:|---|---|
| 1 | S-01, S-02, S-03 | Exposición y modificación de datos ajenos |
| 2 | N-01, N-03 | Cierre incorrecto de tickets y pérdida de trabajo |
| 3 | E-03 | Integridad de roles y tipo de dato |
| 4 | N-02, E-06 | Estados coherentes y restringidos |
| 5 | E-01, E-02, N-05, N-06 | Deuda de modelo y duplicados |
| 6 | E-07 | Rendimiento al crecer |
| 7 | E-04, E-05, E-08, E-09, E-10 | Consistencia y mantenibilidad |
| 8 | N-04, U-01…U-10 | Usabilidad y dependencias del seed |

## 22.9 Lo que **no** se corrigió

- No se modificó código de backend ni de app.
- No se aplicaron cambios de esquema.
- No se eliminaron datos ni se deduplicó nada.
- Las propuestas de `03-diseno/ddl/03-mejoras-propuestas.sql` están sin ejecutar.

Cualquier corrección debe planificarse como una migración versionada, con respaldo y ventana de mantenimiento.
