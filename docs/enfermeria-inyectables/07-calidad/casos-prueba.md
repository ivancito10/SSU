# 21. Casos de Prueba

| ID | Caso | Precondición | Pasos | Resultado esperado |
|---|---|---|---|---|
| CP-01 | Listado inicial de atenciones | Usuario con `menu.enfermeria` | Ingresar a `/enfermeria/inyectables/index` | Se muestra `InyectablesTable` ordenada por `id` descendente con paciente, CI, matrícula, insignia de receta y estado. |
| CP-02 | Búsqueda híbrida | Existen registros de sistema y manuales | Buscar por apellido del paciente y luego por número de receta | Filtra correctamente por `id_persona` (NestJS) y por `nro_receta`/`numero_receta` (`ILIKE`). |
| CP-03 | Ver detalle de atención | Registro existente | Clic en botón **Ver** | Abre `modalVerInyeccion` con paciente, medicamentos, procedimientos y auditoría. |
| CP-04 | Registro con Receta del Sistema | Receta con al menos 1 inyectable | Buscar receta, elegir vía parenteral, agregar y guardar | Crea `registro_inyeccion`, medicamentos y procedimiento; redirige con SweetAlert `"¡Guardado!"`. |
| CP-05 | Bloqueo de mezcla de pacientes | Ya hay 1 ítem en `inyeccionesIngresados` | Buscar receta perteneciente a otro `id_persona` | Rechaza la receta y muestra alerta `"No puede combinar recetas de diferentes pacientes..."`. |
| CP-06 | Registro con Receta Manual | Token NestJS activo | Cambiar a `MANUAL`, elegir paciente, especialista, nro/fecha, medicamento inyectable, vía y guardar | Crea `receta_manual` y `registro_inyeccion` con `id_receta = null`. |
| CP-07 | Registro de procedimientos complementarios | En formulario de registro | Marcar `curacion_plana`, `signos_vitales` y `otros` con texto; guardar | Se persisten los booleanos, `otros` y `observaciones` en `registro_inyeccion_procedimiento`. |
| CP-08 | Edición de atención activa | Registro con `estado = true` | Clic en **Editar**, modificar vía o procedimientos y guardar | Actualiza cabecera, reemplaza detalles de medicamentos y actualiza procedimiento; alerta `"¡Actualizado!"`. |
| CP-09 | Anular y rehabilitar atención | Registro activo | Clic en **Anular** y luego en **Habilitar** | Cambia `estado` entre `false` y `true`; en `false` oculta botón Editar y pinta la fila en rojo. |
| CP-10 | Exportación Excel con filtros | Existen registros en rango | Abrir modal Excel, ingresar fechas válidas, elegir `ACTIVOS` y descargar | Descarga `.xlsx` con 32 columnas `A..AF`, encabezado SSU y filas filtradas. |
| CP-11 | Validación de fechas en Excel | Modal Excel abierto | Ingresar `FECHA HASTA` menor a `FECHA DESDE` | Muestra error de validación y bloquea la descarga. |
