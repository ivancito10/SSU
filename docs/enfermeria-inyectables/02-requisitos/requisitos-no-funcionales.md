# 5. Requisitos No Funcionales

| ID | Categoría | Requisito | Implementación verificada |
|---|---|---|---|
| RNF-SEG-01 | Seguridad | Autenticación obligatoria en todas las rutas del módulo | Middleware `auth` en `create`/`edit` y `auth`, `verified` en `index` (`routes/enfermeria/enfermeria.php`). |
| RNF-SEG-02 | Seguridad | Control de autorización por permiso de módulo | Directiva `@can('menu.enfermeria')` en `Enfermeria/Inyectables/index.blade.php` y `inyectables-main.blade.php`. |
| RNF-SEG-03 | Seguridad | Propagación de sesión hacia Etapa 1 (NestJS) | Uso de Bearer Token `session('nest_access_token')` en `EnfermeriaNestService`; descarte automático ante HTTP `401`. |
| RNF-REN-01 | Rendimiento | Reducción de llamadas repetitivas a NestJS en tabla | Memoización en memoria (`$pacientesMemo`) y caché por usuario de 120 segundos (`nest:paciente:{userId}:{idPersona}`) en `InyectablesTable`. |
| RNF-REN-02 | Rendimiento | Timeouts acotados hacia microservicio externo | Timeout de `5s` para consultas puntuales (`/pacientes/{id}`, `/especialistas/{id}`) y `10s` para listados de especialistas. |
| RNF-AUD-01 | Auditoría | Trazabilidad de usuario creador y editor | Columnas `id_user_created`, `id_user_updated`, `created_at` y `updated_at` en todas las tablas `enfermeria.*`, visibles en `modalVerInyeccion`. |
| RNF-INT-01 | Integridad | Atomicidad en guardado y edición | Uso de `DB::transaction(...)` en `InyectablesRegister::guardarAtencion()`. |
| RNF-MAN-01 | Mantenibilidad | Formato estándar de reporte institucional | Exportación `InyeccionesExport` con ancho fijo, bordes, rotaciones (`45°` / `90°`) y logo `public/logo/ssu.png`. |
