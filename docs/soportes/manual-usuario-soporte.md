# Manual de Usuario Para el Uso del Sistema SIGHO V2

## Aplicación de Soporte Técnico Interno (`sigho-app`)

`[Imagen: Logo Institucional]`

**Versión No:** 1\
**Fecha:** Diciembre 2026\
**Unidad:** Unidad de Tecnologías de Información y Comunicación\
**Institución:** Seguro Social Universitario La Paz (SSU La Paz)

---

## Índice

* [1. Introducción](#1-introducci%C3%B3n)
  * [1.1. Objetivo del Manual](#11-objetivo-del-manual)
  * [1.2. Público objetivo](#12-p%C3%BAblico-objetivo)
  * [1.3. Requisitos Previos](#13-requisitos-previos)
* [2. Descripción general del sistema](#2-descripci%C3%B3n-general-del-sistema)
  * [2.1. Módulos Principales del sistema](#21-m%C3%B3dulos-principales-del-sistema)
  * [2.2. Flujo general de trabajo](#22-flujo-general-de-trabajo)
  * [2.3. Roles de usuario](#23-roles-de-usuario)
* [3. Requisitos de uso](#3-requisitos-de-uso)
  * [3.1. Requisitos de hardware](#31-requisitos-de-hardware)
  * [3.2. Requisitos de software](#32-requisitos-de-software)
  * [3.3. Acceso al sistema](#33-acceso-al-sistema)
* [4. Guía de inicio](#4-gu%C3%ADa-de-inicio)
  * [4.1. Procedimiento para iniciar sesión](#41-procedimiento-para-iniciar-sesi%C3%B3n)
  * [4.2. Acceso biométrico (Huella / Face ID)](#42-acceso-biom%C3%A9trico-huella--face-id)
  * [4.3. Recuperación de contraseña](#43-recuperaci%C3%B3n-de-contrase%C3%B1a)
  * [4.4. Pantalla inicial (Bandeja Principal)](#44-pantalla-inicial-bandeja-principal)
  * [4.5. Elementos comunes](#45-elementos-comunes)
* [5. Funcionalidad](#5-funcionalidad)
  * [5.1. Bandeja de Solicitudes y Seguimiento](#51-bandeja-de-solicitudes-y-seguimiento)
  * [5.2. Crear Solicitud de Soporte](#52-crear-solicitud-de-soporte)
  * [5.3. Registro Manual de Soporte (Operador)](#53-registro-manual-de-soporte-operador)
  * [5.4. Detalle y Gestión del Ticket (Usuario, Operador y Técnico)](#54-detalle-y-gesti%C3%B3n-del-ticket-usuario-operador-y-t%C3%A9cnico)
  * [5.5. Notificaciones Internas y Push](#55-notificaciones-internas-y-push)
  * [5.6. Gestión de Roles y Catálogos (Administrador)](#56-gesti%C3%B3n-de-roles-y-cat%C3%A1logos-administrador)
* [6. Reportes y consultas](#6-reportes-y-consultas)
  * [6.1. Reporte Excel de Atenciones Concluidas](#61-reporte-excel-de-atenciones-concluidas)
* [7. Mensajes de error y soluciones básicas](#7-mensajes-de-error-y-soluciones-b%C3%A1sicas)
  * [7.1. Credenciales inválidas o error de red](#71-credenciales-inv%C3%A1lidas-o-error-de-red)
  * [7.2. Sesión expirada o cerrada por inactividad](#72-sesi%C3%B3n-expirada-o-cerrada-por-inactividad)
  * [7.3. Usuario sin rol asignado](#73-usuario-sin-rol-asignado)
* [8. Buenas prácticas de uso](#8-buenas-pr%C3%A1cticas-de-uso)
* [9. Preguntas frecuentes (FAQ)](#9-preguntas-frecuentes-faq)
* [10. Soporte técnico](#10-soporte-t%C3%A9cnico)
* [11. Anexos](#11-anexos)
  * [11.1. Glosario de términos](#111-glosario-de-t%C3%A9rminos)

---

# 1. Introducción

La **Aplicación de Soporte Técnico Interno (`sigho-app`)** forma parte del ecosistema SIGHO V2 del Seguro Social Universitario La Paz. Permite gestionar de forma integral y trazable los requerimientos de asistencia técnica realizados por los funcionarios y unidades de la institución.

Diseñada para funcionar en **teléfonos móviles (Android / iOS), navegador web (PWA) y aplicación de escritorio Windows**, la aplicación centraliza la creación de tickets con código diario (`SOP-YYYYMMDD-NNN`), la asignación y derivación de técnicos, el seguimiento de traslado en sitio, el cierre con acta de conformidad, la calificación del servicio y la exportación de reportes Excel.

## 1.1. Objetivo del Manual

El objetivo de este manual es proporcionar una guía clara, ordenada y práctica para el uso correcto de la aplicación de soporte técnico interno del SSU La Paz, facilitando el registro de solicitudes, la atención oportuna de incidentes y el seguimiento completo de cada ticket según el rol del usuario.

## 1.2. Público objetivo

Este manual está dirigido a todo el personal del Seguro Social Universitario La Paz que interactúa con el sistema de soporte técnico:

* **Funcionarios solicitantes** que reportan incidentes o requerimientos técnicos.
* **Operadores de soporte** encargados de recibir, priorizar, asignar y monitorear tickets.
* **Técnicos de la Unidad TIC** responsables de atender en sitio, registrar su trayecto y cerrar las solicitudes con evidencia.
* **Administradores** encargados de asignar roles y mantener el catálogo de tipos y opciones de soporte.

## 1.3. Requisitos Previos

Para el uso adecuado de la aplicación, los usuarios deben cumplir con lo siguiente:

* **Conocimientos básicos en computación** o manejo de teléfono móvil inteligente (navegación web, uso de cámara/galería y descarga de archivos).
* **Usuario y contraseña institucionales activos** en el sistema SIGHO V2.
* **Rol de soporte asignado** por el Administrador del módulo (si aún no tiene rol, el sistema mostrará la pantalla informativa correspondiente).
* **Conectividad a la red institucional o internet**, necesaria para comunicarse con el servidor de soporte y recibir notificaciones.

---

# 2. Descripción general del sistema

La aplicación de soporte técnico interno optimiza la atención de incidentes informáticos y operativos dentro del SSU La Paz, reemplazando el registro informal por un flujo digital auditable.

Entre sus capacidades principales se incluyen:

* Creación de solicitudes con uno o varios problemas reportados, ubicación (sede, consultorio, piso u oficina) e imagen de respaldo.
* Generación automática de código de ticket diario (`SOP-YYYYMMDD-NNN`).
* Bandeja diferenciada por rol activo con indicadores KPI y filtros por estado y fecha.
* Asignación, reasignación y derivación de tickets con prioridad, instrucciones y justificación.
* Seguimiento de atención del técnico (*En Proceso*, *En Camino* y *Llegada* con coordenadas GPS).
* Cierre de atención con diagnóstico técnico y carga de acta de conformidad (imagen o PDF).
* Calificación del servicio por parte del solicitante y registro de insistencias.
* Notificaciones internas (campanita) y notificaciones push vía Firebase Cloud Messaging (FCM).
* Exportación de reportes en formato Excel (`.xlsx`).

## 2.1. Módulos Principales del sistema

| Módulo / Pantalla | Funcionalidad Principal |
| :--- | :--- |
| **Inicio de Sesión** | Autenticación mediante usuario/correo y contraseña institucional, con opción de recordar credenciales y desbloqueo biométrico en móviles. |
| **Bandeja de Solicitudes** | Vista principal filtrada por rol activo, con tarjetas resumen (KPI), pestañas *Pendientes* / *Concluidas*, búsqueda y filtros por fecha. |
| **Crear Solicitud** | Registro de nuevos requerimientos seleccionando sede, ubicación, tipo de problema, subopción, descripción y fotografía opcional. |
| **Detalle del Ticket** | Vista completa del ticket con historial de asignaciones/derivaciones, trayecto GPS, acta de cierre, calificación y acciones según rol. |
| **Notificaciones** | Centro de avisos internos con contador de no leídas y acceso directo al ticket correspondiente. |
| **Gestión de Roles y Catálogos** | Administración de roles de usuario (`USUARIO`, `OPERADOR`, `TECNICO`, `ADMINISTRADOR`) y mantenimiento de tipos y opciones de soporte. |
| **Reportes Excel** | Exportación de atenciones concluidas en archivo `.xlsx` según rango de fechas y rol activo. |

## 2.2. Flujo general de trabajo

El ciclo de vida de un ticket inicia cuando el funcionario registra una solicitud (`PENDIENTE`); el Operador la revisa y asigna a un Técnico (`ASIGNADA`); el Técnico atiende el requerimiento (`EN_PROCESO`, con registro opcional de traslado *En Camino* y *Llegada*) y lo cierra adjuntando el acta (`FINALIZADA`); finalmente, el solicitante califica la atención recibida.

`[Espacio para imagen: Figura 2.1. Flujo general de atención de soporte técnico]`\
*Figura 2.1. Flujo general de atención de soporte técnico*

## 2.3. Roles de usuario

Un mismo funcionario puede tener uno o más roles activos asignados y alternar entre ellos desde el selector de rol en la cabecera.

| Rol | Descripción |
| :--- | :--- |
| **Usuario (Solicitante)** | Registra solicitudes de soporte, consulta el avance de sus tickets, agrega problemas o insistencias y califica la atención una vez finalizada. |
| **Operador** | Visualiza todos los tickets del sistema, asigna técnicos con prioridad e instrucciones, reasigna solicitudes, registra soportes manuales y exporta reportes Excel. |
| **Técnico** | Atiende los tickets asignados a su persona, registra traslado (*En Camino* / *Llegada*), deriva tickets cuando corresponde, finaliza con diagnóstico y acta, y exporta sus reportes Excel. |
| **Administrador** | Gestiona la asignación y activación de roles de soporte para los usuarios y administra el catálogo de tipos de soporte y sus opciones. |

---

# 3. Requisitos de uso

Para utilizar la aplicación de soporte técnico sin inconvenientes, se deben cumplir los siguientes requisitos mínimos de hardware y software según el dispositivo utilizado.

## 3.1. Requisitos de hardware

### 3.1.1. Computadoras (PC o portátil — Web / Escritorio Windows)

| Requisito | Mínimo | Recomendado |
| :--- | :--- | :--- |
| **Procesador** | Intel Core i3, 2.0 GHz | Intel Core i5/i7, 2.4 GHz o superior |
| **Memoria RAM** | 4 GB | 8 GB o más |
| **Almacenamiento** | 500 MB libres | 1 GB libre |
| **Pantalla** | 1280 x 720 píxeles (HD) | 1920 x 1080 píxeles (Full HD) |
| **Red / Internet** | 5 Mbps | 10 Mbps o más |

### 3.1.2. Tablets

| Requisito | Mínimo | Recomendado |
| :--- | :--- | :--- |
| **Procesador** | 4 núcleos a 1.8 GHz | 8 núcleos a 2.0 GHz o superior |
| **Memoria RAM** | 2 GB | 4 GB |
| **Pantalla** | 7” (1280 x 720) | 10” (1920 x 1080, Full HD) |
| **Red / Internet** | WiFi 5 Mbps | WiFi o datos móviles >= 10 Mbps |

### 3.1.3. Celulares (Android / iPhone)

| Requisito | Mínimo | Recomendado |
| :--- | :--- | :--- |
| **Sistema operativo** | Android 8.0 (Oreo) / iOS 13 | Android 11+ / iOS 15+ |
| **Procesador** | 4 núcleos, 1.5 GHz | 8 núcleos, 2.0 GHz o superior |
| **Memoria RAM** | 2 GB | 4 GB o más |
| **Pantalla** | 720 x 1280 píxeles (HD) | Full HD o superior |
| **Red / Internet** | 4G o WiFi estable >= 5 Mbps | 4G/5G o WiFi >= 10 Mbps |

## 3.2. Requisitos de software

| Elemento | Detalle |
| :--- | :--- |
| **Navegadores compatibles (Web/PWA)** | \- Google Chrome (última versión, recomendado)<br>- Microsoft Edge (basado en Chromium)<br>- Mozilla Firefox<br>- Safari (en dispositivos Apple) |
| **Sistemas operativos compatibles** | \- Windows 10 o superior (versión Web o instalador `.exe` de escritorio)<br>- Android 8.0+ (APK / App móvil)<br>- iOS 13+ / macOS / Linux |
| **Permisos recomendados (Móvil)** | \- Notificaciones Push habilitadas<br>- Acceso a Ubicación/GPS (para técnicos en campo)<br>- Acceso a Cámara / Galería (para adjuntos y actas) |

## 3.3. Acceso al sistema

Para ingresar a la aplicación necesita contar con su usuario y contraseña institucionales de SIGHO V2 y tener un rol asignado dentro del módulo de soporte.

| Elemento | Detalle |
| :--- | :--- |
| **Canales de acceso** | \- Aplicación móvil (Android / iOS)<br>- Navegador Web / PWA institucional<br>- Aplicación de escritorio Windows (*Soporte SSU La Paz*) |
| **Credenciales** | Usuario o correo institucional y contraseña de SIGHO V2 |
| **Disponibilidad** | Acceso 24/7 salvo mantenimientos programados (notificados por TIC) |

---

# 4. Guía de inicio

## 4.1. Procedimiento para iniciar sesión

Al abrir la aplicación desde el celular, navegador web o escritorio Windows, se mostrará la pantalla de **Iniciar sesión**.

`[Espacio para imagen: Figura 4.1. Pantalla de inicio de sesión]`\
*Figura 4.1. Pantalla de inicio de sesión*

| Paso | Imagen / Referencia |
| :--- | :--- |
| **Paso 1:** Ingrese su **usuario o correo institucional** en el primer campo. Puede limpiarlo rápidamente con el botón `✕` si es necesario. | `[Imagen]` |
| **Paso 2:** Ingrese su **contraseña** en el segundo campo. Si desea ver lo que escribe, presione el ícono del **ojo** a la derecha. | `[Imagen]` |
| **Paso 3:** *(Opcional)* Marque la casilla **Recordarme** si desea conservar sus credenciales en el dispositivo (en móviles también puede activar el ingreso biométrico). | `[Imagen]` |
| **Paso 4:** Presione el botón **INGRESAR** para acceder a su bandeja principal. | `[Imagen]` |

## 4.2. Acceso biométrico (Huella / Face ID)

Disponible únicamente en **dispositivos móviles** con biometría configurada. Una vez activada la opción al iniciar sesión, los siguientes ingresos solicitarán su huella digital o Face ID.

| Pasos | Imagen / Referencia |
| :--- | :--- |
| **Paso 1:** En la pantalla de login biométrico, confirme su identidad colocando su **huella** o usando **Face ID**. | `[Imagen]` |
| **Paso 2:** Si desea ingresar manualmente, presione el enlace **“Usar usuario y contraseña”** en la parte inferior de la tarjeta. | `[Imagen]` |

## 4.3. Recuperación de contraseña

La aplicación utiliza las credenciales institucionales de SIGHO V2 y no realiza restablecimiento de contraseña directamente desde la app. En caso de olvido o bloqueo de su cuenta, debe comunicarse con la **Unidad de Tecnologías de Información y Comunicación (TIC)** para que restablezcan su acceso.

## 4.4. Pantalla inicial (Bandeja Principal)

Una vez iniciada la sesión, se mostrará la **Bandeja Principal** adaptada al rol activo del usuario:

* En la **cabecera superior** se visualiza su nombre completo, el rol activo (con selector de rol si tiene más de uno), el ícono de **notificaciones (campanita)**, el acceso de **Administrador** (si corresponde) y el botón para **cerrar sesión**.
* En la **zona central** se muestran las tarjetas resumen (**KPIs**), las pestañas **Pendientes** y **Concluidas**, los filtros y el listado de tickets.
* En la **parte inferior derecha** se ubica el botón flotante **`+`** para registrar una nueva solicitud.

`[Espacio para imagen: Figura 4.2. Pantalla inicial — Bandeja principal]`\
*Figura 4.2. Pantalla inicial — Bandeja principal*

## 4.5. Elementos comunes

### 4.5.1. Cabecera y selector de rol

Si su cuenta tiene múltiples roles asignados (por ejemplo *Operador* y *Técnico*), puede cambiar la vista activa tocando el selector de rol en la barra superior sin necesidad de cerrar sesión.

### 4.5.2. Botones e indicadores estándar

| Elemento | Nombre | Acción que realiza |
| :---: | :--- | :--- |
| `[Imagen]` | **BOTÓN `+` (NUEVA SOLICITUD)** | Abre el formulario para registrar una nueva solicitud de soporte técnico. |
| `[Imagen]` | **CAMPANITA DE NOTIFICACIONES** | Muestra las notificaciones internas pendientes con contador de no leídas. |
| `[Imagen]` | **SELECTOR DE ROL** | Permite alternar entre los roles de soporte asignados al usuario. |
| `[Imagen]` | **BOTÓN EXPORTAR EXCEL** | Descarga el reporte `.xlsx` de tickets concluidos según el filtro aplicado. |
| `[Imagen]` | **BOTÓN VER DETALLE** | Abre toda la información, historial y acciones disponibles del ticket. |
| `[Imagen]` | **BOTÓN CERRAR SESIÓN** | Cierra la sesión activa de forma segura en el dispositivo. |

---

# 5. Funcionalidad

## 5.1. Bandeja de Solicitudes y Seguimiento

La **Bandeja** es el centro de trabajo diario. Muestra la información organizada según el rol activo (**Usuario**, **Operador** o **Técnico**).

### 5.1.1. Detalle de los elementos de la bandeja

| Elemento | Descripción |
| :--- | :--- |
| **Tarjetas KPI** | Contadores rápidos según rol (Pendientes, Asignadas, En Proceso, Derivadas o Finalizadas) que también funcionan como filtro al tocarlas. |
| **Pestaña Pendientes** | Muestra los tickets activos que aún no han sido finalizados. |
| **Pestaña Concluidas** | Muestra los tickets ya finalizados; habilita filtros por fecha (*Todas, Hoy, Ayer, Semana, Mes, Específica*) y la exportación a Excel para Operador/Técnico. |
| **Buscador por código / texto** | Permite localizar rápidamente un ticket por su código (`SOP-YYYYMMDD-NNN`), solicitante o descripción. |
| **Tarjeta de ticket** | Muestra código, estado con color, solicitante, ubicación, problemas reportados, técnico asignado, prioridad, tiempos e insignias de insistencia. |

### 5.1.2. Pasos para consultar y filtrar tickets

| Paso | Imagen / Referencia |
| :--- | :--- |
| **Paso 1:** En la parte superior, verifique el **rol activo** con el que desea trabajar (si tiene más de uno, seleccione el correspondiente). | `[Imagen]` |
| **Paso 2:** Elija la pestaña **Pendientes** o **Concluidas** según el tipo de tickets que necesite revisar. | `[Imagen]` |
| **Paso 3:** *(Opcional)* Toque una **tarjeta KPI** o un **filtro de fecha** para acotar los resultados, o escriba el código en el buscador. | `[Imagen]` |
| **Paso 4:** Presione **Ver detalle** sobre cualquier tarjeta para abrir la ficha completa del ticket. | `[Imagen]` |

---

## 5.2. Crear Solicitud de Soporte

Permite a cualquier funcionario autenticado reportar un problema técnico o requerimiento hacia la Unidad TIC.

### 5.2.1. Detalle de los campos

| Campo | Descripción |
| :--- | :--- |
| **Sede** | Establecimiento o sede institucional donde se encuentra el equipo o área. |
| **Consultorio / Piso / Oficina** | Ubicación exacta de atención (si la sede no tiene consultorios listados, se habilitan los campos de piso y oficina). |
| **Tipo de problema** | Categoría principal del incidente (*Hardware, Sistemas Institucionales, Programas y Ofimática, Redes e Internet*). |
| **Opción / Subtipo** | Detalle específico dentro de la categoría (ej. *Monitor, Teclado, Sigho V2 Salud, Sin Internet, Otros*). |
| **Descripción** | Explicación breve del inconveniente presentado (obligatorio). |
| **Imagen adjunta** | Fotografía opcional de respaldo tomada con cámara o seleccionada de la galería/archivo. |

### 5.2.2. Pasos para registrar una solicitud

| Paso | Imagen / Referencia |
| :--- | :--- |
| **Paso 1:** En la Bandeja Principal, presione el botón flotante **`+`** para abrir la pantalla **Crear Solicitud**. | `[Imagen]` |
| **Paso 2:** Seleccione la **Sede** y luego el **Consultorio** (o complete **Piso** y **Oficina**). | `[Imagen]` |
| **Paso 3:** Seleccione la tarjeta del **Tipo de soporte** y la **opción específica** del problema. | `[Imagen]` |
| **Paso 4:** Redacte la **Descripción** del problema y, si corresponde, adjunte una **imagen** de evidencia. Puede agregar más de un ítem si tiene varios problemas. | `[Imagen]` |
| **Paso 5:** Presione **Enviar solicitud**. El sistema generará el código `SOP-YYYYMMDD-NNN` y confirmará el registro. | `[Imagen]` |

---

## 5.3. Registro Manual de Soporte (Operador)

Disponible para el rol **Operador** cuando recibe una solicitud por llamada telefónica, de forma verbal o presencial y necesita registrarla en nombre de otro funcionario.

| Paso | Imagen / Referencia |
| :--- | :--- |
| **Paso 1:** En la pantalla de creación, active la modalidad de **Registro manual** (visible para el Operador). | `[Imagen]` |
| **Paso 2:** Ingrese el nombre del **solicitante manual** y complete ubicación, tipo de soporte y descripción. | `[Imagen]` |
| **Paso 3:** *(Opcional)* Asigne directamente al técnico y guarde la solicitud. | `[Imagen]` |

---

## 5.4. Detalle y Gestión del Ticket (Usuario, Operador y Técnico)

Al abrir un ticket desde la bandeja se muestra toda su información organizada en bloques: cabecera (código y estado), datos del solicitante y adjuntos, lista de problemas, técnico asignado, trayecto GPS, historial de derivaciones, acta de cierre y calificación.

### 5.4.1. Acciones del Usuario Solicitante

| Paso | Imagen / Referencia |
| :--- | :--- |
| **Paso 1 (Agregar problema):** Mientras el ticket no esté finalizado, puede presionar **Agregar problema** para añadir otro ítem al mismo ticket. | `[Imagen]` |
| **Paso 2 (Insistir / Re-solicitar):** Si el ticket sigue pendiente o demora, presione **Insistir**, ingrese un motivo opcional y envíe el recordatorio al operador/técnico. | `[Imagen]` |
| **Paso 3 (Calificar atención):** Cuando el ticket pase a estado **FINALIZADA**, seleccione la calificación (**Muy bien**, **Bien** o **Mal**), agregue un comentario opcional y guarde. | `[Imagen]` |

### 5.4.2. Acciones del Operador

| Paso | Imagen / Referencia |
| :--- | :--- |
| **Paso 1 (Asignar técnico):** En un ticket en estado **PENDIENTE**, presione **Asignar**, seleccione el **Técnico**, la **Prioridad** (`BAJA`, `MEDIA`, `ALTA`) e **Instrucciones de acceso**, y confirme. | `[Imagen]` |
| **Paso 2 (Reasignar técnico):** Si el ticket ya fue asignado y requiere cambio de responsable, presione **Reasignar**, elija el nuevo técnico, indique la **justificación** obligatoria y confirme. | `[Imagen]` |

### 5.4.3. Acciones del Técnico

| Paso | Imagen / Referencia |
| :--- | :--- |
| **Paso 1 (Registrar traslado — En camino / Llegada):** Si atiende en otra ubicación, presione **En camino** al salir y **Llegada** al arribar al sitio; la app registrará hora y coordenadas GPS. | `[Imagen]` |
| **Paso 2 (Iniciar atención — En proceso):** Presione **En proceso** para indicar que ya está atendiendo el requerimiento. | `[Imagen]` |
| **Paso 3 (Derivar — opcional):** Si el caso corresponde a otro especialista, presione **Derivar**, seleccione el técnico destino, escriba la **justificación** y confirme. | `[Imagen]` |
| **Paso 4 (Finalizar con acta):** Al concluir, presione **Finalizar**, escriba el **diagnóstico técnico**, adjunte la fotografía o PDF del **acta de conformidad** y confirme el cierre. | `[Imagen]` |

---

## 5.5. Notificaciones Internas y Push

El sistema avisa automáticamente a los involucrados ante nuevas solicitudes, asignaciones, derivaciones, insistencias y cierres de tickets.

| Paso | Imagen / Referencia |
| :--- | :--- |
| **Paso 1:** Cuando reciba un aviso, el ícono de la **campanita** en la cabecera mostrará el contador de notificaciones sin leer. | `[Imagen]` |
| **Paso 2:** Presione la campanita para desplegar el panel de notificaciones recientes. | `[Imagen]` |
| **Paso 3:** Toque una notificación para abrir directamente el ticket asociado y marcarla como leída (o use la opción para marcar todas como leídas). | `[Imagen]` |

---

## 5.6. Gestión de Roles y Catálogos (Administrador)

Disponible únicamente para usuarios con rol **ADMINISTRADOR**. Permite administrar permisos de soporte y mantener los tipos de problema.

### 5.6.1. Asignación de roles a funcionarios

| Paso | Imagen / Referencia |
| :--- | :--- |
| **Paso 1:** Presione el botón de acceso de **Administrador** en la cabecera de la Bandeja. | `[Imagen]` |
| **Paso 2:** Busque al funcionario en la lista de usuarios y seleccione **Roles**. | `[Imagen]` |
| **Paso 3:** Active o desactive los roles requeridos (`USUARIO`, `OPERADOR`, `TECNICO`, `ADMINISTRADOR`) y guarde los cambios. | `[Imagen]` |

### 5.6.2. Administración de tipos y opciones de soporte

| Paso | Imagen / Referencia |
| :--- | :--- |
| **Paso 1:** En la sección de administración, seleccione la pestaña de **Catálogo / Tipos de soporte**. | `[Imagen]` |
| **Paso 2:** Seleccione un tipo de soporte existente para ver sus opciones o agregar una nueva subopción. | `[Imagen]` |
| **Paso 3:** Presione **Guardar** para que la nueva opción quede disponible inmediatamente al crear solicitudes. | `[Imagen]` |

---

# 6. Reportes y consultas

## 6.1. Reporte Excel de Atenciones Concluidas

Disponible para los roles **Operador** y **Técnico** dentro de la pestaña **Concluidas** de la Bandeja Principal.

| Paso | Imagen / Referencia |
| :--- | :--- |
| **Paso 1:** Cambie a la pestaña **Concluidas** en la Bandeja Principal. | `[Imagen]` |
| **Paso 2:** Seleccione el filtro de fechas deseado (*Todas, Hoy, Ayer, Semana, Mes* o *Específica* desde el calendario). | `[Imagen]` |
| **Paso 3:** Presione el botón **Exportar Excel** para descargar el archivo `.xlsx` con el detalle de las atenciones del periodo seleccionado. | `[Imagen]` |

---

# 7. Mensajes de error y soluciones básicas

> **Importante:** Ningún error inesperado debe ignorarse. Si un fallo persiste después de aplicar las soluciones básicas, comuníquese con la Unidad **TIC** adjuntando una captura de pantalla y el código de ticket (si aplica).

## 7.1. Credenciales inválidas o error de red

Aparece en la pantalla de inicio de sesión cuando el usuario/contraseña es incorrecto o el dispositivo no logra comunicarse con el servidor.

* Verifique que el usuario y la contraseña no tengan espacios extra ni mayúsculas activadas por error.
* Compruebe que el equipo o celular esté conectado a la red institucional o cuente con acceso a internet.
* Si el problema continúa en escritorio o móvil, contacte a TIC para verificar el estado de su usuario o del servidor.

## 7.2. Sesión expirada o cerrada por inactividad

Por seguridad, la sesión se cierra automáticamente tras un periodo prolongado de inactividad o al expirar el token de acceso.

* Presione **Aceptar / Entendido** e inicie sesión nuevamente con sus credenciales.

## 7.3. Usuario sin rol asignado

Si al ingresar aparece la pantalla informativa indicando que **no tiene un rol asignado**, significa que su cuenta es válida en SIGHO V2 pero aún no fue habilitada en el módulo de soporte.

* Solicite al **Administrador** de soporte o a la Unidad **TIC** que le asigne el rol correspondiente (`USUARIO`, `TECNICO` u `OPERADOR`).

---

# 8. Buenas prácticas de uso

 1. **Describir con claridad el problema:** Indique el síntoma exacto, la ubicación (sede, piso, oficina o consultorio) y adjunte una captura o foto cuando sea posible.
 2. **Evitar duplicar tickets:** Antes de crear una nueva solicitud, revise en su bandeja si ya existe un ticket activo por el mismo incidente; si es necesario, use *Agregar problema* o *Insistir*.
 3. **Usar el rol adecuado:** Si tiene más de un rol asignado, verifique en la cabecera qué perfil tiene activo antes de realizar acciones.
 4. **Registrar el trayecto y cierre completo (Técnicos):** Marque *En camino*, *Llegada* y *En proceso* en su momento, y adjunte siempre un acta legible y un diagnóstico claro al finalizar.
 5. **Calificar la atención (Usuarios):** Al concluir un ticket, registre su calificación para retroalimentar la calidad del servicio.
 6. **Cerrar sesión en equipos compartidos:** Evite dejar su sesión abierta en computadoras de uso común.
 7. **No compartir credenciales:** Cada acción queda registrada con usuario, fecha y hora para auditoría.
 8. **Mantener las notificaciones activas:** Permite enterarse al instante de nuevas asignaciones o cambios de estado.

---

# 9. Preguntas frecuentes (FAQ)

| Nro. | Pregunta | Respuesta |
| :---: | :--- | :--- |
| **1** | ¿Qué hago si no recuerdo mi usuario o contraseña? | Comuníquese con la Unidad TIC al número **71520290** o apersónese a sus oficinas en el SSU La Paz. |
| **2** | ¿Qué hago si ingreso y me dice que no tengo rol asignado? | Solicite al Administrador del módulo o a la Unidad TIC la asignación de su rol de soporte (`USUARIO`, `TECNICO` u `OPERADOR`). |
| **3** | ¿Puedo reportar varios problemas en una sola solicitud? | Sí. Puede añadir múltiples ítems al crear la solicitud o usar la opción **Agregar problema** desde el detalle del ticket mientras siga activo. |
| **4** | ¿Para qué sirve el botón **Insistir**? | Permite enviar un recordatorio con motivo al operador/técnico cuando un ticket requiere atención prioritaria o lleva tiempo pendiente. |
| **5** | ¿Por qué no veo el botón **Exportar Excel**? | La exportación está habilitada únicamente para los roles **Operador** y **Técnico** dentro de la pestaña **Concluidas**. |
| **6** | ¿Qué formatos acepta el acta de finalización? | El sistema admite imágenes (JPG/PNG) tomadas con cámara o galería y archivos PDF. |
| **7** | ¿Puedo cambiar de rol sin cerrar sesión? | Sí, si su usuario tiene varios roles activos, puede alternarlos desde el selector de rol ubicado en la cabecera. |
| **8** | ¿Por qué no recibo notificaciones push en el celular? | Verifique que haya otorgado permisos de notificaciones a la app en los ajustes del teléfono y que tenga conexión a internet. |
| **9** | ¿Por qué no puedo calificar un ticket? | La calificación se habilita únicamente para el usuario solicitante cuando el ticket se encuentra en estado **FINALIZADA** y aún no fue calificado. |
| **10** | ¿Qué hago si un archivo de acta o descarga no abre? | Verifique su conexión a la red; si el problema persiste, repórtelo a la Unidad TIC indicando el código del ticket (`SOP-...`). |

---

# 10. Soporte técnico

En caso de inconvenientes técnicos relacionados con el uso de la aplicación de soporte, comuníquese con la Unidad de Tecnología de la Información y Comunicación (TIC).

## 10.1. Datos de contacto de la Unidad TIC

* **Correo electrónico:** soporte_sigho@ssulapaz.org
* **Teléfono:** +591 71520290
* **Oficina:** Hospital del Seguro Social Universitario. Av. 6 de Agosto, Planta Baja, Oficina del Área de Desarrollo de la Unidad TIC.

---

# 11. Anexos

## 11.1. Glosario de términos

| Término | Definición |
| :--- | :--- |
| **Acta de conformidad** | Documento o fotografía de respaldo que el técnico adjunta al finalizar una atención como constancia del trabajo realizado. |
| **Bandeja** | Pantalla principal donde se listan los tickets filtrados según el rol activo del usuario. |
| **Código de ticket** | Identificador único diario generado automáticamente con el formato `SOP-YYYYMMDD-NNN`. |
| **Derivación / Reasignación** | Transferencia de un ticket asignado hacia otro técnico u operador, acompañada de una justificación obligatoria. |
| **FCM (Firebase Cloud Messaging)** | Servicio utilizado para enviar notificaciones push en tiempo real hacia los dispositivos móviles vinculados. |
| **Insistencia (Re-solicitud)** | Recordatorio registrado por el usuario solicitante sobre un ticket activo cuando requiere seguimiento urgente. |
| **KPI** | Indicador visual en la parte superior de la bandeja que resume la cantidad de tickets por estado y permite filtrarlos. |
| **PWA (Progressive Web App)** | Versión web instalable de la aplicación que funciona desde el navegador en computadoras, tablets o celulares. |
| **Registro manual** | Solicitud ingresada por un Operador en representación de un funcionario que reportó el incidente por teléfono o de forma presencial. |
| **Ticket / Solicitud** | Registro formal de un requerimiento de soporte técnico que agrupa uno o más problemas reportados y todo su historial hasta el cierre. |
