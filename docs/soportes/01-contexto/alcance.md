# 1. Alcance del sistema

## 1.1 Contexto

El Servicio Social Universitario (SSU) de La Paz gestiona solicitudes de soporte técnico de sus funcionarios y áreas. El módulo **Soportes** de SIGHO reemplaza el registro informal de incidentes por un flujo trazable: el usuario reporta un problema, un operador lo asigna a un técnico, el técnico atiende en sitio y cierra el ticket con un acta, y el usuario califica la atención.

La solución se compone de:

- **Backend** NestJS con arquitectura hexagonal, expuesto bajo el prefijo `/api`.
- **Base de datos** PostgreSQL 17, esquema `soporte` (con lectura de `administracion.users` y `administracion.persona`).
- **Aplicación móvil/web** Expo (React Native + React Native Web), instalable como PWA.

## 1.2 Objetivo

Documentar de forma completa y verificable el módulo de soporte técnico implementado, de modo que sirva como línea base para mantenimiento, auditoría, transferencia de conocimiento y futuras evoluciones.

## 1.3 Alcance incluido

| Área | Incluido |
|---|---|
| Autenticación | Login con usuario/contraseña, JWT, registro de token FCM, desbloqueo biométrico local |
| Roles | Usuario, Operador, Técnico y Administrador; múltiples roles por usuario |
| Solicitudes | Creación con uno o varios problemas, ubicación, adjunto de imagen, código diario |
| Bandejas | Bandeja del usuario, del operador y del técnico; filtros por estado y fecha |
| Asignación | Asignación de técnico con prioridad e indicaciones |
| Atención | En proceso, en camino y llegada con coordenadas GPS |
| Cierre | Finalización con diagnóstico y acta (JPG/PNG/PDF) |
| Derivación | Reasignación por técnico y por operador, con justificación e historial |
| Insistencia | Re-solicitud del usuario con motivo y notificación push |
| Calificación | Calificación única del técnico (`MUY_BIEN`, `BIEN`, `MAL`) |
| Catálogos | Tipos de soporte, opciones por tipo y consultorios por sede |
| Notificaciones | Notificación interna (campanita) y push vía Firebase |
| Reportería | Exportación Excel de soportes concluidos para Operador y Técnico |

## 1.4 Fuera de alcance

- Administración de usuarios, personas, sedes y consultorios (pertenecen a otros módulos de SIGHO).
- Autenticación institucional SSO/ASUSS.
- Firma digital del acta.
- Facturación, inventario o costos de repuestos.
- Aplicación de escritorio nativa.
- Corrección de los hallazgos detectados (solo se documentan).

## 1.5 Usuarios y beneficiarios

| Actor | Beneficio |
|---|---|
| Funcionario solicitante | Reporta y sigue su ticket, recibe avisos y califica |
| Operador de soporte | Prioriza, asigna y deriva tickets; exporta reportes |
| Técnico | Recibe tareas, registra trayecto y cierra con evidencia |
| Administrador | Gestiona roles y catálogo de tipos/opciones |

## 1.6 Supuestos y restricciones

1. La base `sighov` ya contiene `administracion.users` y `administracion.persona`; el módulo no las crea.
2. El trigger `trg_generar_codigo_ticket_diario` está instalado; sin él, `codigo_ticket` queda nulo y la inserción falla por `NOT NULL`.
3. El almacenamiento de archivos es local (`./uploads/soportes/...`) y se sirve como estático.
4. Firebase Admin requiere credenciales válidas; si fallan, la notificación push se omite y la operación principal continúa.
5. La app asume conectividad; no hay cola offline de solicitudes.
6. El navegador/app y el servidor comparten zona horaria operativa, aunque el esquema mezcla `timestamp` y `timestamptz`.

## 1.7 Método de relevamiento

1. Lectura del esquema real (`pg_dump --schema-only`).
2. Lectura del código de backend (entidades, repositorio, controlador, casos de uso, DTOs).
3. Lectura del código de la app (navegación, pantallas, servicios y tipos).
4. Contraste con el diagrama ER aportado.
5. Registro de diferencias y riesgos en `07-calidad/hallazgos-tecnicos.md`.

## 1.8 Criterio de aceptación documental

La documentación se considera completa cuando:

- Toda tabla del módulo tiene ficha de diccionario con tipos, nulos, defaults, claves y valores admitidos.
- Cada requisito funcional está trazado a un endpoint, una tabla y una pantalla.
- Cada escenario crítico tiene diagrama de secuencia y, cuando aplica, de flujo.
- Los hallazgos identificados tienen evidencia, impacto y recomendación.
