# Anexo A — Diagrama ER aportado por el equipo

Este anexo conserva la **reconstrucción** del diagrama entidad-relación que el equipo entregó al inicio del relevamiento. La imagen original no se versiona en este repositorio; aquí se transcribe su contenido a Mermaid para que quede legible y diffeable.

> **Advertencia:** este diagrama refleja la *intención* del diseño, no el esquema real. Las diferencias están documentadas en [`07-calidad/hallazgos-tecnicos.md`](../07-calidad/hallazgos-tecnicos.md), sección 22.7. Para el modelo vigente, ver [`03-diseno/modelo-datos.md`](../03-diseno/modelo-datos.md).

## A.1 Entidades representadas

| Entidad | Rol en el diagrama |
|---|---|
| `users` | Usuario del sistema (tabla externa) |
| `soporte_solicitudes` | Cabecera del ticket |
| `soporte_solicitud_items` | Problemas del ticket |
| `soporte_asignaciones` | Asignación a técnico |
| `soporte_reasignaciones` | Historial de derivaciones |
| `soporte_archivos_actas` | Acta de cierre |
| `soporte_calificaciones` | Calificación |
| `soporte_re_solicitudes` | Insistencias |
| `soporte_solicitud_adjuntos` | Adjuntos del usuario |
| `soporte_tipos` | Catálogo de tipos |
| `soporte_tipo_opciones` | Opciones por tipo |
| `soporte_contadores_diarios` | Contador del código |
| `soporte_fcm_tokens` | Tokens push |
| `soporte_notificaciones` | Notificaciones internas |
| `soportes_usuarios_roles` | Roles del módulo |

## A.2 Reconstrucción Mermaid

```mermaid
erDiagram
    users ||--o{ soporte_solicitudes : crea
    users ||--o{ soporte_asignaciones : atiende
    users ||--o{ soporte_reasignaciones : deriva
    users ||--o{ soportes_usuarios_roles : tiene
    users ||--o{ soporte_fcm_tokens : registra
    users ||--o{ soporte_notificaciones : recibe

    soporte_solicitudes ||--|{ soporte_solicitud_items : contiene
    soporte_solicitudes ||--o{ soporte_re_solicitudes : insiste
    soporte_solicitudes ||--o{ soporte_solicitud_adjuntos : adjunta
    soporte_solicitudes ||--o| soporte_calificaciones : califica

    soporte_solicitud_items ||--o{ soporte_asignaciones : asigna
    soporte_tipos ||--o{ soporte_solicitud_items : clasifica
    soporte_tipos ||--o{ soporte_tipo_opciones : ofrece
    soporte_tipo_opciones ||--o{ soporte_solicitud_items : detalla

    soporte_asignaciones ||--o{ soporte_reasignaciones : deriva
    soporte_asignaciones ||--o{ soporte_archivos_actas : sustenta
    soporte_asignaciones ||--o| soporte_calificaciones : evalua

    soporte_contadores_diarios ||--o{ soporte_solicitudes : numera
```

## A.3 Diferencias con el esquema real

| # | El diagrama muestra | La base tiene | Consecuencia |
|---|---|---|---|
| 1 | `soporte_tipo_opciones` relacionada con ítems | No hay FK; la opción se guarda como texto | No se puede reportar por opción |
| 2 | `soporte_solicitudes.prioridad` como atributo | Existe pero sin uso | Modelo engañoso |
| 3 | `soporte_notificaciones` con FK a `users` | Sin FK | Huérfanas |
| 4 | `soportes_usuarios_roles` como tabla puente normal | Sin PK/UNIQUE/FK, `integer` vs `bigint` | Duplicados y desbordamiento |
| 5 | `DERIVADA` como estado de la solicitud | Solo existe en la asignación | Bandeja con lógica aparte |
| 6 | Una asignación por ticket | Una asignación por ítem | Cierre parcial inconsistente |
| 7 | Sin trigger de código | Trigger obligatorio + contador diario | El folio no se puede generar fuera de la BD |
| 8 | Zona horaria única | Mezcla `timestamp` y `timestamptz` | Desfases en tiempos |
| 9 | `soporte_calificaciones` sin `UNIQUE` explícito | `UNIQUE(id_solicitud)` | La regla sí está en BD |
| 10 | `users` y `persona` dentro del modelo | `persona` no aparece en el diagrama | Los nombres se resuelven por join |

## A.4 Cómo se usó este anexo

1. Se tomó como hipótesis inicial del modelo.
2. Se contrastó entidad por entidad con el dump.
3. Las diferencias se registraron como hallazgos `E-*` / `N-*`.
4. El modelo documentado en `03-diseno/` se generó desde el dump, no desde este diagrama.

## A.5 Recomendación

Actualizar el diagrama para que refleje:

- La relación ítem → asignación (no solicitud → asignación).
- La ausencia de FK de opciones.
- El trigger y el contador diario.
- Las restricciones reales (o su ausencia).
- La tabla `persona` como fuente de nombres.

Mientras no se actualice, debe considerarse **material histórico**.
