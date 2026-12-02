# 8. Matriz de Trazabilidad

| Requisito | Regla(s) | Caso de Uso | Implementación principal | Caso(s) de Prueba |
|---|---|---|---|---|
| RF-INY-01 | RN-08 | UC-01 | `InyectablesTable::columns()`, `fields()` | CP-01 |
| RF-INY-02 | — | UC-01 | `InyectablesTable::datasource()` | CP-02 |
| RF-INY-03 | — | UC-02 | `InyectablesMain::verInyeccion()`, `modalVerInyeccion` | CP-03 |
| RF-INY-04 | — | UC-03, UC-04 | `InyectablesRegister::setTipoReceta()` | CP-04 |
| RF-INY-05 | RN-01, RN-02, RN-03, RN-04 | UC-03 | `InyectablesRegister::buscarRecetaSistema()` | CP-04, CP-05 |
| RF-INY-06 | RN-04, RN-07 | UC-03 | `InyectablesRegister::agregarInyeccionSistema()` | CP-04 |
| RF-INY-07 | — | UC-04 | `InyectablesRegister` + `EnfermeriaNestService::buscarPacientes()` | CP-06 |
| RF-INY-08 | — | UC-04 | `InyectablesRegister::updatedBuscarEspecialista()` | CP-06 |
| RF-INY-09 | RN-03, RN-07 | UC-04 | `InyectablesRegister::agregarInyeccionManual()` | CP-06 |
| RF-INY-10 | — | UC-03, UC-04 | `InyectablesRegister::construirObservacionesProcedimientos()` | CP-07 |
| RF-INY-11 | RN-05, RN-06, RN-07 | UC-03, UC-04 | `InyectablesRegister::guardarAtencion()` | CP-04, CP-06, CP-07 |
| RF-INY-12 | RN-08 | UC-05 | `InyectablesRegister::cargarParaEdicion()` | CP-08 |
| RF-INY-13 | RN-08, RN-09 | UC-06 | `InyectablesMain::cambiarEstadoInyeccion()` | CP-09 |
| RF-INY-14 | RN-10, RN-11 | UC-07 | `InyectablesMain::exportarExcel()`, `InyeccionesExport` | CP-10, CP-11 |
