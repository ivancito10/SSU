# 15. Diagramas de estados

El sistema tiene **dos máquinas de estado independientes**: la solicitud (cabecera) y la asignación (trabajo del técnico). No están sincronizadas por la base.

## 15.1 Solicitud (`soporte_solicitudes.estado`)

```mermaid
stateDiagram-v2
    [*] --> PENDIENTE : crear solicitud
    [*] --> EN_PROCESO : crear soporte manual

    PENDIENTE --> ASIGNADA : asignar técnico
    ASIGNADA --> EN_PROCESO : técnico inicia atención
    ASIGNADA --> ASIGNADA : reasignar / derivar
    EN_PROCESO --> ASIGNADA : derivar / reasignar
    ASIGNADA --> FINALIZADA : finalizar
    EN_PROCESO --> FINALIZADA : finalizar
    DERIVADA : estado inexistente en la cabecera

    FINALIZADA --> [*]
```

### Transiciones

| Desde | Evento | Hacia | Quién | Endpoint |
|---|---|---|---|---|
| — | Crear ticket | `PENDIENTE` | USUARIO | `POST /solicitud` |
| — | Soporte manual | `EN_PROCESO` | TECNICO | `POST /manual` |
| `PENDIENTE` | Asignar | `ASIGNADA` | OPERADOR | `POST /asignar` |
| `ASIGNADA` | Iniciar | `EN_PROCESO` | TECNICO | `POST /solicitud/:id/en-proceso` |
| `ASIGNADA` / `EN_PROCESO` | Derivar | `ASIGNADA` | TECNICO | `POST /asignacion/:id/reasignar` |
| `ASIGNADA` / `EN_PROCESO` | Reasignar | `ASIGNADA` | OPERADOR | `POST /solicitud/:id/reasignar-operador` |
| `ASIGNADA` / `EN_PROCESO` | Finalizar | `FINALIZADA` | TECNICO | `POST /asignacion/:id/finalizar` |

### Estados que **no** existen en la cabecera

- **`DERIVADA`**: solo vive en `soporte_asignaciones` y en el historial. La bandeja «Derivadas» del técnico se calcula por otra vía, no por el estado de la solicitud (`N-02`).
- **`CANCELADA` / `RECHAZADA`**: no implementados. Un ticket erróneo no se puede anular; solo finalizar.
- **`REABIERTA`**: la insistencia no cambia el estado; solo agrega una fila en `soporte_re_solicitudes`.

### Invariantes (solo por código)

1. `PENDIENTE` implica que no hay asignación activa.
2. `FINALIZADA` implica que existe al menos un acta.
3. `FINALIZADA` es terminal: no hay transición de salida.
4. `updated_at` debería cambiar en cada transición; lo setea el SQL, no un trigger.

### Riesgos

- La base **no tiene `CHECK`**: cualquier `UPDATE` puede dejar un estado inválido.
- `FINALIZADA` se aplica a **toda** la solicitud, aunque solo se haya atendido un ítem (`N-01`).
- No hay historial de estados de la cabecera; solo se puede reconstruir parcialmente desde `soporte_asignaciones` y `soporte_reasignaciones`.

---

## 15.2 Asignación (`soporte_asignaciones.estado`)

```mermaid
stateDiagram-v2
    [*] --> ASIGNADA : operador asigna
    [*] --> EN_PROCESO : soporte manual

    ASIGNADA --> EN_PROCESO : técnico inicia
    ASIGNADA --> DERIVADA : deriva o reasigna
    EN_PROCESO --> DERIVADA : deriva o reasigna
    ASIGNADA --> FINALIZADA : finaliza
    EN_PROCESO --> FINALIZADA : finaliza
    DERIVADA --> FINALIZADA : finaliza (no debería)

    FINALIZADA --> [*]
```

### Transiciones

| Desde | Evento | Hacia | Quién | Validación |
|---|---|---|---|---|
| — | Asignar | `ASIGNADA` | OPERADOR | Solicitud `PENDIENTE`, sin asignación activa |
| — | Soporte manual | `EN_PROCESO` | TECNICO | — |
| `ASIGNADA` | En proceso | `EN_PROCESO` | TECNICO dueño | Asignación activa |
| `ASIGNADA` / `EN_PROCESO` | Derivar | `DERIVADA` | TECNICO dueño | Justificación + destino distinto |
| `ASIGNADA` / `EN_PROCESO` | Reasignar | `DERIVADA` | OPERADOR | Justificación + destino distinto |
| `ASIGNADA` / `EN_PROCESO` / `DERIVADA` | Finalizar | `FINALIZADA` | TECNICO dueño | Acta + diagnóstico; **no** exige estado activo |

### Invariantes

1. Solo una asignación activa (`ASIGNADA`/`EN_PROCESO`) por solicitud.
2. `DERIVADA` y `FINALIZADA` son terminales operativos.
3. `fecha_fin` se llena al derivar y al finalizar.
4. El técnico solo opera sus propias asignaciones (`id_soporte`).

### Riesgos

- `DERIVADA → FINALIZADA` es posible porque `finalizar` solo rechaza `FINALIZADA` (`N-03`); un técnico anterior podría cerrar un ticket ya derivado.
- No hay `CHECK` de estado.
- Una asignación `DERIVADA` no se puede reactivar: si el técnico destino no existe, hay que crear otra.

---

## 15.3 Relación entre ambas máquinas

```mermaid
flowchart LR
    subgraph Solicitud
        SP[PENDIENTE] --> SA[ASIGNADA]
        SA --> SE[EN_PROCESO]
        SA --> SF[FINALIZADA]
        SE --> SF
    end
    subgraph Asignación
        AA[ASIGNADA] --> AE[EN_PROCESO]
        AA --> AD[DERIVADA]
        AE --> AD
        AA --> AF[FINALIZADA]
        AE --> AF
    end

    SP -.crear asignación.-> AA
    SA -.iniciar.-> AE
    SE -.finalizar.-> AF
    AD -.nueva asignación.-> AA
    AF -.cierra cabecera.-> SF
```

**Desincronización conocida:** la cabecera tiene un solo estado para N ítems. Si un ticket tiene dos problemas y solo uno se atiende, la cabecera pasa a `FINALIZADA` igual.

---

## 15.4 Tabla comparativa de estados

| Estado | ¿Existe en solicitud? | ¿Existe en asignación? | Significado |
|---|---:|---:|---|
| `PENDIENTE` | Sí | No | Esperando operador |
| `ASIGNADA` | Sí | Sí | Técnico designado, sin iniciar |
| `EN_PROCESO` | Sí | Sí | Atención iniciada |
| `DERIVADA` | **No** | Sí | Asignación cerrada por derivación |
| `FINALIZADA` | Sí | Sí | Cerrada con acta |

---

## 15.5 Máquina de estados propuesta (no implementada)

Para una evolución futura se sugiere:

- Agregar `CANCELADA` a la solicitud (con motivo obligatorio).
- Derivar el estado de la cabecera del estado agregado de sus ítems:
  - todos `PENDIENTE` → `PENDIENTE`
  - alguno activo → `EN_PROCESO` / `ASIGNADA`
  - todos finalizados → `FINALIZADA`
  - alguno cancelado y resto finalizado → `FINALIZADA_PARCIAL`
- Prohibir `DERIVADA → FINALIZADA`.
- Registrar cada transición en una tabla de historial (`soporte_historial_estados`).

Ver [`../03-diseno/ddl/03-mejoras-propuestas.sql`](../03-diseno/ddl/03-mejoras-propuestas.sql).
