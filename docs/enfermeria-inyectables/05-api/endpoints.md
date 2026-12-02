# 18. Rutas Web y Endpoints Consumidos

## 18.1 Rutas Web Laravel (`routes/enfermeria/enfermeria.php`)

| Método | URI | Nombre de ruta | Middlewares | Vista / Componente |
|---|---|---|---|---|
| `GET` | `/enfermeria/inyectables/index` | `enfermeria.inyectables.index` | `auth`, `verified` | `Enfermeria.Inyectables.index` → `InyectablesMain` |
| `GET` | `/enfermeria/inyectables/create` | `enfermeria.inyectables.create` | `auth` | `Enfermeria.Inyectables.create` → `InyectablesRegister` |
| `GET` | `/enfermeria/inyectables/edit/{id}` | `enfermeria.inyectables.edit` | `auth` | `Enfermeria.Inyectables.create` (`['id' => $id]`) → `InyectablesRegister` |

## 18.2 Endpoints NestJS consumidos (`EnfermeriaNestService`)

Base URL configurada en `services.nestjs.url` (por defecto `http://localhost:3000/api`), autenticados con `Authorization: Bearer {session('nest_access_token')}`.

| Método | Endpoint | Parámetros | Uso en el módulo | Timeout |
|---|---|---|---|---|
| `GET` | `/api/pacientes/{idPersona}` | Path `idPersona` | Resolver nombre, CI, matrícula, sexo y tipo de asegurado en tabla, modal Ver, edición y Excel | `5s` |
| `GET` | `/api/pacientes` | `q`, `page`, `limit` | Búsqueda en `InyectablesTable` (`limit=50`) y modal de pacientes en `InyectablesRegister` | `5s` |
| `GET` | `/api/especialistas` | `buscar`, `pagina`, `limite` | Autocompletado de médico solicitante en modo `MANUAL` | `10s` |
| `GET` | `/api/especialistas/{idEspecialista}` | Path `idEspecialista` | Resolver nombre de médico en `exportarExcel()` y edición | `5s` |
| `GET` | `/api/s1/plataforma/listar_especialistas_habilitados` | — | Listado auxiliar de especialistas habilitados | `5s` |

### Manejo de errores de autenticación con NestJS
Si cualquier petición responde **HTTP `401`**, `EnfermeriaNestService` ejecuta `session()->forget('nest_access_token')` y retorna `null` / `[]`, permitiendo que la UI continúe con etiquetas de respaldo (`PACIENTE #<id>`, `S/C`, `S/M`).
