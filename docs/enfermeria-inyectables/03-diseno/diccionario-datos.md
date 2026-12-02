# 12. Diccionario de Datos

> [!IMPORTANT]
> Los tipos marcados con *(inferido)* provienen de los `$fillable`, `$casts` y consultas SQL de los modelos Eloquent. Pendiente confirmar longitudes exactas y nulabilidad contra el DDL de PostgreSQL.

## 12.1 `enfermeria.registro_inyeccion`

| Columna | Tipo (inferido) | Nulo | Descripción |
|---|---|---|---|
| `id` | `bigint` PK | No | Identificador único de la atención |
| `id_persona` | `bigint` | No | ID lógico del paciente en Etapa 1 (NestJS) |
| `id_especialista` | `bigint` | Sí | ID lógico del médico en Etapa 1 (NestJS) |
| `id_via_parenteral` | `bigint` FK | Sí | Vía parenteral principal (primera inyección agregada) |
| `id_receta` | `bigint` FK | Sí | Referencia a `consulta_externa.receta.id` (modo `SISTEMA`) |
| `id_receta_manual` | `bigint` FK | Sí | Referencia a `enfermeria.receta_manual.id` (modo `MANUAL`) |
| `estado` | `boolean` | No | `true` = Activo, `false` = Anulado |
| `id_user_created` | `bigint` FK | Sí | Usuario creador (`public.users.id`) |
| `id_user_updated` | `bigint` FK | Sí | Último usuario editor (`public.users.id`) |
| `created_at` | `timestamp` | Sí | Fecha y hora de registro (usada en reporte Excel) |
| `updated_at` | `timestamp` | Sí | Fecha y hora de última modificación |

## 12.2 `enfermeria.registro_inyeccion_medicamento`

| Columna | Tipo (inferido) | Nulo | Descripción |
|---|---|---|---|
| `id` | `bigint` PK | No | Identificador del detalle |
| `id_registro_inyeccion` | `bigint` FK | No | Cabecera en `enfermeria.registro_inyeccion` |
| `id_medicamento` | `bigint` FK | No | Medicamento en `farmacia.medicamento.id` |
| `observacion` | `text` / `varchar` | Sí | Formato generado: `"Vía: <nombre> \| Receta: <nro>"` |
| `estado` | `boolean` | No | Estado lógico del detalle |
| `id_user_created` | `bigint` | Sí | Usuario creador |
| `id_user_updated` | `bigint` | Sí | Usuario editor |
| `created_at` / `updated_at` | `timestamp` | Sí | Marcas de tiempo Eloquent |

## 12.3 `enfermeria.registro_inyeccion_procedimiento`

| Columna | Tipo (inferido) | Nulo | Descripción |
|---|---|---|---|
| `id` | `bigint` PK | No | Identificador del registro de procedimientos |
| `id_registro_inyeccion` | `bigint` FK | No | Cabecera asociada (relación 1:1) |
| `curacion_plana` | `boolean` | No | Indicador de curación plana |
| `curacion_infectada` | `boolean` | No | Indicador de curación infectada |
| `oxigenoterapia` | `boolean` | No | Indicador de oxigenoterapia |
| `retiro_puntos` | `boolean` | No | Indicador de retiro de puntos |
| `prueba_sensibilidad` | `boolean` | No | Indicador de prueba de sensibilidad |
| `sangria` | `boolean` | No | Indicador de sangría |
| `signos_vitales` | `boolean` | No | Indicador de toma de signos vitales |
| `tx_vo` | `boolean` | No | Indicador de tratamiento vía oral |
| `orientacion_salud` | `boolean` | No | Indicador de orientación en salud |
| `vendajes` | `boolean` | No | Indicador de vendajes |
| `nebulizacion` | `boolean` | No | Indicador de nebulización |
| `otros` | `text` / `varchar` | Sí | Texto descriptivo cuando se marca "Otros" |
| `observaciones` | `text` | Sí | Texto consolidado de observaciones de procedimientos |
| `estado` | `boolean` | No | Estado lógico |
| `id_user_created` / `id_user_updated` | `bigint` | Sí | Auditoría de usuario |
| `created_at` / `updated_at` | `timestamp` | Sí | Marcas de tiempo Eloquent |

## 12.4 `enfermeria.receta_manual`

| Columna | Tipo (inferido) | Nulo | Descripción |
|---|---|---|---|
| `id` | `bigint` PK | No | Identificador de la receta manual |
| `numero_receta` | `varchar` | No | Número físico de receta ingresado por enfermería |
| `id_persona` | `bigint` | No | ID lógico del paciente (Etapa 1) |
| `id_especialista` | `bigint` | No | ID lógico del médico (Etapa 1) |
| `id_medicamento` | `bigint` FK | Sí | Primer medicamento de la receta manual (`farmacia.medicamento`) |
| `fecha_receta` | `date` | No | Fecha de emisión de la receta física |
| `estado` | `boolean` | No | Estado lógico |
| `id_user_created` / `id_user_updated` | `bigint` | Sí | Auditoría de usuario |
| `created_at` / `updated_at` | `timestamp` | Sí | Marcas de tiempo Eloquent |

## 12.5 `enfermeria.via_parenteral`

| Columna | Tipo (inferido) | Nulo | Descripción |
|---|---|---|---|
| `id` | `bigint` PK | No | Identificador de la vía |
| `codigo` | `varchar` | Sí | Código corto (ej. `IM`, `IV`, `SC`) |
| `nombre` | `varchar` | No | Nombre legible (ej. `Intramuscular`, `Intravenosa`, `Subcutánea`, `Venoclisis`) |
| `estado` | `boolean` | No | `true` = Activo para selección |
| `id_user_created` / `id_user_updated` | `bigint` | Sí | Auditoría de usuario |
| `created_at` / `updated_at` | `timestamp` | Sí | Marcas de tiempo Eloquent |
