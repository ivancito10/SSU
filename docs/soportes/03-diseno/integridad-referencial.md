# 13. Integridad referencial y restricciones

Este capítulo describe **qué garantiza la base de datos** y **qué se garantiza solo por código**. Es la base para entender los hallazgos `E-*` y `N-*`.

## 13.1 Principios observados

1. **La base protege las claves y los borrados**, no las reglas de negocio.
2. **Los estados y prioridades no están restringidos** por `CHECK` ni por tipos enumerados.
3. **Las reglas de exclusividad** (una asignación activa, una calificación por ticket, un rol por usuario) se resuelven en la aplicación.
4. **Los archivos** son responsabilidad del sistema de archivos; la base solo guarda metadatos.

## 13.2 Inventario de restricciones

### Claves primarias (13 tablas)

| Tabla | PK |
|---|---|
| `soporte_solicitudes` | `id` |
| `soporte_solicitud_items` | `id` |
| `soporte_asignaciones` | `id` |
| `soporte_archivos_actas` | `id` |
| `soporte_calificaciones` | `id` |
| `soporte_contadores_diarios` | `fecha` |
| `soporte_fcm_tokens` | `id` |
| `soporte_notificaciones` | `id` |
| `soporte_re_solicitudes` | `id` |
| `soporte_reasignaciones` | `id` |
| `soporte_solicitud_adjuntos` | `id` |
| `soporte_tipos` | `id` |
| `soporte_tipo_opciones` | `id` |

**`soportes_usuarios_roles` no tiene PK.** Es la única tabla del módulo sin clave primaria.

### Restricciones únicas

| Tabla | Restricción | Columnas |
|---|---|---|
| `soporte_calificaciones` | `soporte_calificaciones_id_solicitud_key` | `id_solicitud` |
| `soporte_tipo_opciones` | `uq_soporte_tipo_opciones_tipo_nombre` | `id_tipo_soporte, nombre` |
| `soporte_solicitudes` | `uq_soporte_solicitudes_codigo_ticket` (índice único) | `codigo_ticket` |

### Checks

| Tabla | Restricción | Regla |
|---|---|---|
| `soporte_calificaciones` | `..._calificacion_check` | `MUY_BIEN`, `BIEN`, `MAL` |
| `soporte_contadores_diarios` | `..._ultimo_numero_check` | `ultimo_numero > 0` |
| `soporte_reasignaciones` | `ck_..._rol_derivacion` | `NULL`, `OPERADOR` o `TECNICO` |

**No hay checks para:** `soporte_solicitudes.estado`, `soporte_asignaciones.estado`, `soporte_asignaciones.prioridad`, `soportes_usuarios_roles.rol_soporte`, `soporte_re_solicitudes.motivo` (vacío permitido), `soporte_archivos_actas.tipo_mime`.

## 13.3 Matriz de claves foráneas

| Tabla hija | Columna | Tabla padre | ON UPDATE | ON DELETE |
|---|---|---|---|---|
| `soporte_solicitudes` | `id_usuario` | `users.id` | NO ACTION | CASCADE |
| `soporte_solicitud_items` | `id_solicitud` | `soporte_solicitudes.id` | NO ACTION | CASCADE |
| `soporte_solicitud_items` | `id_tipo_soporte` | `soporte_tipos.id` | NO ACTION | NO ACTION |
| `soporte_asignaciones` | `id_solicitud_item` | `soporte_solicitud_items.id` | NO ACTION | CASCADE |
| `soporte_asignaciones` | `id_soporte` | `users.id` | NO ACTION | NO ACTION |
| `soporte_asignaciones` | `id_asignado_por` | `users.id` | NO ACTION | NO ACTION |
| `soporte_archivos_actas` | `id_asignacion` | `soporte_asignaciones.id` | NO ACTION | CASCADE |
| `soporte_calificaciones` | `id_solicitud` | `soporte_solicitudes.id` | NO ACTION | CASCADE |
| `soporte_calificaciones` | `id_asignacion` | `soporte_asignaciones.id` | NO ACTION | NO ACTION |
| `soporte_re_solicitudes` | `id_solicitud` | `soporte_solicitudes.id` | NO ACTION | CASCADE |
| `soporte_reasignaciones` | `id_asignacion` | `soporte_asignaciones.id` | NO ACTION | CASCADE |
| `soporte_reasignaciones` | `id_de_soporte` | `users.id` | NO ACTION | NO ACTION |
| `soporte_reasignaciones` | `id_a_soporte` | `users.id` | NO ACTION | NO ACTION |
| `soporte_solicitud_adjuntos` | `id_solicitud` | `soporte_solicitudes.id` | **CASCADE** | CASCADE |
| `soporte_tipo_opciones` | `id_tipo_soporte` | `soporte_tipos.id` | **CASCADE** | **RESTRICT** |
| `soporte_fcm_tokens` | `id_usuario` | `users.id` | NO ACTION | CASCADE |

**Sin FK (columnas que parecen referencias):**

| Tabla | Columna | Referencia lógica | Riesgo |
|---|---|---|---|
| `soportes_usuarios_roles` | `id_usuario` | `users.id` | Roles de usuarios inexistentes; tipo `integer` vs `bigint` |
| `soporte_notificaciones` | `id_usuario` | `users.id` | Notificaciones huérfanas |
| `soporte_calificaciones` | `id_usuario` | `users.id` | Calificación a usuario eliminado |
| `soporte_calificaciones` | `id_tecnico` | `users.id` | Calificación a técnico eliminado |

## 13.4 Efecto de los borrados en cascada

```
DELETE users
 ├─ CASCADE → soporte_solicitudes
 │            ├─ CASCADE → soporte_solicitud_items
 │            │            └─ CASCADE → soporte_asignaciones
 │            │                         ├─ CASCADE → soporte_archivos_actas
 │            │                         ├─ CASCADE → soporte_reasignaciones
 │            │                         └─ NO ACTION → soporte_calificaciones  ⚠️
 │            ├─ CASCADE → soporte_re_solicitudes
 │            ├─ CASCADE → soporte_solicitud_adjuntos
 │            └─ CASCADE → soporte_calificaciones
 ├─ CASCADE → soporte_fcm_tokens
 ├─ sin FK  → soporte_notificaciones          (huérfanas)
 └─ sin FK  → soportes_usuarios_roles         (huérfanas)
```

⚠️ **Conflicto de cascada:** al eliminar un usuario, `soporte_solicitudes` se borra en cascada y arrastra `soporte_calificaciones` por `id_solicitud`. Pero `soporte_calificaciones.id_asignacion` no tiene `ON DELETE CASCADE`, y `soporte_asignaciones` también se borra. PostgreSQL resuelve el orden, pero si existiera una calificación cuya solicitud ya no existe, el borrado de la asignación fallaría. En la práctica funciona porque ambas ramas cuelgan de la misma solicitud; el riesgo aparece si se borran asignaciones sueltas.

## 13.5 Reglas que la base **no** garantiza

| Regla | Dónde vive | Cómo se rompe |
|---|---|---|
| Estados válidos de solicitud/asignación | Aplicación | `UPDATE` manual o bug de código |
| Prioridad `BAJA/MEDIA/ALTA` | Aplicación (`normalizarPrioridad`) | Default `NORMAL` de BD |
| Una asignación activa por solicitud | Aplicación (`FOR UPDATE` + consulta) | Dos transacciones sin bloqueo o `INSERT` directo |
| Un rol por usuario y rol | Ninguna (no hay UK) | Inserción duplicada |
| Un acta por asignación | Ninguna | Reintento de finalización |
| Una calificación por ticket | `UNIQUE(id_solicitud)` | ✅ Garantizado |
| Un código de ticket por día | Trigger + UK | ✅ Garantizado si el trigger existe |
| Diagnóstico y acta obligatorios al cerrar | Aplicación | `UPDATE` directo |
| Pertenencia del ticket al usuario | Aplicación (parcial) | Endpoints sin validación (IDOR) |
| Tipo de archivo permitido | Multer (aplicación) | Carga directa al volumen |

## 13.6 Concurrencia

| Operación | Mecanismo | Nivel |
|---|---|---|
| Generar código de ticket | `INSERT ... ON CONFLICT (fecha) DO UPDATE ... RETURNING` | Atómico en base |
| Asignar | `SELECT ... FOR UPDATE` sobre la solicitud + verificación de asignación activa | Transaccional |
| Reasignar | `FOR UPDATE` sobre la asignación | Transaccional |
| Finalizar | Transacción con `UPDATE` de asignación y solicitud | Transaccional |
| Crear solicitud | Transacción cabecera + ítems + (opcional) asignación | Transaccional |
| Calificar | `UNIQUE(id_solicitud)` | Restricción de base |
| Registrar token FCM | `DELETE` + `INSERT` sin `UNIQUE` | Débil |

## 13.7 Índices y su impacto

**Existentes**

| Índice | Tabla | Columnas | Uso |
|---|---|---|---|
| `uq_soporte_solicitudes_codigo_ticket` | `soporte_solicitudes` | `codigo_ticket` | Búsqueda por folio |
| `idx_soporte_calificaciones_tecnico` | `soporte_calificaciones` | `id_tecnico, created_at DESC` | Reporte por técnico |
| `idx_soporte_notificaciones_usuario_creado` | `soporte_notificaciones` | `id_usuario, creado_en DESC` | Campanita |
| `idx_soporte_notificaciones_usuario_no_leida` | `soporte_notificaciones` | `id_usuario` parcial | Contador de no leídas |
| `idx_soporte_solicitud_adjuntos_solicitud` | `soporte_solicitud_adjuntos` | `id_solicitud` | Detalle |
| `idx_soporte_tipo_opciones_tipo_estado` | `soporte_tipo_opciones` | `id_tipo_soporte, estado` | Catálogo |

**Faltantes de alto impacto**

| Consulta | Filtro/Join | Índice sugerido |
|---|---|---|
| Bandeja del usuario | `solicitudes.id_usuario`, `ORDER BY created_at` | `(id_usuario, created_at DESC)` |
| Bandeja por estado | `solicitudes.estado` | `(estado, created_at DESC)` |
| Ítems del ticket | `items.id_solicitud` | `(id_solicitud)` |
| Asignación del ítem | `asignaciones.id_solicitud_item` | `(id_solicitud_item)` |
| Bandeja del técnico | `asignaciones.id_soporte, estado` | `(id_soporte, estado)` |
| Historial | `reasignaciones.id_asignacion` | `(id_asignacion)` |
| Insistencias | `re_solicitudes.id_solicitud` | `(id_solicitud)` |
| Acta | `archivos_actas.id_asignacion` | `(id_asignacion)` |

Con el volumen actual el impacto es bajo; con miles de tickets las bandejas harán *seq scan*. La propuesta está en [`ddl/03-mejoras-propuestas.sql`](./ddl/03-mejoras-propuestas.sql).

## 13.8 Integridad de archivos

| Aspecto | Estado |
|---|---|
| Nombre único | Sí (`timestamp` + aleatorio) |
| Ruta en base | Relativa (`/uploads/...`) |
| Verificación de existencia | No; si se borra el archivo, la fila queda |
| Borrado en cascada del archivo físico | No; borrar la solicitud deja el archivo huérfano en disco |
| Cuota / limpieza | No implementada |
| Antivirus / validación de contenido | No; solo se valida `mimetype` declarado por el cliente |

## 13.9 Recomendaciones de integridad (resumen)

1. PK y `UNIQUE(id_usuario, rol_soporte)` en `soportes_usuarios_roles`; alinear a `bigint`.
2. `CHECK` de estados y prioridades, y `NOT NULL` en las columnas de control.
3. FK en `soporte_notificaciones.id_usuario` y en las columnas de usuario de `soporte_calificaciones`.
4. Eliminar `soporte_solicitudes.prioridad`.
5. Agregar los índices de la sección 13.7.
6. Decidir y hacer cumplir una política de actas (¿una por asignación o historial?).
7. Homogeneizar zona horaria (`timestamptz`) en columnas operativas.
8. Versionar el esquema con migraciones reproducibles (hoy son scripts sueltos).

Todas las propuestas están en [`ddl/03-mejoras-propuestas.sql`](./ddl/03-mejoras-propuestas.sql) y **no se aplicaron**.
