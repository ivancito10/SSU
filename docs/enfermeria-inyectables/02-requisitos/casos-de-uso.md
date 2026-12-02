# 7. Casos de Uso

## UC-01: Consultar y filtrar atenciones de inyecciones
- **Actor:** Personal de Enfermería (`menu.enfermeria`).
- **Precondiciones:** Sesión iniciada en Etapa 2 y token válido en Etapa 1 para resolver nombres.
- **Flujo principal:**
  1. El usuario accede a `/enfermeria/inyectables/index`.
  2. El sistema renderiza `InyectablesTable` paginado, resolviendo paciente (nombre, CI, matrícula) desde `EnfermeriaNestService` con caché de 120s.
  3. Opcionalmente, el usuario ingresa un término de búsqueda; el sistema busca coincidencias de pacientes en NestJS y números de receta en PostgreSQL.
- **Postcondición:** Se visualiza la grilla filtrada con insignias de receta y estado.

## UC-02: Ver detalle de atención
- **Actor:** Personal de Enfermería.
- **Precondiciones:** Existe el registro en `enfermeria.registro_inyeccion`.
- **Flujo principal:**
  1. El usuario hace clic en el botón **Ver** de una fila.
  2. `InyectablesMain::verInyeccion($id)` carga el registro con sus relaciones y consulta el paciente en NestJS.
  3. Se abre `modalVerInyeccion` mostrando paciente, receta, medicamentos aplicados, procedimientos y auditoría.

## UC-03: Registrar atención con Receta del Sistema
- **Actor:** Personal de Enfermería.
- **Precondiciones:** Existe una receta en `consulta_externa.receta` con al menos un medicamento inyectable.
- **Flujo principal:**
  1. El usuario ingresa a `/enfermeria/inyectables/create` (modo por defecto `SISTEMA`).
  2. Ingresa el número de receta y ejecuta `buscarRecetaSistema()`.
  3. El sistema carga datos del paciente (NestJS) y lista únicamente los medicamentos inyectables pendientes.
  4. El usuario selecciona la vía parenteral para cada medicamento deseado y presiona **Agregar** (`agregarInyeccionSistema`).
  5. Marca los procedimientos complementarios realizados y notas si corresponde.
  6. Presiona **Guardar** (`guardarAtencion()`).
- **Flujos alternos:**
  - *Receta de otro paciente:* Se rechaza según `RN-01`.
  - *Sin medicamentos inyectables:* Se muestra alerta de error.
- **Postcondición:** Se crean registro(s) en `registro_inyeccion`, `registro_inyeccion_medicamento` y `registro_inyeccion_procedimiento`, redirigiendo al índice con alerta de éxito.

## UC-04: Registrar atención con Receta Manual
- **Actor:** Personal de Enfermería.
- **Precondiciones:** Sesión activa y token NestJS válido para buscar paciente y especialista.
- **Flujo principal:**
  1. El usuario cambia a modo `MANUAL` (`setTipoReceta('MANUAL')`).
  2. Busca y selecciona el paciente mediante el modal conectado a NestJS.
  3. Busca y selecciona el especialista solicitante (≥2 caracteres).
  4. Ingresa número y fecha de emisión de la receta manual.
  5. Busca el medicamento inyectable en `farmacia.medicamento`, define cantidad y vía parenteral, y presiona **Agregar** (`agregarInyeccionManual`).
  6. Marca procedimientos complementarios y presiona **Guardar**.
- **Postcondición:** Se crea `receta_manual`, `registro_inyeccion` (con `id_receta = null`), medicamentos y procedimiento dentro de una transacción.

## UC-05: Editar atención existente
- **Actor:** Personal de Enfermería.
- **Precondiciones:** El registro tiene `estado = true`.
- **Flujo principal:**
  1. El usuario hace clic en **Editar** en `InyectablesTable`, navegando a `/enfermeria/inyectables/edit/{id}`.
  2. `cargarParaEdicion()` detecta si es `SISTEMA` o `MANUAL` y precarga paciente, receta, medicamentos y procedimientos.
  3. El usuario modifica medicamentos, vías o procedimientos y guarda.
- **Postcondición:** Se actualiza cabecera, se reemplazan ítems de `registro_inyeccion_medicamento` y se actualiza/crea `registro_inyeccion_procedimiento`.

## UC-06: Anular o rehabilitar atención
- **Actor:** Personal de Enfermería.
- **Flujo principal:**
  1. El usuario presiona **Anular** (si está activo) o **Habilitar** (si está anulado).
  2. `cambiarEstadoInyeccion($id)` invierte `estado`, registra `id_user_updated` y refresca la tabla.

## UC-07: Exportar reporte Excel de actividades
- **Actor:** Personal de Enfermería.
- **Flujo principal:**
  1. El usuario presiona **REPORTE EXCEL** y abre `modalReporteInyecciones`.
  2. Define fecha desde, fecha hasta y filtro de estado (`TODOS`, `ACTIVOS`, `ANULADOS`).
  3. `exportarExcel()` consulta registros, resuelve pacientes y especialistas vía NestJS, construye las 32 columnas (`A..AF`) y descarga `reporte_actividades_enfermeria_YYYYMMDD_HHMMSS.xlsx`.
