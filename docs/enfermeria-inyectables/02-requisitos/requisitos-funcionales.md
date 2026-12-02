# 4. Requisitos Funcionales

Convención: `RF-INY-<número>`. Cada requisito describe la funcionalidad implementada, el componente responsable y su criterio de aceptación verificable.

## 4.1 Listado, búsqueda y consulta

| ID | Requisito | Actor | Componente / Ruta | Criterio de aceptación |
|---|---|---|---|---|
| RF-INY-01 | Listar atenciones de inyecciones | Enfermería | `InyectablesTable` (`enfermeria.inyectables.index`) | Muestra tabla PowerGrid ordenada por `id` descendente con paciente, CI, matrícula, insignia de receta (`SISTEMA` azul / `MANUAL` naranja), estado y acciones. |
| RF-INY-02 | Buscar atenciones por paciente o número de receta | Enfermería | `InyectablesTable::datasource()` | Al ingresar texto en el buscador, consulta pacientes en NestJS (`buscarPacientes`) y filtra por `id_persona` o por `nro_receta` / `numero_receta` con `ILIKE` en PostgreSQL. |
| RF-INY-03 | Ver detalle completo de una atención | Enfermería | `InyectablesMain::verInyeccion()` + `modalVerInyeccion` | Abre modal con datos del paciente (NestJS), # receta, fecha, medicamentos con vía/observación, procedimientos realizados y auditoría de creación/edición. |

## 4.2 Registro de atención (Receta del Sistema y Manual)

| ID | Requisito | Actor | Componente / Ruta | Criterio de aceptación |
|---|---|---|---|---|
| RF-INY-04 | Seleccionar modo de receta (`SISTEMA` / `MANUAL`) | Enfermería | `InyectablesRegister::setTipoReceta()` | Permite alternar el flujo de carga de receta y limpia los campos temporales según el modo activo. |
| RF-INY-05 | Buscar receta institucional del sistema | Enfermería | `InyectablesRegister::buscarRecetaSistema()` | Normaliza el número a dígitos sin ceros a la izquierda, busca en `consulta_externa.receta`, resuelve el paciente en NestJS y filtra solo medicamentos inyectables. |
| RF-INY-06 | Agregar inyectables desde receta del sistema | Enfermería | `InyectablesRegister::agregarInyeccionSistema()` | Exige seleccionar vía parenteral; agrega el ítem a `inyeccionesIngresados` y lo retira de la tabla superior para evitar duplicados. |
| RF-INY-07 | Buscar y seleccionar paciente en modo manual | Enfermería | `InyectablesRegister` (modal NestJS) | Permite buscar asegurados vía `EnfermeriaNestService::buscarPacientes` y cargar `idPersona`, nombre, CI y matrícula. |
| RF-INY-08 | Buscar y seleccionar especialista en modo manual | Enfermería | `InyectablesRegister` (`updatedBuscarEspecialista`) | Al escribir ≥2 caracteres consulta `/especialistas` en NestJS y permite seleccionar el médico solicitante. |
| RF-INY-09 | Buscar medicamento inyectable y agregar a lista manual | Enfermería | `InyectablesRegister::agregarInyeccionManual()` | Busca en `farmacia.medicamento` filtrando inyectables, exige medicamento, cantidad y vía parenteral, y lo agrega a `inyeccionesIngresados`. |
| RF-INY-10 | Registrar checklist de procedimientos complementarios | Enfermería | `InyectablesRegister::guardarAtencion()` | Persiste los 11 indicadores booleanos, campo `otros` y `observaciones` consolidadas en `enfermeria.registro_inyeccion_procedimiento`. |
| RF-INY-11 | Guardar atención de forma atómica | Enfermería | `InyectablesRegister::guardarAtencion()` | Ejecuta `DB::transaction` creando `RegistroInyeccion` (uno por receta en modo `SISTEMA`, o con `RecetaManual` en modo `MANUAL`), sus medicamentos y su registro de procedimiento. |

## 4.3 Edición, estado y exportación

| ID | Requisito | Actor | Componente / Ruta | Criterio de aceptación |
|---|---|---|---|---|
| RF-INY-12 | Editar una atención existente | Enfermería | `enfermeria.inyectables.edit` (`cargarParaEdicion`) | Carga cabecera, paciente, especialista, medicamentos y procedimientos de un registro activo y actualiza en transacción. |
| RF-INY-13 | Anular o rehabilitar una atención | Enfermería | `InyectablesMain::cambiarEstadoInyeccion()` | Invierte el booleano `estado`, actualiza `id_user_updated`, refresca `InyectablesTable` y muestra notificación SweetAlert2. |
| RF-INY-14 | Exportar reporte Excel institucional | Enfermería | `InyectablesMain::exportarExcel()` + `InyeccionesExport` | Genera archivo `.xlsx` con 32 columnas (`A..AF`), encabezado SSU, filtros por fecha desde/hasta y estado (`TODOS`, `ACTIVOS`, `ANULADOS`). |
