# Nando's Art

Galería de arte de Fernando Delgado: muestra las obras por técnica y tema, cada una con su ficha, y tiene formularios de contacto, de inscripción a las clases y para el sorteo mensual, que mandan un email al artista.

Hecha con Laravel 13, Tailwind CSS 4 y Vite. **No usa base de datos ni cuentas de usuario**: las obras y los textos están en ficheros del repo.

## Instalación

Requisitos: PHP 8.4.1+, Composer y Node 22.12+. La extensión GD con WebP solo hace falta para generar miniaturas.

```bash
composer install
npm ci
cp .env.example .env
php artisan key:generate
npm run build      # o `composer run dev` mientras desarrollas
```

Los estilos no vienen de un CDN: si no se ejecuta `npm run build` (o `npm run dev`), las páginas fallan porque no encuentran `public/build/manifest.json`.

## Cambiar las obras y los textos

Todo está en `resources/contenido/`:

- **`obras.php`**: la lista de obras (título, descripción, técnica, tema, medidas, año, precio, vendida, destacada y fotos). Salen en la galería en el mismo orden. Las destacadas (como mucho 6) salen en la portada. Al principio del fichero se explica cada campo.
- **`paginas.php`**: las páginas de texto. Cada bloque es una página con su propia dirección (`'sobre-mi'` → `/sobre-mi`) que sale sola en el menú, el pie y el sitemap. Para añadir una basta con copiar un bloque y cambiarle el nombre. «Contacto» lleva además email, teléfono, Instagram y ubicación, y el primer párrafo de «Sobre mí» sale en la portada.
- **`talleres.php`**: el carrusel «Talleres y clases» de la portada. Con `'hasta' => '2027-01-23'` un taller deja de salir solo cuando pasa la fecha, y con `'inscripcion' => true` se puede elegir en el formulario de `/clases`.
- **`sorteo.php`**: el sorteo mensual de `/sorteo`: qué obra se sortea cada mes y las bases. Cada sorteo se cierra solo el último día de su mes.

Las fotos de las obras van en `public/obras/`, las de los talleres en `public/images/talleres/` y la de «Sobre mí» en `public/images/`.

Para añadir una técnica o un tema nuevos (además de usarlos en `obras.php`) se añade un caso en `app/Enums/Tecnica.php` o `app/Enums/Tema.php`: los filtros de la galería y la API salen de ahí.

Después de tocar estos ficheros, `php artisan test` comprueba que todo está bien escrito (que las técnicas existen, que las fotos están, que no hay dos obras con el mismo slug…).

### Miniaturas

```bash
php artisan obras:miniaturas
```

Crea versiones WebP de 400, 800 y 1600 px de cada foto en `public/obras/miniaturas/`, para que el móvil descargue la pequeña. Es opcional: sin miniaturas se usa la foto tal cual.

## Cómo está organizado el código

| Dónde | Qué hay |
| --- | --- |
| `resources/contenido/` | Los datos: obras, páginas y talleres (ver arriba). |
| `app/Galeria/` | Las clases que leen esos datos y los comprueban: `Catalogo` y `Obra` (obras), `Pagina`, `Taller`, `Sorteo`, `Menu` y `Contenido` (lee los ficheros). |
| `app/Enums/` | Las técnicas y los temas, con sus nombres y colores. |
| `app/Http/Controllers/` | Un controlador por página: portada, galería (y su API), ficha de obra, páginas de texto, contacto, clases, sorteo, sitemap y frase del día. |
| `resources/views/` | Las plantillas Blade. `paginas/texto.blade.php` sirve para cualquier página que no tenga la suya. |
| `resources/js/galeria/` | La galería en arquitectura MVI: intents → reducer → estado → vista, y los efectos que piden las obras a `/api/obras`. |
| `resources/js/` | El resto del JS: menú, carrusel de talleres, visor, Gmail y frase del día. |

La galería y su API usan los mismos parámetros en la URL (`?estilo=oleo&categoria=retrato&q=gato`), así que un filtro se puede compartir y la API se puede probar en el navegador. El navegador guarda la respuesta de la API cinco minutos y el sitemap una hora.

## Formularios: contacto, clases y sorteo

Cada mensaje, inscripción o participación llega por email a `CONTACTO_EMAIL` (o, si está vacío, al email de `paginas.php`), con «Responder» apuntando a quien escribió. No se guarda nada. Se envía en el momento, sin colas: si el correo falla, la persona ve un aviso y no pierde lo que escribió. Los participantes del sorteo son los correos del mes: se encuentran buscando su asunto, «Sorteo enero 2027».

Para que se envíe de verdad hay que poner los datos SMTP en `.env`. Con `MAIL_MAILER=log` (lo que viene por defecto) los mensajes solo se escriben en `storage/logs/laravel.log`, que viene bien para probar en local.

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.tu-proveedor.com
MAIL_PORT=587
MAIL_USERNAME=…
MAIL_PASSWORD=…
MAIL_FROM_ADDRESS="web@tu-dominio.com"
CONTACTO_EMAIL=info@fernandodelgadoart.com
```

Hay un límite de 3 mensajes por minuto y 10 por hora desde la misma IP, y un campo oculto que solo rellenan los bots.

## Tests y pruebas

**Tests** (carpeta `tests/`): comprueban cada pieza por separado, en segundos.

```bash
php artisan test   # PHP: páginas, API, contenido, formulario y frase del día
npm test           # JavaScript: galería, carrusel, menú, visor, Gmail y frase del día
```

**Pruebas** (carpeta `pruebas/`): abren la web en un navegador de verdad, en tamaño de ordenador y de móvil, y la recorren como un visitante: menú, talleres, filtros, visor y formulario.

```bash
npx playwright install chromium   # solo la primera vez
npm run build
npm run pruebas
npm run pruebas:informe           # abre el informe, con capturas de lo que falle
```

Arrancan su propia web en el puerto 8123 y no mandan ningún correo. Para probar una que ya está en marcha se pone su dirección en `PRUEBAS_URL`; en ese caso se salta el envío del formulario.

GitHub ejecuta los tests y las pruebas en cada pull request.

## Despliegue en producción

En el `.env` del servidor: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://…`, `MAIL_*` y `CONTACTO_EMAIL`. `APP_URL` tiene que ser el dominio real: la web solo responde a ese dominio (con o sin `www`), y a cualquier otro le da un error 400. La sesión (que solo usa el formulario) y la caché van en ficheros de `storage/`, así que esa carpeta tiene que poder escribirse.

En cada despliegue, `./deploy.sh` desde la carpeta del proyecto. Hace estos pasos y, si alguno falla, se para y vuelve a poner la web en marcha:

```bash
php artisan down
git pull
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan optimize               # cachea config, rutas (una por página de paginas.php), vistas y eventos
php artisan up
```

Ya no hace falta `migrate`, ni el worker de colas, ni el cron de Laravel.
