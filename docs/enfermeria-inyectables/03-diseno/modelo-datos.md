# 11. Modelo de Datos

> [!NOTE]
> Este modelo refleja las tablas y columnas activas observadas en los modelos Eloquent (`app/Models/Enfermeria/`). Los tipos exactos de PostgreSQL, longitudes `varchar` y restricciones `CHECK`/`FK` físicas deben confirmarse con el dump `--schema-only` del esquema `enfermeria`.

```mermaid
erDiagram
    ENFERMERIA_VIA_PARENTERAL {
        bigint id PK
        varchar codigo
        varchar nombre
        boolean estado
        bigint id_user_created
        bigint id_user_updated
        timestamp created_at
        timestamp updated_at
    }

    ENFERMERIA_RECETA_MANUAL {
        bigint id PK
        varchar numero_receta
        bigint id_persona
        bigint id_especialista
        bigint id_medicamento FK
        date fecha_receta
        boolean estado
        bigint id_user_created
        bigint id_user_updated
        timestamp created_at
        timestamp updated_at
    }

    ENFERMERIA_REGISTRO_INYECCION {
        bigint id PK
        bigint id_persona
        bigint id_especialista
        bigint id_via_parenteral FK
        bigint id_receta FK
        bigint id_receta_manual FK
        boolean estado
        bigint id_user_created FK
        bigint id_user_updated FK
        timestamp created_at
        timestamp updated_at
    }

    ENFERMERIA_REGISTRO_INYECCION_MEDICAMENTO {
        bigint id PK
        bigint id_registro_inyeccion FK
        bigint id_medicamento FK
        text observacion
        boolean estado
        bigint id_user_created
        bigint id_user_updated
        timestamp created_at
        timestamp updated_at
    }

    ENFERMERIA_REGISTRO_INYECCION_PROCEDIMIENTO {
        bigint id PK
        bigint id_registro_inyeccion FK
        boolean curacion_plana
        boolean curacion_infectada
        boolean oxigenoterapia
        boolean retiro_puntos
        boolean prueba_sensibilidad
        boolean sangria
        boolean signos_vitales
        boolean tx_vo
        boolean orientacion_salud
        boolean vendajes
        boolean nebulizacion
        text otros
        text observaciones
        boolean estado
        bigint id_user_created
        bigint id_user_updated
        timestamp created_at
        timestamp updated_at
    }

    ENFERMERIA_VIA_PARENTERAL ||--o{ ENFERMERIA_REGISTRO_INYECCION : "id_via_parenteral"
    ENFERMERIA_RECETA_MANUAL ||--o{ ENFERMERIA_REGISTRO_INYECCION : "id_receta_manual"
    ENFERMERIA_REGISTRO_INYECCION ||--o{ ENFERMERIA_REGISTRO_INYECCION_MEDICAMENTO : "id_registro_inyeccion"
    ENFERMERIA_REGISTRO_INYECCION ||--o| ENFERMERIA_REGISTRO_INYECCION_PROCEDIMIENTO : "id_registro_inyeccion"
```
