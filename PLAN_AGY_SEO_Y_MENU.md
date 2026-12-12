# PLAN DE SEGUIMIENTO — MENÚ DESPLEGABLE Y LISTA DE TAREAS YOAST SEO

## REGLAS DE EJECUCIÓN
1. **Entorno:** WordPress local WampServer (`http://localhost/proyecto-gsi/wordpress/`), sesión de administrador abierta en Chrome.
2. **NO borrar contenido ni migrar a producción:** Conservar intactas las páginas `Hermandad` (`59`), `Casa Hermandad` (`227`) y `Diputaciones` (`259`), mantener rutas relativas `/slug/` y no tocar los elementos sin desplegable del menú superior (`Inicio`, `Cofradía`, `Archivo fotográfico`, `Noticias`).
3. **Directrices SEO (Yoast gratuito):** No inventar datos ni alterar la idea visual de ninguna página; optimizar frase clave objetivo, título SEO, metadescripción, jerarquía `H1`/`H2`, atributos `alt`, enlaces internos relativos y claridad redaccional según los avisos concretos de Yoast SEO.
4. **Ahorro de créditos:** Sin capturas innecesarias.

---

## PARTE 1 · Menú superior: deshabilitar clic en padres con desplegable (sin borrar contenido)
- [x] **1.1 Menú `MenuPrincipal` (ID `3`) y menú móvil (`mobile_menu = 3`):** Sustituidos únicamente `Hermandad` (`557`), `Casa Hermandad` (`558`) y `Diputaciones` (`559`) por enlaces personalizados `#` conservando sus subpáginas y dejando intactos `Inicio`, `Cofradía`, `Archivo fotográfico` y `Noticias`, así como el contenido íntegro de las páginas `59`, `227` y `259`.
- [x] **1.2 CSS cursor en escritorio (`custom_css[astra]`):** Aplicado `cursor: default !important;` a `#ast-desktop-header .main-header-menu .menu-item-has-children > a.menu-link[href="#"]`.
- [x] **1.3 JS `preventDefault()` + toggle móvil en `pyl-dinamico.php`:** Evitar salto a `#` / scroll top `0` al pulsar un padre en escritorio y expandir su submenú al pulsar el texto en el cajón móvil (`php -l` + verificación en Chrome).
  - *Realizado:* Verificado `defaultPrevented: true`, sin `#` en URL ni salto desde `scrollY = 300` en escritorio, y despliegue limpio del submenú al tocar el texto padre en móvil `390px`.

---

## PARTE 2 · Lista de tareas de Yoast SEO (`improve-content-seo-page` — 17 subtareas)

### Ya completada en Yoast (`good` / Verde)
- [x] **Política de privacidad** (ID `3`) — Ya en verde (`good`) en Yoast SEO.

### Omitidas intencionadamente (páginas padre «sumatorio de subpáginas» deshabilitadas en menú)
- [~] **Hermandad** (ID `59`) — Omitida según indicación del usuario (contenido preservado).
- [~] **Casa Hermandad** (ID `227`) — Omitida según indicación del usuario (contenido preservado).
- [~] **Diputaciones** (ID `259`) — Omitida según indicación del usuario (contenido preservado).

### Páginas activas a optimizar hasta verde (`good`) en Yoast SEO (13 páginas)

#### Lote 1 (6 páginas)
- [x] **Reglas** (ID `100` — `40` rojo → `83` `good`/verde verificado en Yoast Task List; guía editorial sobria post-PDF con enlaces relativos y `PylSyncedPatterns`).
- [x] **Inicio** (ID `257` — `63 → 76`, `good`/verde verificado en Yoast Task List `2/17`; frase clave `Pura y Limpia del Postigo`, título y metadescripción optimizados).
- [x] **Titular y Fines** (ID `97` — `ok` → `92` `good`/verde verificado en Yoast Task List gracias a `PylSyncedPatterns`).
- [x] **Historia** (ID `98` — `47` → `72` `good`/verde verificado en Yoast Task List con `PylSyncedPatterns`, frase clave `Historia de la Hermandad` y metadescripción ajustada).
- [x] **Junta de Gobierno** (ID `99` — `47` → `76` `good`/verde verificado en Yoast Task List; añadido `H2` e intro sobria con enlaces relativos en patrón `180`).
- [x] **Cultos de Regla** (ID `67` — `58` → `72` `good`/verde verificado en Yoast Task List; refinada frase clave `Cultos de Regla`, antetítulo, `alt` del cartel y metadescripción).

#### Lote 2 (7 páginas)
- [x] **Cofradía** (ID `236` — `52` → `90` `good`/verde en Yoast Task List; frase clave `Salida procesional`, título/meta, `alt` y cierre con enlaces relativos y YouTube).
- [x] **Diputación de Caridad** (ID `250` — `63` → `92` `good`/verde en Yoast Task List; frase clave `Diputación de Caridad`, enlaces relativos y `alt`).
- [x] **Diputado Mayor del Gobierno** (ID `251` — `47` → `81` `good`/verde en Yoast Task List; frase clave `Diputado Mayor de Gobierno`, `H2` y enlaces relativos).
- [x] **Mayordomía** (ID `228` — `50` → `72` `good`/verde en Yoast Task List; preservado orden estricto Intro → Bizum → IBAN → 5 funciones en patrón `552` y enlaces relativos).
- [x] **Secretaría** (ID `229` — `51` → `76` `good`/verde en Yoast Task List; preservada `.pyl-gold-list` y PDF en patrón `554` + cierre con enlaces relativos).
- [x] **Archivo fotográfico** (ID `72` — `48` → `81` `good`/verde en Yoast Task List; preservado espaciado compacto `20px` sobre `[foogallery-album id="71"]` + guía temática con enlaces relativos debajo).
- [x] **Noticias** (ID `220` — `48` → `81` `good`/verde en Yoast Task List; preservado `1` H1, `[searchandfilter ...]` y Post Grid + guía temática con enlaces relativos debajo).

---

## PARTE 3 · Verificación Final
- [x] Comprobar en *Yoast SEO → Lista de tareas* el nuevo progreso (`14/17` completadas, siendo las únicas 3 pendientes las omitidas `59`, `227` y `259`), comprobar que el menú superior no salta a `#` al pulsar padres y comprobar `0` errores JS/404 en consola.
  - *Realizado:* Confirmado `14/17` completadas en verde (`good`) en `/wp-json/yoast/v1/get_tasks`, `0` URLs hardcodeadas `localhost`, `0` errores JS/404 en consola, menú padre bloqueado sin salto `#` y páginas `59`, `227` y `259` intactas.

---

## PARTE 4 · Legibilidad en Yoast SEO (tras pasar `59`, `227` y `259` a borrador)
- [x] **Mayordomía** (ID `228`, patrón `552`) — Legibilidad `60 → 90` (`6/6` verde) y SEO `72 → 85` (`+13`, verde), preservando el orden estricto Intro → Bizum → IBAN → 5 funciones.
- [x] **Reglas** (ID `100`, patrón `447`) — Legibilidad `60 → 90` (`6/6` verde) y SEO `83 → 83` (verde), frases acortadas y conectores naturales añadidos sin alterar el visor PDF ni datos.
- [x] **Titular y Fines** (ID `97`, patrón `218`) — Legibilidad `60 → 90` (`6/6` verde) y SEO `92 → 92` (verde), párrafo largo dividido y frases simplificadas conservando íntegros todos los datos históricos y enlaces.
- [x] **Lista de tareas de Yoast SEO al 100 %:** `0` tareas pendientes (`improve-content-seo-page` `14/14`, `improve-content-readability-page` `17/17`, `improve-content-readability-post` `4/4`, `improve-content-seo-post` completado).
