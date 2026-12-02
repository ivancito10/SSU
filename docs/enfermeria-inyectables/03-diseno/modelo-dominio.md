# 10. Modelo de Dominio

```mermaid
classDiagram
    class RegistroInyeccion {
        +int id
        +int id_persona
        +int id_especialista
        +int id_via_parenteral
        +int id_receta
        +int id_receta_manual
        +bool estado
        +int id_user_created
        +int id_user_updated
    }

    class RegistroInyeccionMedicamento {
        +int id
        +int id_registro_inyeccion
        +int id_medicamento
        +string observacion
        +bool estado
    }

    class RegistroInyeccionProcedimiento {
        +int id
        +int id_registro_inyeccion
        +bool curacion_plana
        +bool curacion_infectada
        +bool oxigenoterapia
        +bool retiro_puntos
        +bool prueba_sensibilidad
        +bool sangria
        +bool signos_vitales
        +bool tx_vo
        +bool orientacion_salud
        +bool vendajes
        +bool nebulizacion
        +string otros
        +string observaciones
        +bool estado
    }

    class RecetaManual {
        +int id
        +string numero_receta
        +int id_persona
        +int id_especialista
        +int id_medicamento
        +date fecha_receta
        +bool estado
    }

    class ViaParenteral {
        +int id
        +string codigo
        +string nombre
        +bool estado
    }

    RegistroInyeccion "1" --> "0..*" RegistroInyeccionMedicamento : medicamentos
    RegistroInyeccion "1" --> "0..1" RegistroInyeccionProcedimiento : procedimiento
    RegistroInyeccion "*" --> "0..1" ViaParenteral : viaParenteral
    RegistroInyeccion "*" --> "0..1" RecetaManual : recetaManual
```

## Relaciones externas

- **`RegistroInyeccion` → `ConsultaExterna\Receta` (`id_receta`):** Relación `belongsTo` usada cuando la atención proviene de una receta del sistema.
- **`RegistroInyeccionMedicamento` / `RecetaManual` → `Farmacia\Medicamento` (`id_medicamento`):** Catálogo institucional de medicamentos.
- **`RegistroInyeccion` → `User` (`id_user_created`, `id_user_updated`):** Auditoría de usuarios en `public.users`.
- **Referencias lógicas a Etapa 1 (sin tabla local):** `id_persona` (asegurado) e `id_especialista` (médico).
