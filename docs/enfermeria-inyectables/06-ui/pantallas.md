# 19. Pantallas y Matriz de Permisos (UI)

## 19.1 Inventario de vistas y componentes

| Pantalla / Modal | Archivo | Propósito |
|---|---|---|
| Vista principal | `resources/views/Enfermeria/Inyectables/index.blade.php` | Verifica `@can('menu.enfermeria')`, renderiza `inyectables-main` y muestra alertas SweetAlert2 tras redirección (`InyeccionRegistrada`, `InyeccionActualizada`, `InyeccionCancelada`). |
| Contenedor principal | `resources/views/livewire/enfermeria/inyectables/inyectables-main.blade.php` | Barra superior con botones **REPORTE EXCEL** y **REGISTRAR**, grilla `InyectablesTable`, modales y listeners JS. |
| Grilla PowerGrid | `app/Livewire/Enfermeria/Inyectables/InyectablesTable.php` | Columnas: `#`, `NOMBRE PACIENTE`, `C.I.`, `MATRÍCULA`, `# RECETA`, `ESTADO`, `OPCIONES` (`Ver`, `Editar`, `Anular`/`Habilitar`). |
| Modal Detalle | `resources/views/livewire/enfermeria/inyectables/modalVerInyeccion.blade.php` | Muestra datos del paciente, estado, # receta, tabla de medicamentos/vías, badges de procedimientos y bloque de auditoría. |
| Modal Reporte Excel | `resources/views/livewire/enfermeria/inyectables/modalReporteExcel.blade.php` | Filtros `FECHA DESDE`, `FECHA HASTA` y `ESTADO` (`TODOS`, `ACTIVOS`, `ANULADOS`) con indicador de carga. |
| Vista Crear / Editar | `resources/views/Enfermeria/Inyectables/create.blade.php` | Monta `InyectablesRegister` con parámetro opcional `$id`. |
| Formulario Registro/Edición | `resources/views/livewire/enfermeria/inyectables/inyectables-register.blade.php` | Selector `SISTEMA`/`MANUAL`, buscador de receta o modales de paciente/especialista/medicamento, tabla temporal y checklist de procedimientos. |

## 19.2 Matriz Permiso – Pantalla

| Pantalla / Acción | Usuario sin `menu.enfermeria` | Usuario con `menu.enfermeria` |
|---|---|---|
| `enfermeria.inyectables.index` | Mensaje `"No tienes permisos para acceder a esta sección."` | Acceso completo a tabla, Ver, Editar, Anular/Habilitar y Excel |
| `enfermeria.inyectables.create` | **Accesible por URL directa** *(ver hallazgo `S-01`)* | Acceso completo |
| `enfermeria.inyectables.edit/{id}` | **Accesible por URL directa** *(ver hallazgo `S-01`)* | Acceso completo |
