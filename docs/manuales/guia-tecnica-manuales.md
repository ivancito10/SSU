# Guía Técnica — Módulo Administración: Manuales del Sistema (PDF)

Documentación de respaldo técnico para explicar cómo funciona el módulo `ManualesFile` en `SIGHOV2_dev`: conexión vista–backend con **Livewire 3 + PowerGrid**, integración con el **servidor FTP** y detalle del **CRUD** sobre PostgreSQL (`administracion.manuales`).

---

## 1. Mapa de archivos del módulo

| Capa | Archivo | Responsabilidad |
|---|---|---|
| **Rutas Web** | `routes/administracion/admin.php` | Define `/admin/manuales/index`, `/admin/manuales/ver/{id}` y `/admin/manuales/descargar/{id}` (todas con middleware `auth`). |
| **Vista Contenedora** | `resources/views/Administracion/ManualesFile/index.blade.php` | Extiende `principal` (AdminLTE) y monta `@livewire('administracion.manuales-file.manuales-main')`. |
| **Componente Principal** | `app/Livewire/Administracion/ManualesFile/ManualesMain.php` | Orquesta la pantalla, carga el detalle para el modal *Ver* y ejecuta el cambio de estado (habilitar/deshabilitar). |
| **Tabla (PowerGrid)** | `app/Livewire/Administracion/ManualesFile/ManualesTable.php` | Lista, busca, ordena, pagina y renderiza los botones de acción (`Ver`, `Descargar`, `Habilitar/Deshabilitar`). |
| **Registro (Modal)** | `app/Livewire/Administracion/ManualesFile/ManualesRegister.php` | Valida el formulario, sube el PDF al FTP y guarda el registro en PostgreSQL dentro de una transacción. |
| **Controlador HTTP** | `app/Http/Controllers/Administracion/ManualController.php` | Sirve el PDF en línea (`ver`) o como descarga (`descargar`) haciendo *streaming* directo desde el FTP. |
| **Modelo Eloquent** | `app/Models/Administracion/Manual.php` | Mapea `administracion.manuales`, define `MODULOS`, relaciones `usuarioCreador` / `usuarioEditor` y accessor `tamano_formateado`. |
| **Vistas Blade** | `resources/views/livewire/Administracion/manuales-file/` | `manuales-main.blade.php`, `manuales-register.blade.php`, `modalRegistrarManual.blade.php`, `modalVerManual.blade.php`. |
| **Configuración FTP** | `config/filesystems.php` y `.env` | Define el disco `'ftp'` (`FTP_HOST`, `FTP_USERNAME`, `FTP_PASSWORD`). |

---

## 2. Cómo se conecta la vista con el backend en Livewire

El módulo usa **Livewire 3** (`livewire/livewire` v3.4.12) junto con **PowerGrid** (`v5.6.3`). No hay APIs REST intermedias para el CRUD: Livewire sincroniza el estado entre el navegador y PHP automáticamente vía `/livewire/update`.

### 2.1 Jerarquía de componentes en pantalla

```text
index.blade.php
 └── @livewire('administracion.manuales-file.manuales-main')          [ManualesMain]
      ├── @livewire('administracion.manuales-file.manuales-table')   [ManualesTable - PowerGrid]
      ├── modalRegistrarManual.blade.php
      │    └── @livewire('administracion.manuales-file.manuales-register') [ManualesRegister]
      └── modalVerManual.blade.php (usa $detalleManual de ManualesMain)
```

### 2.2 Flujo de comunicación Vista ↔ Backend

1. **Enlace de datos (`wire:model`):**
   - En `manuales-register.blade.php`, los inputs (`modulo`, `version`, `titulo`, `descripcion`, `archivo_pdf`) están enlazados con `wire:model` a propiedades públicas de `ManualesRegister.php`.
   - Para el PDF, `ManualesRegister` usa el trait `WithFileUploads`: apenas el usuario elige el `.pdf`, Livewire lo sube temporalmente por AJAX a `storage/app/livewire-tmp/` (disco `local`, límite configurado en `config/livewire.php`), permitiendo mostrar el nombre y tamaño antes de guardar.

2. **Acciones directas (`wire:click`):**
   - `CANCELAR` llama a `wire:click="cancelar_registro_manual"` en `ManualesRegister`.
   - `GUARDAR` llama a `wire:click="guardar_manual"` con `wire:loading.attr="disabled"` para evitar doble envío mientras sube al FTP.

3. **Comunicación entre componentes por eventos (`$dispatch` y `#[On(...)]`):**
   - **Tabla → Principal:** En `ManualesTable::actions()`, los botones `Ver` y `Habilitar/Deshabilitar` emiten `->dispatch('ver_manual', ['id' => $row->id])` y `->dispatch('cambiar_estado_manual', ['id' => $row->id])`.
   - `ManualesMain.php` escucha esos eventos con atributos PHP 8 `#[On('ver_manual')]` y `#[On('cambiar_estado_manual')]`.
   - **Backend → Navegador (JS / SweetAlert2 / Modales Bootstrap):**
     - `ManualesMain` dispara `$this->dispatch('modalVerManual')` → el `<script>` en `modalVerManual.blade.php` abre `$('#modalVerManual').modal('show')`.
     - Para cambiar estado, `ManualesMain` dispara `deshabilitar_manual` o `habilitar_manual` → `manuales-main.blade.php` muestra la confirmación con **SweetAlert2**; si el usuario confirma, JS ejecuta `Livewire.dispatch('confirmar_estado_manual')` de vuelta a `ManualesMain::confirmar_estado_manual()`.
   - **Refresco automático de la tabla:** Al guardar o cambiar estado, se emite `$this->dispatch('pg:eventRefresh-ManualesTable')` y PowerGrid recarga solo la tabla sin recargar toda la página.

4. **Por qué *Ver PDF* (iframe) y *Descargar* usan `ManualController` y no Livewire:**
   - Livewire solo intercambia JSON/HTML; no sirve streams binarios para incrustar en un `<iframe>`.
   - Por eso `ManualesTable` genera el botón verde **Descargar** como un `<a href="/admin/manuales/descargar/{id}" target="_blank">` (usando `->route(...)->target('_blank')` en PowerGrid), y `modalVerManual.blade.php` carga `<iframe src="/admin/manuales/ver/{id}">`.

---

## 3. Cómo se hace la conexión con el servidor FTP

### 3.1 Configuración (`config/filesystems.php` y `.env`)

En `config/filesystems.php`, el disco `'ftp'` está configurado así:

```php
'ftp' => [
    'driver'   => 'ftp',
    'host'     => env('FTP_HOST'),
    'username' => env('FTP_USERNAME'),
    'password' => env('FTP_PASSWORD'),
    'root'     => '/',
    'ssl'      => false,
],
```

Y toma sus credenciales de `.env` (`FTP_HOST`, `FTP_USERNAME`, `FTP_PASSWORD`). Laravel utiliza internamente `league/flysystem-ftp` a través de `Storage::disk('ftp')`.

### 3.2 Subida segura de archivos (`ManualesRegister::guardar_manual`)

1. Se inicia una transacción en PostgreSQL (`DB::transaction(...)`).
2. Primero se crea el registro en `administracion.manuales` para obtener su `id` autoincremental único.
3. Se construye una ruta limpia y libre de colisiones usando `Str::slug()`:
   - Carpeta: `Administracion/Manuales/<slug_modulo>` (ej. `Administracion/Manuales/afiliacion`)
   - Archivo: `<id>_<slug_titulo>.pdf` (ej. `2_ppmanual.pdf`)
4. Se sube el archivo con:
   ```php
   Storage::disk('ftp')->putFileAs($carpetaFtp, $this->archivo_pdf, $nombreArchivo);
   ```
5. Se actualiza el registro con `nombre_archivo`, `ruta_ftp` y `tamano_bytes`.
6. **Manejo de fallos (consistencia BD ↔ FTP):**
   - Si falla la subida al FTP, la excepción hace **rollback automático** en PostgreSQL (no queda un registro huérfano sin PDF).
   - Si el archivo ya se subió pero falla el `update` posterior en BD, el bloque `catch` ejecuta `Storage::disk('ftp')->delete($rutaSubida)` para no dejar basura en el FTP.

### 3.3 Lectura y descarga por streaming (`ManualController`)

Tanto `ver(int $id)` como `descargar(int $id)`:
1. Buscan el registro con `Manual::findOrFail($id)`.
2. Verifican en el FTP con `$disk->exists($manual->ruta_ftp)`.
3. Abren un flujo de lectura con `$stream = $disk->readStream($manual->ruta_ftp)`.
4. Envían los bytes directamente al navegador con `fpassthru($stream)` dentro de `response()->stream(...)` (`Content-Disposition: inline` para vista previa en `<iframe>`) o `response()->streamDownload(...)` (para descarga directa).
   - **Ventaja clave:** No carga el PDF completo (hasta 100 MB) en la memoria RAM de PHP ni lo convierte a Base64.

---

## 4. Cómo está implementado el CRUD

**Tabla en PostgreSQL:** `administracion.manuales` (modelo `App\Models\Administracion\Manual`).

| Operación | Dónde está | Cómo funciona |
|---|---|---|
| **Create (Crear)** | `ManualesRegister::guardar_manual()` | Valida `modulo` (lista cerrada `Manual::MODULOS`), `titulo` (3–180 chars), `version`, `descripcion` (opcional) y `archivo_pdf` (`file\|mimes:pdf\|max:102400` = 100 MB). Inserta en BD, sube al FTP dentro de `DB::transaction`, resetea formulario, cierra modal y refresca PowerGrid. |
| **Read (Listar)** | `ManualesTable::datasource()` | Consulta `Manual::query()->latest('id')`. Muestra `#`, `MÓDULO` (badge), `TÍTULO`, `VERSIÓN`, `ARCHIVO PDF` (nombre + tamaño formateado), `ESTADO` (ícono verde/rojo) y `OPCIONES`. Permite buscar por módulo, título, versión o nombre de archivo y ordenar columnas. |
| **Read (Ver / Descargar)** | `ManualesMain::ver_manual()` + `ManualController` | Carga `Manual::with(['usuarioCreador', 'usuarioEditor'])->find($id)`, arma las URLs de `ver` y `descargar`, y abre `modalVerManual` con metadatos, auditoría (`REGISTRADO POR` / `MODIFICADO POR`) y vista previa `<iframe>`. |
| **Update (Estado)** | `ManualesMain::cambiar_estado_manual()` y `confirmar_estado_manual()` | Alterna `estado` (`true` ↔ `false`) y registra `id_user_updated = auth()->id()`. Las filas inactivas se pintan en rojo claro (`Rule::rows()` en `ManualesTable`). |
| **Delete (Baja lógica)** | Mismo flujo de estado | **No hay `DELETE` físico** en BD ni borrado del PDF en el FTP al deshabilitar, preservando historial y auditoría. |

> **Nota sobre edición de datos:** Actualmente el módulo implementa **Creación**, **Lectura/Vista previa/Descarga** y **Habilitación/Deshabilitación lógica**. No incluye un formulario para editar título/versión o reemplazar el archivo PDF de un registro ya creado (si se necesitara, se agregaría un método `editar_manual` siguiendo el mismo patrón de `ManualesRegister`).

---

## 5. Posibles preguntas del jefe y cómo responderlas

1. **¿Qué pasa si se cae el FTP o falla la subida a mitad del registro?**
   > Todo el alta corre dentro de `DB::transaction`. Si el FTP falla, la transacción hace rollback y no queda registro en la base de datos. Si el FTP subió el archivo pero falló la BD después, el `catch` borra el archivo del FTP para mantener ambos sincronizados.

2. **¿Los PDFs pesados (ej. 15–100 MB) consumen mucha memoria del servidor?**
   > No al visualizar ni al descargar, porque `ManualController` usa `readStream()` + `fpassthru()` (transmisión por flujo directo desde el FTP al navegador, sin cargar el archivo completo en RAM ni en Base64).

3. **¿Cualquiera puede ver o descargar un manual conociendo la URL `/admin/manuales/descargar/2`?**
   > Las rutas en `routes/administracion/admin.php` tienen el middleware `['auth']`, por lo que exigen sesión iniciada. *(Opcionalmente se puede añadir un middleware de permiso `can:...` si se quiere restringir por rol específico).*

4. **¿Por qué los manuales deshabilitados siguen apareciendo en la tabla?**
   > Porque se usa **baja lógica** (`estado = false`), se resaltan en rojo y se mantiene la trazabilidad de quién lo creó y quién lo deshabilitó (`id_user_created`, `id_user_updated`).

5. **¿Dónde quedan guardados físicamente los archivos?**
   > En el servidor FTP configurado en `.env` (`FTP_HOST`), dentro de `/Administracion/Manuales/<modulo>/<id>_<titulo>.pdf`. En el servidor web de Laravel solo pasan temporalmente por `storage/app/livewire-tmp/` durante la selección del archivo antes de guardar.

6. **¿Por qué el botón de Descargar en PowerGrid no usa `dispatch` como Ver o Deshabilitar?**
   > Porque Livewire responde por AJAX/JSON y no es ideal para descargas directas en pestaña nueva; en `ManualesTable.php` el botón `descargar` encadena `->route('administracion.manuales.descargar', ['id' => $row->id])->target('_blank')` **antes** de `->tooltip(...)` para que PowerGrid lo renderice como un enlace `<a>` y no como `<button>`.

7. **¿Por qué al subir un PDF con el mismo título no se sobrescribe el anterior?**
   > Porque el nombre físico del archivo incluye el `id` único del registro como prefijo (`<id>_<slug_titulo>.pdf`), por ejemplo `1_manual.pdf` y `2_manual.pdf`.
