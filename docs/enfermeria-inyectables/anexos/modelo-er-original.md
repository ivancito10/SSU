# Anexo — Referencia de Esquema y Fuentes

## Fuentes de verdad utilizadas en esta versión

1. **Código fuente Laravel / Livewire (`Sighov2_etapa2_nuevo`):**
   - `routes/enfermeria/enfermeria.php`
   - `app/Models/Enfermeria/*.php`
   - `app/Livewire/Enfermeria/Inyectables/*.php`
   - `app/Exports/Enfermeria/InyeccionesExport.php`
   - `app/Services/EnfermeriaNestService.php`
   - `resources/views/Enfermeria/Inyectables/*.blade.php`
   - `resources/views/livewire/enfermeria/inyectables/*.blade.php`

## Pendiente de base de datos (para completar diccionario exacto)

Para sustituir los tipos inferidos en `03-diseno/diccionario-datos.md` por el DDL exacto de producción, ejecutar en PostgreSQL:

```bash
pg_dump -U <usuario> -d <base_datos> --schema-only -n enfermeria -f docs/enfermeria-inyectables/anexos/esquema-enfermeria.sql
```

Y opcionalmente exportar el catálogo actual de vías parenterales:

```sql
SELECT id, codigo, nombre, estado FROM enfermeria.via_parenteral ORDER BY id;
```
