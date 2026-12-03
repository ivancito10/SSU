# 11. Modelo de datos

## 11.1 Vista general

El módulo se compone de **14 tablas propias** en el esquema `soporte`, más dos tablas externas en `administracion` que solo se leen (`administracion.users` y `administracion.persona`). El diseño sigue un patrón **cabecera–ítem–asignación**:

- `soporte_solicitudes` — cabecera del ticket (quién, dónde, en qué estado).
- `soporte_solicitud_items` — uno o más problemas reportados.
- `soporte_asignaciones` — trabajo de un técnico sobre **un ítem**.
- `soporte_reasignaciones` — historial de derivaciones de una asignación.
- `soporte_archivos_actas` — evidencia de cierre de una asignación.

Alrededor de ese núcleo: catálogo (`soporte_tipos`, `soporte_tipo_opciones`), participación del usuario (`soporte_re_solicitudes`, `soporte_calificaciones`, `soporte_solicitud_adjuntos`), identificación (`soporte_contadores_diarios`), notificaciones (`soporte_notificaciones`, `soporte_fcm_tokens`) y autorización (`soportes_usuarios_roles`).

## 11.2 Diagrama entidad-relación

```mermaid
erDiagram
    users ||--o{ soporte_solicitudes : "crea"
    users ||--o{ soporte_asignaciones : "atiende (id_soporte)"
    users ||--o{ soporte_asignaciones : "asigna (id_asignado_por)"
    users ||--o{ soporte_reasignaciones : "origen (id_de_soporte)"
    users ||--o{ soporte_reasignaciones : "destino (id_a_soporte)"
    users ||--o{ soporte_fcm_tokens : "registra"
    users ||--o{ soportes_usuarios_roles : "tiene rol"
    users ||--o{ soporte_calificaciones : "califica (id_usuario)"
    users ||--o{ soporte_calificaciones : "es calificado (id_tecnico)"
    users ||--o{ soporte_notificaciones : "recibe (sin FK)"

    soporte_solicitudes ||--|{ soporte_solicitud_items : "contiene"
    soporte_solicitudes ||--o{ soporte_re_solicitudes : "recibe insistencia"
    soporte_solicitudes ||--o{ soporte_solicitud_adjuntos : "adjunta"
    soporte_solicitudes ||--o| soporte_calificaciones : "se califica"

    soporte_solicitud_items ||--o{ soporte_asignaciones : "se asigna"
    soporte_tipos ||--o{ soporte_solicitud_items : "clasifica"
    soporte_tipos ||--o{ soporte_tipo_opciones : "ofrece"

    soporte_asignaciones ||--o{ soporte_reasignaciones : "se deriva"
    soporte_asignaciones ||--o{ soporte_archivos_actas : "sustenta"

    soporte_contadores_diarios ||..o{ soporte_solicitudes : "numera"

    users {
        bigint id PK
        varchar name
        varchar email
        integer id_persona FK
        boolean estado
    }

    persona {
        integer id PK
        varchar nombres
        varchar p_apellido
        varchar s_apellido
        varchar ci
    }

    soporte_solicitudes {
        integer id PK
        bigint id_usuario FK
        varchar piso
        varchar oficina
        varchar consultorio
        varchar estado
        timestamp created_at
        timestamp updated_at
        varchar prioridad "MUERTA"
        boolean es_manual
        varchar solicitante_manual
        varchar codigo_ticket UK
    }

    soporte_solicitud_items {
        integer id PK
        integer id_solicitud FK
        integer id_tipo_soporte FK
        text descripcion
        timestamp created_at
    }

    soporte_asignaciones {
        integer id PK
        integer id_solicitud_item FK
        bigint id_soporte FK
        bigint id_asignado_por FK
        timestamp fecha_asignacion
        timestamp fecha_inicio
        timestamp fecha_fin
        varchar estado
        text observacion
        varchar prioridad
        timestamp fecha_en_camino
        double latitud_en_camino
        double longitud_en_camino
        timestamp fecha_llegada
        double latitud_llegada
        double longitud_llegada
        text instrucciones_tecnico
    }

    soporte_archivos_actas {
        integer id PK
        integer id_asignacion FK
        varchar nombre_archivo
        text ruta_url
        varchar tipo_mime
        timestamp created_at
    }

    soporte_reasignaciones {
        integer id PK
        integer id_asignacion FK
        bigint id_de_soporte FK
        bigint id_a_soporte FK
        text justificacion
        timestamp fecha
        varchar rol_derivacion
    }

    soporte_re_solicitudes {
        integer id PK
        integer id_solicitud FK
        timestamp fecha
        text motivo
    }

    soporte_calificaciones {
        bigint id PK
        integer id_solicitud FK "UNIQUE"
        integer id_asignacion FK
        bigint id_usuario
        bigint id_tecnico
        varchar calificacion
        timestamptz created_at
    }

    soporte_solicitud_adjuntos {
        bigint id PK
        integer id_solicitud FK
        varchar nombre_archivo
        text ruta_url
        varchar tipo_mime
        timestamp created_at
    }

    soporte_tipos {
        integer id PK
        varchar nombre
        boolean estado
        timestamp created_at
        timestamp updated_at
    }

    soporte_tipo_opciones {
        bigint id PK
        integer id_tipo_soporte FK
        varchar nombre
        boolean estado
        timestamp created_at
        timestamp updated_at
    }

    soporte_contadores_diarios {
        date fecha PK
        integer ultimo_numero
    }

    soporte_fcm_tokens {
        integer id PK
        bigint id_usuario FK
        varchar token_dispositivo
        varchar plataforma
        timestamp created_at
    }

    soporte_notificaciones {
        bigint id PK
        bigint id_usuario "sin FK"
        varchar titulo
        text mensaje
        jsonb datos
        boolean leida
        timestamptz creado_en
        timestamptz leida_en
    }

    soportes_usuarios_roles {
        integer id_usuario "sin PK/FK"
        varchar rol_soporte
        boolean estado
    }
```

> La relación `users — persona` se resuelve por `users.id_persona = persona.id` y solo se usa para mostrar nombres. El módulo no escribe en ninguna de las dos.

## 11.3 Catálogo de tablas

| # | Tabla | Tipo | Filas típicas | Propósito |
|---|---|---|---:|---|
| 1 | `soporte_solicitudes` | Transaccional | Alta | Cabecera del ticket |
| 2 | `soporte_solicitud_items` | Transaccional | Alta | Problemas reportados |
| 3 | `soporte_asignaciones` | Transaccional | Alta | Trabajo asignado a un técnico |
| 4 | `soporte_reasignaciones` | Histórico | Media | Derivaciones y reasignaciones |
| 5 | `soporte_archivos_actas` | Transaccional | Media | Acta de cierre (archivo) |
| 6 | `soporte_re_solicitudes` | Histórico | Baja | Insistencias del usuario |
| 7 | `soporte_calificaciones` | Transaccional | Media | Calificación única del ticket |
| 8 | `soporte_solicitud_adjuntos` | Transaccional | Baja | Imágenes adjuntas del usuario |
| 9 | `soporte_tipos` | Catálogo | 4 | Tipos de soporte |
| 10 | `soporte_tipo_opciones` | Catálogo | 13 | Opciones por tipo |
| 11 | `soporte_contadores_diarios` | Técnica | 1/día | Secuencia del código de ticket |
| 12 | `soporte_fcm_tokens` | Técnica | Media | Tokens push por usuario |
| 13 | `soporte_notificaciones` | Operativa | Alta | Campanita interna |
| 14 | `soportes_usuarios_roles` | Autorización | Media | Roles del módulo (multi-rol) |

Tablas externas leídas: `users` (bigint PK), `persona` (integer PK). Tablas externas consultadas solo por el endpoint de consultorios: `sedes`/`consultorios` (fuera del alcance de este documento).

## 11.4 Relaciones y cardinalidad

| Relación | Cardinalidad | FK | Borrado |
|---|---|---|---|
| `users` → `soporte_solicitudes` | 1 : N | `id_usuario` | `CASCADE` |
| `soporte_solicitudes` → `soporte_solicitud_items` | 1 : N (mín. 1 por regla de negocio) | `id_solicitud` | `CASCADE` |
| `soporte_tipos` → `soporte_solicitud_items` | 1 : N | `id_tipo_soporte` | `NO ACTION`/`RESTRICT` |
| `soporte_solicitud_items` → `soporte_asignaciones` | 1 : N | `id_solicitud_item` | `CASCADE` |
| `users` → `soporte_asignaciones` (técnico) | 1 : N | `id_soporte` | `NO ACTION` |
| `users` → `soporte_asignaciones` (operador) | 1 : N | `id_asignado_por` | `NO ACTION` |
| `soporte_asignaciones` → `soporte_archivos_actas` | 1 : N | `id_asignacion` | `CASCADE` |
| `soporte_asignaciones` → `soporte_reasignaciones` | 1 : N | `id_asignacion` | `CASCADE` |
| `users` → `soporte_reasignaciones` (origen/destino) | 1 : N | `id_de_soporte`, `id_a_soporte` | `NO ACTION` |
| `soporte_solicitudes` → `soporte_re_solicitudes` | 1 : N | `id_solicitud` | `CASCADE` |
| `soporte_solicitudes` → `soporte_calificaciones` | 1 : 0..1 | `id_solicitud` + `UNIQUE` | `CASCADE` |
| `soporte_asignaciones` → `soporte_calificaciones` | 1 : 0..1 | `id_asignacion` | `NO ACTION` |
| `soporte_solicitudes` → `soporte_solicitud_adjuntos` | 1 : N | `id_solicitud` | `CASCADE` (y `ON UPDATE CASCADE`) |
| `soporte_tipos` → `soporte_tipo_opciones` | 1 : N | `id_tipo_soporte` | `RESTRICT` |
| `users` → `soporte_fcm_tokens` | 1 : N | `id_usuario` | `CASCADE` |
| `users` → `soporte_notificaciones` | 1 : N **sin FK** | `id_usuario` | — |
| `users` → `soportes_usuarios_roles` | 1 : N **sin FK** | `id_usuario` | — |
| `soporte_contadores_diarios` → `soporte_solicitudes` | 1 : N (lógica) | `fecha` del código | — |

## 11.5 Decisiones de modelado observadas

| Decisión | Efecto |
|---|---|
| La asignación cuelga del **ítem**, no de la solicitud | Permite derivar un problema sin mover el resto; pero la cabecera tiene un solo estado global. |
| `codigo_ticket` generado por trigger y `NOT NULL` | La BD es la autoridad del folio; el aplicativo no lo calcula. |
| La prioridad está en la asignación, no en la cabecera | La columna `soporte_solicitudes.prioridad` quedó huérfana. |
| La opción del catálogo se guarda como texto | No hay FK a `soporte_tipo_opciones`; el histórico no se puede reagrupar por opción. |
| `soportes_usuarios_roles` sin PK | Permite duplicados y no hay garantía de unicidad por usuario/rol. |
| `id_usuario integer` vs `users.id bigint` | Riesgo de desbordamiento futuro y de comparaciones implícitas. |
| Archivos fuera de la BD | Solo se guarda nombre y ruta; la integridad del archivo depende del volumen. |
| Notificaciones sin FK | Pueden quedar huérfanas si se elimina el usuario. |

## 11.6 Volumetría estimada

No hay datos de producción suficientes para una proyección exacta. Con la estructura actual:

- Un ticket promedio: 1 fila en `soporte_solicitudes`, 1–2 en `items`, 1–2 en `asignaciones`, 0–1 en `actas`, 0–1 en `calificaciones`, 0–1 en `adjuntos`, 3–6 en `notificaciones`.
- El costo de almacenamiento dominante son los archivos (`uploads/`), no las filas.
- `soporte_notificaciones` crece más rápido que los tickets y **no se purga**: es la primera tabla a vigilar.

## 11.7 Correspondencia con el diagrama aportado

El diagrama ER original del equipo se conserva en [`../../anexos/modelo-er-original.md`](../../anexos/modelo-er-original.md). Coincide en entidades y relaciones principales. Las diferencias detectadas al contrastarlo con el dump están en [`../07-calidad/hallazgos-tecnicos.md`](../07-calidad/hallazgos-tecnicos.md), sección «Reconciliación del modelo».
