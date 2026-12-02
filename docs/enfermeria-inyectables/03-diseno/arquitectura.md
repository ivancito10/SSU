# 9. Arquitectura

## 9.1 Contexto (C4 — nivel 1)

```mermaid
flowchart LR
    ENF[Personal de Enfermería] -->|HTTPS Navegador| WEB[SIGHO v2 Etapa 2<br/>Laravel + Livewire]
    WEB -->|SQL| PG[(PostgreSQL<br/>enfermeria, consulta_externa,<br/>farmacia, public)]
    WEB -->|HTTP REST + Bearer JWT| NEST[API Etapa 1<br/>NestJS /api]
    NEST -->|SQL| PG_E1[(PostgreSQL Etapa 1<br/>pacientes, especialistas)]
```

## 9.2 Componentes del módulo (C4 — nivel 2)

```mermaid
flowchart TB
    subgraph Rutas["routes/enfermeria/enfermeria.php"]
        R_IDX["GET /enfermeria/inyectables/index"]
        R_CRE["GET /enfermeria/inyectables/create"]
        R_EDT["GET /enfermeria/inyectables/edit/{id}"]
    end

    subgraph Livewire["App\\Livewire\\Enfermeria\\Inyectables"]
        MAIN[InyectablesMain]
        TBL[InyectablesTable<br/>PowerGrid]
        REG[InyectablesRegister]
    end

    subgraph Servicios_Export["Servicios y Exportación"]
        SVC[EnfermeriaNestService]
        EXP[InyeccionesExport<br/>Maatwebsite Excel]
        CACHE[(Laravel Cache<br/>120s por paciente)]
    end

    subgraph Modelos["App\\Models\\Enfermeria + Externos"]
        M_REG[RegistroInyeccion]
        M_MED[RegistroInyeccionMedicamento]
        M_PRO[RegistroInyeccionProcedimiento]
        M_MAN[RecetaManual]
        M_VIA[ViaParenteral]
        M_REC[ConsultaExterna\\Receta]
        M_FAR[Farmacia\\Medicamento]
    end

    R_IDX --> MAIN
    MAIN --> TBL
    MAIN --> EXP
    MAIN --> SVC
    R_CRE --> REG
    R_EDT --> REG
    TBL --> SVC
    TBL --> CACHE
    REG --> SVC
    MAIN --> M_REG
    TBL --> M_REG
    REG --> M_REG
    REG --> M_MED
    REG --> M_PRO
    REG --> M_MAN
    REG --> M_VIA
    REG --> M_REC
    REG --> M_FAR
```

## 9.3 Decisiones arquitectónicas observadas

1. **Integración desacoplada por ID lógico:** Los asegurados (`id_persona`) y médicos (`id_especialista`) no se duplican en tablas locales de Etapa 2; se almacenan únicamente sus identificadores enteros y se resuelven en tiempo de ejecución contra NestJS (`EnfermeriaNestService`).
2. **Estado reactivo en servidor con Livewire:** Tanto la grilla (`PowerGrid`) como el formulario transaccional de creación/edición y los modales (`Ver`, `Reporte Excel`, `Buscar Paciente`) operan vía Livewire.
3. **Estrategia de caché en tabla:** `InyectablesTable` evita saturar NestJS combinando memoización en memoria por petición (`$pacientesMemo`) con `Cache::remember("nest:paciente:{$userId}:{$idPersona}", 120, ...)`.
