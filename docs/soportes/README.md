# Documentación técnica — Módulo de Soportes SIGHO

**Sistema:** Soporte técnico SSU La Paz (SIGHO)
**Componentes documentados:** `server/src/modules/soportes` (NestJS) y `sigho-app` (Expo / React Native)
**Versión del documento:** 1.0
**Fecha de corte:** 30/11/2026
**Esquema de referencia:** dump `server/sql/esquema-actual.sql` (PostgreSQL 17.10)

---

## 1. Propósito

Este directorio concentra el análisis, diseño y documentación técnica del módulo de soporte técnico: requisitos, reglas de negocio, modelo de datos, diccionario, diagramas de secuencia y flujo, API, pantallas y plan de pruebas.

El documento se construyó **después** de la implementación. Por lo tanto describe el sistema **tal como está** (as-is), validado contra:

1. El esquema real de la base de datos (`esquema-actual.sql`).
2. El código del backend y de la aplicación.
3. El diagrama entidad-relación aportado por el equipo.

Las diferencias encontradas entre esas tres fuentes se documentan en [`07-calidad/hallazgos-tecnicos.md`](./07-calidad/hallazgos-tecnicos.md) y **no se corrigieron en el código**.

## 2. Cómo navegar

| Sección | Contenido |
|---|---|
| [`01-contexto/`](./01-contexto/) | Alcance, actores/roles y glosario |
| [`02-requisitos/`](./02-requisitos/) | Requisitos funcionales y no funcionales, reglas de negocio, casos de uso y trazabilidad |
| [`03-diseno/`](./03-diseno/) | Arquitectura, modelo de dominio, modelo de datos, diccionario, integridad y DDL |
| [`04-diagramas/`](./04-diagramas/) | Diagramas de secuencia, flujo, estados y navegación |
| [`05-api/`](./05-api/) | Catálogo de endpoints |
| [`06-ui/`](./06-ui/) | Inventario de pantallas y matriz rol–pantalla |
| [`07-calidad/`](./07-calidad/) | Plan de pruebas, casos de prueba y hallazgos técnicos |
| [`anexos/`](./anexos/) | Diagrama ER original, migraciones históricas y fuentes |

## 3. Convenciones

### Identificadores

| Prefijo | Uso | Ejemplo |
|---|---|---|
| `RF-XXX-nn` | Requisito funcional | `RF-SOL-01` |
| `RNF-XX-nn` | Requisito no funcional | `RNF-SEG-02` |
| `RN-nn` | Regla de negocio | `RN-04` |
| `UC-nn` | Caso de uso | `UC-03` |
| `CP-nn` | Caso de prueba | `CP-12` |
| `E-nn`, `N-nn`, `S-nn` | Hallazgos de esquema, negocio y seguridad | `S-01` |

### Roles

`USUARIO`, `OPERADOR`, `TECNICO`, `ADMINISTRADOR`. Un usuario puede tener varios roles activos; el rol principal se resuelve con la prioridad `OPERADOR > ADMINISTRADOR > TECNICO > USUARIO`.

### Estados

- **Solicitud (cabecera):** `PENDIENTE`, `ASIGNADA`, `EN_PROCESO`, `FINALIZADA`.
- **Asignación:** `ASIGNADA`, `EN_PROCESO`, `DERIVADA`, `FINALIZADA`.

### Diagramas

Todos los diagramas están en **Mermaid** para versionarse con Git. Se visualizan en GitHub, en VS Code (extensión *Markdown Preview Mermaid Support*) o en <https://mermaid.live>.

## 4. Fuentes de verdad

| Fuente | Uso | Ubicación |
|---|---|---|
| Esquema real | Tipos, nulos, defaults, PK/FK, índices, checks, triggers | `server/sql/esquema-actual.sql` |
| Catálogos reales | Tipos, opciones y roles existentes | `server/sql/catalogos-actuales.sql` |
| Código backend | Contratos, reglas y transacciones | `server/src/modules/soportes` |
| Código app | Pantallas, navegación y consumo de API | `sigho-app/src` |
| Diagrama ER aportado | Referencia visual del modelo | [`anexos/modelo-er-original.md`](./anexos/modelo-er-original.md) |

## 5. Advertencia de vigencia

- `synchronize: false` en TypeORM: las entidades **no** crean ni modifican el esquema.
- Varios scripts de `server/sql/` son históricos y están desactualizados respecto del dump.
- El DDL de [`03-diseno/ddl/`](./03-diseno/ddl/) es la versión normalizada y reproducible del esquema actual; ante cualquier duda, prevalece el dump.
- Los hallazgos de seguridad detectados en la revisión están documentados, pero **el sistema no fue corregido** en esta entrega documental.

## 6. Estado de la documentación

| Entregable | Estado |
|---|---|
| Contexto y actores | Completo |
| Requisitos y reglas | Completo |
| Modelo de datos y diccionario | Completo (14 tablas del módulo + tablas externas usadas) |
| DDL baseline y seeds | Completo |
| Diagramas de secuencia | 12 escenarios |
| Diagramas de flujo y estados | Completo |
| API y UI | Completo |
| Plan y casos de prueba | Completo |
| Hallazgos técnicos | Completo (20 hallazgos priorizados) |

---

*Documentación elaborada a partir del código y del esquema en producción. Cualquier cambio posterior debe actualizar este directorio y el dump de referencia.*
