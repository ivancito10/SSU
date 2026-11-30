# 19. Interfaz de usuario

La app está construida con **Expo / React Native** y corre también como **PWA** en navegador. Es mobile-first, en español, con un único tema claro.

## 19.1 Inventario de pantallas

| Pantalla | Archivo | Roles | Propósito |
|---|---|---|---|
| `LoginScreen` | `features/auth/screens/LoginScreen.tsx` | Público | Autenticación y biometría |
| `BandejaScreen` | `features/soportes/screens/BandejaScreen.tsx` | USUARIO, OPERADOR, TECNICO | Listado de tickets, KPIs, filtros, exportación |
| `TicketDetalleScreen` | `features/soportes/screens/TicketDetalleScreen.tsx` | Todos | Detalle y todas las acciones del ticket |
| `CrearSolicitudScreen` | `features/soportes/screens/CrearSolicitudScreen.tsx` | Todos | Alta de solicitud con ítems y adjunto |
| `GestionRolesScreen` | `features/soportes/screens/GestionRolesScreen.tsx` | ADMINISTRADOR | Roles de usuarios y catálogo de tipos/opciones |
| `SinRolScreen` | `features/soportes/screens/SinRolScreen.tsx` | SIN_ROL | Mensaje de acceso pendiente |

## 19.2 Login

**Elementos**

- Logo institucional, campo usuario, campo contraseña, botón «Ingresar».
- Enlace «Olvidé mi contraseña» (fuera del módulo).
- Botón de biometría (Face ID / huella) cuando está habilitado.
- Aviso de sesión cerrada por inactividad (15 min) o por expiración.

**Estados**

| Estado | Comportamiento |
|---|---|
| Inicial | Verifica hardware biométrico y sesión guardada |
| Autenticando | Deshabilita el botón y muestra indicador |
| Error | Mensaje genérico «Credenciales inválidas» |
| Biometría disponible | Intenta desbloqueo automático una vez |

**Observaciones**

- No hay «recordar usuario».
- No hay recuperación de contraseña en la app.
- La biometría solo desbloquea una sesión previamente guardada; no reemplaza el login.

## 19.3 Bandeja

**Estructura**

1. Cabecera con nombre, rol activo y selector de rol.
2. Campanita con contador de no leídas.
3. Tres tarjetas KPI (según rol).
4. Pestañas `PENDIENTES` / `CONCLUIDAS`.
5. Filtros por KPI: `PENDIENTES`, `ASIGNADAS`, `EN_PROCESO`, `DERIVADAS`, `FINALIZADAS`, `ACTIVOS`, `TODOS`.
6. Filtro de fecha para concluidas: `TODAS`, `HOY`, `AYER`, `SEMANA`, `MES`, `ESPECÍFICA` (calendario).
7. Lista de tarjetas de ticket.
8. Botón flotante para crear solicitud.
9. Botón de exportación Excel (solo OPERADOR/TECNICO en pestaña de concluidas).

**Tarjeta de ticket**

- Código `SOP-YYYYMMDD-NNN` y estado con color.
- Solicitante (o «Soporte manual»).
- Ubicación: piso, oficina, consultorio.
- Tipo(s) de problema.
- Técnico asignado y prioridad.
- Tiempos: espera, desde asignación, resolución.
- Insignia de insistencias con cantidad y último motivo.
- Botón «Ver detalle».

**Tabs y KPIs por rol**

| Rol | Tab Pendientes | Tab Concluidas | KPIs |
|---|---|---|---|
| USUARIO | Sus tickets no finalizados | Sus tickets finalizados | Pendientes, en proceso, finalizadas |
| OPERADOR | Todos los no finalizados | Finalizadas | Pendientes, asignadas, en proceso, derivadas |
| TECNICO | Asignadas a él | Finalizadas propias | Asignadas, en proceso, derivadas |

**Filtro «Derivadas»**

- No usa el estado de la cabecera (que nunca es `DERIVADA`), sino una segunda consulta `GET /bandeja?estado=DERIVADA`.
- Es la excepción a la regla de que el estado del ticket manda.

**Exportación**

- Solo habilitada en `CONCLUIDAS`/`FINALIZADAS`, nunca en `DERIVADAS`.
- Envía `rol`, `fechaInicio`, `fechaFin` y `etiquetaFiltro`.
- Si no hay datos, muestra el mensaje del backend.

**Riesgo de UI**

- Si el backend no devuelve el rol, la pantalla asume `OPERADOR` (`BandejaScreen.tsx:189`), lo que amplifica el hallazgo `S-01`.

## 19.4 Detalle del ticket

Es la pantalla más densa: concentra todas las acciones. Se muestra por bloques.

| Bloque | Contenido | Visible para |
|---|---|---|
| Cabecera | Código, estado, fechas, prioridad | Todos |
| Solicitante | Nombre, CI, ubicación, adjuntos | Todos |
| Problemas | Lista de ítems con tipo y descripción | Todos |
| Técnico | Nombre, prioridad, instrucciones, tiempos | Todos |
| Trayecto | En camino / llegada con coordenadas y enlace a mapa | Todos |
| Historial | Asignaciones y derivaciones con justificación | Todos |
| Acta | Archivo y descarga | Todos |
| Calificación | Estrellas / opciones y resultado | USUARIO |
| Acciones | Según rol y estado | Ver matriz |

**Matriz de acciones**

| Acción | Rol | Condición | Endpoint |
|---|---|---|---|
| Insistir | USUARIO dueño | No finalizada | `POST .../resolicitar` |
| Agregar problema | USUARIO dueño | No finalizada | `POST .../items` |
| Calificar | USUARIO dueño | Finalizada y sin calificar | `POST .../calificacion` |
| Asignar | OPERADOR | `PENDIENTE` | `POST /asignar` |
| Reasignar | OPERADOR | Con asignación | `POST .../reasignar-operador` |
| En proceso | TECNICO dueño | `ASIGNADA` | `POST .../en-proceso` |
| En camino | TECNICO dueño | `ASIGNADA`/`EN_PROCESO` | `POST .../en-camino` |
| Llegada | TECNICO dueño | Con «en camino» | `POST .../llegada` |
| Derivar | TECNICO dueño | Activa | `POST .../reasignar` |
| Finalizar | TECNICO dueño | No finalizada | `POST .../finalizar` |

**Modales**

- Asignar: técnico, prioridad (`BAJA`/`MEDIA`/`ALTA`), instrucciones de acceso.
- Reasignar: técnico, prioridad, instrucciones, justificación.
- Derivar: técnico destino y justificación.
- Finalizar: diagnóstico + cámara/galería para el acta.
- Insistir: motivo opcional.
- Agregar problema: tipo y descripción.
- Calificar: Muy bien / Bien / Mal.

**Estados de archivo**

- Si el acta es imagen, se puede descargar a la galería.
- Si es PDF, se abre con el visor del sistema.
- Si el archivo no existe en disco, el backend devuelve la fila igual y la app falla al abrir.

## 19.5 Crear solicitud

**Flujo**

1. Selección de sede (catálogo externo).
2. Selección de consultorio; si la sede no tiene, se habilita piso/oficina.
3. Selección de tipo (4 tarjetas con ícono).
4. Selección de opción del tipo.
5. Descripción del problema.
6. Adjuntar imagen (opcional).
7. Botón «Enviar solicitud».

**Validaciones de app**

- Tipo y descripción obligatorios.
- Si hay opción, se concatena `"Opción: X"` a la descripción.
- La imagen se sube después de crear el ticket.

**Observaciones**

- Los íconos y textos de los 4 tipos están hardcodeados por id (`N-04`).
- Si el catálogo cambia, la UI no se adapta.
- No hay borrador ni cola offline.

## 19.6 Gestión de roles y catálogo

**Pestañas**

1. **Usuarios y roles**: buscador, lista de usuarios, chips de roles, acciones asignar/quitar.
2. **Catálogo**: tipos con sus opciones, alta de opción y switch activo/inactivo.

**Reglas de UI**

- No permite quitarse a sí mismo `ADMINISTRADOR`.
- Un usuario puede acumular varios roles.
- Las opciones inactivas se muestran en gris en administración y se ocultan en creación de solicitud.

## 19.7 Sin rol

- Mensaje: la cuenta no tiene un rol de soporte asignado.
- Acción: cerrar sesión.
- No hay auto-asignación ni solicitud de acceso.

## 19.8 Componentes transversales

| Componente | Función |
|---|---|
| `NotificacionesCampana` | Lista no leídas, marca leídas, navega al ticket |
| `AlertaGlobalModal` | Diálogo homogéneo de éxito/error |
| `SelectorRol` | Cambio de rol en caliente |
| `MapaTrayecto` | Enlaces a Google/Apple Maps con coordenadas |
| `VisorActa` | Imagen o PDF |
| `CalendarioFiltro` | Fecha específica para concluidas |

## 19.9 Matriz rol → pantalla → acción

| Rol | Pantalla inicial | Acciones principales |
|---|---|---|
| USUARIO | Bandeja (mis tickets) | Crear, adjuntar, insistir, calificar, ver acta |
| OPERADOR | Bandeja (cola) | Asignar, reasignar, exportar |
| TECNICO | Bandeja (tareas) | En proceso, en camino, llegada, derivar, finalizar, manual, exportar |
| ADMINISTRADOR | Gestión de roles | Asignar/quitar roles, crear/activar opciones |
| SIN_ROL | Sin rol | Cerrar sesión |

## 19.10 Problemas de usabilidad detectados

| # | Problema | Impacto |
|---|---|---|
| U-01 | Tres formatos de mensaje conviven (`Alert`, modal global, texto inline) | Inconsistencia visual |
| U-02 | El botón de exportar no explica por qué está deshabilitado | Confusión |
| U-03 | «Derivadas» usa una consulta distinta al resto de tabs | Comportamiento impredecible si hay muchos datos |
| U-04 | El detalle muestra todas las acciones juntas; en móvil requiere mucho scroll | Riesgo de tocar la acción equivocada |
| U-05 | No hay confirmación al cerrar el ticket con acta | Cierre accidental |
| U-06 | El motivo de insistencia es opcional pero dispara notificaciones | Insistencias sin contexto |
| U-07 | No se muestra el rol efectivo del backend, solo el local | El usuario puede creer que tiene permisos que el servidor no valida |
| U-08 | Sin indicador de conectividad | Errores confusos sin red |
| U-09 | Los acentos corruptos del dump no afectan la app (usa UTF-8), pero los nombres legacy pueden venir mal | Datos sucios en reportes |
| U-10 | El calendario de filtro no limita fechas futuras | Consultas vacías |
