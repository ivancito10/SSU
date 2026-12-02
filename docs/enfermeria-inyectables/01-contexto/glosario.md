# 3. Glosario

| Término | Definición |
|---|---|
| **SIGHO v2** | Sistema Integrado de Gestión Hospitalaria del Seguro Social Universitario (SSU) La Paz. |
| **Etapa 1 (NestJS)** | Backend de servicios centrales (`server/`) que expone pacientes, especialistas y plataforma vía API REST con JWT. |
| **Etapa 2 (Laravel)** | Aplicación web monolítica (`Sighov2_etapa2_nuevo`) donde operan los módulos asistenciales como Consulta Externa, Farmacia y Enfermería. |
| **Receta del Sistema** | Prescripción registrada previamente en `consulta_externa.receta` con sus ítems en `consulta_externa.receta_medicamento`. |
| **Receta Manual** | Prescripción física externa o de contingencia ingresada manualmente por enfermería en `enfermeria.receta_manual`. |
| **Vía Parenteral** | Ruta de administración del medicamento inyectable (`IM`: Intramuscular, `IV`: Intravenosa, `SC`: Subcutánea, `VENOCLISIS`), catalogada en `enfermeria.via_parenteral`. |
| **Tipo de Asegurado** | Clasificación del paciente en Etapa 1 mapeada en el reporte Excel a: `ACTIVOS A` (titular), `ACTIVOS B` (beneficiario), `RENTISTA A`, `RENTISTA B`, `SSUE` (seguro estudiantil, `idTipo = 11`) e `INTERIOR` (`idTipo` 9 o 10). |
| **Procedimiento Complementario** | Actividad de enfermería registrada junto con la inyección en `enfermeria.registro_inyeccion_procedimiento` (curación plana/infectada, oxigenoterapia, retiro de puntos, prueba de sensibilidad, sangría, signos vitales, tx. v.o., orientación en salud, vendajes, nebulización, otros). |
| **PowerGrid** | Librería Livewire (`livewire-powergrid`) usada para renderizar el listado interactivo `InyectablesTable`. |
