# 5. Requisitos no funcionales

## 5.1 Seguridad

| ID | Requisito | Estado actual | Observación |
|---|---|---|---|
| RNF-SEG-01 | Toda ruta de soportes exige JWT válido | Cumple | `@UseGuards(JwtAuthGuard)` a nivel de controlador. |
| RNF-SEG-02 | El servidor valida el rol para cada operación | **Parcial** | Varios endpoints confían en el rol enviado por el cliente o no validan pertenencia. Ver `S-01` a `S-03`. |
| RNF-SEG-03 | Las contraseñas se almacenan con hash | Cumple (módulo auth) | `bcrypt` en autenticación. |
| RNF-SEG-04 | Los archivos se limitan por tipo y tamaño | Cumple | Actas: JPG/JPEG/PNG/PDF, 5 MB. Adjuntos: JPG/PNG/WebP/HEIC/HEIF, 5 MB. |
| RNF-SEG-05 | Los archivos no se sirven con nombres predecibles | Cumple | Nombre con timestamp + aleatorio. |
| RNF-SEG-06 | El enlace de descarga de Excel expira | Cumple | Token JWT de 2 minutos, un solo propósito. |
| RNF-SEG-07 | CORS restringido a orígenes conocidos | **No cumple** | `origin: '*'` con `credentials: true`. |
| RNF-SEG-08 | Protección contra fuerza bruta en login | No verificable | No se observa rate limiting en el módulo. |

## 5.2 Integridad y consistencia

| ID | Requisito | Estado actual |
|---|---|---|
| RNF-DAT-01 | Toda solicitud tiene código único | Cumple (unique index + trigger). |
| RNF-DAT-02 | No se puede calificar dos veces la misma solicitud | Cumple (`UNIQUE(id_solicitud)`). |
| RNF-DAT-03 | Los estados están restringidos por la base | **No cumple** (sin `CHECK`). |
| RNF-DAT-04 | Las prioridades están restringidas por la base | **No cumple** (sin `CHECK`; default `NORMAL`). |
| RNF-DAT-05 | Los roles no se duplican | **No cumple** (sin PK/UNIQUE en `soportes_usuarios_roles`). |
| RNF-DAT-06 | Las operaciones críticas son transaccionales | Cumple (query runner + commit/rollback en creación, asignación, derivación, cierre y reasignación). |
| RNF-DAT-07 | No hay asignaciones activas duplicadas por ticket | Cumple a nivel de aplicación (`FOR UPDATE` + verificación); no hay restricción en base. |

## 5.3 Rendimiento

| ID | Requisito | Objetivo | Estado |
|---|---|---|---|
| RNF-PER-01 | Respuesta de bandeja | < 1 s para 500 tickets | No medido; faltan índices en FKs (ver `E-07`). |
| RNF-PER-02 | Creación de solicitud | < 800 ms | Depende del trigger de código y de los ítems. |
| RNF-PER-03 | Subida de acta | < 3 s para 5 MB en red local | Almacenamiento local, sin CDN. |
| RNF-PER-04 | Reporte Excel | < 5 s para 1.000 filas | Generación en memoria con ExcelJS. |
| RNF-PER-05 | Notificación push | Asíncrona, no bloqueante | Cumple: se dispara sin esperar y los errores se registran. |

## 5.4 Disponibilidad y operación

| ID | Requisito | Estado |
|---|---|---|
| RNF-DIS-01 | El fallo de Firebase no impide crear/asignar/finalizar | Cumple (captura de errores y `.catch`). |
| RNF-DIS-02 | El fallo de una notificación interna no revierte la transacción | Cumple (`registrarNotificacion` captura el error). |
| RNF-DIS-03 | Los archivos persisten ante reinicios | Cumple si `./uploads` está en volumen persistente; **no verificado en despliegue**. |
| RNF-DIS-04 | Respaldo de base de datos | Responsabilidad de infraestructura; no documentado en el repo. |

## 5.5 Usabilidad y compatibilidad

| ID | Requisito | Estado |
|---|---|---|
| RNF-USA-01 | Interfaz en español, mobile-first | Cumple. |
| RNF-USA-02 | Funciona en Android, iOS y web (PWA) | Cumple (Expo + React Native Web). |
| RNF-USA-03 | Indicadores de carga y errores legibles | Cumple parcialmente: conviven `Alert` nativo, modal global y mensajes del backend. |
| RNF-USA-04 | Accesibilidad (contraste, tamaños táctiles) | No auditado. |
| RNF-USA-05 | La app informa cuando no hay conexión | **No cumple**: no hay manejo offline explícito. |

## 5.6 Mantenibilidad

| ID | Requisito | Estado |
|---|---|---|
| RNF-MAN-01 | Separación por capas (dominio/aplicación/infraestructura) | Cumple parcialmente: el controlador accede directo al repositorio en 15 endpoints. |
| RNF-MAN-02 | Contratos tipados y validados | Cumple en DTOs principales; varios endpoints usan `body: { ... }` sin DTO. |
| RNF-MAN-03 | Respuestas homogéneas | **No cumple**: conviven `{status, success, message, data}` y `{exito, datos}`. |
| RNF-MAN-04 | Esquema versionado por migraciones | **No cumple**: el esquema se gestiona con scripts sueltos y cambios manuales. |
| RNF-MAN-05 | Cobertura de pruebas automatizadas | **No cumple**: no hay pruebas del módulo. |

## 5.7 Observabilidad

| ID | Requisito | Estado |
|---|---|---|
| RNF-OBS-01 | Errores de base y negocio quedan en log | Cumple (`Logger` en el repositorio). |
| RNF-OBS-02 | Trazabilidad por ticket en logs | Parcial: se registra el error, no un correlation id. |
| RNF-OBS-03 | Métricas de uso/SLA | **No cumple**: los tiempos se calculan al vuelo, no se monitorean. |

## 5.8 Privacidad

| ID | Requisito | Estado |
|---|---|---|
| RNF-PRI-01 | Solo el solicitante ve sus datos y los de su ticket | **Parcial**: los endpoints de ítems, historial y acta no validan pertenencia (`S-03`). |
| RNF-PRI-02 | Las coordenadas GPS se usan solo para el trayecto | Cumple: se almacenan en la asignación y se muestran en el detalle. |
| RNF-PRI-03 | No se exponen credenciales en logs | Cumple en el módulo; el login no imprime la contraseña. |
