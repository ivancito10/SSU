# 17. Navegación de la aplicación

La app (`sigho-app`) usa **React Navigation** con un `native-stack` de cuatro rutas. La pantalla de `Main` cambia de componente según el rol activo.

## 17.1 Árbol de navegación

```mermaid
flowchart TD
    START([Apertura]) --> SPLASH[Bienvenida 1.8 s]
    SPLASH --> CHECK{¿Sesión válida?}
    CHECK -- No --> LOGIN[Login]
    CHECK -- Sí --> BIOM{¿Biometría habilitada?}
    BIOM -- Sí --> BIO[Face ID / huella]
    BIO -- Éxito --> MAIN
    BIO -- Cancela --> LOGIN
    BIOM -- No --> MAIN

    LOGIN --> MAIN

    MAIN{Main según rolActivo}
    MAIN -- SIN_ROL --> SINROL[SinRolScreen]
    MAIN -- ADMINISTRADOR --> ROLES[GestionRolesScreen]
    MAIN -- USUARIO/OPERADOR/TECNICO --> BANDEJA[BandejaScreen]

    BANDEJA --> CREAR[CrearSolicitudScreen]
    BANDEJA --> DETALLE[TicketDetalleScreen]
    DETALLE --> CREAR
    DETALLE --> BANDEJA
    CREAR --> BANDEJA

    SINROL --> LOGOUT[Cerrar sesión]
    ROLES --> LOGOUT
    BANDEJA --> LOGOUT
    LOGOUT --> LOGIN
```

## 17.2 Rutas del stack

| Ruta | Componente | Parámetros | Acceso |
|---|---|---|---|
| `Login` | `LoginScreen` | — | No autenticado |
| `Main` | `SinRolScreen` / `GestionRolesScreen` / `BandejaScreen` | `onLogout`, `rolActivo`, `rolesDisponibles`, `onCambiarRol` | Autenticado |
| `TicketDetalle` | `TicketDetalleScreen` | `id` (solicitud) | Autenticado |
| `CrearSolicitud` | `CrearSolicitudScreen` | — | Autenticado |

## 17.3 Pantalla inicial por rol

| `rolActivo` | Componente en `Main` | Contenido |
|---|---|---|
| `SIN_ROL` o `rolesDisponibles` vacío | `SinRolScreen` | Mensaje de «sin acceso» y cierre de sesión |
| `ADMINISTRADOR` | `GestionRolesScreen` | Pestañas de usuarios/roles y catálogo de tipos/opciones |
| `OPERADOR` | `BandejaScreen` | Tabs Pendientes / Asignadas / En proceso / Derivadas / Finalizadas |
| `TECNICO` | `BandejaScreen` | Tabs Asignadas / En proceso / Derivadas / Finalizadas |
| `USUARIO` | `BandejaScreen` | Mis solicitudes, con estado y acción de insistir/calificar |

## 17.4 Cambio de rol en caliente

```mermaid
sequenceDiagram
    autonumber
    participant U as Usuario
    participant UI as Selector de rol
    participant NAV as AppNavigator
    participant STORE as SecureStore

    U->>UI: elige otro rol
    UI->>NAV: onCambiarRol(nuevoRol)
    NAV->>NAV: setRolActivo(nuevoRol)
    NAV->>STORE: actualizar userData.rol
    NAV->>NAV: re-renderiza Main con el componente del nuevo rol
```

- Disponible solo si el usuario tiene más de un rol activo.
- El cambio no vuelve a pedir credenciales ni reemite el JWT.

## 17.5 Cambio automático por notificación

| Tipo de notificación | Rol destino | Condición |
|---|---|---|
| `ASIGNACION_TECNICO` | `TECNICO` | El usuario tiene el rol |
| `SOPORTE_CONCLUIDO` | `USUARIO` | El usuario tiene el rol |
| Otra (p. ej. insistencia) | Sin cambio | — |

Si el rol activo es `ADMINISTRADOR` y llega una notificación operativa, la app intenta pasar a `OPERADOR` y, si no lo tiene, a `TECNICO`.

## 17.6 Ciclo de sesión

```mermaid
stateDiagram-v2
    [*] --> SinSesion
    SinSesion --> Autenticando : login
    Autenticando --> Activa : JWT válido
    Autenticando --> SinSesion : error 401
    Activa --> Bloqueada : 15 min sin actividad
    Activa --> Expirada : JWT vencido
    Bloqueada --> Activa : biometría correcta
    Bloqueada --> SinSesion : cancela o falla
    Expirada --> SinSesion
    Activa --> SinSesion : logout manual
```

**Reglas de sesión**

- Inactividad: **15 minutos**; al superarlos se cierra la sesión y se muestra el motivo.
- Al volver del segundo plano se verifica el JWT y el tiempo inactivo.
- El token se guarda en `SecureStore` en móvil y en almacenamiento local en web.
- El «Atrás» del navegador web se bloquea para no salir del flujo autenticado.

## 17.7 Flujo de pantallas por tarea

| Tarea | Ruta inicial | Ruta destino |
|---|---|---|
| Crear solicitud | `Main` (bandeja) | `CrearSolicitud` → vuelve a `Main` |
| Ver detalle | `Main` (bandeja) | `TicketDetalle` |
| Asignar / reasignar | `Main` (operador) → `TicketDetalle` | mismo detalle con modal |
| Atender y cerrar | `Main` (técnico) → `TicketDetalle` | mismo detalle |
| Ver acta | `TicketDetalle` | visor / descarga |
| Calificar | `TicketDetalle` | mismo detalle |
| Gestionar roles | `Main` (administrador) | `GestionRolesScreen` |
| Gestionar catálogo | `Main` (administrador) | pestaña de catálogo en `GestionRolesScreen` |

## 17.8 Componentes transversales

| Componente | Uso |
|---|---|
| `NotificacionesCampana` | Campanita con contador de no leídas; al tocar navega al ticket |
| `AlertaGlobalModal` | Mensajes de éxito/error homogéneos |
| `SelectorRol` | Cambio de rol en caliente |
| `MapaTrayecto` / enlaces | Muestra coordenadas de salida y llegada |
| Visor de acta | Imagen o PDF según `tipo_mime` |

## 17.9 Rutas no existentes

- No hay pantalla de perfil ni de cambio de contraseña.
- No hay pantalla de administración de usuarios (solo roles).
- No hay bandeja de administrador.
- No hay módulo de reportes dentro de la app: el Excel se descarga por enlace.
- No hay pantalla de historial global de estados.
