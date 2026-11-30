# 20. Plan de pruebas

## 20.1 Objetivo

Verificar que el módulo de soportes cumple los requisitos documentados y que las reglas de negocio se sostienen en el código y en la base. El plan es **funcional, de integración y de seguridad básica**; no incluye pruebas de carga formales ni auditoría de accesibilidad.

## 20.2 Alcance

| Incluido | Excluido |
|---|---|
| Login, roles y multi-rol | Pruebas de penetración completas |
| Creación, asignación, atención y cierre | Pruebas de carga con JMeter/k6 |
| Derivación, insistencia y calificación | Accesibilidad WCAG |
| Notificaciones internas y push | Infraestructura y respaldos |
| Catálogo y gestión de roles | Módulos externos de SIGHO |
| Reporte Excel | Aplicación de escritorio |
| Integridad de datos y autorización | Migración de datos históricos |

## 20.3 Estrategia

| Nivel | Qué se prueba | Herramienta |
|---|---|---|
| Unitario | Funciones puras (normalización de prioridad, formato de código, cálculos de tiempo) | Jest |
| Integración API | Endpoints contra base de pruebas | Jest + Supertest |
| Base de datos | Triggers, constraints, cascadas | SQL directo |
| UI | Flujos en móvil y web | Prueba manual guiada / Detox (futuro) |
| Seguridad | IDOR, escalado de rol, archivos | Manual + colección HTTP |

## 20.4 Entorno de pruebas

| Elemento | Valor |
|---|---|
| Backend | NestJS en `http://localhost:3000/api` |
| App | Expo en dispositivo Android/iOS y navegador |
| Base | PostgreSQL 17 con el esquema de `03-diseno/ddl/` y los seeds |
| Usuarios | Uno por rol + uno multi-rol + uno sin rol |
| Archivos | Carpeta `uploads/` escribible |
| Firebase | Proyecto de pruebas o push deshabilitado |

**Datos mínimos**

| Usuario | Roles | Uso |
|---|---|---|
| U-USR | USUARIO | Crear, insistir, calificar |
| U-OPE | OPERADOR | Asignar, reasignar, exportar |
| U-TEC | TECNICO | Atender, derivar, finalizar |
| U-TEC2 | TECNICO | Destino de derivación |
| U-ADM | ADMINISTRADOR | Roles y catálogo |
| U-MULTI | OPERADOR + TECNICO + USUARIO | Cambio de rol |
| U-NONE | ninguno | Pantalla sin rol |

## 20.5 Criterios de entrada y salida

**Entrada**

- Esquema aplicado y trigger activo.
- Seeds de tipos y opciones cargados.
- Backend y app levantados.
- Usuarios de prueba con tokens FCM (opcional).

**Salida**

- 100 % de casos críticos (`CP-01`…`CP-25`) ejecutados.
- 0 defectos bloqueantes abiertos.
- Hallazgos de seguridad documentados y aceptados por el responsable.

## 20.6 Priorización

| Prioridad | Casos | Criterio |
|---|---|---|
| P1 — Crítica | CP-01, CP-06, CP-15, CP-22, CP-26 | Sin esto el flujo no opera |
| P2 — Alta | CP-02, CP-08, CP-10, CP-11, CP-17, CP-19, CP-29 | Reglas de negocio centrales |
| P3 — Media | CP-03, CP-04, CP-05, CP-07, CP-09, CP-12, CP-13, CP-14, CP-16, CP-18, CP-20, CP-21, CP-23, CP-24, CP-25, CP-27, CP-28 | Cobertura funcional |
| P4 — Baja | CP-30, CP-31, CP-32 | Reportería y borde |

## 20.7 Riesgos de prueba

| Riesgo | Mitigación |
|---|---|
| El push depende de Firebase | Probar con push deshabilitado y validar la campanita |
| El GPS no funciona en emulador | Usar coordenadas simuladas o dispositivo real |
| El trigger no está en la base de pruebas | Validar con `pg_trigger` antes de ejecutar |
| Los archivos quedan en disco entre pruebas | Limpiar `uploads/` antes de cada corrida |
| Datos reales en la base | Usar una base clonada y anonimizada |

## 20.8 Evidencia

- Capturas de pantalla por caso.
- Respuestas HTTP (código y cuerpo).
- Consultas SQL de verificación.
- Log del backend.
- Para push: captura de la notificación y fila en `soporte_notificaciones`.

## 20.9 Automatización recomendada

1. **Smoke API** con Supertest: login, crear, asignar, en proceso, finalizar, calificar.
2. **Pruebas de base** con un script SQL que verifique trigger, constraints y cascadas.
3. **Pruebas de contrato** para las tres envolturas de respuesta.
4. **Pruebas de autorización** parametrizadas por rol y recurso (matriz de `05-api/endpoints.md`).
5. **E2E** con Detox/Maestro cuando la UI se estabilice.

## 20.10 Métricas

| Métrica | Meta |
|---|---|
| Casos ejecutados | 100 % de P1–P2, ≥ 80 % de P3 |
| Casos aprobados | ≥ 95 % de los ejecutados |
| Defectos P1 abiertos | 0 |
| Cobertura de endpoints | 100 % (34 rutas) |
| Cobertura de tablas | 100 % (14 tablas) |
