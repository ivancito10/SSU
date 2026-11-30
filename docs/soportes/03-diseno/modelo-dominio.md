# 10. Modelo de dominio

## 10.1 Diagrama de clases

```mermaid
classDiagram
    class Solicitud {
        +int id
        +string codigoTicket
        +bigint idUsuario
        +string piso
        +string oficina
        +string consultorio
        +string estado
        +boolean esManual
        +string solicitanteManual
        +Date createdAt
        +Date updatedAt
        +crear()
        +asignar()
        +finalizar()
    }

    class ItemSolicitud {
        +int id
        +int idSolicitud
        +int idTipoSoporte
        +string descripcion
        +Date createdAt
    }

    class Asignacion {
        +int id
        +int idSolicitudItem
        +bigint idSoporte
        +bigint idAsignadoPor
        +string estado
        +string prioridad
        +string instruccionesTecnico
        +string observacion
        +Date fechaAsignacion
        +Date fechaInicio
        +Date fechaFin
        +Date fechaEnCamino
        +double latitudEnCamino
        +double longitudEnCamino
        +Date fechaLlegada
        +double latitudLlegada
        +double longitudLlegada
        +iniciar()
        +enCamino()
        +llegar()
        +finalizar()
        +derivar()
    }

    class Reasignacion {
        +int id
        +int idAsignacion
        +bigint idDeSoporte
        +bigint idASoporte
        +string justificacion
        +string rolDerivacion
        +Date fecha
    }

    class Acta {
        +int id
        +int idAsignacion
        +string nombreArchivo
        +string rutaUrl
        +string tipoMime
        +Date createdAt
    }

    class Calificacion {
        +bigint id
        +int idSolicitud
        +int idAsignacion
        +bigint idUsuario
        +bigint idTecnico
        +string calificacion
        +Date createdAt
    }

    class TipoSoporte {
        +int id
        +string nombre
        +boolean estado
    }

    class OpcionTipoSoporte {
        +bigint id
        +int idTipoSoporte
        +string nombre
        +boolean estado
    }

    class Notificacion {
        +bigint id
        +bigint idUsuario
        +string titulo
        +string mensaje
        +json datos
        +boolean leida
        +Date creadoEn
        +Date leidaEn
    }

    class TokenFcm {
        +int id
        +bigint idUsuario
        +string tokenDispositivo
        +string plataforma
    }

    class RolUsuario {
        +int idUsuario
        +string rolSoporte
        +boolean estado
    }

    class ContadorDiario {
        +date fecha
        +int ultimoNumero
    }

    Solicitud "1" *-- "1..*" ItemSolicitud : contiene
    Solicitud "1" o-- "0..*" AdjuntoSolicitud : adjunta
    Solicitud "1" o-- "0..*" ReSolicitud : insiste
    Solicitud "1" o-- "0..1" Calificacion : califica
    ItemSolicitud "1" o-- "0..*" Asignacion : genera
    Asignacion "1" o-- "0..*" Reasignacion : registra
    Asignacion "1" o-- "0..*" Acta : contiene
    TipoSoporte "1" o-- "0..*" ItemSolicitud : clasifica
    TipoSoporte "1" o-- "0..*" OpcionTipoSoporte : ofrece
    Usuario "1" o-- "0..*" Solicitud : crea
    Usuario "1" o-- "0..*" Asignacion : atiende
    Usuario "1" o-- "0..*" TokenFcm : registra
    Usuario "1" o-- "0..*" RolUsuario : tiene
    ContadorDiario ..> Solicitud : numera
```

## 10.2 Entidades y responsabilidades

| Entidad | Responsabilidad | Invariantes |
|---|---|---|
| `Solicitud` | Cabecera del ticket | Código único; estado en el conjunto permitido; pertenece a un usuario |
| `ItemSolicitud` | Problema reportado | Tipo existente; pertenece a una solicitud |
| `Asignacion` | Trabajo asignado a un técnico | Una activa por solicitud; solo el técnico dueño la opera |
| `Reasignacion` | Historial de derivaciones | Justificación obligatoria; rol de origen `OPERADOR`/`TECNICO` |
| `Acta` | Evidencia de cierre | Asociada a una asignación; archivo y ruta obligatorios |
| `Calificacion` | Opinión del usuario | Una por solicitud; solo sobre `FINALIZADA` |
| `TipoSoporte` / `OpcionTipoSoporte` | Catálogo | Nombre de opción único por tipo |
| `Notificacion` | Aviso interno | Solo se listan no leídas |
| `TokenFcm` | Destino push | Un token pertenece a un usuario |
| `RolUsuario` | Rol del módulo | `USUARIO`, `OPERADOR`, `TECNICO`, `ADMINISTRADOR` |
| `ContadorDiario` | Secuencia de códigos | Consecutivo por fecha |

## 10.3 Invariantes de negocio

1. `codigo_ticket` es único y no nulo.
2. Una solicitud no puede tener dos asignaciones activas.
3. Una asignación activa solo puede ser operada por su `id_soporte`.
4. Una solicitud finalizada no admite re-solicitud ni nuevas calificaciones.
5. Una calificación es inmutable.
6. La prioridad efectiva pertenece a `{BAJA, MEDIA, ALTA}`.
7. El estado de la solicitud y de la asignación no está protegido por la base.
8. El acta y el diagnóstico son obligatorios para cerrar.
9. El rol activo se deriva de `soportes_usuarios_roles.estado = true`.

## 10.4 Lenguaje ubicuo

| Término de negocio | Entidad / tabla |
|---|---|
| Ticket | `Solicitud` / `soporte_solicitudes` |
| Problema | `ItemSolicitud` / `soporte_solicitud_items` |
| Tarea del técnico | `Asignacion` / `soporte_asignaciones` |
| Derivación | `Reasignacion` / `soporte_reasignaciones` |
| Evidencia de cierre | `Acta` / `soporte_archivos_actas` |
| Insistencia | `ReSolicitud` / `soporte_re_solicitudes` |
| Calificación | `Calificacion` / `soporte_calificaciones` |
| Campanita | `Notificacion` / `soporte_notificaciones` |
