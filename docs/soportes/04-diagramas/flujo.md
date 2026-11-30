# 16. Diagramas de flujo

Diagramas de proceso con decisiones, complementarios a los de secuencia.

## 16.1 Flujo general del ticket

```mermaid
flowchart TD
    A[Usuario detecta un problema] --> B[Inicia sesión]
    B --> C{¿Tiene rol activo?}
    C -- No --> C1[Pantalla SIN_ROL]
    C -- Sí --> D[Crear solicitud]
    D --> E[Selecciona sede, consultorio, tipo y opción]
    E --> F[Describe el problema]
    F --> G{¿Adjunta imagen?}
    G -- Sí --> G1[Sube adjunto]
    G -- No --> H
    G1 --> H[Trigger genera código SOP-YYYYMMDD-NNN]
    H --> I[Estado PENDIENTE]
    I --> J[Operador revisa bandeja]
    J --> K[Asigna técnico + prioridad + instrucciones]
    K --> L[Estado ASIGNADA]
    L --> M[Técnico recibe push]
    M --> N[Técnico inicia atención]
    N --> O[Estado EN_PROCESO]
    O --> P[Registra en camino y llegada]
    P --> Q{¿Puede resolver?}
    Q -- Sí --> R[Finaliza con diagnóstico y acta]
    Q -- No --> S[Deriva a otro técnico]
    S --> L
    R --> T[Estado FINALIZADA]
    T --> U[Usuario recibe aviso]
    U --> V{¿Califica?}
    V -- Sí --> W[Registra MUY_BIEN / BIEN / MAL]
    V -- No --> X[Fin]
    W --> X
```

## 16.2 Crear solicitud

```mermaid
flowchart TD
    A[POST /soportes/solicitud] --> B{Body válido?}
    B -- No --> B1[400 ValidationPipe]
    B -- Sí --> C[BEGIN]
    C --> D[INSERT cabecera codigo_ticket vacío]
    D --> E{Trigger activo?}
    E -- No --> E1[Falla NOT NULL y ROLLBACK]
    E -- Sí --> F[Trigger asigna SOP-...]
    F --> G[INSERT ítems]
    G --> H{¿Algún ítem?}
    H -- No --> H1[ROLLBACK 400]
    H -- Sí --> I[COMMIT]
    I --> J[201 idSolicitud + codigoTicket]
    J --> K{¿Adjunto?}
    K -- Sí --> L[POST /adjunto multipart]
    L --> M{¿Tipo y tamaño válidos?}
    M -- No --> M1[400 y aviso en app]
    M -- Sí --> N[Guardar archivo + INSERT adjunto]
    K -- No --> O[Fin]
    N --> O
```

## 16.3 Asignar técnico

```mermaid
flowchart TD
    A[POST /soportes/asignar] --> B[Buscar técnicos activos]
    B --> C{¿Técnico elegido?}
    C -- No --> C1[400]
    C -- Sí --> D[BEGIN]
    D --> E[SELECT solicitud FOR UPDATE]
    E --> F{¿Estado PENDIENTE?}
    F -- No --> F1[409 estado actual]
    F -- Sí --> G{¿Asignación activa?}
    G -- Sí --> G1[409 ya asignado]
    G -- No --> H[Buscar primer ítem]
    H --> I{¿Existe ítem?}
    I -- No --> I1[Crear ítem genérico tipo 1]
    I -- Sí --> J
    I1 --> J[Normalizar prioridad BAJA/MEDIA/ALTA]
    J --> K[INSERT asignación ASIGNADA]
    K --> L[UPDATE solicitud ASIGNADA]
    L --> M[COMMIT]
    M --> N[Notificar push + campanita]
    N --> O{¿Push falla?}
    O -- Sí --> O1[Log y continuar]
    O -- No --> P[200]
    O1 --> P
```

## 16.4 Atención y cierre

```mermaid
flowchart TD
    A[Técnico abre el ticket] --> B[POST en-proceso]
    B --> C[Asignación y cabecera EN_PROCESO]
    C --> D[Obtener GPS]
    D --> E{¿Permiso concedido?}
    E -- No --> E1[Aviso y reintento]
    E -- Sí --> F[POST en-camino con lat/lng]
    F --> G{¿Coordenadas en rango?}
    G -- No --> G1[400]
    G -- Sí --> H[Guarda primera marca]
    H --> I[Llega al sitio]
    I --> J[POST llegada]
    J --> K{¿Existe fecha_en_camino?}
    K -- No --> K1[400]
    K -- Sí --> L[Guarda primera marca de llegada]
    L --> M[Escribe diagnóstico]
    M --> N[Adjunta JPG/PNG/PDF ≤ 5 MB]
    N --> O{¿Archivo y diagnóstico?}
    O -- No --> O1[400]
    O -- Sí --> P[Transacción: asignación FINALIZADA + solicitud FINALIZADA + acta]
    P --> Q[Notifica al usuario]
    Q --> R[Fin]
```

## 16.5 Derivación

```mermaid
flowchart TD
    A[Técnico no puede resolver] --> B[Elige nuevo técnico y justificación]
    B --> C{¿Justificación y destino?}
    C -- No --> C1[400]
    C -- Sí --> D[Verificar asignación propia activa]
    D --> E{¿Activa?}
    E -- No --> E1[Error]
    E -- Sí --> F[INSERT reasignación TECNICO]
    F --> G[UPDATE actual DERIVADA + fecha_fin]
    G --> H[INSERT nueva asignación ASIGNADA]
    H --> I[UPDATE solicitud ASIGNADA]
    I --> J[Notificar al destino]
    J --> K[Fin]
```

## 16.6 Re-solicitar

```mermaid
flowchart TD
    A[Usuario abre ticket] --> B{¿Es propio?}
    B -- No --> B1[403/404]
    B -- Sí --> C{¿Estado FINALIZADA?}
    C -- Sí --> C1[400 no se puede insistir]
    C -- No --> D[Motivo obligatorio]
    D --> E[INSERT re_solicitud]
    E --> F[Buscar operadores activos]
    F --> G[Buscar técnico asignado]
    G --> H[Push + campanita]
    H --> I[La bandeja del operador muestra la insistencia]
```

## 16.7 Calificar

```mermaid
flowchart TD
    A[Usuario abre ticket finalizado] --> B[GET calificación]
    B --> C{¿Existe?}
    C -- Sí --> C1[Mostrar calificación registrada]
    C -- No --> D[Mostrar opciones]
    D --> E[POST calificación]
    E --> F{¿Valor válido?}
    F -- No --> F1[400]
    F -- Sí --> G{¿Solicitud propia y FINALIZADA?}
    G -- No --> G1[400/403]
    G -- Sí --> H{¿Ya calificada?}
    H -- Sí --> H1[409 UNIQUE]
    H -- No --> I[INSERT calificación]
    I --> J[Fin]
```

## 16.8 Gestión de roles

```mermaid
flowchart TD
    A[Administrador] --> B[GET roles/usuarios]
    B --> C[Selecciona usuario y rol]
    C --> D{¿Fila existente?}
    D -- Activa --> D1[Sin cambios]
    D -- Inactiva --> D2[UPDATE estado = true]
    D -- No existe --> D3[INSERT rol]
    D1 --> E[Fin]
    D2 --> E
    D3 --> E
    E --> F{¿Quitar rol?}
    F -- Sí --> G{¿Es su propio ADMINISTRADOR?}
    G -- Sí --> G1[400]
    G -- No --> G2[UPDATE estado = false]
    F -- No --> H[Fin]
    G2 --> H
```

## 16.9 Notificaciones (campanita + push)

```mermaid
flowchart TD
    A[Evento de negocio] --> B[Título + mensaje + datos]
    B --> C[INSERT soporte_notificaciones]
    C --> D{¿Usuario tiene tokens?}
    D -- No --> E[Solo campanita]
    D -- Sí --> F[Firebase sendEachForMulticast]
    F --> G{¿Éxito?}
    G -- Sí --> H[Fin]
    G -- No --> I[Log del error]
    I --> J[La operación de negocio continúa]
    E --> H
    J --> H
```

## 16.10 Reporte Excel

```mermaid
flowchart TD
    A[POST reporte-excel/enlace] --> B{¿Rol activo OPERADOR o TECNICO?}
    B -- No --> B1[403]
    B -- Sí --> C[Consultar filas del filtro]
    C --> D{¿Hay filas?}
    D -- No --> D1[400 sin datos]
    D -- Sí --> E[Firmar JWT excel_download 2 min]
    E --> F[Devolver token + nombre + total]
    F --> G[App abre URL de descarga]
    G --> H{¿Token válido y vigente?}
    H -- No --> H1[401]
    H -- Sí --> I[Regenerar XLSX]
    I --> J[Descargar archivo]
```
