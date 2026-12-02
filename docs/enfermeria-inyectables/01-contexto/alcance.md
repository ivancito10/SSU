# 1. Alcance del Módulo — Registro de Inyecciones

## 1.1 Propósito

El submódulo **Enfermería — Registro de Inyecciones** permite al personal de enfermería de Consulta Externa del **Seguro Social Universitario (SSU) La Paz** registrar, consultar, editar, anular/habilitar y exportar a Excel las atenciones de aplicación de medicamentos inyectables (vía parenteral) y procedimientos de enfermería complementarios.

## 1.2 Dentro del alcance (*In-Scope*)

1. **Listado y búsqueda de atenciones (`InyectablesTable`):**
   - Tabla paginada con PowerGrid ordenada por `id` descendente.
   - Búsqueda híbrida por nombre/CI/matrícula del paciente (consultando Etapa 1 NestJS) y por número de receta del sistema o manual (consultando PostgreSQL Etapa 2).
   - Visualización de insignia diferenciada para Receta del Sistema (azul) y Receta Manual (naranja).
   - Cambio de estado lógico (`Activo` / `Anulado`).
2. **Visualización de detalle (`modalVerInyeccion`):**
   - Datos del paciente resueltos desde NestJS, número de receta, fecha, tabla de medicamentos/vías aplicadas, procedimientos realizados y auditoría de creación/edición.
3. **Registro y edición de atención (`InyectablesRegister`):**
   - **Modo Receta del Sistema:** búsqueda por `nro_receta` en `consulta_externa.receta`, filtrado automático de medicamentos cuya forma farmacéutica o nombre contenga `Inyectable`, asignación de vía parenteral por medicamento y soporte para acumular múltiples recetas del mismo paciente.
   - **Modo Receta Manual:** selección de paciente mediante modal conectado a NestJS, búsqueda de especialista en NestJS, ingreso de número y fecha de receta manual, búsqueda de medicamento inyectable en `farmacia.medicamento`, cantidad y vía parenteral.
   - **Checklist de procedimientos complementarios:** 11 procedimientos booleanos más campo `otros` y notas consolidadas.
   - **Edición:** carga de un registro existente (`SISTEMA` o `MANUAL`) preservando consistencia entre cabecera, medicamentos, receta manual y procedimientos.
4. **Reporte Excel institucional (`InyeccionesExport`):**
   - Exportación `.xlsx` de 32 columnas (`A..AF`) con diseño idéntico al formulario físico `ACTIVIDADES DEL SERVICIO DE ENFERMERIA - CONSULTA EXTERNA`, filtrable por rango de fechas y estado (`TODOS`, `ACTIVOS`, `ANULADOS`).

## 1.3 Fuera del alcance (*Out-of-Scope*)

- Prescripción médica de recetas (pertenece a Consulta Externa).
- Despacho/descargo de inventario de farmacia (pertenece a Farmacia).
- Gestión CRUD de asegurados o especialistas (pertenece a Etapa 1 / NestJS).
- Módulo independiente de Signos Vitales (`SignoVital.php`), aunque existe el checkbox `signos_vitales` dentro de los procedimientos complementarios de una atención de inyección.
- Eliminación física (`DELETE`) de registros de atención desde la UI (solo se usa anulación lógica mediante `estado`).
