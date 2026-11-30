# 3. Glosario

| Término | Definición |
|---|---|
| **Solicitud / Ticket** | Cabecera que agrupa uno o más problemas reportados por un usuario. Se identifica con `id` interno y `codigo_ticket` legible. |
| **Código de ticket** | Identificador diario con formato `SOP-YYYYMMDD-NNN`, generado por trigger. Ejemplo: `SOP-20261130-004`. |
| **Ítem / Problema** | Detalle de la solicitud: tipo de soporte y descripción. Una solicitud puede tener N ítems. |
| **Asignación** | Vínculo entre un ítem y un técnico, con prioridad, instrucciones y marcas de tiempo. Un ítem puede tener varias asignaciones a lo largo del tiempo (derivaciones). |
| **Operador** | Rol que administra la cola: asigna, prioriza y deriva tickets. |
| **Técnico** | Rol que atiende el ticket en sitio y lo cierra con un acta. |
| **Administrador** | Rol que gestiona roles de usuarios y el catálogo de tipos/opciones. |
| **Bandeja** | Listado de tickets filtrado según el rol y el estado. |
| **KPI** | Indicador de la bandeja (pendientes, asignadas, en proceso, derivadas, finalizadas). |
| **Derivación** | Acción de cerrar la asignación actual y crear una nueva para otro técnico. |
| **Reasignación** | Cambio de técnico. Puede originarse en el técnico actual (`rol_derivacion = TECNICO`) o en un operador (`rol_derivacion = OPERADOR`). |
| **Insistencia / Re-solicitud** | Acción del usuario para pedir atención nuevamente sobre un ticket no finalizado. |
| **Acta** | Evidencia de cierre: imagen JPG/PNG o PDF subida por el técnico, con diagnóstico obligatorio. |
| **Adjunto** | Imagen que el usuario agrega a su solicitud al crearla o después. |
| **Calificación** | Evaluación única del usuario al técnico: `MUY_BIEN`, `BIEN` o `MAL`. |
| **Soporte manual** | Ticket registrado por un técnico para un solicitante presencial; nace `EN_PROCESO` y sin paso por operador. |
| **Prioridad** | Nivel de urgencia: `BAJA`, `MEDIA`, `ALTA`. En base se admiten también `NORMAL`/`URGENTE` por compatibilidad, pero el código normaliza a los tres valores. |
| **FCM** | Firebase Cloud Messaging, canal de notificaciones push. |
| **Campanita** | Notificación interna almacenada en `soporte_notificaciones` y consultada por la app. |
| **Sede / Consultorio** | Ubicación institucional. Los consultorios se consultan por sede; pertenecen a otros módulos de SIGHO. |
| **PWA** | Aplicación web instalable que expone la misma app Expo en navegador. |
| **SLA (implícito)** | Tiempos calculados por la app y el reporte: espera hasta asignación, tiempo desde asignación, tiempo de resolución. No hay SLA configurado ni alertas automáticas. |
| **As-is** | Documentación del estado actual implementado. |
| **Hallazgo** | Diferencia, riesgo o defecto detectado durante el relevamiento. |
