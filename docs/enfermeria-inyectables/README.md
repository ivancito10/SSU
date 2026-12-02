# Documentación técnica — Módulo Enfermería: Registro de Inyecciones

**Sistema:** SIGHO v2 — Etapa 2 (SSU La Paz)  
**Componentes documentados:** `Sighov2_etapa2_nuevo` (Laravel + Livewire + PowerGrid) y consumo de `server` (NestJS Etapa 1)  
**Versión del documento:** 1.0  
**Fecha de corte:** 02/12/2026  
**Esquema de referencia:** PostgreSQL — esquema `enfermeria` (inferido de modelos Eloquent; *pendiente validar contra DDL exportado*)

---

## 1. Propósito

Este directorio concentra el análisis, diseño y documentación técnica del submódulo **Enfermería — Registro de Inyecciones**: contexto, requisitos, reglas de negocio, modelo de datos, diccionario, diagramas de flujo/secuencia/estados, rutas/API, pantallas, plan de pruebas y hallazgos técnicos.

El documento se construyó **después** de la implementación (*as-is*), validado contra:

1. El código fuente en `Sighov2_etapa2_nuevo` (rutas, modelos Eloquent, componentes Livewire, exportación Excel y servicio `EnfermeriaNestService`).
2. Las vistas Blade y componentes de UI (`PowerGrid`, modales Bootstrap/SweetAlert2).
3. El esquema de base de datos PostgreSQL (`enfermeria.*`, `consulta_externa.*`, `farmacia.*`) a partir de los modelos y consultas activas (*pendiente adjuntar dump DDL en `anexos/`*).

Las diferencias, riesgos o deudas técnicas detectadas se documentan en [`07-calidad/hallazgos-tecnicos.md`](./07-calidad/hallazgos-tecnicos.md) y **no se modificaron en el código**.

---

## 2. Cómo navegar

| Sección | Contenido |
|---|---|
| [`01-contexto/`](./01-contexto/) | Alcance, actores/roles y glosario |
| [`02-requisitos/`](./02-requisitos/) | Requisitos funcionales y no funcionales, reglas de negocio, casos de uso y trazabilidad |
| [`03-diseno/`](./03-diseno/) | Arquitectura, modelo de dominio, modelo de datos, diccionario e integridad referencial |
| [`04-diagramas/`](./04-diagramas/) | Diagramas de flujo, secuencia, estados y navegación |
| [`05-api/`](./05-api/) | Rutas web Laravel, acciones Livewire y endpoints NestJS consumidos |
| [`06-ui/`](./06-ui/) | Inventario de pantallas, modales y matriz permiso–pantalla |
| [`07-calidad/`](./07-calidad/) | Plan de pruebas, casos de prueba y hallazgos técnicos |
| [`anexos/`](./anexos/) | Fuentes de verdad y referencia del modelo ER / DDL |

---

## 3. Convenciones

### Identificadores

| Prefijo | Uso | Ejemplo |
|---|---|---|
| `RF-INY-nn` | Requisito funcional del módulo Inyectables | `RF-INY-01` |
| `RNF-XX-nn` | Requisito no funcional (`SEG`, `REN`, `AUD`, `MAN`) | `RNF-SEG-01` |
| `RN-nn` | Regla de negocio | `RN-04` |
| `UC-nn` | Caso de uso | `UC-03` |
| `CP-nn` | Caso de prueba | `CP-08` |
| `E-nn`, `N-nn`, `S-nn` | Hallazgos de esquema/arquitectura, negocio y seguridad | `E-01` |

### Permisos y Roles

- El acceso al módulo se controla mediante autenticación Laravel (`auth`, `verified` en el listado) y autorización Spatie/Gate con el permiso **`menu.enfermeria`**.
- Los datos de **asegurados (pacientes)** y **especialistas (médicos)** residen en Etapa 1 (NestJS) y requieren un token JWT válido en sesión (`nest_access_token`).

### Estados del Registro

- `estado = true`: **Activo** (habilita edición, anulación y conteo en reportes según filtro).
- `estado = false`: **Anulado / Inactivo** (fila resaltada en rojo en tabla, oculta botón Editar y habilita botón Rehabilitar).

### Diagramas

Todos los diagramas están en **Mermaid** para versionarse con Git.

---

## 4. Fuentes de verdad

| Fuente | Uso | Ubicación |
|---|---|---|
| Rutas web | Endpoints de navegación y middlewares | `Sighov2_etapa2_nuevo/routes/enfermeria/enfermeria.php` |
| Componentes Livewire | Lógica de listado, registro, edición, modal Ver y Excel | `Sighov2_etapa2_nuevo/app/Livewire/Enfermeria/Inyectables/` |
| Modelos Eloquent | Tablas, `$fillable`, `$casts` y relaciones | `Sighov2_etapa2_nuevo/app/Models/Enfermeria/` |
| Servicio NestJS | Integración HTTP con Etapa 1 | `Sighov2_etapa2_nuevo/app/Services/EnfermeriaNestService.php` |
| Exportación Excel | Formato institucional `A1:AF` | `Sighov2_etapa2_nuevo/app/Exports/Enfermeria/InyeccionesExport.php` |
| Vistas Blade | Plantillas, modales y alertas | `Sighov2_etapa2_nuevo/resources/views/Enfermeria/Inyectables/` y `resources/views/livewire/enfermeria/inyectables/` |

---

## 5. Estado de la documentación

| Entregable | Estado |
|---|---|
| Contexto, actores y glosario | Completo |
| Requisitos, reglas, casos de uso y trazabilidad | Completo |
| Arquitectura, dominio y modelo de datos | Completo (tipos/constraints pendientes de DDL exacto) |
| Diagramas (flujo, secuencia, estados, navegación) | Completo |
| API / Rutas y UI | Completo |
| Plan, casos de prueba y hallazgos técnicos | Completo |
| Anexos / DDL PostgreSQL | Pendiente export `--schema-only` del esquema `enfermeria` |
