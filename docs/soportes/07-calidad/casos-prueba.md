# 21. Casos de prueba

32 casos derivados de la matriz de trazabilidad. Cada caso indica prioridad (`P1`–`P4`), precondición, pasos y resultado esperado.

## 21.1 Autenticación y sesión

| ID | Caso | P | Precondición | Pasos | Resultado esperado |
|---|---|:-:|---|---|---|
| CP-01 | Login válido | P1 | Usuario `U-USR` activo | 1. Abrir app 2. Ingresar usuario/contraseña 3. Pulsar Ingresar | 200; se guarda `accessToken`; entra a `Main` con rol `USUARIO` |
| CP-02 | Login inválido | P1 | Usuario existente | 1. Contraseña incorrecta 2. Ingresar | 401; mensaje genérico; no se guarda token |
| CP-03 | Persistencia de sesión | P3 | Sesión iniciada y token vigente | 1. Cerrar y reabrir la app | Restaura sesión y rol sin pedir credenciales |
| CP-04 | Desbloqueo biométrico | P3 | Biometría habilitada y hardware disponible | 1. Reabrir app 2. Usar Face ID/huella | Entra a `Main`; si cancela, queda en login |
| CP-05 | Multi-rol y cambio en caliente | P3 | `U-MULTI` con OPERADOR + TECNICO + USUARIO | 1. Login 2. Abrir selector de rol 3. Elegir TECNICO | Cambia la pantalla y el rol persistido; no reautentica |

## 21.2 Solicitudes

| ID | Caso | P | Precondición | Pasos | Resultado esperado |
|---|---|:-:|---|---|---|
| CP-06 | Crear solicitud | P1 | `U-USR` autenticado; catálogo cargado | 1. Nueva solicitud 2. Sede/consultorio 3. Tipo y opción 4. Descripción 5. Enviar | 201; cabecera `PENDIENTE`; ítem con `"Opción: X"`; código `SOP-YYYYMMDD-NNN` |
| CP-07 | Adjuntar imagen | P3 | Ticket propio recién creado | 1. Adjuntar JPG ≤ 5 MB 2. Confirmar | 201; fila en `soporte_solicitud_adjuntos`; archivo en `uploads/soportes/solicitudes` |
| CP-08 | Bandeja y detalle del usuario | P2 | `U-USR` con tickets | 1. Abrir bandeja 2. Ver un ticket | Solo sus tickets; detalle con ítems, estado y tiempos |
| CP-09 | Agregar problema | P3 | Ticket propio no finalizado | 1. Detalle 2. Agregar problema 3. Tipo + descripción | 200; nuevo ítem visible; estado del ticket no cambia |
| CP-10 | Re-solicitar / insistir | P2 | Ticket propio no finalizado | 1. Detalle 2. Insistir 3. Escribir motivo 4. Enviar | 201; fila en `soporte_re_solicitudes`; operadores y técnico notificados |
| CP-11 | Consultar calificación | P2 | Ticket propio finalizado sin calificar | 1. Detalle 2. Abrir calificación | 400/«no existe»; la UI muestra las opciones |
| CP-12 | Calificar y no duplicar | P2 | Ticket finalizado sin calificar | 1. Elegir `MUY_BIEN` 2. Enviar 3. Reintentar | Primer envío 201; segundo 409 por `UNIQUE(id_solicitud)` |
| CP-13 | Ver acta | P3 | Ticket finalizado con acta | 1. Detalle 2. Abrir acta | Devuelve nombre, ruta y MIME; la app abre imagen o PDF |

## 21.3 Operador

| ID | Caso | P | Precondición | Pasos | Resultado esperado |
|---|---|:-:|---|---|---|
| CP-14 | Bandeja del operador y filtros | P3 | `U-OPE`; tickets en varios estados | 1. Abrir bandeja 2. Probar tabs y KPIs 3. Filtrar por fecha | Lista completa con solicitante, ubicación, prioridad, técnico e insistencias; KPIs coherentes |
| CP-15 | Asignar técnico | P1 | Ticket `PENDIENTE`; `U-TEC` activo | 1. Detalle 2. Asignar 3. Técnico + prioridad `ALTA` + instrucciones | 201; asignación `ASIGNADA`; cabecera `ASIGNADA`; push/campanita al técnico |
| CP-16 | Asignación conflictiva | P2 | Ticket ya asignado | 1. Otro operador intenta asignar | 409; no se crea segunda asignación activa |
| CP-17 | Reasignar por operador | P2 | Ticket con asignación vigente | 1. Reasignar 2. Nuevo técnico + justificación + prioridad | 200; anterior `DERIVADA`; nueva `ASIGNADA`; historial con `rol_derivacion = OPERADOR` |

## 21.4 Técnico

| ID | Caso | P | Precondición | Pasos | Resultado esperado |
|---|---|:-:|---|---|---|
| CP-18 | Bandeja del técnico | P3 | `U-TEC` con asignaciones | 1. Abrir bandeja 2. Ver tabs | Solo sus asignaciones; derivadas visibles; tiempos correctos |
| CP-19 | Poner en proceso | P2 | Asignación `ASIGNADA` del técnico | 1. Detalle 2. En proceso | Asignación y cabecera `EN_PROCESO`; `fecha_inicio` registrada |
| CP-20 | Registrar en camino | P3 | Asignación activa | 1. En camino 2. Conceder GPS | Guarda `fecha_en_camino` y coordenadas; segundo intento no pisa la primera marca |
| CP-21 | Registrar llegada | P3 | Con `fecha_en_camino` | 1. Llegada 2. Conceder GPS | Guarda `fecha_llegada` y coordenadas |
| CP-22 | Finalizar con acta | P1 | Asignación activa del técnico | 1. Diagnóstico 2. Adjuntar JPG/PDF 3. Finalizar | 200; asignación y solicitud `FINALIZADA`; acta insertada; usuario notificado |
| CP-23 | Finalizar sin acta o sin diagnóstico | P3 | Asignación activa | 1. Enviar sin archivo 2. Enviar sin texto | 400 en ambos casos; no cambia el estado |
| CP-24 | Derivar y ver historial | P3 | Asignación activa del técnico | 1. Derivar 2. Técnico destino + justificación | Anterior `DERIVADA`; nueva `ASIGNADA`; historial con `rol_derivacion = TECNICO` |
| CP-25 | Soporte manual | P3 | `U-TEC` | 1. Registrar manual 2. Solicitante, ubicación, descripción, prioridad | 201; solicitud `EN_PROCESO` con `es_manual = true`; asignación al propio técnico; tipo 1 |

## 21.5 Administrador

| ID | Caso | P | Precondición | Pasos | Resultado esperado |
|---|---|:-:|---|---|---|
| CP-26 | Asignar rol | P1 | `U-ADM`; usuario destino | 1. Buscar usuario 2. Asignar `TECNICO` | 200; rol activo; el usuario puede iniciar sesión como técnico |
| CP-27 | Quitar rol y autoprotección | P3 | `U-ADM`; usuario con rol | 1. Quitar `OPERADOR` a otro 2. Intentar quitarse `ADMINISTRADOR` | Primer caso 200; segundo 400 |
| CP-28 | Catálogo de opciones | P3 | `U-ADM` | 1. Crear opción 2. Desactivarla 3. Revisar creación de solicitud | Opción creada; al desactivar deja de mostrarse en la app |

## 21.6 Notificaciones, reportes e integridad

| ID | Caso | P | Precondición | Pasos | Resultado esperado |
|---|---|:-:|---|---|---|
| CP-29 | Campanita y token FCM | P2 | Usuario con token registrado | 1. Provocar asignación/cierre 2. Abrir campanita 3. Marcar leída | Notificación visible; contador baja; `leida_en` seteado; push recibido si hay Firebase |
| CP-30 | Exportar Excel | P4 | OPERADOR/TECNICO con concluidos | 1. Pestaña Concluidas 2. Elegir fecha 3. Exportar | Devuelve enlace; descarga XLSX con 14 columnas y total |
| CP-31 | Autorización por recurso (IDOR) | P4 | `U-USR2` autenticado; ticket de `U-USR` | 1. Llamar `GET /solicitud/:id/items` con id ajeno 2. Ídem historial y acta | **Esperado:** 403. **Actual:** 200 (hallazgo `S-03`) |
| CP-32 | Integridad del código de ticket | P4 | Base con trigger | 1. Insertar dos solicitudes el mismo día 2. Repetir sin trigger | Con trigger: `-001`, `-002`. Sin trigger: falla `NOT NULL` |

## 21.7 Resumen de cobertura

| Módulo | Casos | P1 | P2 | P3 | P4 |
|---|---:|---:|---:|---:|---:|
| Autenticación | 5 | 2 | 0 | 2 | 1 |
| Solicitudes | 8 | 1 | 3 | 4 | 0 |
| Operador | 4 | 1 | 2 | 1 | 0 |
| Técnico | 8 | 1 | 1 | 6 | 0 |
| Administrador | 3 | 1 | 0 | 2 | 0 |
| Notificaciones/reportes/integridad | 4 | 0 | 1 | 1 | 2 |
| **Total** | **32** | **6** | **7** | **16** | **3** |

> Los casos `CP-31` y `CP-32` están diseñados para **evidenciar** hallazgos, no para pasar en verde con el código actual.
