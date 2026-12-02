# 13. Integridad Referencial y Transaccionalidad

## 13.1 Referencias locales vs. referencias entre servicios

| Origen | Columna | Destino | Tipo de integridad |
|---|---|---|---|
| `registro_inyeccion` | `id_via_parenteral` | `enfermeria.via_parenteral.id` | FK local (esquema `enfermeria`) |
| `registro_inyeccion` | `id_receta_manual` | `enfermeria.receta_manual.id` | FK local (esquema `enfermeria`) |
| `registro_inyeccion` | `id_receta` | `consulta_externa.receta.id` | FK entre esquemas PostgreSQL |
| `registro_inyeccion` | `id_user_created`, `id_user_updated` | `public.users.id` | FK entre esquemas PostgreSQL |
| `registro_inyeccion_medicamento` | `id_registro_inyeccion` | `enfermeria.registro_inyeccion.id` | FK local (`1:N`) |
| `registro_inyeccion_medicamento` | `id_medicamento` | `farmacia.medicamento.id` | FK entre esquemas PostgreSQL |
| `registro_inyeccion_procedimiento` | `id_registro_inyeccion` | `enfermeria.registro_inyeccion.id` | FK local (`1:1`) |
| `registro_inyeccion` / `receta_manual` | `id_persona`, `id_especialista` | Etapa 1 NestJS | **Referencia lógica** (sin FK física en PostgreSQL de Etapa 2) |

## 13.2 Estrategia de actualización en edición

Durante `InyectablesRegister::guardarAtencion()` (dentro de `DB::transaction`):
- **Medicamentos (`registro_inyeccion_medicamento`):** Se aplica estrategia de reemplazo total (`where('id_registro_inyeccion', $id)->delete()` seguido de `create()` por cada ítem en `$inyeccionesIngresados`).
- **Procedimientos (`registro_inyeccion_procedimiento`):** Se actualiza el registro existente si existe (`update`), o se crea uno nuevo si la atención no tenía procedimientos previos.
- **Baja lógica:** Desde `InyectablesTable`, la anulación nunca ejecuta `DELETE`; solo alterna `estado` en `enfermeria.registro_inyeccion`.
