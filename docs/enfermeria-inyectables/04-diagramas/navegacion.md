# 17. Diagrama de Navegación

```mermaid
flowchart LR
    IDX["/enfermeria/inyectables/index<br/>InyectablesMain + InyectablesTable"]
    CRE["/enfermeria/inyectables/create<br/>InyectablesRegister (Nuevo)"]
    EDT["/enfermeria/inyectables/edit/{id}<br/>InyectablesRegister (Edicion)"]
    M_VER["Modal: modalVerInyeccion"]
    M_REP["Modal: modalReporteInyecciones"]
    M_PAC["Modal: Buscar Paciente (NestJS)"]

    IDX -->|Boton REGISTRAR| CRE
    IDX -->|Boton Editar en fila activa| EDT
    IDX -->|Boton Ver en fila| M_VER
    IDX -->|Boton REPORTE EXCEL| M_REP
    CRE -->|Modo Manual: Buscar Paciente| M_PAC
    CRE -->|Guardar / Cancelar| IDX
    EDT -->|Guardar / Cancelar| IDX
```
