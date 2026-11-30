# 4. Requisitos funcionales

Convención: `RF-<módulo>-<número>`. Cada requisito incluye actor, descripción, endpoint asociado y criterio de aceptación verificable.

## 4.1 Autenticación y sesión

| ID | Requisito | Actor | Endpoint | Criterio de aceptación |
|---|---|---|---|---|
| RF-AUT-01 | Iniciar sesión con usuario y contraseña | Todos | `POST /api/auth/login` | Con credenciales válidas devuelve `accessToken` y `usuario`; con inválidas, 401 y mensaje genérico. |
| RF-AUT-02 | Registrar el token FCM del dispositivo | Todos | `POST /api/auth/registrar-token` | El token queda asociado al usuario en `soporte_fcm_tokens`; re-registrarlo no duplica la fila. |
| RF-AUT-03 | Mantener la sesión entre aperturas | Todos | — | Si el JWT no expiró, la app restaura sesión y rol; si expiró, redirige al login. |
| RF-AUT-04 | Desbloquear con biometría local | Todos | — | Con biometría habilitada y hardware disponible, Face ID/huella abre la sesión sin escribir contraseña. |
| RF-AUT-05 | Consultar roles activos del usuario | Todos | `GET /api/soportes/mis-roles` | Devuelve `rol` principal y arreglo `roles`; sin roles devuelve `SIN_ROL`. |
| RF-AUT-06 | Cambiar de rol activo en la app | Multi-rol | — | El usuario con varios roles puede alternar sin volver a iniciar sesión. |

## 4.2 Solicitudes (rol USUARIO)

| ID | Requisito | Actor | Endpoint | Criterio de aceptación |
|---|---|---|---|---|
| RF-SOL-01 | Crear una solicitud con ubicación y uno o más problemas | USUARIO | `POST /api/soportes/solicitud` | Se crea la cabecera en `PENDIENTE`, se insertan los ítems y se devuelve `codigoTicket`. |
| RF-SOL-02 | Adjuntar una imagen al crear la solicitud | USUARIO | `POST /api/soportes/solicitud/:id/adjunto` | Se acepta JPG/PNG/WebP/HEIC/HEIF hasta 5 MB; se guarda en `soporte_solicitud_adjuntos`. |
| RF-SOL-03 | Ver mis solicitudes y su estado | USUARIO | `GET /api/soportes/bandeja?rol=USUARIO` | Solo devuelve solicitudes del usuario autenticado, con estado, técnico, tiempos y adjuntos. |
| RF-SOL-04 | Consultar el detalle de una solicitud | USUARIO | `GET /api/soportes/solicitud/:id/items` | Devuelve los ítems con su tipo y descripción. |
| RF-SOL-05 | Agregar otro problema a una solicitud existente | USUARIO | `POST /api/soportes/solicitud/:id/items` | Inserta un ítem nuevo; la solicitud conserva su estado. |
| RF-SOL-06 | Re-solicitar / insistir | USUARIO | `POST /api/soportes/solicitud/:id/resolicitar` | Solo sobre solicitudes propias no finalizadas; registra motivo y notifica a operadores y técnico. |
| RF-SOL-07 | Calificar al técnico | USUARIO | `POST /api/soportes/solicitud/:id/calificacion` | Solo sobre solicitud propia `FINALIZADA` y una única vez; valores `MUY_BIEN`, `BIEN`, `MAL`. |
| RF-SOL-08 | Consultar la calificación registrada | USUARIO | `GET /api/soportes/solicitud/:id/calificacion` | Devuelve la calificación y su fecha, o error si no existe. |
| RF-SOL-09 | Ver el acta de cierre | USUARIO | `GET /api/soportes/solicitud/:id/acta` | Devuelve nombre, ruta y tipo MIME del acta. |
| RF-SOL-10 | Ver el historial de técnicos y reasignaciones | USUARIO/OPERADOR | `GET /api/soportes/solicitud/:id/historial-tecnicos` | Devuelve asignaciones anteriores, justificaciones, fechas y roles de derivación. |
| RF-SOL-11 | Consultar notificaciones internas | Todos | `GET /api/soportes/notificaciones` | Devuelve hasta 50 notificaciones **no leídas** del usuario. |
| RF-SOL-12 | Marcar notificación como leída | Todos | `PATCH /api/soportes/notificaciones/:id/leida` | Solo si pertenece al usuario; actualiza `leida` y `leida_en`. |
| RF-SOL-13 | Marcar todas como leídas | Todos | `PATCH /api/soportes/notificaciones/leidas` | Devuelve la cantidad de notificaciones actualizadas. |

## 4.3 Operador

| ID | Requisito | Actor | Endpoint | Criterio de aceptación |
|---|---|---|---|---|
| RF-OPE-01 | Ver la bandeja de operador con filtros | OPERADOR | `GET /api/soportes/bandeja?rol=OPERADOR&estado=` | Devuelve tickets con solicitante, ubicación, tiempos, prioridad, insistencia y técnico. |
| RF-OPE-02 | Asignar un técnico | OPERADOR | `POST /api/soportes/asignar` | Crea asignación `ASIGNADA`, cambia cabecera a `ASIGNADA` y rechaza si ya hay asignación activa. |
| RF-OPE-03 | Definir prioridad e indicaciones | OPERADOR | `POST /api/soportes/asignar` | Guarda `prioridad` normalizada y `instrucciones_tecnico`. |
| RF-OPE-04 | Reasignar un ticket a otro técnico | OPERADOR | `POST /api/soportes/solicitud/:id/reasignar-operador` | Exige justificación y técnico distinto; cierra la asignación anterior como `DERIVADA` y crea una nueva. |
| RF-OPE-05 | Consultar técnicos disponibles | OPERADOR | `GET /api/soportes/tecnicos/disponibles` | Devuelve usuarios con rol `TECNICO` activo. |
| RF-OPE-06 | Ver KPIs y filtros por fecha | OPERADOR | UI | La bandeja muestra pendientes, asignadas, en proceso, derivadas y finalizadas; filtra por hoy, ayer, semana, mes o fecha específica. |
| RF-OPE-07 | Exportar reporte Excel | OPERADOR | `POST /api/soportes/reporte-excel/enlace` | Genera enlace temporal de 2 minutos con los soportes concluidos del rol. |

## 4.4 Técnico

| ID | Requisito | Actor | Endpoint | Criterio de aceptación |
|---|---|---|---|---|
| RF-TEC-01 | Ver tareas asignadas y derivadas | TECNICO | `GET /api/soportes/bandeja?rol=TECNICO` | Devuelve asignaciones activas y el historial de derivadas del técnico. |
| RF-TEC-02 | Poner el ticket en proceso | TECNICO | `POST /api/soportes/solicitud/:id/en-proceso` | Cambia asignación y cabecera a `EN_PROCESO`; registra `fecha_inicio`. |
| RF-TEC-03 | Registrar inicio del trayecto | TECNICO | `POST /api/soportes/asignacion/:id/en-camino` | Guarda `fecha_en_camino`, latitud y longitud; valida rango de coordenadas. |
| RF-TEC-04 | Registrar llegada | TECNICO | `POST /api/soportes/asignacion/:id/llegada` | Exige haber registrado “en camino”; guarda `fecha_llegada` y coordenadas. |
| RF-TEC-05 | Finalizar el soporte con acta | TECNICO | `POST /api/soportes/asignacion/:id/finalizar` | Exige archivo y diagnóstico; crea acta, cierra asignación y marca la solicitud `FINALIZADA`. |
| RF-TEC-06 | Derivar a otro técnico | TECNICO | `POST /api/soportes/asignacion/:id/reasignar` | Exige justificación; cierra la asignación actual como `DERIVADA` y crea una nueva `ASIGNADA`. |
| RF-TEC-07 | Registrar soporte manual | TECNICO | `POST /api/soportes/manual` | Crea solicitud `EN_PROCESO` con `es_manual = true`, solicitante manual y una asignación al propio técnico. |
| RF-TEC-08 | Exportar reporte Excel | TECNICO | `POST /api/soportes/reporte-excel/enlace` | Igual que operador, limitado a sus tickets concluidos. |

## 4.5 Administrador

| ID | Requisito | Actor | Endpoint | Criterio de aceptación |
|---|---|---|---|---|
| RF-ADM-01 | Listar usuarios y roles | ADMINISTRADOR | `GET /api/soportes/roles/usuarios` | Devuelve usuarios activos con rol principal, roles activos y datos de persona. |
| RF-ADM-02 | Asignar rol | ADMINISTRADOR | `POST /api/soportes/roles/asignar` | Acepta `USUARIO`, `OPERADOR`, `TECNICO`, `ADMINISTRADOR`; reactiva el rol si existía inactivo. |
| RF-ADM-03 | Quitar rol | ADMINISTRADOR | `PATCH /api/soportes/roles/:idUsuario/quitar` | Desactiva el rol indicado o todos; impide que el admin se quite su propio rol ADMINISTRADOR. |
| RF-ADM-04 | Consultar tipos y opciones | ADMINISTRADOR | `GET /api/soportes/tipos-opciones` | Devuelve tipos con sus opciones, incluyendo estado. |
| RF-ADM-05 | Crear opción de tipo | ADMINISTRADOR | `POST /api/soportes/tipos/:idTipo/opciones` | Nombre obligatorio de hasta 120 caracteres; tipo debe existir y estar activo. |
| RF-ADM-06 | Activar/desactivar opción | ADMINISTRADOR | `PATCH /api/soportes/tipos/opciones/:idOpcion/estado` | Cambia `estado` y la opción deja de mostrarse en la app. |

## 4.6 Catálogos y notificaciones

| ID | Requisito | Actor | Endpoint | Criterio de aceptación |
|---|---|---|---|---|
| RF-CAT-01 | Consultar tipos de soporte con opciones activas | Todos | `GET /api/soportes/tipos-opciones` | Devuelve los 4 tipos y sus opciones; la app oculta las inactivas. |
| RF-CAT-02 | Consultar consultorios por sede | Todos | `GET /api/soportes/sedes/:idSede/consultorios` | Devuelve consultorios y `tiene_consultorios`. |
| RF-NOT-01 | Notificar asignación al técnico | Sistema | Push + campanita | Al asignar o reasignar, el técnico recibe título, mensaje y datos del ticket. |
| RF-NOT-02 | Notificar cierre al usuario | Sistema | Push + campanita | Al finalizar, el usuario recibe aviso con código de ticket y URL del acta. |
| RF-NOT-03 | Notificar insistencia | Sistema | Push + campanita | Al re-solicitar, operadores y técnico reciben aviso con ubicación y motivo. |
| RF-NOT-04 | Notificar derivación al técnico destino | Sistema | Push + campanita | Al reasignar por operador, el nuevo técnico recibe aviso. |

## 4.7 Reportería

| ID | Requisito | Actor | Endpoint | Criterio de aceptación |
|---|---|---|---|---|
| RF-REP-01 | Generar enlace de descarga | OPERADOR/TECNICO | `POST /api/soportes/reporte-excel/enlace` | Valida rol activo y devuelve token, nombre de archivo y total. |
| RF-REP-02 | Descargar Excel | Público con token | `GET /api/soportes/reporte-excel/descargar?token=` | Valida token de tipo `excel_download`, vigencia y rol; responde XLSX con 14 columnas. |
| RF-REP-03 | Filtrar por fecha | OPERADOR/TECNICO | `POST .../enlace` | Aplica `fechaInicio`/`fechaFin` sobre soportes concluidos; si no hay filas, responde 400. |

## 4.8 Resumen

- **Requisitos funcionales:** 39.
- **Endpoints:** 30 (28 de soportes + 2 de autenticación).
- **Roles:** 4.
- **Estados de solicitud:** 4.
- **Estados de asignación:** 4.
