# 14. Diagramas de Flujo

## 14.1 Flujo de registro de atención (Sistema vs. Manual)

```mermaid
flowchart TD
    A["Inicio: /enfermeria/inyectables/create"] --> B{"Modo de receta"}
    B -->|SISTEMA| C["Ingresar nro_receta"]
    C --> D["Normalizar digitos sin ceros iniciales"]
    D --> E{"Existe en consulta_externa.receta?"}
    E -->|No| ERR1["Alerta: No se encontro receta"]
    E -->|Si| F{"Mismo id_persona que lista actual?"}
    F -->|No| ERR2["Alerta: No mezclar pacientes"]
    F -->|Si| G["Consultar paciente en NestJS"]
    G --> H["Filtrar medicamentos Inyectable"]
    H --> I["Seleccionar via parenteral y Agregar"]
    I --> J["Lista inyeccionesIngresados"]

    B -->|MANUAL| K["Seleccionar paciente via Modal NestJS"]
    K --> L["Buscar especialista en NestJS"]
    L --> M["Ingresar nro_receta_manual y fecha"]
    M --> N["Buscar medicamento Inyectable + cantidad + via"]
    N --> O["Agregar a lista inyeccionesIngresados"]
    O --> J

    J --> P["Marcar procedimientos complementarios y notas"]
    P --> Q["Guardar atencion (DB::transaction)"]
    Q --> R["Redirigir a index con alerta de exito"]
```

## 14.2 Flujo de búsqueda híbrida en `InyectablesTable`

```mermaid
flowchart LR
    S["Input search en PowerGrid"] --> T{"Texto vacio?"}
    T -->|Si| Q1["Listar RegistroInyeccion ordenado por id DESC"]
    T -->|No| N1["NestJS: buscarPacientes(termino, 1, 50)"]
    N1 --> N2{"Encontro pacientes?"}
    N2 -->|Si| Q2["Filtrar id_persona IN (...) OR receta.nro_receta ILIKE OR recetaManual.numero_receta ILIKE"]
    N2 -->|No| Q3["Filtrar solo receta.nro_receta ILIKE OR recetaManual.numero_receta ILIKE"]
```
