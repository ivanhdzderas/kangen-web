# Kangen Water® Tepic

Página informativa de máquinas Kangen con panel para administrar videos, promociones, máquinas y datos de contacto. CodeIgniter 4.7 + MySQL (`kangen_web`).

- Página: `http://kangen.test/`
- Panel: `http://kangen.test/admin` (usuario `admin`)

## Instalación

```bash
composer install
php spark migrate
php spark db:seed InicialSeeder   # imprime la contraseña inicial del admin
```

## Estructura

- `app/Controllers/Home.php`: portada y formulario de contacto (guarda el contacto y redirige a `wa.me`).
- `app/Controllers/Admin/Crud.php`: CRUD genérico; `Videos`, `Promociones` y `Maquinas` solo definen campos y columnas. Vistas en `app/Views/admin/crud/`.
- `app/Helpers/kangen_helper.php`: `video_embed()` (YouTube/Facebook → iframe), `wa_link()` (agrega lada 52), `tel_bonito()`, `img_url()`.
- Configuración clave/valor en la tabla `configuracion` (WhatsApp, textos de portada, redes, logo).
- Imágenes subidas en `public/uploads/` (máquinas, promos, logo).

## Para producción

- `.env`: `CI_ENVIRONMENT = production`, `app.baseURL` con el dominio real (https) y credenciales de BD.
- Apuntar el dominio a la carpeta `public/`.
- `writable/` y `public/uploads/` con permisos de escritura.
