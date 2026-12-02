# 2. Actores y Roles

## 2.1 Matriz de actores

| Actor | Tipo | Sistema origen | Rol / Responsabilidad en el módulo |
|---|---|---|---|
| **Personal de Enfermería** | Usuario operativo | Etapa 2 (`public.users`) | Registra, consulta, edita, anula/habilita atenciones de inyecciones y genera reportes Excel. Requiere permiso `menu.enfermeria`. |
| **Asegurado / Paciente** | Sujeto de atención | Etapa 1 (NestJS `/pacientes`) | Recibe la aplicación del inyectable y procedimientos. Sus datos (nombre, CI, matrícula, sexo, tipo de asegurado) se consultan vía API. |
| **Especialista / Médico** | Referencia clínica | Etapa 1 (NestJS `/especialistas`) | Prescriptor de la receta del sistema o de la receta manual. Su `id_especialista` queda asociado al registro. |
| **Administrador del Sistema** | Soporte / Seguridad | Etapa 2 (`Spatie` / Roles) | Asigna el permiso `menu.enfermeria` y administra credenciales de acceso. |

## 2.2 Control de acceso implementado

| Capa | Mecanismo | Comportamiento si falla |
|---|---|---|
| Ruta `enfermeria.inyectables.index` | Middleware `auth`, `verified` | Redirige a login o verificación de correo. |
| Rutas `create` y `edit` | Middleware `auth` | Redirige a login. *(Ver hallazgo `S-01` sobre ausencia de middleware de permiso en rutas `create`/`edit`).* |
| Vista `Enfermeria.Inyectables.index` | Directiva `@can('menu.enfermeria')` | Muestra mensaje `"No tienes permisos para acceder a esta sección."` y oculta botones/tabla. |
| Integración NestJS (`EnfermeriaNestService`) | Bearer token `session('nest_access_token')` | Si falta o devuelve HTTP `401`, limpia token de sesión y usa valores de respaldo (`PACIENTE #<id>`, `S/C`, `S/M`). |
