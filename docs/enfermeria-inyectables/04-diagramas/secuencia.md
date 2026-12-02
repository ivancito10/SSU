# 15. Diagramas de Secuencia

## 15.1 Carga del listado y resolución de pacientes (`InyectablesTable`)

```mermaid
sequenceDiagram
    actor Enf as Enfermería
    participant PG as InyectablesTable (Livewire)
    participant DB as PostgreSQL (enfermeria)
    participant Cache as Laravel Cache (120s)
    participant Nest as API NestJS (Etapa 1)

    Enf->>PG: Accede a /enfermeria/inyectables/index
    PG->>DB: SELECT registro_inyeccion + receta + recetaManual
    DB-->>PG: Filas paginadas
    loop Por cada fila (id_persona)
        PG->>PG: Verificar $pacientesMemo[id_persona]
        alt No está en memoria
            PG->>Cache: remember("nest:paciente:{userId}:{idPersona}", 120s)
            alt Cache miss
                Cache->>Nest: GET /api/pacientes/{idPersona} (Bearer JWT)
                Nest-->>Cache: Datos paciente (nombreCompleto, ci, matricula)
            end
            Cache-->>PG: Datos paciente
        end
    end
    PG-->>Enf: Renderiza grilla con insignias y botones
```

## 15.2 Guardado transaccional (`InyectablesRegister::guardarAtencion`)

```mermaid
sequenceDiagram
    actor Enf as Enfermería
    participant Reg as InyectablesRegister
    participant DB as PostgreSQL (Transaction)

    Enf->>Reg: Clic en Guardar Atención
    Reg->>Reg: validate() (idPersona, inyeccionesIngresados, datos manuales si aplica)
    alt Validación falla
        Reg-->>Enf: dispatch('alertaError') + errores en rojo
    else Validación OK
        Reg->>DB: BEGIN TRANSACTION
        alt Modo MANUAL
            Reg->>DB: INSERT/UPDATE enfermeria.receta_manual
            Reg->>DB: INSERT/UPDATE enfermeria.registro_inyeccion
            Reg->>DB: INSERT enfermeria.registro_inyeccion_medicamento
            Reg->>DB: INSERT/UPDATE enfermeria.registro_inyeccion_procedimiento
        else Modo SISTEMA (agrupado por id_receta)
            loop Por cada receta en inyeccionesIngresados
                Reg->>DB: INSERT/UPDATE enfermeria.registro_inyeccion
                Reg->>DB: INSERT enfermeria.registro_inyeccion_medicamento
                Reg->>DB: INSERT/UPDATE enfermeria.registro_inyeccion_procedimiento
            end
        end
        Reg->>DB: COMMIT
        Reg-->>Enf: Redirect index con session('evento')
    end
```

## 15.3 Exportación a Excel (`InyectablesMain::exportarExcel`)

```mermaid
sequenceDiagram
    actor Enf as Enfermería
    participant Main as InyectablesMain
    participant DB as PostgreSQL
    participant Nest as API NestJS
    participant Exp as InyeccionesExport

    Enf->>Main: Selecciona fechas + estado y presiona DESCARGAR EXCEL
    Main->>DB: Consulta RegistroInyeccion con relaciones
    alt Sin resultados
        Main-->>Enf: dispatch('alertaError')
    else Con registros
        loop Por cada id_persona único
            Main->>Nest: GET /api/pacientes/{id}
        end
        loop Por cada id_especialista único
            Main->>Nest: GET /api/especialistas/{id}
        end
        Main->>Exp: Construye 32 columnas (A..AF) y formato institucional
        Exp-->>Enf: Descarga reporte_actividades_enfermeria_YYYYMMDD_HHMMSS.xlsx
    end
```
