# 9. Arquitectura

## 9.1 Contexto (C4 — nivel 1)

```mermaid
flowchart LR
    USR[Funcionario solicitante] --> APP
    OPE[Operador de soporte] --> APP
    TEC[Técnico] --> APP
    ADM[Administrador] --> APP

    APP[App Soporte SSU<br/>Expo / React Native / PWA] -->|HTTPS JSON + JWT| API[API SIGHO<br/>NestJS]
    API -->|SQL| DB[(PostgreSQL 17<br/>esquema administracion)]
    API -->|lectura/escritura| FS[(Almacenamiento local<br/>uploads/soportes)]
    API -->|push| FCM[Firebase Cloud Messaging]
    FCM -->|notificación| APP
    API -->|correo/SSO institucional| EXT[Módulos externos SIGHO<br/>users, persona, sedes, consultorios]
    EXT -.-> DB
```

## 9.2 Contenedores (C4 — nivel 2)

```mermaid
flowchart TB
    subgraph Cliente
        APP[App Expo]
        STORE[SecureStore / almacenamiento local<br/>JWT + userData]
        APP <--> STORE
    end

    subgraph Servidor[NestJS — /api]
        AUTH[AuthModule<br/>login + JWT + FCM token]
        SOP[SoportesModule]
        STATIC[ServeStatic<br/>/uploads]
        SWAGGER[Swagger]
    end

    subgraph Datos
        PG[(PostgreSQL 17)]
        FILES[(uploads/soportes)]
    end

    APP -->|/api/auth/*| AUTH
    APP -->|/api/soportes/*| SOP
    APP -->|GET /uploads/*| STATIC
    APP -->|GET /api-docs| SWAGGER
    AUTH --> PG
    SOP --> PG
    SOP --> FILES
    STATIC --> FILES
    SOP -->|Firebase Admin| FCM[Firebase Cloud Messaging]
```

## 9.3 Componentes del módulo (C4 — nivel 3)

```mermaid
flowchart LR
    subgraph Infraestructura
        CTRL[SoportesController]
        GUARD[JwtAuthGuard]
        FILTER[SoporteExceptionFilter]
        MULTER[Multer configs]
        FCMADP[FcmNotificationService]
        XLS[ExcelReportService]
        REPO[PostgresSoporteRepository]
        REPO2[PostgresUserAuthRepository]
    end

    subgraph Aplicación
        UC1[CreateSolicitudUseCase]
        UC2[AsignarSoporteUseCase]
        UC3[ReasignarSoporteUseCase]
        UC4[FinalizarSoporteUseCase]
        UC5[ListarBandejasUseCase]
    end

    subgraph Dominio
        ENT[Entidades TypeORM]
        PORTS[SoporteRepositoryPort<br/>NotificationServicePort]
    end

    CTRL --> UC1 & UC2 & UC3 & UC4 & UC5
    CTRL --> REPO
    CTRL --> FCMADP
    CTRL --> XLS
    UC1 & UC2 & UC3 & UC4 & UC5 --> PORTS
    PORTS -.implementa.-> REPO
    PORTS -.implementa.-> FCMADP
    REPO --> ENT
    REPO --> PG[(PostgreSQL)]
    FCMADP --> PG
    FCMADP --> FIREBASE[Firebase]
    XLS --> XLSX[ExcelJS]
```

> El controlador accede directamente al repositorio en los endpoints de bandeja auxiliar, ítems, historial, acta, adjuntos, roles, catálogo, geolocalización, notificaciones y reportes. Es una desviación consciente del patrón hexagonal puro (ver `RNF-MAN-01`).

## 9.4 Capas y ubicación del código

| Capa | Carpeta | Responsabilidad |
|---|---|---|
| Dominio | `domain/entities`, `domain/ports` | Entidades TypeORM y contratos de repositorio/notificación |
| Aplicación | `application/use-cases`, `application/dtos` | Orquestación de casos de uso y validación de entrada |
| Infraestructura | `infrastructure/controllers`, `persistence`, `notifications`, `reports`, `config`, `filters` | HTTP, SQL, archivos, Firebase, Excel, errores |
| Módulo | `soportes.module.ts` | Inyección de dependencias y registro de entidades |

## 9.5 Stack técnico

| Componente | Tecnología | Versión |
|---|---|---|
| Backend | NestJS | 12.x |
| ORM | TypeORM | 1.1.3 (config `synchronize: false`) |
| Base de datos | PostgreSQL | 17.10 |
| Driver | `pg` | 8.23 |
| Autenticación | `@nestjs/jwt`, `passport-jwt`, `bcrypt` | 12.x / 0.7 / 6.x |
| Archivos | `multer` + `ServeStaticModule` | 2.5 / 12.x |
| Push | `firebase-admin` | 14.5 |
| Excel | `exceljs` | 4.4 |
| App | Expo | SDK 58 |
| UI | React Native / React Native Web / React | 0.88 / 0.21 / 19.3 |
| Navegación | React Navigation (native-stack) | 7.x |
| Persistencia local | `expo-secure-store` | 58.x |
| Ubicación | `expo-location` | 58.x |
| Biometría | `expo-local-authentication` | 58.x |
| Notificaciones | `expo-notifications` | 58.x |

## 9.6 Flujo de una petición

```mermaid
sequenceDiagram
    autonumber
    participant APP as App
    participant API as NestJS
    participant G as JwtAuthGuard
    participant C as SoportesController
    participant U as UseCase
    participant R as Repository
    participant DB as PostgreSQL

    APP->>API: HTTP + Authorization: Bearer JWT
    API->>G: valida token
    G-->>API: req.user {id, rolSoporte, rolesSoporte}
    API->>C: ruta /api/soportes/*
    C->>C: ValidationPipe (whitelist, transform)
    C->>U: ejecutar(...)
    U->>R: operación de dominio
    R->>DB: SQL transaccional
    DB-->>R: filas
    R-->>U: resultado
    U-->>C: {exito, mensaje, datos}
    C-->>APP: JSON (200/201 o error del filtro)
```

## 9.7 Decisiones de diseño relevantes

| Decisión | Motivo | Consecuencia |
|---|---|---|
| Código de ticket generado por trigger | Evitar colisiones con concurrencia | Dependencia obligatoria de la función/trigger |
| Asignación por ítem | Permitir derivar un problema sin mover toda la solicitud | Cabecera y detalle pueden desincronizarse (N-01) |
| Estado de cabecera global | Simplificar la bandeja | No representa el avance por ítem |
| Almacenamiento local de archivos | Simplicidad de despliegue | No escala horizontalmente sin volumen compartido |
| Token JWT sin refresh | Simplicidad | Sesión corta y re-login |
| Notificación push best-effort | No bloquear la operación | Puede perderse el push; queda la campanita |
| Descarga Excel con token temporal | Evitar exponer JWT en la URL | Enlace válido solo 2 minutos |
| Multi-rol con prioridad fija | Un usuario puede operar y atender | El rol activo se decide al iniciar sesión |

## 9.8 Configuración y despliegue

Variables obligatorias (validadas por `env.validation.ts`):

```
PORT=3000
DB_SIGHOV_HOST, DB_SIGHOV_PORT, DB_SIGHOV_USERNAME, DB_SIGHOV_PASSWORD, DB_SIGHOV_DATABASE
DB_ETAPA2_HOST, DB_ETAPA2_PORT, DB_ETAPA2_USERNAME, DB_ETAPA2_PASSWORD, DB_ETAPA2_DATABASE
JWT_SECRET / configuración de @nestjs/jwt
Credenciales de Firebase Admin (service account)
```

- Prefijo global: `/api`.
- Swagger: ruta configurada en `config/swagger.ts`.
- Archivos: `./uploads` servido en `/uploads`.
- CORS: actualmente `origin: '*'`.
- `synchronize: false`: el esquema debe aplicarse con el DDL de [`ddl/`](./ddl/).
