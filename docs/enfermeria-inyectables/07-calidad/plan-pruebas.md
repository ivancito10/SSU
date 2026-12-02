# 20. Plan de Pruebas

## 20.1 Objetivo

Validar los flujos funcionales, reglas de negocio, integración con NestJS y formato del reporte Excel del módulo **Enfermería — Registro de Inyecciones**.

## 20.2 Alcance de pruebas

- **Pruebas funcionales manuales / Feature Laravel:** rutas, permisos, validaciones Livewire, transacciones en PostgreSQL.
- **Pruebas de integración Etapa 1 ↔ Etapa 2:** resolución de pacientes y especialistas con token válido, token expirado (`401`) y servicio NestJS caído.
- **Validación de exportación Excel:** estructura de 32 columnas (`A..AF`), rotaciones, bordes, logo institucional y mapeo de tipos de asegurado.

## 20.3 Criterios de entrada y salida

- **Entrada:** Base de datos PostgreSQL con esquema `enfermeria` poblado (incluyendo `via_parenteral`), `consulta_externa.receta` y `farmacia.medicamento` con datos de prueba, y servidor NestJS en ejecución.
- **Salida:** 100% de los casos críticos (`CP-01` a `CP-11`) ejecutados sin errores 500 ni inconsistencias transaccionales.
