# SystemForms

Plataforma de encuestas anónimas tipo Google Forms, diseñada con foco en **simplicidad**, **seguridad**, **privacidad** y **bajo costo de operación**. Construida con **Laravel 11 + Inertia/Vue 3** y desplegada en **Laravel Cloud** con **PostgreSQL serverless**.

Creada por **David Agudelo Valencia** · [LinkedIn](https://www.linkedin.com/in/david-agudelo-valencia/)

---

## Características principales

- **Gestión privada por usuario:** crear, editar, publicar, cerrar, duplicar y eliminar encuestas. Cada creador solo ve y administra sus propios datos (`SurveyFormPolicy`).
- **7 tipos de pregunta:** texto corto, párrafo, opción única, casillas, lista desplegable, escala y fecha (obligatorias u opcionales).
- **Respuestas anónimas sin cuenta:** acceso mediante token público difícil de adivinar (`/f/{token}`).
- **Anti-bot sin terceros:** campo honeypot oculto, tiempo mínimo de llenado firmado (`Crypt`), `RateLimiter` por IP/token y límite de tamaño de payload.
- **Anti-duplicados sin datos personales:** `submission_hash` HMAC único por `(survey_id, submission_hash)`.
- **Caducidad y borrado automático:** al vencer, la encuesta deja de aceptar respuestas; el creador dispone de **7 días de gracia** para consultar y exportar resultados antes de su eliminación automática (`surveys:purge-expired`).
- **Resultados y exportación:** resumen precalculado (`summary_json`) en 1 lectura, respuestas individuales paginadas y exportación CSV en streaming con protección contra *CSV injection*.
- **Bilingüe ES / EN:** español por defecto (`APP_LOCALE=es`) con selector en vivo (`/locale/{locale}`).
- **Identidad visual:** estilo industrial minimalista/brutalista basado en `DESING.md` (`#E6E6E6`, `#FA4A28`, `#111111`, `#4A4A4A`), con páginas personalizadas de inicio, panel, formulario público, login/registro, páginas legales y error `404`. Icono de marca propio (`favicon.ico`, `favicon.svg`, `apple-touch-icon.png`, `icon-192/512.png`, `site.webmanifest`).
- **Cumplimiento legal:** páginas bilingües de Términos y Condiciones (`/terminos`), Política de Privacidad (`/privacidad`), Política de Cookies (`/cookies`) y Aviso Legal (`/aviso-legal`), con aceptación obligatoria de términos en el registro (`users.terms_accepted_at`).

---

## Stack tecnológico

- **Backend:** PHP 8.2+, Laravel 11, Laravel Jetstream 5 (Fortify), Inertia.js Laravel 2, Ziggy 2.
- **Frontend:** Vue 3, Inertia.js Vue 3 (`@inertiajs/vue3`), Vite 6, Tailwind CSS 3, Axios.
- **Base de datos:** PostgreSQL serverless en producción (Laravel Cloud); SQLite con `journal_mode=WAL`, `busy_timeout=5000`, `synchronous=NORMAL` y `foreign_key_constraints=true` para desarrollo local y pruebas en memoria.
- **Caché:** `CACHE_STORE` para encuestas publicadas con invalidación inmediata al editar, publicar, cerrar o eliminar.

---

## Modelo de datos optimizado

En lugar de almacenar una fila por cada pregunta respondida, cada envío se guarda en una sola fila JSON:

- `users`: creadores registrados (autenticación estándar de Jetstream/Fortify).
- `surveys`: `user_id`, `public_token` (unique), `title`, `description`, `status` (`draft`, `published`, `closed`, `expired`), `questions_json`, `summary_json` (contadores precalculados), `responses_count`, `expires_at`, `delete_at`, `closed_at`.
- `survey_responses`: `survey_id`, `submission_hash` (unique por encuesta), `answers_json`, `created_at` (sin `updated_at`).

---

## Límites centralizados (`config/survey.php`)

Todos los límites se definen en un único archivo y se validan en el servidor:

| Límite | Valor |
|---|---|
| Encuestas activas por usuario | `10` |
| Preguntas por encuesta | `30` |
| Opciones por pregunta | `10` |
| Respuestas por encuesta | `500` |
| Texto corto | `200` caracteres |
| Párrafo | `1,000` caracteres |
| Vigencia máxima | `30` días |
| Periodo de gracia | `7` días |
| Tamaño máximo por envío | `32 KB` |

---

## Instalación y ejecución local

```bash
cp .env.example .env
composer install
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm install
npm run build
php artisan serve
```

> **Nota para PHP 8.5+:** si `composer.lock` reporta restricción de versión en `nette/schema` o `nette/utils`, usa `composer install --ignore-platform-req=php`.

---

## Publicidad (Google AdSense) y SEO

El script de AdSense (`ca-pub-7366381665411002`) se carga en todas las páginas desde `resources/views/app.blade.php`, junto con `ads.txt`, la meta de verificación y el bloque `meta name="google-adsense-account"`.

Los anuncios manuales son discretos: van en flujo normal, etiquetados como **PUBLICIDAD**, fuera del contenido principal en la portada y debajo del formulario en las encuestas públicas; nunca cubren preguntas ni botones. Para activarlos hay que crear dos bloques de anuncios de display en AdSense y definir sus IDs:

```dotenv
ADSENSE_CLIENT=ca-pub-7366381665411002
ADSENSE_SLOT_HOME=          # bloque responsive horizontal de la portada
ADSENSE_SLOT_SURVEY=        # bloque responsive horizontal de las encuestas públicas
```

Si un slot queda vacío, su espacio no se renderiza (no deja huecos vacíos). En el panel de AdSense conviene dejar **Auto ads** desactivado o configurado en modo discreto para que no aparezcan anuncios fijos o superpuestos sobre la encuesta.

SEO: cada ruta pública envía título, descripción, keywords, canonical, Open Graph/Twitter y JSON-LD desde el servidor (`HandleInertiaRequests::seoFor()`); la imagen social es `public/og-systemforms.png`. Los buscadores reciben `/sitemap.xml` (portada y páginas legales) y `public/robots.txt`. Las vistas privadas y las encuestas públicas (`/f/{token}`) se marcan `noindex` para no exponer enlaces ni respuestas en buscadores.

---

## Cron en producción

El comando `surveys:purge-expired` está programado cada hora en `routes/console.php`. En Laravel Cloud basta con activar el **Scheduler** en la instancia de la aplicación; Cloud lee `schedule:list` en el deploy y despierta la app solo cuando la tarea está programada. En un servidor propio, usa:

```cron
* * * * * cd /ruta/al/proyecto && php artisan schedule:run >> /dev/null 2>&1
```

---

## Pruebas

```bash
php artisan test --filter=SurveyPlatformTest
```

Las pruebas usan SQLite en memoria (`:memory:`) configurado en `phpunit.xml` y verifican aislamiento entre usuarios, límite de encuestas activas, envío anónimo, bloqueo de duplicados, honeypot y purga automática.

---

## Licencia

MIT
