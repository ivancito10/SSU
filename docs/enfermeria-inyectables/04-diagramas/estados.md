# 16. Diagrama de Estados

## 16.1 Estado del registro de inyección (`enfermeria.registro_inyeccion.estado`)

```mermaid
stateDiagram-v2
    [*] --> Activo : guardarAtencion() [estado = true]
    Activo --> Anulado : cambiarEstadoInyeccion() [estado = false]
    Anulado --> Activo : cambiarEstadoInyeccion() [estado = true]
```

### Comportamiento por estado en la UI

| Estado | Apariencia en tabla | Botones disponibles | Edición | Inclusión en Excel |
|---|---|---|---|---|
| `Activo` (`true`) | Ícono check verde | Ver, Editar, Anular | Permitida | Incluido en `TODOS` y `ACTIVOS` |
| `Anulado` (`false`) | Ícono X rojo + fila `table-danger text-muted font-italic` | Ver, Habilitar | Bloqueada (botón oculto) | Incluido en `TODOS` y `ANULADOS` |
