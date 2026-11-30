# 12. Diccionario de datos

Ficha por columna de las 14 tablas del módulo, extraída del esquema real (`pg_dump --schema-only`, PostgreSQL 17.10). Los tipos, nulos, defaults, claves y restricciones son los de la base; las descripciones provienen del código y de la operación observada.

**Convenciones**

- **Nulo:** `No` = `NOT NULL`; `Sí` = admite `NULL`.
- **Clave:** `PK`, `FK→tabla.columna`, `UK` (único), `CK` (check).
- Los `timestamp` son `timestamp without time zone` salvo que se indique `timestamptz`.
- «Origen» indica de dónde sale el valor: usuario, sistema, app, trigger, etc.

---

## 12.1 `soporte_solicitudes` — cabecera del ticket

| Columna | Tipo | Nulo | Default | Clave | Descripción | Valores / origen | Ejemplo |
|---|---|---|---|---|---|---|---|
| `id` | integer | No | `nextval(soporte_solicitudes_id_seq)` | PK | Identificador interno | Sistema | `1042` |
| `id_usuario` | bigint | No | — | FK→`users.id` (CASCADE) | Solicitante | Usuario autenticado | `22551` |
| `piso` | varchar(50) | Sí | — | — | Piso informado | App / usuario | `2` |
| `oficina` | varchar(100) | Sí | — | — | Oficina o ambiente | App / usuario | `Dirección` |
| `consultorio` | varchar(100) | Sí | — | — | Consultorio seleccionado | Catálogo de consultorios | `Consultorio 3` |
| `estado` | varchar(50) | Sí | `'PENDIENTE'` | — | Estado de la cabecera | `PENDIENTE`, `ASIGNADA`, `EN_PROCESO`, `FINALIZADA`. Sin `CHECK`. | `EN_PROCESO` |
| `created_at` | timestamp | Sí | `CURRENT_TIMESTAMP` | — | Fecha de creación | Sistema | `2026-11-30 08:14:22` |
| `updated_at` | timestamp | Sí | `CURRENT_TIMESTAMP` | — | Última actualización | Sistema (no hay trigger; lo setea el SQL) | `2026-11-30 10:02:51` |
| `prioridad` | varchar(20) | Sí | `'NORMAL'` | — | **Columna muerta**: ningún código la lee ni la escribe | `NORMAL` (default), sin uso | `NORMAL` |
| `es_manual` | boolean | No | `false` | — | Indica soporte registrado por técnico | `true` solo en `POST /soportes/manual` | `false` |
| `solicitante_manual` | varchar(180) | Sí | — | — | Nombre del solicitante presencial | Texto libre; solo si `es_manual` | `Juan Pérez` |
| `codigo_ticket` | varchar(24) | No | — (trigger) | UK | Folio legible diario | Trigger `SOP-YYYYMMDD-NNN` | `SOP-20261130-004` |

**Reglas**

- El código lo genera `trg_generar_codigo_ticket_diario` antes de insertar; si se envía vacío o nulo, el trigger lo completa.
- `estado` no tiene `CHECK`: la aplicación es la única que lo controla.
- `prioridad` no participa del flujo; la prioridad real está en `soporte_asignaciones`.

**Índices:** `uq_soporte_solicitudes_codigo_ticket (codigo_ticket)` único. No hay índice por `id_usuario` ni por `estado`.

---

## 12.2 `soporte_solicitud_items` — problemas reportados

| Columna | Tipo | Nulo | Default | Clave | Descripción | Valores / origen | Ejemplo |
|---|---|---|---|---|---|---|---|
| `id` | integer | No | `nextval(...)` | PK | Identificador del ítem | Sistema | `2103` |
| `id_solicitud` | integer | No | — | FK→`soporte_solicitudes.id` (CASCADE) | Ticket al que pertenece | Sistema | `1042` |
| `id_tipo_soporte` | integer | No | — | FK→`soporte_tipos.id` | Tipo de problema | 1–4 (seed) | `1` |
| `descripcion` | text | Sí | — | — | Detalle del problema. Incluye `"Opción: X"` cuando el usuario elige una opción | App / usuario | `"No enciende. Opción: Monitor"` |
| `created_at` | timestamp | Sí | `CURRENT_TIMESTAMP` | — | Fecha de alta | Sistema | `2026-11-30 08:14:22` |

**Reglas**

- Una solicitud puede tener N ítems; el DTO de creación exige al menos uno.
- No hay FK a `soporte_tipo_opciones`: la opción viaja como texto dentro de `descripcion`.
- Un ítem puede acumular varias asignaciones (derivaciones).

**Índices:** solo la PK. **No hay índice por `id_solicitud`** (consulta muy frecuente).

---

## 12.3 `soporte_asignaciones` — trabajo del técnico

| Columna | Tipo | Nulo | Default | Clave | Descripción | Valores / origen | Ejemplo |
|---|---|---|---|---|---|---|---|
| `id` | integer | No | `nextval(...)` | PK | Identificador | Sistema | `3310` |
| `id_solicitud_item` | integer | No | — | FK→`soporte_solicitud_items.id` (CASCADE) | Ítem atendido | Sistema (primer ítem si se asigna por cabecera) | `2103` |
| `id_soporte` | bigint | No | — | FK→`users.id` | Técnico responsable | Técnico elegido | `48` |
| `id_asignado_por` | bigint | No | — | FK→`users.id` | Quién asignó | Operador o el propio técnico (manual/derivación) | `16451` |
| `fecha_asignacion` | timestamp | Sí | `CURRENT_TIMESTAMP` | — | Momento de la asignación | Sistema | `2026-11-30 09:00:00` |
| `fecha_inicio` | timestamp | Sí | — | — | Inicio de atención (en proceso) | Sistema | `2026-11-30 09:20:00` |
| `fecha_fin` | timestamp | Sí | — | — | Cierre o derivación | Sistema | `2026-11-30 10:02:51` |
| `estado` | varchar(50) | Sí | `'ASIGNADA'` | — | Estado de la asignación | `ASIGNADA`, `EN_PROCESO`, `DERIVADA`, `FINALIZADA`. Sin `CHECK`. | `FINALIZADA` |
| `observacion` | text | Sí | — | — | Diagnóstico / detalle del técnico | Técnico | `"Se reemplazó el cable de poder"` |
| `prioridad` | varchar(20) | Sí | `'NORMAL'` | — | Urgencia | Dominio real `BAJA`,`MEDIA`,`ALTA`. Default de BD `NORMAL` no existe en el dominio. | `ALTA` |
| `fecha_en_camino` | timestamp | Sí | — | — | Inicio del trayecto | App (GPS) | `2026-11-30 09:05:00` |
| `latitud_en_camino` | double precision | Sí | — | — | Latitud al salir | App | `-16.5000` |
| `longitud_en_camino` | double precision | Sí | — | — | Longitud al salir | App | `-68.1500` |
| `fecha_llegada` | timestamp | Sí | — | — | Llegada al sitio | App (GPS) | `2026-11-30 09:18:00` |
| `latitud_llegada` | double precision | Sí | — | — | Latitud de llegada | App | `-16.4994` |
| `longitud_llegada` | double precision | Sí | — | — | Longitud de llegada | App | `-68.1492` |
| `instrucciones_tecnico` | text | Sí | — | — | Indicaciones del operador | Operador | `"Revisar UPS antes de cambiar fuente"` |

**Reglas**

- Solo puede haber una asignación activa (`ASIGNADA`/`EN_PROCESO`) por solicitud; se valida en aplicación, no en base.
- «En camino» y «llegada» guardan la **primera** marca (`COALESCE`).
- La finalización exige acta y diagnóstico, pero la base no lo impone.
- `prioridad` no tiene `CHECK`; el código normaliza a `BAJA|MEDIA|ALTA`.

**Índices:** solo la PK. **Faltan** índices por `id_solicitud_item`, `id_soporte` y `estado`.

---

## 12.4 `soporte_archivos_actas` — acta de cierre

| Columna | Tipo | Nulo | Default | Clave | Descripción | Valores / origen | Ejemplo |
|---|---|---|---|---|---|---|---|
| `id` | integer | No | `nextval(...)` | PK | Identificador | Sistema | `880` |
| `id_asignacion` | integer | No | — | FK→`soporte_asignaciones.id` (CASCADE) | Asignación cerrada | Sistema | `3310` |
| `nombre_archivo` | varchar(255) | No | — | — | Nombre físico generado | `acta-<timestamp>-<random>.<ext>` | `acta-1764504171000-482913.pdf` |
| `ruta_url` | text | No | — | — | Ruta relativa publicada | `/uploads/soportes/actas/...` | `/uploads/soportes/actas/acta-1764504171000-482913.pdf` |
| `tipo_mime` | varchar(100) | Sí | — | — | MIME del archivo | `image/jpeg`, `image/png`, `application/pdf` | `application/pdf` |
| `created_at` | timestamp | Sí | `CURRENT_TIMESTAMP` | — | Fecha de carga | Sistema | `2026-11-30 10:02:51` |

**Reglas**

- No hay `UNIQUE(id_asignacion)`: se admiten varias actas por asignación.
- El archivo físico vive en `./uploads/soportes/actas`; la base solo guarda la referencia.
- Límite: 5 MB; JPG/JPEG/PNG/PDF.

**Índices:** solo la PK. Falla un índice por `id_asignacion`.

---

## 12.5 `soporte_calificaciones` — opinión del usuario

| Columna | Tipo | Nulo | Default | Clave | Descripción | Valores / origen | Ejemplo |
|---|---|---|---|---|---|---|---|
| `id` | bigint | No | `nextval(...)` | PK | Identificador | Sistema | `57` |
| `id_solicitud` | integer | No | — | FK→`soporte_solicitudes.id` (CASCADE) **UK** | Ticket calificado | Sistema | `1042` |
| `id_asignacion` | integer | No | — | FK→`soporte_asignaciones.id` | Asignación finalizada | Sistema (la última) | `3310` |
| `id_usuario` | bigint | No | — | — (sin FK) | Usuario que califica | Sesión | `22551` |
| `id_tecnico` | bigint | No | — | — (sin FK) | Técnico calificado | Asignación | `48` |
| `calificacion` | varchar(20) | No | — | CK `MUY_BIEN\|BIEN\|MAL` | Resultado | App | `MUY_BIEN` |
| `created_at` | timestamptz | No | `CURRENT_TIMESTAMP` | — | Fecha de calificación | Sistema | `2026-11-30 11:15:00-04` |

**Reglas**

- `UNIQUE(id_solicitud)`: una calificación por ticket, inmutable.
- Solo se permite si la solicitud está `FINALIZADA` y pertenece al usuario.
- `id_usuario` y `id_tecnico` **no tienen FK**: pueden quedar apuntando a usuarios eliminados.

**Índices:** PK, UK de `id_solicitud`, `idx_soporte_calificaciones_tecnico (id_tecnico, created_at DESC)`.

---

## 12.6 `soporte_contadores_diarios` — secuencia del folio

| Columna | Tipo | Nulo | Default | Clave | Descripción | Valores / origen | Ejemplo |
|---|---|---|---|---|---|---|---|
| `fecha` | date | No | — | PK | Día del contador | `created_at::date` del ticket | `2026-11-30` |
| `ultimo_numero` | integer | No | — | CK `> 0` | Último consecutivo usado | Trigger | `4` |

**Reglas**

- Incremento atómico con `INSERT ... ON CONFLICT (fecha) DO UPDATE ... RETURNING`.
- El código resultante usa `LPAD(...,3,'0')`; a partir de 1000 el sufijo crece a 4 dígitos y sigue entrando en `varchar(24)`.

---

## 12.7 `soporte_fcm_tokens` — destinos push

| Columna | Tipo | Nulo | Default | Clave | Descripción | Valores / origen | Ejemplo |
|---|---|---|---|---|---|---|---|
| `id` | integer | No | `nextval(...)` | PK | Identificador | Sistema | `410` |
| `id_usuario` | bigint | No | — | FK→`users.id` (CASCADE) | Dueño del token | Sesión | `48` |
| `token_dispositivo` | varchar(255) | No | — | — (sin UK) | Token FCM | SDK de Firebase | `fM3...:APA91b...` |
| `plataforma` | varchar(50) | Sí | — | — | Plataforma de origen | `mobile` / `web` | `mobile` |
| `created_at` | timestamp | Sí | `CURRENT_TIMESTAMP` | — | Alta del token | Sistema | `2026-11-29 18:00:00` |

**Reglas**

- El registro hace `DELETE` por token y luego `INSERT`; sin `UNIQUE` pueden quedar duplicados si falla la secuencia.
- Un usuario puede tener varios dispositivos.

---

## 12.8 `soporte_notificaciones` — campanita interna

| Columna | Tipo | Nulo | Default | Clave | Descripción | Valores / origen | Ejemplo |
|---|---|---|---|---|---|---|---|
| `id` | bigint | No | `nextval(...)` | PK | Identificador | Sistema | `9021` |
| `id_usuario` | bigint | No | — | — (sin FK) | Destinatario | Sistema | `22551` |
| `titulo` | varchar(180) | No | — | — | Título visible | Servicio | `Soporte finalizado` |
| `mensaje` | text | No | — | — | Cuerpo | Servicio | `Tu ticket SOP-20261130-004 fue concluido.` |
| `datos` | jsonb | No | `'{}'::jsonb` | — | Payload para navegación | Servicio | `{"idSolicitud":1042,"tipo":"SOPORTE_CONCLUIDO"}` |
| `leida` | boolean | No | `false` | — | Estado de lectura | App | `false` |
| `creado_en` | timestamptz | No | `now()` | — | Alta | Sistema | `2026-11-30 10:02:52-04` |
| `leida_en` | timestamptz | Sí | — | — | Momento de lectura | App | `2026-11-30 10:05:00-04` |

**Reglas**

- El listado devuelve solo **no leídas**, máximo 50, orden descendente por `creado_en`.
- `datos` transporta `tipo` y `idSolicitud`/`idAsignacion` para que la app navegue.
- **Sin FK**: si se elimina el usuario, las notificaciones quedan huérfanas.

**Índices:** `(id_usuario, creado_en DESC)` y parcial `(id_usuario, leida) WHERE leida = false`.

---

## 12.9 `soporte_re_solicitudes` — insistencias

| Columna | Tipo | Nulo | Default | Clave | Descripción | Valores / origen | Ejemplo |
|---|---|---|---|---|---|---|---|
| `id` | integer | No | `nextval(...)` | PK | Identificador | Sistema | `77` |
| `id_solicitud` | integer | No | — | FK→`soporte_solicitudes.id` (CASCADE) | Ticket insistido | Sistema | `1042` |
| `fecha` | timestamp | Sí | `CURRENT_TIMESTAMP` | — | Momento de la insistencia | Sistema | `2026-11-30 09:40:00` |
| `motivo` | text | No | — | — | Razón escrita por el usuario | App / usuario | `"El equipo sigue sin encender"` |

**Reglas**

- Se permite más de una insistencia por ticket.
- El motivo es obligatorio; la app envía un texto por defecto si el usuario no escribe.
- Dispara push a operadores activos y al técnico asignado.

**Índices:** solo la PK. Falta `(id_solicitud)`.

---

## 12.10 `soporte_reasignaciones` — historial de derivaciones

| Columna | Tipo | Nulo | Default | Clave | Descripción | Valores / origen | Ejemplo |
|---|---|---|---|---|---|---|---|
| `id` | integer | No | `nextval(...)` | PK | Identificador | Sistema | `145` |
| `id_asignacion` | integer | No | — | FK→`soporte_asignaciones.id` (CASCADE) | Asignación que se derivó | Sistema | `3310` |
| `id_de_soporte` | bigint | No | — | FK→`users.id` | Técnico origen | Sesión / asignación | `48` |
| `id_a_soporte` | bigint | No | — | FK→`users.id` | Técnico destino | Selección | `14645` |
| `justificacion` | text | No | — | — | Motivo de la derivación | Usuario | `"Requiere especialidad de redes"` |
| `fecha` | timestamp | Sí | `CURRENT_TIMESTAMP` | — | Momento | Sistema | `2026-11-30 09:50:00` |
| `rol_derivacion` | varchar(20) | Sí | — | CK `OPERADOR\|TECNICO` (o NULL) | Rol que originó | Sistema | `TECNICO` |

**Reglas**

- Se inserta tanto en la derivación del técnico como en la reasignación del operador.
- `id_de_soporte`/`id_a_soporte` deben ser distintos (validado en app).

**Índices:** solo la PK. Falta `(id_asignacion)`.

---

## 12.11 `soporte_solicitud_adjuntos` — imágenes del usuario

| Columna | Tipo | Nulo | Default | Clave | Descripción | Valores / origen | Ejemplo |
|---|---|---|---|---|---|---|---|
| `id` | bigint | No | identity | PK | Identificador | Sistema | `315` |
| `id_solicitud` | integer | No | — | FK→`soporte_solicitudes.id` (ON UPDATE/DELETE CASCADE) | Ticket | Sistema | `1042` |
| `nombre_archivo` | varchar(255) | No | — | — | Nombre físico | `adjunto-<timestamp>-<random>.<ext>` | `adjunto-1764504000000-7712.jpg` |
| `ruta_url` | text | No | — | — | Ruta publicada | `/uploads/soportes/adjuntos/...` | `/uploads/soportes/adjuntos/adjunto-...jpg` |
| `tipo_mime` | varchar(120) | No | — | — | MIME | `image/jpeg`, `image/png`, `image/webp`, `image/heic`, `image/heif` | `image/jpeg` |
| `created_at` | timestamp | No | `CURRENT_TIMESTAMP` | — | Alta | Sistema | `2026-11-30 08:15:00` |

**Reglas**

- Solo el dueño del ticket puede adjuntar.
- La app sube **después** de crear el ticket; si falla, el ticket ya existe y se informa.
- Único FK con `ON UPDATE CASCADE`.

**Índices:** `idx_soporte_solicitud_adjuntos_solicitud (id_solicitud)`.

---

## 12.12 `soporte_tipos` — catálogo de tipos

| Columna | Tipo | Nulo | Default | Clave | Descripción | Valores / origen | Ejemplo |
|---|---|---|---|---|---|---|---|
| `id` | integer | No | `nextval(...)` | PK | Identificador | Semilla | `1` |
| `nombre` | varchar(255) | No | — | — | Nombre visible | Administrador | `Problema de Hardware` |
| `estado` | boolean | Sí | `true` | — | Activo/inactivo | Administrador (`soporte_tipo_opciones` no lo cambia) | `true` |
| `created_at` | timestamp | Sí | `CURRENT_TIMESTAMP` | — | Alta | Sistema | `2026-11-20 10:58:05` |
| `updated_at` | timestamp | Sí | `CURRENT_TIMESTAMP` | — | Modificación | Sistema | `2026-11-20 10:58:05` |

**Datos actuales**

| id | nombre |
|---|---|
| 1 | Problema de Hardware |
| 2 | Sistemas Institucionales |
| 3 | Programas y ofimáticas |
| 4 | Redes e Internet |

**Dependencias:** `soporte_solicitud_items.id_tipo_soporte` (sin cascada) y `soporte_tipo_opciones.id_tipo_soporte` (`RESTRICT`).

---

## 12.13 `soporte_tipo_opciones` — opciones por tipo

| Columna | Tipo | Nulo | Default | Clave | Descripción | Valores / origen | Ejemplo |
|---|---|---|---|---|---|---|---|
| `id` | bigint | No | identity | PK | Identificador | Sistema | `8` |
| `id_tipo_soporte` | integer | No | — | FK→`soporte_tipos.id` (ON UPDATE CASCADE, ON DELETE RESTRICT) | Tipo padre | Catálogo | `3` |
| `nombre` | varchar(120) | No | — | UK `(id_tipo_soporte, nombre)` | Opción visible | Administrador | `Excel` |
| `estado` | boolean | No | `true` | — | Activa/inactiva | Administrador | `true` |
| `created_at` | timestamp | No | `CURRENT_TIMESTAMP` | — | Alta | Sistema | `2026-11-20 19:05:56` |
| `updated_at` | timestamp | No | `CURRENT_TIMESTAMP` | — | Modificación | Sistema | `2026-11-20 19:05:56` |

**Datos actuales (13)**

| id | tipo | nombre |
|---:|---:|---|
| 1 | 1 | Monitor |
| 2 | 1 | Teclado |
| 3 | 1 | Mouse |
| 4 | 1 | Otros |
| 13 | 1 | Cpu |
| 5 | 2 | Sigho V2 Salud |
| 6 | 2 | Sigho V2 Financiero |
| 11 | 2 | Otros |
| 7 | 3 | Word |
| 8 | 3 | Excel |
| 10 | 3 | Otros |
| 9 | 4 | Sin Internet |
| 12 | 4 | Otros |

**Regla crítica:** esta tabla **no está referenciada por ningún ítem**. La app muestra las opciones, pero guarda la elegida como texto (`"Opción: Excel"`) dentro de `soporte_solicitud_items.descripcion`. No se puede reportar por opción sin parsear texto.

---

## 12.14 `soportes_usuarios_roles` — autorización multi-rol

| Columna | Tipo | Nulo | Default | Clave | Descripción | Valores / origen | Ejemplo |
|---|---|---|---|---|---|---|---|
| `id_usuario` | integer | No | — | **Sin PK ni FK** | Usuario del sistema | Administrador | `22551` |
| `rol_soporte` | varchar(20) | No | — | **Sin CHECK** | Rol del módulo | `USUARIO`, `OPERADOR`, `TECNICO`, `ADMINISTRADOR` | `TECNICO` |
| `estado` | boolean | Sí | `true` | — | Rol activo | Administrador | `true` |

**Reglas**

- No hay PK: se permiten filas duplicadas idénticas.
- `id_usuario` es `integer` mientras `users.id` es `bigint`.
- No hay FK: se permiten roles de usuarios inexistentes.
- Un usuario puede tener varios roles activos; el principal se resuelve con prioridad `OPERADOR > ADMINISTRADOR > TECNICO > USUARIO`.
- El código intenta eliminar en caliente constraints de PK/UNIQUE con `asegurarEsquemaMultiRol`; esa rutina es un parche, no una migración.

---

## 12.15 Tablas externas leídas

### `administracion.users` (solo columnas usadas)

| Columna | Tipo | Uso |
|---|---|---|
| `id` | bigint PK | FK de solicitante, técnico, operador, roles, tokens, notificaciones |
| `name` | varchar(255) | Nombre de respaldo cuando `persona` está vacío |
| `email` | varchar(255) | Login / contacto |
| `password` | varchar(255) | Hash bcrypt (módulo auth) |
| `id_persona` | integer | Enlace con `persona.id` |
| `estado` | boolean | Filtro de usuarios activos |
| `last_login_at` | timestamp | Auditoría de acceso |

### `administracion.persona` (solo columnas usadas)

| Columna | Tipo | Uso |
|---|---|---|
| `id` | integer PK | Enlace `users.id_persona` |
| `nombres` | varchar NOT NULL | Nombre completo |
| `p_apellido` | varchar | Primer apellido |
| `s_apellido` | varchar | Segundo apellido |
| `ci` | varchar NOT NULL | Carnet, mostrado en bandeja |

**Consulta típica del módulo**

```sql
SELECT u.id,
       COALESCE(NULLIF(TRIM(CONCAT_WS(' ', p.nombres, p.p_apellido, p.s_apellido)), ''), u.name) AS nombre
FROM administracion.users u
LEFT JOIN administracion.persona p ON p.id = u.id_persona
WHERE u.id = $1;
```

---

## 12.16 Datos derivados (no persistidos)

| Dato | Cálculo | Dónde |
|---|---|---|
| Espera hasta asignación | `fecha_asignacion - created_at` | Bandeja y app |
| Tiempo desde asignación | `now() - fecha_asignacion` mientras no finaliza | Bandeja |
| Tiempo de resolución | `fecha_fin - created_at` | Reporte Excel |
| Duración de trayecto | `fecha_llegada - fecha_en_camino` | Detalle |
| Cantidad de insistencias | `COUNT(soporte_re_solicitudes)` | Bandeja del operador |
| Última insistencia | `MAX(fecha)` + `motivo` | Bandeja del operador |
| Rol principal | Prioridad fija sobre roles activos | Login / `mis-roles` |
| Estado «derivada» de bandeja | Existencia de `soporte_reasignaciones` con asignación `DERIVADA` | Bandeja del técnico |

---

## 12.17 Resumen de cobertura

| Tabla | Columnas documentadas | Checks | FKs salientes | Índices |
|---|---:|---:|---:|---:|
| `soporte_solicitudes` | 12 | 0 | 1 | 1 (UK) |
| `soporte_solicitud_items` | 5 | 0 | 2 | 0 |
| `soporte_asignaciones` | 18 | 0 | 3 | 0 |
| `soporte_archivos_actas` | 6 | 0 | 1 | 0 |
| `soporte_calificaciones` | 7 | 1 | 2 | 2 |
| `soporte_contadores_diarios` | 2 | 1 | 0 | 0 |
| `soporte_fcm_tokens` | 5 | 0 | 1 | 0 |
| `soporte_notificaciones` | 8 | 0 | 0 | 2 |
| `soporte_re_solicitudes` | 4 | 0 | 1 | 0 |
| `soporte_reasignaciones` | 7 | 1 | 3 | 0 |
| `soporte_solicitud_adjuntos` | 6 | 0 | 1 | 1 |
| `soporte_tipos` | 5 | 0 | 0 | 0 |
| `soporte_tipo_opciones` | 6 | 0 | 1 | 1 |
| `soportes_usuarios_roles` | 3 | 0 | 0 | 0 |
