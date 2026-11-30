# 8. Matriz de trazabilidad

Trazabilidad requisito → caso de uso → endpoint → tabla → pantalla → prueba.

## 8.1 Autenticación

| RF | UC | Endpoint | Tablas | Pantalla | CP |
|---|---|---|---|---|---|
| RF-AUT-01 | — | `POST /auth/login` | `users`, `persona`, `soportes_usuarios_roles` | Login | CP-01, CP-02 |
| RF-AUT-02 | — | `POST /auth/registrar-token` | `soporte_fcm_tokens` | Login / inicio | CP-29 |
| RF-AUT-03 | — | — | — | Login, AppNavigator | CP-03 |
| RF-AUT-04 | — | — | — | Login | CP-04 |
| RF-AUT-05 | — | `GET /soportes/mis-roles` | `soportes_usuarios_roles` | AppNavigator | CP-05 |
| RF-AUT-06 | — | — | — | AppNavigator | CP-05 |

## 8.2 Solicitudes

| RF | UC | Endpoint | Tablas | Pantalla | CP |
|---|---|---|---|---|---|
| RF-SOL-01 | UC-01 | `POST /soportes/solicitud` | `soporte_solicitudes`, `soporte_solicitud_items` | CrearSolicitud | CP-06 |
| RF-SOL-02 | UC-01 | `POST /soportes/solicitud/:id/adjunto` | `soporte_solicitud_adjuntos` | CrearSolicitud | CP-07 |
| RF-SOL-03 | UC-01 | `GET /soportes/bandeja?rol=USUARIO` | `soporte_solicitudes`, `soporte_asignaciones` | Bandeja | CP-08 |
| RF-SOL-04 | — | `GET /soportes/solicitud/:id/items` | `soporte_solicitud_items` | TicketDetalle | CP-08 |
| RF-SOL-05 | — | `POST /soportes/solicitud/:id/items` | `soporte_solicitud_items` | TicketDetalle | CP-09 |
| RF-SOL-06 | UC-07 | `POST /soportes/solicitud/:id/resolicitar` | `soporte_re_solicitudes`, `soporte_notificaciones` | TicketDetalle | CP-10 |
| RF-SOL-07 | UC-08 | `POST /soportes/solicitud/:id/calificacion` | `soporte_calificaciones` | TicketDetalle | CP-11, CP-12 |
| RF-SOL-08 | UC-08 | `GET /soportes/solicitud/:id/calificacion` | `soporte_calificaciones` | TicketDetalle | CP-11 |
| RF-SOL-09 | — | `GET /soportes/solicitud/:id/acta` | `soporte_archivos_actas` | TicketDetalle | CP-22 |
| RF-SOL-10 | — | `GET /soportes/solicitud/:id/historial-tecnicos` | `soporte_asignaciones`, `soporte_reasignaciones` | TicketDetalle | CP-24 |
| RF-SOL-11 | — | `GET /soportes/notificaciones` | `soporte_notificaciones` | NotificacionesCampana | CP-29 |
| RF-SOL-12 | — | `PATCH /soportes/notificaciones/:id/leida` | `soporte_notificaciones` | NotificacionesCampana | CP-29 |
| RF-SOL-13 | — | `PATCH /soportes/notificaciones/leidas` | `soporte_notificaciones` | NotificacionesCampana | CP-29 |

## 8.3 Operador

| RF | UC | Endpoint | Tablas | Pantalla | CP |
|---|---|---|---|---|---|
| RF-OPE-01 | UC-02 | `GET /soportes/bandeja?rol=OPERADOR` | `soporte_solicitudes`, `soporte_asignaciones` | Bandeja | CP-14 |
| RF-OPE-02 | UC-02 | `POST /soportes/asignar` | `soporte_asignaciones`, `soporte_solicitudes` | TicketDetalle | CP-15, CP-16 |
| RF-OPE-03 | UC-02 | `POST /soportes/asignar` | `soporte_asignaciones` | TicketDetalle | CP-15 |
| RF-OPE-04 | UC-06 | `POST /soportes/solicitud/:id/reasignar-operador` | `soporte_asignaciones`, `soporte_reasignaciones` | TicketDetalle | CP-17 |
| RF-OPE-05 | UC-02 | `GET /soportes/tecnicos/disponibles` | `soportes_usuarios_roles`, `users` | TicketDetalle | CP-15 |
| RF-OPE-06 | — | — | — | Bandeja | CP-14 |
| RF-OPE-07 | UC-10 | `POST /soportes/reporte-excel/enlace` | `soporte_solicitudes`, `soporte_asignaciones` | Bandeja | CP-30 |

## 8.4 Técnico

| RF | UC | Endpoint | Tablas | Pantalla | CP |
|---|---|---|---|---|---|
| RF-TEC-01 | — | `GET /soportes/bandeja?rol=TECNICO` | `soporte_asignaciones`, `soporte_reasignaciones` | Bandeja | CP-18 |
| RF-TEC-02 | UC-03 | `POST /soportes/solicitud/:id/en-proceso` | `soporte_asignaciones`, `soporte_solicitudes` | TicketDetalle | CP-19 |
| RF-TEC-03 | UC-03 | `POST /soportes/asignacion/:id/en-camino` | `soporte_asignaciones` | TicketDetalle | CP-20 |
| RF-TEC-04 | UC-03 | `POST /soportes/asignacion/:id/llegada` | `soporte_asignaciones` | TicketDetalle | CP-21 |
| RF-TEC-05 | UC-04 | `POST /soportes/asignacion/:id/finalizar` | `soporte_asignaciones`, `soporte_solicitudes`, `soporte_archivos_actas` | TicketDetalle | CP-22, CP-23 |
| RF-TEC-06 | UC-05 | `POST /soportes/asignacion/:id/reasignar` | `soporte_reasignaciones`, `soporte_asignaciones` | TicketDetalle | CP-24 |
| RF-TEC-07 | UC-11 | `POST /soportes/manual` | `soporte_solicitudes`, `soporte_solicitud_items`, `soporte_asignaciones` | Bandeja | CP-25 |
| RF-TEC-08 | UC-10 | `POST /soportes/reporte-excel/enlace` | `soporte_solicitudes`, `soporte_asignaciones` | Bandeja | CP-30 |

## 8.5 Administrador

| RF | UC | Endpoint | Tablas | Pantalla | CP |
|---|---|---|---|---|---|
| RF-ADM-01 | UC-09 | `GET /soportes/roles/usuarios` | `users`, `persona`, `soportes_usuarios_roles` | GestionRoles | CP-26 |
| RF-ADM-02 | UC-09 | `POST /soportes/roles/asignar` | `soportes_usuarios_roles` | GestionRoles | CP-26 |
| RF-ADM-03 | UC-09 | `PATCH /soportes/roles/:idUsuario/quitar` | `soportes_usuarios_roles` | GestionRoles | CP-26, CP-27 |
| RF-ADM-04 | UC-12 | `GET /soportes/tipos-opciones` | `soporte_tipos`, `soporte_tipo_opciones` | GestionRoles | CP-28 |
| RF-ADM-05 | UC-12 | `POST /soportes/tipos/:idTipo/opciones` | `soporte_tipo_opciones` | GestionRoles | CP-28 |
| RF-ADM-06 | UC-12 | `PATCH /soportes/tipos/opciones/:idOpcion/estado` | `soporte_tipo_opciones` | GestionRoles | CP-28 |

## 8.6 Catálogos, notificaciones y reportes

| RF | UC | Endpoint | Tablas | Pantalla | CP |
|---|---|---|---|---|---|
| RF-CAT-01 | UC-01, UC-12 | `GET /soportes/tipos-opciones` | `soporte_tipos`, `soporte_tipo_opciones` | CrearSolicitud, GestionRoles | CP-06, CP-28 |
| RF-CAT-02 | UC-01 | `GET /soportes/sedes/:idSede/consultorios` | `consultorios` (externa) | CrearSolicitud | CP-06 |
| RF-NOT-01 | UC-02 | Push + campanita | `soporte_notificaciones`, `soporte_fcm_tokens` | NotificacionesCampana | CP-29 |
| RF-NOT-02 | UC-04 | Push + campanita | `soporte_notificaciones` | NotificacionesCampana | CP-22 |
| RF-NOT-03 | UC-07 | Push + campanita | `soporte_notificaciones` | NotificacionesCampana | CP-10 |
| RF-NOT-04 | UC-06 | Push + campanita | `soporte_notificaciones` | NotificacionesCampana | CP-17 |
| RF-REP-01 | UC-10 | `POST /soportes/reporte-excel/enlace` | `soporte_solicitudes`, `soporte_asignaciones` | Bandeja | CP-30 |
| RF-REP-02 | UC-10 | `GET /soportes/reporte-excel/descargar` | idem | Navegador | CP-30 |
| RF-REP-03 | UC-10 | `POST /soportes/reporte-excel/enlace` | idem | Bandeja | CP-30 |

## 8.7 Cobertura

| Métrica | Valor |
|---|---|
| RF documentados | 39 |
| RF con endpoint identificado | 35 |
| RF solo de app (sesión/biometría/cambio de rol) | 4 |
| Endpoints cubiertos | 30/30 |
| Tablas del módulo cubiertas | 14/14 |
| Pantallas cubiertas | 6/6 |
| Casos de prueba planificados | 32 |

> Los RF sin endpoint propio (RF-AUT-03, RF-AUT-04, RF-AUT-06, RF-OPE-06) se implementan en la app o en la lógica de navegación y se validan con pruebas de interfaz.
