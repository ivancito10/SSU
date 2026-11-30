# 2. Actores y roles

## 2.1 Actores

| Actor | Descripción | Rol técnico |
|---|---|---|
| Funcionario solicitante | Reporta problemas de hardware, software, sistemas o red y hace seguimiento | `USUARIO` |
| Operador de soporte | Recibe la cola, prioriza, asigna y reasigna técnicos | `OPERADOR` |
| Técnico de soporte | Atiende en sitio, registra trayecto y cierra con acta | `TECNICO` |
| Administrador | Gestiona roles y catálogo de tipos/opciones | `ADMINISTRADOR` |
| Firebase Cloud Messaging | Servicio externo de notificaciones push | Sistema |
| Servidor de archivos | Almacenamiento local de actas y adjuntos | Sistema |

## 2.2 Capacidades por rol

| Capacidad | USUARIO | OPERADOR | TECNICO | ADMINISTRADOR |
|---|---:|---:|---:|---:|
| Crear solicitud | Sí | Sí | Sí | Sí |
| Ver sus propias solicitudes | Sí | Sí | Sí | Sí |
| Adjuntar imagen a su solicitud | Sí | — | — | — |
| Re-solicitar / insistir | Sí | — | — | — |
| Calificar al técnico | Sí | — | — | — |
| Ver bandeja de operador | — | Sí | — | — |
| Asignar técnico | — | Sí | — | — |
| Reasignar por operador | — | Sí | — | — |
| Ver tareas asignadas | — | — | Sí | — |
| Poner en proceso | — | — | Sí | — |
| Registrar en camino / llegada | — | — | Sí | — |
| Finalizar con acta | — | — | Sí | — |
| Derivar a otro técnico | — | — | Sí | — |
| Registrar soporte manual | — | — | Sí | — |
| Exportar Excel | — | Sí | Sí | — |
| Gestionar roles | — | — | — | Sí |
| Gestionar tipos/opciones | — | — | — | Sí |

> **Nota de implementación:** la matriz describe la intención funcional y lo que la app muestra. El backend no valida todos los roles en todos los endpoints; ver hallazgos `S-01` a `S-04` en [`07-calidad/hallazgos-tecnicos.md`](../07-calidad/hallazgos-tecnicos.md).

## 2.3 Multi-rol

Un usuario puede tener varias filas activas en `soportes_usuarios_roles`. El login calcula:

- `rolesSoporte`: todos los roles activos, en mayúsculas.
- `rolSoporte` (principal): el primero según esta prioridad:

```
OPERADOR > ADMINISTRADOR > TECNICO > USUARIO
```

El endpoint `GET /api/soportes/mis-roles` aplica la misma prioridad. La app permite cambiar de rol en caliente y, al recibir una notificación, puede cambiar automáticamente al rol destino (`ASIGNACION_TECNICO` → TECNICO, `SOPORTE_CONCLUIDO` → USUARIO).

## 2.4 Sesión y seguridad

- Login: `POST /api/auth/login` con `username`, `password` y `plataforma`.
- Respuesta: `accessToken` (JWT) y `usuario` (id, nombre, rol, roles).
- El token se guarda en `SecureStore` (móvil) o almacenamiento local (web).
- Todas las rutas de `/api/soportes` requieren `Authorization: Bearer <token>` salvo la descarga de Excel, que usa un token temporal de 2 minutos.
- La app permite desbloquear la sesión con biometría local (Face ID / huella) cuando el usuario la habilita.
- No hay refresco de token: al expirar, la app cierra sesión y redirige al login.

## 2.5 Pantalla inicial por rol

| Rol | Pantalla |
|---|---|
| `USUARIO` | Bandeja de mis solicitudes |
| `OPERADOR` | Bandeja de operador |
| `TECNICO` | Bandeja de tareas |
| `ADMINISTRADOR` | Gestión de roles |
| `SIN_ROL` | Pantalla informativa sin acceso |
