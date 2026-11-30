# 18. Catálogo de API

**Base URL:** `/api`
**Autenticación:** `Authorization: Bearer <JWT>` en todas las rutas de `/api/soportes`.
**Formato:** JSON UTF-8 salvo las subidas `multipart/form-data`.
**Swagger:** disponible en la ruta configurada en `server/src/config/swagger.ts`.

> ⚠️ **Respuestas no homogéneas.** Conviven tres envolturas:
>
> - `{ status, success, message, data }` — casos de uso principales.
> - `{ exito, datos }` — endpoints auxiliares.
> - `{ status, exito, success, mensaje, message, datos, data }` — gestión de roles.
>
> La app tolera las tres. Cualquier cliente nuevo debe hacerlo también.

---

## 18.1 Autenticación (`/auth`)

### `POST /auth/login`

| Campo | Valor |
|---|---|
| Auth | Pública |
| Body | `{ username, password, plataforma }` |
| Respuesta 200 | `{ accessToken, usuario: { id, nombre, rol, roles, ... } }` |
| Errores | `401` credenciales inválidas |

### `POST /auth/registrar-token`

| Campo | Valor |
|---|---|
| Auth | JWT |
| Body | `{ token, plataforma }` |
| Respuesta 200 | `{ ok: true }` |
| Efecto | `DELETE` por token + `INSERT` en `soporte_fcm_tokens` |

---

## 18.2 Solicitudes

### `POST /soportes/solicitud`

Crea la cabecera y sus ítems en una transacción. El trigger asigna `codigo_ticket`.

```json
{
  "piso": "2",
  "oficina": "Dirección",
  "consultorio": "Consultorio 3",
  "items": [
    { "id_tipo_soporte": 1, "descripcion": "No enciende. Opción: Monitor" }
  ]
}
```

| Campo | Valor |
|---|---|
| Auth | JWT |
| Respuesta 201 | `{ status, success, message, data: { idSolicitud, codigoTicket } }` |
| Errores | `400` DTO inválido · `500` si falta el trigger |

### `POST /soportes/manual`

| Campo | Valor |
|---|---|
| Auth | JWT + rol `TECNICO` activo |
| Body | `{ solicitante, piso, oficina, consultorio, descripcion, prioridad }` |
| Respuesta 201 | `{ data: { idSolicitud, idAsignacion, codigoTicket } }` |
| Errores | `403` sin rol TECNICO |
| Nota | Usa `id_tipo_soporte = 1` hardcodeado y crea la asignación en `EN_PROCESO`. |

### `POST /soportes/solicitud/:id/items`

| Campo | Valor |
|---|---|
| Auth | JWT (**sin validar pertenencia**) |
| Body | `{ id_tipo_soporte, descripcion }` |
| Respuesta 200 | `{ exito: true, mensaje }` |
| Riesgo | `S-03` — cualquier autenticado puede agregar ítems a cualquier ticket |

### `GET /soportes/solicitud/:id/items`

| Campo | Valor |
|---|---|
| Auth | JWT (**sin validar pertenencia**) |
| Respuesta 200 | `{ exito: true, datos: [{ id, id_tipo_soporte, tipo, descripcion }] }` |

### `GET /soportes/solicitud/:id/historial-tecnicos`

| Campo | Valor |
|---|---|
| Auth | JWT (**sin validar pertenencia**) |
| Respuesta 200 | `{ exito, datos: [{ tecnico, estado, fecha_asignacion, fecha_fin, justificacion, rol_derivacion }] }` |

### `GET /soportes/solicitud/:id/acta`

| Campo | Valor |
|---|---|
| Auth | JWT (**sin validar pertenencia**) |
| Respuesta 200 | `{ exito, datos: { nombre_archivo, ruta_url, tipo_mime, created_at } }` |
| Respuesta sin acta | `datos: null` |

### `POST /soportes/solicitud/:id/adjunto`

| Campo | Valor |
|---|---|
| Auth | JWT + dueño del ticket |
| Content-Type | `multipart/form-data`, campo `archivo` |
| Formatos | JPG, PNG, WebP, HEIC, HEIF |
| Tamaño | ≤ 5 MB |
| Respuesta 201 | `{ exito: true, datos }` |
| Errores | `400` sin archivo o tipo inválido · `403` ticket ajeno |

### `POST /soportes/solicitud/:id/resolicitar`

| Campo | Valor |
|---|---|
| Auth | JWT + dueño del ticket |
| Body | `{ observacion }` o `{ motivo }` |
| Respuesta 201 | `{ status, success, message, alerta }` |
| Efecto | Inserta `soporte_re_solicitudes` y notifica a operadores y técnico |
| Errores | `400` ticket finalizado · `403/404` ticket ajeno |

### `GET|POST /soportes/solicitud/:id/calificacion`

| Método | Body | Respuesta |
|---|---|---|
| `GET` | — | `200 { data: { calificacion, created_at } }` · `400` si no existe |
| `POST` | `{ calificacion: "MUY_BIEN" \| "BIEN" \| "MAL" }` | `201 { data }` |

| Validación | Detalle |
|---|---|
| Pertenencia | Solo el dueño |
| Estado | Solo `FINALIZADA` |
| Unicidad | `UNIQUE(id_solicitud)` → `409` si repite |

---

## 18.3 Bandejas y consultas

### `GET /soportes/bandeja`

| Query | Valores | Obligatorio |
|---|---|---|
| `rol` | `USUARIO`, `OPERADOR`, `TECNICO` | Sí |
| `estado` | Estado a filtrar | No |
| `fecha` | Fecha o etiqueta de filtro | No |

| Campo | Valor |
|---|---|
| Auth | JWT |
| Respuesta 200 | `{ status, success, message, data: [...] }` |
| Errores | `400` para `ADMINISTRADOR` («El Administrador no utiliza la bandeja de tickets») |
| Riesgo | `S-01` — el `rol` de la query no se contrasta con el JWT |

Cada fila incluye, según el rol: `id_solicitud`, `codigo_ticket`, `fecha_solicitud`, `piso`, `oficina`, `consultorio`, `estado`, `es_manual`, `solicitante_manual`, `nombre_usuario`, `ci_usuario`, `cantidad_resolicitudes`, `ultima_resolicitud`, `tecnico`, `id_asignacion`, `prioridad`, `fecha_asignacion`, `fecha_inicio`, `fecha_fin`, `tiempos`.

### `GET /soportes/tecnicos/disponibles`

| Campo | Valor |
|---|---|
| Auth | JWT |
| Respuesta 200 | `{ exito, datos: [{ id, nombre }] }` |
| Fuente | `users JOIN soportes_usuarios_roles WHERE rol = TECNICO AND estado` |

### `GET /soportes/mis-roles`

| Campo | Valor |
|---|---|
| Auth | JWT |
| Respuesta 200 | `{ status, success, rol, roles }` |
| Regla | Rol principal `OPERADOR > ADMINISTRADOR > TECNICO > USUARIO` |

### `GET /soportes/sedes/:idSede/consultorios`

| Campo | Valor |
|---|---|
| Auth | JWT |
| Respuesta 200 | `{ exito, tiene_consultorios, datos }` |

### `GET /soportes/tipos-opciones`

| Campo | Valor |
|---|---|
| Auth | JWT |
| Respuesta 200 | `{ exito, datos: [{ id, nombre, opciones: [{ id, nombre, estado }] }] }` |

---

## 18.4 Asignación y atención

### `POST /soportes/asignar`

```json
{
  "idSolicitud": 1042,
  "idTecnico": 48,
  "prioridad": "ALTA",
  "instruccionesTecnico": "Revisar UPS antes de cambiar la fuente"
}
```

| Campo | Valor |
|---|---|
| Auth | JWT (**no valida rol OPERADOR**) |
| Respuesta 201 | `{ status, success, message, data }` |
| Errores | `409` ya asignada o no `PENDIENTE` · `400` sin ítem/técnico |
| Nota | Asigna el **primer ítem**; normaliza prioridad a `BAJA/MEDIA/ALTA` |

### `POST /soportes/solicitud/:id/en-proceso`

| Campo | Valor |
|---|---|
| Auth | JWT + técnico dueño |
| Respuesta 200 | `{ status, success, message, data }` |
| Efecto | Asignación y cabecera `EN_PROCESO`, `fecha_inicio` |

### `POST /soportes/asignacion/:id/en-camino`

| Body | `{ latitud, longitud }` |
|---|---|
| Validación | −90 ≤ lat ≤ 90; −180 ≤ lng ≤ 180 |
| Efecto | `fecha_en_camino = COALESCE(actual, now())` + coordenadas |
| Errores | `400` coordenadas inválidas · `403` asignación ajena |

### `POST /soportes/asignacion/:id/llegada`

| Body | `{ latitud, longitud }` |
|---|---|
| Validación | Debe existir `fecha_en_camino` |
| Efecto | `fecha_llegada = COALESCE(actual, now())` + coordenadas |
| Errores | `400` sin «en camino» |

### `POST /soportes/asignacion/:id/finalizar`

| Campo | Valor |
|---|---|
| Auth | JWT + técnico dueño |
| Content-Type | `multipart/form-data` |
| Campos | `archivo` (obligatorio), `observacion` (obligatorio) |
| Formatos | JPG, JPEG, PNG, PDF |
| Tamaño | ≤ 5 MB |
| Respuesta 200 | `{ status, success, message, data }` |
| Efecto | Asignación y **toda la solicitud** `FINALIZADA`; inserta acta; notifica al usuario |
| Errores | `400` sin archivo, sin diagnóstico, formato o tamaño |

### `POST /soportes/asignacion/:id/reasignar`

| Campo | Valor |
|---|---|
| Auth | JWT + técnico dueño |
| Body | `{ idNuevoTecnico, justificacion }` |
| Efecto | Actual `DERIVADA`; nueva `ASIGNADA`; registro con `rol_derivacion = TECNICO` |
| Errores | `400` sin justificación o destino igual · asignación no activa |

### `POST /soportes/solicitud/:id/reasignar-operador`

| Campo | Valor |
|---|---|
| Auth | JWT (**no valida rol OPERADOR**) |
| Body | `{ idTecnico, justificacion, prioridad?, instruccionesTecnico? }` |
| Efecto | Actual `DERIVADA`; nueva `ASIGNADA`; `rol_derivacion = OPERADOR`; push al destino |
| Errores | `400` sin técnico o justificación |

---

## 18.5 Notificaciones

### `GET /soportes/notificaciones`

| Campo | Valor |
|---|---|
| Auth | JWT |
| Respuesta 200 | `{ status, success, data: [ { id, titulo, mensaje, datos, leida, creado_en } ] }` |
| Regla | Solo no leídas, máximo 50, orden descendente |

### `PATCH /soportes/notificaciones/:id/leida`

| Campo | Valor |
|---|---|
| Auth | JWT + dueño |
| Respuesta 200 | `{ status, success, data }` |
| Errores | `400` no existe o no pertenece |

### `PATCH /soportes/notificaciones/leidas`

| Campo | Valor |
|---|---|
| Auth | JWT |
| Respuesta 200 | `{ status, success, data: { cantidad } }` |

---

## 18.6 Administración de roles y catálogo

### `GET /soportes/roles/usuarios`

| Campo | Valor |
|---|---|
| Auth | JWT + `ADMINISTRADOR` (token o BD) |
| Respuesta 200 | `{ status, exito, success, datos, data }` |
| Contenido | Usuarios con rol principal, roles activos, nombre, CI, estado |

### `POST /soportes/roles/asignar`

| Body | `{ id_usuario \| idUsuario, rol_soporte \| rolSoporte }` |
|---|---|
| Auth | `ADMINISTRADOR` |
| Efecto | Reactiva fila inactiva o inserta una nueva |
| Errores | `400` faltan datos · `403` no admin |

### `PATCH /soportes/roles/:idUsuario/quitar`

| Body | `{ rol_soporte? }` (sin rol = quita todos) |
|---|---|
| Auth | `ADMINISTRADOR` |
| Restricción | No puede quitarse su propio `ADMINISTRADOR` |
| Efecto | `estado = false` (no borra) |

### `POST /soportes/tipos/:idTipo/opciones`

| Body | `{ nombre }` (≤ 120) |
|---|---|
| Auth | `ADMINISTRADOR` |
| Errores | `400` tipo inexistente/inactivo o nombre inválido |
| Restricción | `UNIQUE(id_tipo_soporte, nombre)` |

### `PATCH /soportes/tipos/opciones/:idOpcion/estado`

| Body | `{ estado: boolean }` |
|---|---|
| Auth | `ADMINISTRADOR` |
| Efecto | Oculta/muestra la opción en la app |

---

## 18.7 Reportería

### `POST /soportes/reporte-excel/enlace`

| Body | `{ rol: "OPERADOR" \| "TECNICO", fechaInicio?, fechaFin?, etiquetaFiltro? }` |
|---|---|
| Auth | JWT + rol activo solicitado |
| Respuesta 200 | `{ status, success, data: { token, nombreArchivo, total } }` |
| Errores | `403` rol inválido o no activo · `400` sin datos |
| Token | JWT con `tipo = excel_download`, expira en 2 minutos |

### `GET /soportes/reporte-excel/descargar?token=...`

| Campo | Valor |
|---|---|
| Auth | Token de query (no Bearer) |
| Respuesta 200 | XLSX (`application/vnd.openxmlformats-officedocument.spreadsheetml.sheet`) |
| Errores | `401` token inválido/expirado |
| Contenido | 14 columnas + fila de totales |

---

## 18.8 Matriz de autorización real

| Endpoint | JWT | Rol validado en servidor | Pertenencia validada |
|---|---:|---:|---:|
| `POST /solicitud` | Sí | No | — |
| `POST /manual` | Sí | Sí (`TECNICO`) | — |
| `POST /asignar` | Sí | **No** | — |
| `POST /asignacion/:id/reasignar` | Sí | No (dueño en SQL) | Sí (técnico) |
| `POST /asignacion/:id/finalizar` | Sí | No (dueño en SQL) | Sí (técnico) |
| `GET /bandeja` | Sí | **No** | Parcial |
| `GET /solicitud/:id/items` | Sí | **No** | **No** |
| `POST /solicitud/:id/items` | Sí | **No** | **No** |
| `GET /solicitud/:id/historial-tecnicos` | Sí | **No** | **No** |
| `GET /solicitud/:id/acta` | Sí | **No** | **No** |
| `POST /solicitud/:id/adjunto` | Sí | No | Sí |
| `POST /solicitud/:id/resolicitar` | Sí | No | Sí |
| `GET/POST /solicitud/:id/calificacion` | Sí | No | Sí |
| `GET /tecnicos/disponibles` | Sí | **No** | — |
| `GET /mis-roles` | Sí | — | Sí |
| `GET /notificaciones` | Sí | — | Sí |
| `PATCH /notificaciones/*` | Sí | — | Sí |
| `POST /solicitud/:id/en-proceso` | Sí | No | Sí (técnico) |
| `POST /asignacion/:id/en-camino` | Sí | No | Sí (técnico) |
| `POST /asignacion/:id/llegada` | Sí | No | Sí (técnico) |
| `POST /solicitud/:id/reasignar-operador` | Sí | **No** | — |
| `GET /roles/usuarios` | Sí | **Sí** | — |
| `POST /roles/asignar` | Sí | **Sí** | — |
| `PATCH /roles/:id/quitar` | Sí | **Sí** | — |
| `GET /sedes/:id/consultorios` | Sí | **No** | — |
| `GET /tipos-opciones` | Sí | **No** | — |
| `POST /tipos/:id/opciones` | Sí | **Sí** | — |
| `PATCH /tipos/opciones/:id/estado` | Sí | **Sí** | — |
| `POST /reporte-excel/enlace` | Sí | **Sí** | — |
| `GET /reporte-excel/descargar` | Token | Sí (en token) | — |

**Resumen:** 5 endpoints validan rol explícitamente; el resto confía en el JWT y, en algunos casos, en el filtro SQL por usuario. Ver hallazgos `S-01` a `S-04`.

---

## 18.9 Códigos de error usados

| Código | Uso |
|---|---|
| `400` | DTO inválido, archivo faltante, estado incompatible, coordenadas fuera de rango |
| `401` | Token ausente, inválido o expirado |
| `403` | Rol insuficiente o recurso ajeno |
| `404` | Recurso inexistente |
| `409` | Conflicto de asignación o calificación duplicada |
| `500` | Error de base (incluye trigger ausente) |

El filtro `SoporteExceptionFilter` normaliza parte de los errores; otros salen con el formato por defecto de NestJS.
