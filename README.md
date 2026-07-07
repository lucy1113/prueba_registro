# Generador de registros — línea de 92 caracteres

Aplicación Laravel para cargar `código de registro`, `asunto`, `CBU` y `legajo`,
y generar un archivo `.txt` de línea fija con formato:

```
Código(1) + espacios(22) + AsuntoCorto(32) + espacios(11) + CBU(22) + Legajo(4) = 92
```

Ejemplo:

```
Entrada:  Burgos , veronica vs mariscal - diaz - torres
Salida:   2                      BURGOS,V./MARISCAL-DIAZ-TORRSNNS           28301747500961438777776666
```

## 1. Instalación (desde cero)

Necesitás PHP 8.2+, Composer y PostgreSQL instalados en tu máquina/servidor.

```bash
composer create-project laravel/laravel registros-app
cd registros-app
```

## 2. Copiar los archivos de esta entrega

Copiá estos archivos dentro del proyecto recién creado, respetando las rutas
(pisan/crean los archivos correspondientes):

```
database/migrations/2026_07_07_000000_create_registros_table.php
app/Models/Registro.php
app/Services/RegistroFormatterService.php
app/Http/Requests/StoreRegistroRequest.php
app/Http/Controllers/RegistroController.php
routes/web.php                              (reemplaza el que trae Laravel por defecto)
resources/views/registros/create.blade.php
```

## 3. Configurar PostgreSQL

En el archivo `.env` del proyecto, configurá:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=registros_db
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_password
```

Creá la base de datos en Postgres (si todavía no existe):

```bash
createdb registros_db
```

## 4. Migrar y levantar el servidor

```bash
php artisan migrate
php artisan serve
```

Abrí `http://127.0.0.1:8000` en el navegador.

## 5. Uso

1. Completás el formulario (el código de registro ya viene con "2" cargado).
2. El asunto largo tiene que respetar el formato:
   `Apellido , Nombre vs Apellido1 - Apellido2 - Apellido3`
   (así el sistema puede armar el asunto corto automáticamente. Si el texto
   no tiene ese formato, se usa tal cual, en mayúsculas, como base).
3. Al guardar, se calcula el asunto corto (32 caracteres, con "SNNS" fijo al
   final) y la línea completa de 92 caracteres, y se guarda todo en la base
   (tanto el asunto largo original como el corto calculado).
4. Podés descargar el `.txt` de un registro puntual, o el `.txt` combinado
   con todos los registros guardados (un renglón de 92 caracteres por
   registro) con el botón "Descargar todos".

## Notas sobre las reglas de formato (por si hace falta ajustarlas)

Toda la lógica de armado está centralizada en un solo archivo:
`app/Services/RegistroFormatterService.php`. Ahí están, bien separadas,
las reglas que se usaron:

- **CBU**: se queda solo con los dígitos, se recorta/completa a 22
  caracteres (rellenando con ceros a la izquierda si vino más corto).
- **Legajo**: solo dígitos, siempre 4 caracteres (con ceros a la izquierda,
  ej. `45` → `0045`).
- **Código de registro**: 1 carácter, `2` por defecto si no se ingresa nada.
- **Asunto corto**: `APELLIDO,INICIAL./DEMANDADO1-DEMANDADO2-...`, recortado
  o completado con espacios a 28 caracteres, más el sufijo fijo `SNNS`
  (28 + 4 = 32). Si el asunto es muy largo, se corta (como en el ejemplo,
  donde "TORRES" quedó en "TORR").

Si en algún momento cambia alguna regla (por ejemplo el sufijo fijo, o cómo
se arma el asunto corto), solo hay que tocar ese archivo — el resto de la
aplicación no necesita cambios.
