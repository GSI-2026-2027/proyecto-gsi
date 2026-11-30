## 1. Contexto del Proyecto y Entorno Local (WampServer)

* **Proyecto:** Portal web institucional de la *Antigua, Ilustre y Fervorosa Hermandad de la Pura y Limpia Concepción de la Santísima Virgen María del Postigo del Aceite* (Sevilla — Hermandad de Gloria, salida procesional el 6 de diciembre).
* **Entorno activo:** WampServer en Windows (`C:\wamp64\www\proyecto-gsi\wordpress`), WordPress **7.1.4**, Tema **Astra** (gratuito) + **Spectra** + **FooGallery** + **Search & Filter** + **Download Monitor** + **WP Statistics** + **Yoast SEO** + **PublishPress Capabilities** + **WPS Hide Login** + **WP Fastest Cache** + plugin propio **`pyl-dinamico`**.
* **URLs locales actuales:**
  * Sitio público: `http://localhost/proyecto-gsi/wordpress/`
  * Acceso administrador (WPS Hide Login): `http://localhost/proyecto-gsi/wordpress/acceso-administradores/` *(si no responde, consultar con el usuario el slug exacto configurado)*
  * phpMyAdmin: `http://localhost/phpmyadmin5.2.3/`
* **Dominio futuro de producción (NO migrar todavía):** `https://www.puraylimpiadelpostigo.org`

---

## 2. Reglas de Seguridad Obligatorias (Guardrails)

1. **NO realizar migración a producción:** NO cambies `siteurl` ni `home`, NO modifiques `wp-config.php` para producción, NO crees VirtualHosts y NO ejecutes reemplazos hacia `puraylimpiadelpostigo.org`. El sitio debe seguir funcionando intacto en `http://localhost/proyecto-gsi/wordpress/` para la defensa académica.
2. **NO editar archivos del núcleo de WordPress, del tema Astra ni volcados `.sql` a mano:**
   * Todo cambio en páginas, bloques de Spectra, menús, widgets del footer, Personalizador (*CSS adicional*) y ajustes de plugins debe hacerse **a través de la interfaz de `wp-admin` usando `/browser`**.
   * El **único** archivo de código fuente que se puede editar directamente en VS Code (mostrando *diff* para aprobación del usuario) es el plugin propio: `wordpress/wp-content/plugins/pyl-dinamico/pyl-dinamico.php`.
3. **Backup obligatorio antes de modificar nada:** Antes de realizar cambios en `wp-admin`, solicita confirmación al usuario para comprobar que existe una copia de seguridad reciente de la base de datos (exportada vía phpMyAdmin o mediante `mysqldump` con aprobación explícita).
4. **Inicio de sesión manual:** Nunca pidas la contraseña en el chat. Abre la pantalla de login con `/browser`, pausa la ejecución y deja que el usuario inicie sesión manualmente como administrador.
5. **Evitar roturas de caché:** Si *WP Fastest Cache* está activo al terminar, limpia su caché y regenera assets en Spectra antes de ejecutar la validación final.

---

## 3. Tareas a Auditar y Completar Paso a Paso

### Fase 0 · Preparación y Acceso
1. Verifica que `http://localhost/proyecto-gsi/wordpress/` responde correctamente en el navegador (`/browser`).
2. Confirma con el usuario que ya tiene un backup `.sql` de la BD (o ofrece generarlo en una carpeta temporal fuera de `wordpress/` usando el binario `mysqldump` de WampServer).
3. Abre la URL de administración (`/acceso-administradores/`) en `/browser` y **pausa** para que el usuario inicie sesión manualmente.

---

### Fase 1 · Auditoría y Completado del Plugin Propio (`pyl-dinamico.php`)
Inspecciona `wordpress/wp-content/plugins/pyl-dinamico/pyl-dinamico.php` y asegúrate (proponiendo un *diff* limpio en VS Code si falta algo) de que contiene y tiene activos exactamente estos módulos:

1. **CPT `pyl_culto` («Cultos y Agenda»)** con metaboxes (`_pyl_culto_fecha`, `_pyl_culto_hora`, `_pyl_culto_lugar`, `_pyl_culto_desc`) y columnas en el listado admin.
2. **Shortcode `[pyl_calendario_cultos]`** (calendario mensual interactivo dinámico en *Cultos de Regla*).
3. **Shortcode `[pyl_index_cultos]`** (muestra los 3 cultos en la portada y enlaza usando `home_url()`).
4. **Sin uso de `[pyl_index_archivo]` en portada** (si existe en el plugin, se puede retirar o mantener inactivo; la portada usa bloque editorial + botón).
5. **Encolado de Dashicons en frontend** dentro del propio plugin (para no depender de `functions.php` del tema Astra):
   ```php
   add_action('wp_enqueue_scripts', function () {
       wp_enqueue_style('dashicons');
   });
   ```
6. **Cabecera Inteligente (*Smart Sticky Header*)** en `wp_footer` (`requestAnimationFrame`, añade `.pyl-header-hidden` al bajar y la quita al subir desde cualquier altura de la página).
7. **Resolución dinámica de rutas relativas (`template_redirect`)** para preparar todos los enlaces internos sin migrar aún:
   ```php
   add_action('template_redirect', function () {
       if (is_admin() || wp_doing_ajax() || wp_is_json_request() || is_feed()) {
           return;
       }
       $base = rtrim((string) parse_url(home_url(), PHP_URL_PATH), '/');
       if ($base === '') {
           return; // En producción en raíz (.org) se desactiva automáticamente
       }
       $prefix_no_slash = ltrim($base, '/');
       $pattern = '#\b(href|src|action)=(["\'])/(?!/|' . preg_quote($prefix_no_slash, '#') . '(?:/|"|\'|\?|#|$))#i';

       ob_start(function ($html) use ($pattern, $base) {
           if (stripos($html, '<html') === false) {
               return $html;
           }
           $fixed = preg_replace($pattern, '$1=$2' . $base . '/', $html);
           return $fixed !== null ? $fixed : $html;
       });
   }, 1);
   ```
   *Verifica en `wp-admin → Plugins` que `Pura y Limpia - Cultos y Archivo Dinámicos` está **Activado**.*

---

### Fase 2 · Ajustes de la Página de Inicio (`Inicio`) vía `wp-admin`
Abre la edición de la página **Inicio** en `/browser` y comprueba/aplica:

1. **Ajustes de página de Astra:** Contenedor `Ancho completo / Estirado`, `Sin barra lateral`, `Título de la página` desactivado.
2. **Estructura final exacta de 8 bloques (verificar orden y eliminar sobrantes):**
   * *(1) Cabecera Astra* (global).
   * **(2) Hero principal dividido** (antetítulo dorado `#BA9450`, H1 Cormorant Garamond, lema, botones *Conoce la hermandad* y *Hazte hermano*, composición de 2 imágenes).
   * **(3) Banda «Hazte hermano»** (ancla HTML `hazte-hermano`, fondo `#EAF4F7`, descarga del PDF de inscripción).
   * **ELIMINAR** por completo el bloque/panel de **6 accesos directos («La hermandad, de cerca»)** si todavía existe en la página.
   * **(4) Sección «Cultos y agenda»** con shortcode `[pyl_index_cultos limite="3" orden="ultimos"]` y enlace inferior `Ver cultos de regla y calendario →`.
   * **(5) Bloque «Proyecto Pura caridad»** (imagen + texto + botón `Conoce el proyecto ↗`).
   * **(6) Sección «Noticias de la hermandad»** (Spectra Post Grid de 3 columnas / 3 entradas + enlace `Explorar todo →`).
   * **(7) Sección «Nuestro archivo fotográfico»:** **ELIMINAR** cualquier cuadrícula o resumen de 3 álbumes/shortcodes `[pyl_index_archivo]` y dejar un **bloque editorial explicativo** (antetítulo `MEMORIA COMPARTIDA`, H2 `Nuestro archivo fotográfico`, párrafo breve explicando la conservación de la memoria gráfica de cultos, procesión del 6 de diciembre y vida de hermandad) acompañado de un **botón directo** (`Explorar archivo fotográfico →`) apuntando a `/archivo-fotografico/`.
   * *(8) Pie de página Astra* (global).
3. **Portada estática:** Comprobar en *Ajustes → Lectura* que `Inicio` está seleccionada como página de portada.

---

### Fase 3 · Dinamización Total de Enlaces Internos (Preparados para Producción sin Migrar)
Recorre mediante `/browser` en `wp-admin` **todas las páginas, la cabecera y el pie de página** para eliminar cualquier enlace absoluto que contenga `http://localhost/proyecto-gsi/wordpress` o `https://www.puraylimpiadelpostigo.org` y dejarlo como **ruta relativa a la raíz (`/slug/`)**:

> **Regla crítica en el editor de bloques (Gutenberg / Spectra):** Al escribir `/hermandad/` en el selector de URL de un botón o enlace, pulsa **`Enter` directamente** sobre la ruta escrita. **NO** hagas clic en la página sugerida del desplegable, porque WordPress la convertiría de nuevo en `http://localhost/proyecto-gsi/wordpress/hermandad/`.

**Checklist de ubicaciones a revisar y convertir a ruta relativa `/...`:**
1. **Cabecera (Apariencia → Personalizar → Maquetador de cabeceras):**
   * Logo institucional (`a.pyl-header-brand`): `href="/"` e imagen `src="/wp-content/uploads/..."`.
   * Enlace **Donativos**: apunta a la página de Mayordomía (comprobar slug real, ej. `/casa-hermandad/mayordomia/` o `/mayordomia/`).
   * Botón **Hazte hermano**: `/#hazte-hermano`.
2. **Menú principal (`Apariencia → Menús`):**
   * Los ítems de tipo «Página» son dinámicos por ID (no tocar).
   * Si existe algún ítem de tipo «Enlace personalizado» con `http://localhost/...`, pásalo a ruta relativa `/...`.
3. **Página `Inicio`:**
   * *Conoce la hermandad* → `/hermandad/`
   * *Hazte hermano* → `/#hazte-hermano`
   * *Inscripción · PDF* → ruta relativa de Download Monitor (ej. `/download/.../`) o shortcode `[download id="..."]`
   * *Ver cultos de regla y calendario →* → slug real de Cultos de Regla (ej. `/hermandad/cultos-de-regla/`)
   * *Conoce el proyecto ↗* → slug real de Diputación de Caridad (ej. `/diputaciones/diputacion-de-caridad/`)
   * *Explorar todo →* (Noticias) → `/noticias/`
   * *Explorar archivo fotográfico →* → `/archivo-fotografico/`
4. **Página `Cultos de Regla`:**
   * Comprobar que el calendario usa `[pyl_calendario_cultos]` (sin el antiguo `<script>` estático).
   * Sustituir las 3 referencias a `http://localhost/proyecto-gsi/wordpress/wp-content/uploads/2026/11/cultos-2026.jpg` en el bloque HTML del cartel por `/wp-content/uploads/2026/11/cultos-2026.jpg`.
5. **Resto de páginas internas (*Hermandad*, *Titular y Fines*, *Historia*, *Junta de Gobierno*, *Reglas*, *Cofradía*, *Diputaciones*, *Casa Hermandad*, *Mayordomía*, *Secretaría*, *Archivo Fotográfico*, *Noticias*):**
   * Revisar botones internos y enlaces a PDFs o subpáginas para que usen exclusivamente rutas `/...` (o shortcodes de Download Monitor).
   * Verificar que en `/noticias/` el bloque **Shortcode** contiene el shortcode `[searchandfilter ...]` con comillas rectas (`"`) y el plugin *Search & Filter* está activo.
6. **Pie de página (Apariencia → Personalizar / Widgets):**
   * Columna 2: Menú de navegación principal simplificado (`LA HERMANDAD`, solo nivel 1 visible mediante CSS).
   * Barra inferior legal: enlaces relativos `/aviso-legal/`, `/politica-de-privacidad/` y `/politica-de-cookies/`.

---

### Fase 4 · Verificación de Páginas Legales, Privacidad, CSS y Roles
1. **Páginas legales (`/aviso-legal/`, `/politica-de-privacidad/`, `/politica-de-cookies/`):**
   * Confirmar que las 3 páginas existen, están publicadas con diseño Astra *Ancho completo / Estirado* y sin barra lateral.
   * Confirmar en *Ajustes → Privacidad* que `/politica-de-privacidad/` está seleccionada como página oficial.
2. **Privacidad y rendimiento de plugins:**
   * **Spectra → Settings → Performance:** `Load Google Fonts Locally` activado.
   * **Spectra → Settings → Asset Generation:** `File Generation` desactivado (CSS en línea) y pulsar **`Regenerate Assets`**.
   * **WP Statistics → Ajustes → Privacidad:** `Anonymize IP Addresses`, `Hash IP Addresses` y purga automática (máx. 25 meses) activados.
   * **Download Monitor → Ajustes → Registro (Logging):** registro de IPs desactivado o anonimizado.
   * **Ajustes → Comentarios:** comentarios cerrados por defecto.
3. **CSS Adicional (`Apariencia → Personalizar → CSS adicional`):**
   * Confirmar que están presentes y publicados:
     * Fix de tamaño uniforme del icono de categoría (`flex-shrink: 0`, `width: 12px`, `height: 12px`, `white-space: nowrap`) para que *Vida de Hermandad* y *Cultos* tengan el icono idéntico.
     * Fix de `font-family: "dashicons" !important;` en `.uagb-post-grid .uagb-post-grid-byline .dashicons` para que el icono del calendario se vea siempre y no salga un rectángulo vacío.
     * Estilos de páginas legales (`.pyl-legal-*`), grids de portada (`.pyl-index-agenda-grid`), menú simplificado del footer y Smart Sticky Header (`html, body, #page { overflow-x: clip !important; }`, `#masthead { position: sticky !important; }`).
4. **Roles (`PublishPress Capabilities`):**
   * Verificar que el rol del Encargado de Comunicación (`ACT-0002`) tiene acceso a *Entradas (Noticias)*, *Cultos y Agenda (`pyl_culto`)*, *Medios* y *FooGallery*, con menús estructurales ocultos.
5. **Caché:** Si *WP Fastest Cache* está activo, vaciar toda la caché (sin activar opciones agresivas de combinación/minificación CSS que rompan Dashicons).

---

### Fase 5 · Validación Final End-to-End (Como Visitante y en Consola)
Realiza las siguientes comprobaciones con `/browser` (verificando tanto logueado como sin sesión/visitante):

* [ ] **Portada (`/`):** Muestra exactamente 8 bloques (sin panel de 6 accesos ni grid de 3 álbumes), el bloque de *Cultos y agenda* carga 3 eventos dinámicos, *Noticias* muestra 3 tarjetas con iconos correctos (etiqueta uniforme + calendario visible) y *Nuestro archivo fotográfico* muestra texto explicativo + botón funcional.
* [ ] **Cabecera inteligente:** Al hacer scroll hacia abajo desaparece; al subir ligeramente desde mitad de página vuelve a mostrarse.
* [ ] **Todos los botones y enlaces internos:** Al hacer clic en cada botón de cabecera, portada, subpáginas y footer, todos navegan correctamente bajo `http://localhost/proyecto-gsi/wordpress/...` (reescritos al vuelo por `pyl-dinamico`) sin errores `404`.
* [ ] **Verificación de dinamismo:** Comprobar en el editor de bloques que los enlaces guardados en BD son rutas relativas `/...` (sin `http://localhost/...` hardcodeado).
* [ ] **Noticias (`/noticias/`):** Buscador *Search & Filter* visible y operativo; al filtrar, las tarjetas conservan estética unificada y sin `"By admin"`.
* [ ] **Cultos de Regla:** Cartel visible (sin imagen rota) y calendario interactivo `[pyl_calendario_cultos]` navegable entre meses.
* [ ] **Páginas legales:** `/aviso-legal/`, `/politica-de-privacidad/` y `/politica-de-cookies/` accesibles desde el footer y bien maquetadas.
* [ ] **Consola y Responsive:** `0` errores JS / `404` de recursos propios en consola (ignorar `ERR_BLOCKED_BY_CLIENT` si hubiera bloqueador en `tracker.js`) y vista correcta en escritorio (`1440px`) y móvil (`390px`).

Al finalizar, entrega un **resumen de cambios aplicados, incidencias encontradas y evidencias (capturas)** sin realizar ningún paso de migración a producción.

---