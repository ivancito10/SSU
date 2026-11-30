# Anexo B — Migraciones históricas

Los scripts de `server/sql/` se aplicaron de forma manual e incremental. **No son una cadena de migraciones reproducible**: cada uno usa `IF NOT EXISTS`, `ALTER TABLE` y `DO $$`, y varios quedaron desactualizados respecto del dump. Se conservan como registro histórico.

## B.1 Inventario

| Script | Fecha | Qué hace | ¿Reflejado en el dump? | Observación |
|---|---|---|---|---|
| `soporte-codigo-ticket-diario.sql` | 2026-11-23 | Agrega `codigo_ticket`, crea `soporte_contadores_diarios`, función y trigger, numera tickets existentes, crea índice único y `SET NOT NULL` | Sí | Coincide con el dump; es el script más completo |
| `soporte-calificaciones.sql` | 2026-11-23 | Crea `soporte_calificaciones` con PK, `UNIQUE(id_solicitud)`, FKs, CHECK e índice | Sí, con diferencias | El dump usa `bigint` con secuencia, no `BIGSERIAL`; el resto coincide |
| `soporte-notificaciones.sql` | 2026-11-23 | Crea `soporte_notificaciones` con índices | Sí | Sin FK a `users`, igual que el dump |
| `soporte-reasignacion-rol.sql` | 2026-11-20 | Agrega `rol_derivacion` y su CHECK | Sí | Coincide con el dump |
| `soporte-solicitud-adjuntos.sql` | 2026-11-20 | Crea `soporte_solicitud_adjuntos` con FK e índice | Sí | Coincide; usa identity |
| `soporte-instrucciones-tecnico.sql` | 2026-11-23 | Agrega `instrucciones_tecnico` | Sí | Columna simple |
| `soporte-manual.sql` | 2026-11-23 | Agrega `es_manual` y `solicitante_manual` | Sí | Columnas simples |

## B.2 Orden histórico de aplicación

```mermaid
flowchart LR
    A[soporte-manual.sql] --> B[soporte-instrucciones-tecnico.sql]
    B --> C[soporte-reasignacion-rol.sql]
    C --> D[soporte-solicitud-adjuntos.sql]
    D --> E[soporte-codigo-ticket-diario.sql]
    E --> F[soporte-notificaciones.sql]
    F --> G[soporte-calificaciones.sql]
    G --> H[dump esquema-actual.sql]
```

El orden es aproximado: los archivos no tienen un registro de aplicación y varios pudieron ejecutarse más de una vez.

## B.3 Problemas de este enfoque

| Problema | Efecto |
|---|---|
| Sin tabla de migraciones | No se sabe qué script se aplicó en cada entorno |
| `IF NOT EXISTS` oculta diferencias | Un cambio de tipo o constraint no se aplica |
| Sin rollback | Un error deja el esquema a medias |
| Scripts desactualizados | El esquema real y el repo divergen |
| Cambios en runtime | `asegurarEsquemaMultiRol` altera constraints desde la app |
| Sin datos semilla versionados | Los catálogos se cargan a mano |

## B.4 Relación con el baseline

El baseline de [`../03-diseno/ddl/00-baseline.sql`](../03-diseno/ddl/00-baseline.sql) **no reemplaza** a estos scripts: los ordena y los hace reproducibles. Para una instalación nueva:

```
00-baseline.sql
01-triggers-funciones.sql
02-seed-catalogos.sql
```

Para una base existente, el baseline sirve como **verificación** (comparar `pg_dump` contra el archivo), no como script a ejecutar.

## B.5 Recomendación

1. Adoptar una herramienta de migraciones (TypeORM migrations, Flyway, Liquibase o `node-pg-migrate`).
2. Crear una migración base que represente el estado actual.
3. Versionar cada cambio con `up`/`down`.
4. Eliminar los `ALTER TABLE` en runtime.
5. Incluir los seeds como migraciones de datos idempotentes.
6. Probar las migraciones en una base clonada antes de producción.

## B.6 Advertencia de codificación

Los scripts tienen acentos corruptos (`Calificaci��n`, `d��a`, `nǧmero`). Al reutilizarlos:

- Guardarlos como UTF-8 sin BOM.
- Verificar con `file -i` o un editor que respete la codificación.
- No copiar los comentarios corruptos a nuevos scripts.
- Los seeds de [`../03-diseno/ddl/02-seed-catalogos.sql`](../03-diseno/ddl/02-seed-catalogos.sql) ya están reconstruidos con ortografía correcta.
