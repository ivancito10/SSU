# 22. Hallazgos Técnicos

Hallazgos identificados durante la auditoría estática del código (*no modificados en el código fuente*).

## 22.1 Seguridad (`S-nn`)

| ID | Severidad | Hallazgo | Ubicación | Recomendación |
|---|---|---|---|---|
| S-01 | Media | Las rutas `enfermeria.inyectables.create` y `enfermeria.inyectables.edit` solo tienen middleware `auth` (sin `verified` ni verificación de permiso `menu.enfermeria` en ruta o `mount()`). | `routes/enfermeria/enfermeria.php` (L9-15), `Enfermeria/Inyectables/create.blade.php` | Proteger las rutas o el componente `InyectablesRegister` con middleware/permiso `can:menu.enfermeria`. |

## 22.2 Esquema y Mantenibilidad (`E-nn`)

| ID | Severidad | Hallazgo | Ubicación | Recomendación |
|---|---|---|---|---|
| E-01 | Alta | No existen migraciones en `database/migrations` para el esquema `enfermeria` (`registro_inyeccion`, `registro_inyeccion_medicamento`, `registro_inyeccion_procedimiento`, `receta_manual`, `via_parenteral`). | `Sighov2_etapa2_nuevo/database/migrations` | Versionar el DDL base o crear migraciones de respaldo para reproducibilidad de entornos. |
| E-02 | Baja | En `InyectablesMain::verInyeccion()`, el arreglo `procedimiento` enviado a `modalVerInyeccion` solo mapea 6 procedimientos (`curacion_plana`..`sangria`), omitiendo los otros 5 (`signos_vitales`, `tx_vo`, `orientacion_salud`, `vendajes`, `nebulizacion`) y `otros` que sí se guardan en `InyectablesRegister`. | `InyectablesMain.php` (L352-360) y `modalVerInyeccion.blade.php` (L110-117) | Incluir los 12 procedimientos en el modal Ver para paridad total con el registro y el Excel. |
| E-03 | Media | En `InyectablesMain::exportarExcel()`, la resolución de pacientes y especialistas hace una petición HTTP individual por cada ID único (`obtenerPacientePorId`, `obtenerEspecialistaPorId`) sin caché ni endpoint batch. En rangos grandes puede degradar tiempos o alcanzar timeouts. | `InyectablesMain.php` (L80-125) | Evaluar caché o endpoint batch en NestJS para exportaciones masivas. |

## 22.3 Negocio (`N-nn`)

| ID | Severidad | Hallazgo | Ubicación | Recomendación |
|---|---|---|---|---|
| N-01 | Baja | En `InyectablesRegister::guardarAtencion()`, cuando `idEspecialista` es nulo en modo `SISTEMA`, se asigna `1` por defecto (`$this->idEspecialista ?? 1`). | `InyectablesRegister.php` (L830, L874, L914) | Verificar si `id_especialista` admite `NULL` en PostgreSQL para evitar atribuir atenciones a un especialista ID `1` ficticio. |
