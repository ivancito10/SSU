# 7. Casos de uso

## UC-01 — Crear solicitud de soporte

| Campo | Valor |
|---|---|
| Actor | USUARIO (también OPERADOR/TECNICO/ADMINISTRADOR en su faceta de solicitante) |
| Objetivo | Registrar uno o más problemas con su ubicación |
| Precondición | Sesión iniciada; catálogo de tipos disponible |
| Postcondición | Solicitud `PENDIENTE` con código diario e ítems; opcionalmente un adjunto |
| RF | RF-SOL-01, RF-SOL-02, RF-CAT-01 |

**Flujo principal**

1. La app consulta `GET /soportes/tipos-opciones`.
2. El usuario elige sede y consultorio (o ingresa piso/oficina), tipo, opción y descripción.
3. Opcionalmente adjunta una imagen.
4. La app envía `POST /soportes/solicitud`.
5. El backend abre transacción, guarda la cabecera y los ítems.
6. El trigger genera `codigo_ticket`.
7. El backend confirma y devuelve `idSolicitud` y `codigoTicket`.
8. Si había adjunto, la app llama `POST /solicitud/:id/adjunto`.
9. La app vuelve a la bandeja con el ticket visible.

**Alternos**

- 4a. Falta tipo o descripción → validación en app y 400 del backend.
- 8a. El adjunto falla → se informa “la solicitud se creó, pero no se pudo subir la imagen”.

## UC-02 — Asignar técnico

| Campo | Valor |
|---|---|
| Actor | OPERADOR |
| Precondición | Ticket `PENDIENTE` sin asignación activa; técnico con rol activo |
| Postcondición | Asignación `ASIGNADA`, cabecera `ASIGNADA`, notificación al técnico |
| RF | RF-OPE-02, RF-OPE-03, RF-OPE-05, RF-NOT-01 |

**Flujo principal**

1. El operador abre la bandeja y selecciona un ticket pendiente.
2. La app carga técnicos con `GET /soportes/tecnicos/disponibles`.
3. El operador elige técnico, prioridad e indicaciones.
4. `POST /soportes/asignar`.
5. El repositorio bloquea la solicitud (`FOR UPDATE`), verifica que no haya asignación activa y que esté `PENDIENTE`.
6. Crea la asignación sobre el primer ítem y actualiza la cabecera.
7. Notifica al técnico (push + campanita).

**Alternos**

- 5a. Otro operador asignó primero → 409 “ya fue asignado”.
- 5b. Ticket no pendiente → 409 con el estado actual.
- 7a. Firebase falla → la asignación se completa igual.

## UC-03 — Atender en sitio

| Campo | Valor |
|---|---|
| Actor | TECNICO |
| Precondición | Asignación `ASIGNADA` del técnico |
| Postcondición | Asignación y cabecera `EN_PROCESO`; marcas de trayecto y llegada |
| RF | RF-TEC-02, RF-TEC-03, RF-TEC-04 |

**Flujo principal**

1. El técnico abre el ticket y pulsa “En proceso”.
2. `POST /solicitud/:id/en-proceso` → asignación `EN_PROCESO`, `fecha_inicio`.
3. La app obtiene la ubicación y llama `POST /asignacion/:id/en-camino`.
4. Al llegar, llama `POST /asignacion/:id/llegada`.
5. El detalle muestra tiempos y enlaces a mapas.

**Alternos**

- 3a. GPS denegado → la app informa y permite reintentar; sin coordenadas válidas el backend responde 400.
- 4a. No registró “en camino” → 400.

## UC-04 — Finalizar soporte con acta

| Campo | Valor |
|---|---|
| Actor | TECNICO |
| Precondición | Asignación del técnico no finalizada |
| Postcondición | Asignación y solicitud `FINALIZADA`; acta registrada; usuario notificado |
| RF | RF-TEC-05, RF-NOT-02 |

**Flujo principal**

1. El técnico escribe el diagnóstico y adjunta foto o PDF.
2. La app envía `multipart/form-data` a `POST /asignacion/:id/finalizar`.
3. El backend valida archivo y observación.
4. Actualiza la asignación (`fecha_fin`, `estado`, `observacion`).
5. Actualiza la cabecera a `FINALIZADA`.
6. Inserta el acta en `soporte_archivos_actas`.
7. Notifica al usuario con código y URL del acta.
8. La app refresca la bandeja.

**Alternos**

- 3a. Sin archivo o sin diagnóstico → 400.
- 3b. Formato no permitido o > 5 MB → 400.
- 3c. Asignación ya finalizada → error.

## UC-05 — Derivar a otro técnico (TECNICO)

| Campo | Valor |
|---|---|
| Actor | TECNICO |
| Precondición | Asignación propia `ASIGNADA` o `EN_PROCESO` |
| Postcondición | Asignación anterior `DERIVADA`; nueva asignación `ASIGNADA`; historial |
| RF | RF-TEC-06 |

**Flujo principal**

1. El técnico elige “Derivar”, selecciona otro técnico y escribe la justificación.
2. `POST /asignacion/:id/reasignar`.
3. El backend registra la reasignación con `rol_derivacion = TECNICO`.
4. Cierra la asignación actual (`DERIVADA`, `fecha_fin`).
5. Crea una nueva asignación `ASIGNADA` para el destino, con la misma prioridad e instrucciones.
6. Deja la cabecera en `ASIGNADA`.

**Alternos**

- 2a. Asignación no activa → error.
- 2b. Destino igual al actual → error.

## UC-06 — Reasignar por operador

| Campo | Valor |
|---|---|
| Actor | OPERADOR |
| Precondición | Ticket con asignación vigente |
| Postcondición | Asignación anterior `DERIVADA`; nueva asignación; notificación |
| RF | RF-OPE-04, RF-NOT-04 |

**Flujo principal**

1. El operador elige “Reasignar”, nuevo técnico, prioridad e indicaciones.
2. `POST /solicitud/:id/reasignar-operador`.
3. El backend busca la última asignación, valida que el técnico sea distinto y registra `rol_derivacion = OPERADOR`.
4. Cierra la anterior y crea la nueva.
5. Actualiza la cabecera a `ASIGNADA`.
6. Notifica al técnico destino.

**Alternos**

- 2a. Sin justificación o sin técnico → 400.
- 3a. Mismo técnico → error.

## UC-07 — Re-solicitar / insistir

| Campo | Valor |
|---|---|
| Actor | USUARIO |
| Precondición | Solicitud propia no finalizada |
| Postcondición | Registro en `soporte_re_solicitudes`; notificación a operadores y técnico |
| RF | RF-SOL-06, RF-NOT-03 |

**Flujo principal**

1. Desde el detalle, el usuario escribe el motivo y confirma.
2. `POST /solicitud/:id/resolicitar`.
3. El backend valida pertenencia y estado.
4. Inserta la insistencia con el motivo.
5. Busca tokens/ids de operadores activos y del técnico asignado.
6. Envía push y registra la campanita.
7. La bandeja del operador muestra la cantidad e historial de insistencias.

**Alternos**

- 3a. Ticket finalizado → error.
- 3b. Ticket de otro usuario → error.

## UC-08 — Calificar al técnico

| Campo | Valor |
|---|---|
| Actor | USUARIO |
| Precondición | Solicitud propia `FINALIZADA`, sin calificación previa |
| Postcondición | Calificación única registrada |
| RF | RF-SOL-07, RF-SOL-08 |

**Flujo principal**

1. La app consulta `GET /solicitud/:id/calificacion`.
2. Si no existe, muestra las opciones.
3. El usuario elige `MUY_BIEN`, `BIEN` o `MAL`.
4. `POST /solicitud/:id/calificacion`.
5. El backend valida pertenencia, estado y unicidad; toma el técnico de la asignación finalizada.
6. Inserta la calificación.

**Alternos**

- 5a. Ya calificada → error de unicidad.
- 5b. Solicitud no finalizada → 400.

## UC-09 — Gestionar roles

| Campo | Valor |
|---|---|
| Actor | ADMINISTRADOR |
| Precondición | Rol ADMINISTRADOR activo |
| Postcondición | Rol asignado o desactivado |
| RF | RF-ADM-01, RF-ADM-02, RF-ADM-03 |

**Flujo principal**

1. `GET /soportes/roles/usuarios`.
2. El administrador busca al usuario y elige un rol.
3. `POST /soportes/roles/asignar`.
4. El backend valida permisos y reactiva o inserta la fila.
5. Para quitar: `PATCH /soportes/roles/:idUsuario/quitar`.

**Alternos**

- 3a. Intento de quitarse ADMINISTRADOR a sí mismo → 400.
- 3b. Usuario sin rol → queda `SIN_ROL`.

## UC-10 — Exportar reporte Excel

| Campo | Valor |
|---|---|
| Actor | OPERADOR o TECNICO |
| Precondición | Rol activo; al menos un soporte concluido en el filtro |
| Postcondición | Archivo XLSX descargado |
| RF | RF-REP-01, RF-REP-02, RF-REP-03 |

**Flujo principal**

1. El usuario elige fechas y solicita el enlace.
2. `POST /soportes/reporte-excel/enlace`.
3. El backend valida rol activo, consulta filas y firma un JWT de 2 minutos.
4. La app abre `GET /soportes/reporte-excel/descargar?token=...`.
5. El backend valida el token, regenera el reporte y responde el XLSX.

**Alternos**

- 3a. Sin filas → 400.
- 4a. Token expirado → 401.

## UC-11 — Registrar soporte manual

| Campo | Valor |
|---|---|
| Actor | TECNICO |
| Precondición | Rol TECNICO activo |
| Postcondición | Solicitud `EN_PROCESO` manual asignada al técnico |
| RF | RF-TEC-07 |

**Flujo principal**

1. El técnico registra nombre del solicitante, ubicación, descripción y prioridad.
2. `POST /soportes/manual`.
3. El backend valida rol, crea solicitud `EN_PROCESO`, ítem tipo 1 y asignación `EN_PROCESO` al propio técnico.
4. Devuelve código, id de solicitud y de asignación.

## UC-12 — Gestionar catálogo de tipos/opciones

| Campo | Valor |
|---|---|
| Actor | ADMINISTRADOR |
| Precondición | Rol ADMINISTRADOR |
| Postcondición | Opción creada o cambiada de estado |
| RF | RF-ADM-04, RF-ADM-05, RF-ADM-06 |

**Flujo principal**

1. `GET /soportes/tipos-opciones`.
2. El administrador crea una opción para un tipo activo.
3. `POST /soportes/tipos/:idTipo/opciones`.
4. Para desactivar: `PATCH /soportes/tipos/opciones/:idOpcion/estado`.
5. La app de solicitudes deja de mostrar la opción inactiva.
