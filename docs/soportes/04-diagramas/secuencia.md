# 14. Diagramas de secuencia

Escenarios numerados `SC-nn`. Todos reflejan el comportamiento real del código (controlador → caso de uso/repositorio → PostgreSQL), no el deseado.

| ID | Escenario | Actores principales |
|---|---|---|
| SC-01 | Login y resolución de roles | Todos |
| SC-02 | Registro del token FCM | App |
| SC-03 | Crear solicitud con adjunto | USUARIO |
| SC-04 | Consultar bandeja por rol | USUARIO / OPERADOR / TECNICO |
| SC-05 | Asignar técnico | OPERADOR |
| SC-06 | Atención en sitio | TECNICO |
| SC-07 | Finalizar con acta | TECNICO |
| SC-08 | Derivar a otro técnico | TECNICO |
| SC-09 | Reasignar por operador | OPERADOR |
| SC-10 | Re-solicitar / insistir | USUARIO |
| SC-11 | Calificar al técnico | USUARIO |
| SC-12 | Exportar reporte Excel | OPERADOR / TECNICO |
| SC-13 | Gestionar roles y catálogo | ADMINISTRADOR |
| SC-14 | Registrar soporte manual | TECNICO |

---

## SC-01 — Login y resolución de roles

```mermaid
sequenceDiagram
    autonumber
    participant APP as App
    participant AUTH as AuthController
    participant UC as LoginUseCase
    participant DB as PostgreSQL

    APP->>AUTH: POST /api/auth/login {username, password, plataforma}
    AUTH->>UC: ejecutar(credenciales)
    UC->>DB: SELECT users JOIN persona WHERE username
    DB-->>UC: usuario + hash
    UC->>UC: bcrypt.compare(password, hash)
    alt credenciales inválidas
        UC-->>AUTH: error 401
        AUTH-->>APP: 401 Credenciales inválidas
    else credenciales válidas
        UC->>DB: SELECT rol_soporte FROM soportes_usuarios_roles WHERE id_usuario AND estado
        DB-->>UC: roles activos
        UC->>UC: calcular rol principal OPERADOR > ADMINISTRADOR > TECNICO > USUARIO
        UC->>UC: firmar JWT con id, rol y roles
        UC->>DB: UPDATE users.last_login_at
        UC-->>AUTH: accessToken + usuario
        AUTH-->>APP: 200 {accessToken, usuario}
        APP->>APP: guardar token y userData en SecureStore
    end
```

**Notas**

- Sin roles activos, `rol` = `SIN_ROL` y `roles` = `[]`.
- El JWT no tiene refresh; al expirar, la app limpia el almacenamiento y vuelve al login.

---

## SC-02 — Registro del token FCM

```mermaid
sequenceDiagram
    autonumber
    participant APP as App
    participant AUTH as AuthController
    participant REPO as UserAuthRepository
    participant DB as PostgreSQL

    APP->>APP: obtener token de expo-notifications
    APP->>AUTH: POST /api/auth/registrar-token {token, plataforma}
    AUTH->>REPO: guardarToken(idUsuario, token, plataforma)
    REPO->>DB: DELETE FROM soporte_fcm_tokens WHERE token_dispositivo = token
    REPO->>DB: INSERT INTO soporte_fcm_tokens (id_usuario, token_dispositivo, plataforma)
    DB-->>REPO: ok
    REPO-->>AUTH: ok
    AUTH-->>APP: 200
```

**Nota:** el `DELETE` + `INSERT` evita duplicados en la práctica, pero no hay `UNIQUE` que lo garantice ante concurrencia.

---

## SC-03 — Crear solicitud con adjunto

```mermaid
sequenceDiagram
    autonumber
    participant APP as App
    participant CTRL as SoportesController
    participant UC as CreateSolicitudUseCase
    participant DB as PostgreSQL
    participant FS as uploads/
    participant FCM as Firebase

    APP->>CTRL: GET /api/soportes/tipos-opciones
    CTRL->>DB: SELECT tipos + opciones
    DB-->>CTRL: catálogo
    CTRL-->>APP: 200 tipos y opciones

    APP->>CTRL: POST /api/soportes/solicitud {ubicacion, items[]}
    CTRL->>CTRL: ValidationPipe valida DTO
    CTRL->>UC: ejecutar(dto, idUsuario)
    UC->>DB: BEGIN
    UC->>DB: INSERT soporte_solicitudes (codigo_ticket = '')
    DB->>DB: trigger trg_generar_codigo_ticket_diario
    DB-->>UC: id + codigo_ticket SOP-YYYYMMDD-NNN
    loop cada ítem
        UC->>DB: INSERT soporte_solicitud_items
    end
    UC->>DB: COMMIT
    UC-->>CTRL: {idSolicitud, codigoTicket}
    CTRL-->>APP: 201

    opt hay adjunto
        APP->>CTRL: POST /api/soportes/solicitud/:id/adjunto (multipart)
        CTRL->>CTRL: multer valida tipo y tamaño 5 MB
        CTRL->>FS: guardar archivo
        CTRL->>DB: INSERT soporte_solicitud_adjuntos
        CTRL-->>APP: 201
    end

    CTRL->>FCM: notificar a operadores (best effort)
    FCM-->>APP: push
```

**Alternos**

- Ítem sin tipo o sin descripción → 400 del DTO.
- Fallo del adjunto → el ticket ya existe; la app avisa «se creó, pero no se pudo subir la imagen».
- Fallo de Firebase → se registra y la operación sigue.

---

## SC-04 — Consultar bandeja por rol

```mermaid
sequenceDiagram
    autonumber
    participant APP as App
    participant CTRL as SoportesController
    participant UC as ListarBandejasUseCase
    participant DB as PostgreSQL

    APP->>CTRL: GET /api/soportes/bandeja?rol=ROL&estado=&fecha=
    Note over CTRL: el rol llega por query, NO se contrasta con el JWT
    CTRL->>UC: ejecutar(rol, filtros, idUsuario)
    alt rol USUARIO
        UC->>DB: SELECT solicitudes WHERE id_usuario = actual
    else rol OPERADOR
        UC->>DB: SELECT todas las solicitudes + agregados
    else rol TECNICO
        UC->>DB: SELECT asignaciones WHERE id_soporte = actual
    else rol ADMINISTRADOR
        UC-->>CTRL: BadRequest — el administrador no usa bandeja
    end
    DB-->>UC: filas con tiempos calculados
    UC-->>CTRL: lista
    CTRL-->>APP: 200 {datos}
```

**Hallazgo asociado:** `S-01` — cualquier usuario autenticado puede pedir la bandeja de otro rol.

---

## SC-05 — Asignar técnico

```mermaid
sequenceDiagram
    autonumber
    participant APP as App
    participant CTRL as SoportesController
    participant REPO as PostgresSoporteRepository
    participant DB as PostgreSQL
    participant FCM as FcmNotificationService

    APP->>CTRL: GET /api/soportes/tecnicos/disponibles
    CTRL->>REPO: obtenerTecnicosDisponibles()
    REPO->>DB: SELECT users JOIN roles WHERE rol = TECNICO AND estado
    DB-->>REPO: técnicos
    REPO-->>CTRL: lista
    CTRL-->>APP: 200 técnicos

    APP->>CTRL: POST /api/soportes/asignar {idSolicitud, idTecnico, prioridad, instrucciones}
    CTRL->>REPO: asignarSoporteTransaccional(...)
    REPO->>DB: BEGIN
    REPO->>DB: SELECT solicitud FOR UPDATE
    DB-->>REPO: estado actual
    REPO->>REPO: validar estado PENDIENTE y ausencia de asignación activa
    REPO->>DB: SELECT primer ítem ORDER BY id LIMIT 1
    Note over REPO: si no hay ítem, crea uno genérico con tipo 1
    REPO->>DB: INSERT soporte_asignaciones (ASIGNADA, prioridad normalizada)
    REPO->>DB: UPDATE soporte_solicitudes SET estado = ASIGNADA
    REPO->>DB: COMMIT
    REPO-->>CTRL: asignación
    CTRL->>FCM: notificarAsignacion(...)
    FCM->>DB: INSERT soporte_notificaciones
    FCM->>FCM: enviar push a tokens del técnico
    CTRL-->>APP: 200
```

**Alternos**

- Ya asignada o no `PENDIENTE` → 409.
- Técnico inexistente → error; **no se valida que tenga rol TECNICO** (`S-02`).
- Push falla → la asignación queda hecha.

---

## SC-06 — Atención en sitio

```mermaid
sequenceDiagram
    autonumber
    participant APP as App
    participant CTRL as SoportesController
    participant REPO as PostgresSoporteRepository
    participant DB as PostgreSQL
    participant GPS as expo-location

    APP->>CTRL: POST /api/soportes/solicitud/:id/en-proceso
    CTRL->>REPO: ponerEnProcesoSolicitud(id, idTecnico)
    REPO->>DB: verificar asignación activa del técnico
    REPO->>DB: UPDATE asignacion SET estado = EN_PROCESO, fecha_inicio = now()
    REPO->>DB: UPDATE solicitud SET estado = EN_PROCESO
    REPO-->>CTRL: ok
    CTRL-->>APP: 200

    APP->>GPS: getCurrentPosition
    GPS-->>APP: lat, lng
    APP->>CTRL: POST /api/soportes/asignacion/:id/en-camino {latitud, longitud}
    CTRL->>REPO: registrarTecnicoEnCamino(...)
    REPO->>DB: UPDATE fecha_en_camino = COALESCE(actual, now()), lat, lng
    REPO-->>CTRL: ok
    CTRL-->>APP: 200

    APP->>GPS: getCurrentPosition al llegar
    APP->>CTRL: POST /api/soportes/asignacion/:id/llegada {latitud, longitud}
    CTRL->>REPO: registrarLlegadaTecnico(...)
    REPO->>REPO: validar que fecha_en_camino exista
    REPO->>DB: UPDATE fecha_llegada = COALESCE(actual, now()), lat, lng
    CTRL-->>APP: 200
```

**Alternos**

- Coordenadas fuera de rango → 400.
- Llegada sin «en camino» → 400.

---

## SC-07 — Finalizar con acta

```mermaid
sequenceDiagram
    autonumber
    participant APP as App
    participant CTRL as SoportesController
    participant REPO as PostgresSoporteRepository
    participant DB as PostgreSQL
    participant FS as uploads/soportes/actas
    participant FCM as FcmNotificationService

    APP->>CTRL: POST /api/soportes/asignacion/:id/finalizar (multipart)
    Note over APP,CTRL: campos: archivo, observacion, diagnostico
    CTRL->>CTRL: validar archivo presente y observación no vacía
    CTRL->>CTRL: multer valida JPG/JPEG/PNG/PDF y 5 MB
    CTRL->>FS: guardar acta-<timestamp>-<random>.<ext>
    CTRL->>REPO: finalizarSoporteTransaccional(...)
    REPO->>DB: BEGIN
    REPO->>DB: verificar asignación (rechaza solo si ya FINALIZADA)
    REPO->>DB: UPDATE asignacion SET estado = FINALIZADA, fecha_fin, observacion
    REPO->>DB: UPDATE solicitud SET estado = FINALIZADA
    REPO->>DB: INSERT soporte_archivos_actas
    REPO->>DB: COMMIT
    REPO-->>CTRL: ok
    CTRL->>FCM: notificarSoporteConcluido(...)
    FCM->>DB: INSERT soporte_notificaciones
    CTRL-->>APP: 200 {rutaActa}
```

**Observaciones de diseño**

- Se cierra **toda la solicitud**, aunque la asignación sea de un solo ítem (`N-01`).
- No se exige que la asignación esté `ASIGNADA`/`EN_PROCESO` (`N-03`).
- Si el archivo se guarda y la transacción falla, el archivo queda huérfano en disco.

---

## SC-08 — Derivar a otro técnico

```mermaid
sequenceDiagram
    autonumber
    participant APP as App
    participant CTRL as SoportesController
    participant REPO as PostgresSoporteRepository
    participant DB as PostgreSQL
    participant FCM as FcmNotificationService

    APP->>CTRL: POST /api/soportes/asignacion/:id/reasignar {idNuevoTecnico, justificacion}
    CTRL->>REPO: reasignarSoporteTransaccional(...)
    REPO->>DB: BEGIN
    REPO->>DB: SELECT asignación FOR UPDATE
    REPO->>REPO: validar técnico dueño, estado activo y destino distinto
    REPO->>DB: UPDATE asignación actual SET estado = DERIVADA, fecha_fin
    REPO->>DB: INSERT soporte_reasignaciones (rol_derivacion = TECNICO)
    REPO->>DB: INSERT nueva asignación (ASIGNADA, mismo ítem, prioridad e instrucciones)
    REPO->>DB: UPDATE solicitud SET estado = ASIGNADA
    REPO->>DB: COMMIT
    CTRL->>FCM: notificar derivación al destino
    CTRL-->>APP: 200
```

---

## SC-09 — Reasignar por operador

```mermaid
sequenceDiagram
    autonumber
    participant APP as App
    participant CTRL as SoportesController
    participant REPO as PostgresSoporteRepository
    participant DB as PostgreSQL
    participant FCM as FcmNotificationService

    APP->>CTRL: POST /api/soportes/solicitud/:id/reasignar-operador {idTecnico, justificacion, prioridad, instrucciones}
    CTRL->>CTRL: validar justificación, técnico y prioridad
    CTRL->>REPO: reasignarPorOperador(...)
    REPO->>DB: BEGIN
    REPO->>DB: SELECT última asignación de la solicitud FOR UPDATE
    REPO->>REPO: validar que exista y que el destino sea distinto
    REPO->>DB: UPDATE anterior SET estado = DERIVADA, fecha_fin
    REPO->>DB: INSERT soporte_reasignaciones (rol_derivacion = OPERADOR)
    REPO->>DB: INSERT nueva asignación ASIGNADA
    REPO->>DB: UPDATE solicitud SET estado = ASIGNADA
    REPO->>DB: COMMIT
    CTRL->>FCM: notificar al nuevo técnico
    CTRL-->>APP: 200
```

---

## SC-10 — Re-solicitar / insistir

```mermaid
sequenceDiagram
    autonumber
    participant APP as App
    participant CTRL as SoportesController
    participant REPO as PostgresSoporteRepository
    participant DB as PostgreSQL
    participant FCM as FcmNotificationService

    APP->>CTRL: POST /api/soportes/solicitud/:id/resolicitar {motivo}
    CTRL->>REPO: registrarReSolicitud(id, idUsuario, motivo)
    REPO->>DB: SELECT solicitud WHERE id AND id_usuario = actual
    alt no existe o no es del usuario
        REPO-->>CTRL: error
        CTRL-->>APP: 404/403
    else estado FINALIZADA
        REPO-->>CTRL: error
        CTRL-->>APP: 400
    else válida
        REPO->>DB: INSERT soporte_re_solicitudes (motivo)
        REPO->>DB: SELECT operadores activos y técnico asignado
        REPO-->>CTRL: destinatarios
        CTRL->>FCM: notificar insistencia a cada uno
        FCM->>DB: INSERT soporte_notificaciones
        CTRL-->>APP: 201
    end
```

---

## SC-11 — Calificar al técnico

```mermaid
sequenceDiagram
    autonumber
    participant APP as App
    participant CTRL as SoportesController
    participant REPO as PostgresSoporteRepository
    participant DB as PostgreSQL

    APP->>CTRL: GET /api/soportes/solicitud/:id/calificacion
    CTRL->>DB: SELECT calificación
    DB-->>CTRL: fila o vacío
    CTRL-->>APP: 200 o 404

    APP->>CTRL: POST /api/soportes/solicitud/:id/calificacion {calificacion}
    CTRL->>CTRL: validar valor MUY_BIEN | BIEN | MAL
    CTRL->>REPO: calificarSoporte(id, idUsuario, valor)
    REPO->>DB: SELECT solicitud del usuario y estado FINALIZADA
    REPO->>DB: SELECT asignación finalizada más reciente
    REPO->>DB: INSERT soporte_calificaciones
    alt ya existía calificación
        DB-->>REPO: violación UNIQUE(id_solicitud)
        REPO-->>CTRL: conflicto
        CTRL-->>APP: 409
    else ok
        REPO-->>CTRL: calificación
        CTRL-->>APP: 201
    end
```

---

## SC-12 — Exportar reporte Excel

```mermaid
sequenceDiagram
    autonumber
    participant APP as App
    participant CTRL as SoportesController
    participant XLS as ExcelReportService
    participant JWT as JwtService
    participant DB as PostgreSQL
    participant NAV as Navegador

    APP->>CTRL: POST /api/soportes/reporte-excel/enlace {fechaInicio, fechaFin, rol}
    CTRL->>DB: validar rol activo OPERADOR o TECNICO
    CTRL->>XLS: contar filas del filtro
    alt sin filas
        CTRL-->>APP: 400 sin datos
    else con filas
        CTRL->>JWT: firmar token excel_download con exp 2 min
        CTRL-->>APP: {token, nombreArchivo, total}
        APP->>NAV: abrir URL /api/soportes/reporte-excel/descargar?token=...
        NAV->>CTRL: GET con token
        CTRL->>JWT: verificar token y propósito
        CTRL->>XLS: generar XLSX con 14 columnas
        XLS->>DB: SELECT soportes concluidos
        XLS-->>CTRL: buffer
        CTRL-->>NAV: 200 application/vnd.openxmlformats-officedocument.spreadsheetml.sheet
    end
```

---

## SC-13 — Gestionar roles y catálogo

```mermaid
sequenceDiagram
    autonumber
    participant APP as App
    participant CTRL as SoportesController
    participant REPO as PostgresSoporteRepository
    participant DB as PostgreSQL

    APP->>CTRL: GET /api/soportes/roles/usuarios
    CTRL->>CTRL: validar rol ADMINISTRADOR
    CTRL->>DB: SELECT users + persona + roles
    CTRL-->>APP: usuarios con roles

    APP->>CTRL: POST /api/soportes/roles/asignar {idUsuario, rol}
    CTRL->>REPO: asignarRol(idUsuario, rol)
    REPO->>DB: buscar fila existente
    alt fila existe inactiva
        REPO->>DB: UPDATE estado = true
    else no existe
        REPO->>DB: INSERT soportes_usuarios_roles
    end
    CTRL-->>APP: 200

    APP->>CTRL: PATCH /api/soportes/roles/:id/quitar {rol}
    CTRL->>CTRL: impedir que el admin se quite ADMINISTRADOR
    CTRL->>DB: UPDATE estado = false
    CTRL-->>APP: 200

    APP->>CTRL: POST /api/soportes/tipos/:idTipo/opciones {nombre}
    CTRL->>DB: INSERT soporte_tipo_opciones
    CTRL-->>APP: 201

    APP->>CTRL: PATCH /api/soportes/tipos/opciones/:id/estado {estado}
    CTRL->>DB: UPDATE estado
    CTRL-->>APP: 200
```

---

## SC-14 — Registrar soporte manual

```mermaid
sequenceDiagram
    autonumber
    participant APP as App
    participant CTRL as SoportesController
    participant REPO as PostgresSoporteRepository
    participant DB as PostgreSQL

    APP->>CTRL: POST /api/soportes/manual {solicitante, ubicacion, descripcion, prioridad}
    CTRL->>CTRL: validar rol TECNICO
    CTRL->>REPO: crearSoporteManual(...)
    REPO->>DB: BEGIN
    REPO->>DB: INSERT solicitud es_manual = true, estado = EN_PROCESO, codigo = ''
    DB->>DB: trigger genera codigo_ticket
    REPO->>DB: INSERT ítem con id_tipo_soporte = 1
    REPO->>DB: INSERT asignación EN_PROCESO al propio técnico
    REPO->>DB: COMMIT
    REPO-->>CTRL: ids y código
    CTRL-->>APP: 201
```

**Nota:** el tipo 1 está hardcodeado; depende del seed (`N-04`).

---

## Trazabilidad de escenarios

| Escenario | RF | UC | Endpoints |
|---|---|---|---|
| SC-01 | RF-AUT-01, RF-AUT-05 | — | `POST /auth/login` |
| SC-02 | RF-AUT-02 | — | `POST /auth/registrar-token` |
| SC-03 | RF-SOL-01, RF-SOL-02 | UC-01 | `POST /soportes/solicitud`, `POST .../adjunto` |
| SC-04 | RF-SOL-03, RF-OPE-01, RF-TEC-01 | — | `GET /soportes/bandeja` |
| SC-05 | RF-OPE-02, RF-OPE-03, RF-NOT-01 | UC-02 | `POST /soportes/asignar` |
| SC-06 | RF-TEC-02, RF-TEC-03, RF-TEC-04 | UC-03 | `.../en-proceso`, `.../en-camino`, `.../llegada` |
| SC-07 | RF-TEC-05, RF-NOT-02 | UC-04 | `POST .../finalizar` |
| SC-08 | RF-TEC-06 | UC-05 | `POST .../reasignar` |
| SC-09 | RF-OPE-04, RF-NOT-04 | UC-06 | `POST .../reasignar-operador` |
| SC-10 | RF-SOL-06, RF-NOT-03 | UC-07 | `POST .../resolicitar` |
| SC-11 | RF-SOL-07, RF-SOL-08 | UC-08 | `POST/GET .../calificacion` |
| SC-12 | RF-REP-01..03 | UC-10 | `POST .../enlace`, `GET .../descargar` |
| SC-13 | RF-ADM-01..06 | UC-09, UC-12 | `/roles/*`, `/tipos/*` |
| SC-14 | RF-TEC-07 | UC-11 | `POST /soportes/manual` |
