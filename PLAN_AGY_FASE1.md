# PLAN DE EJECUCIÓN — FASE 1 (OBLIGATORIA)
# Hermandad de la Pura y Limpia del Postigo del Aceite

## REGLAS ESTRICTAS DE SEGURIDAD Y AHORRO DE CRÉDITOS
1. **Entorno activo:** WampServer local en `C:\wamp64\www\proyecto-gsi\wordpress\` (`http://localhost/proyecto-gsi/wordpress/`).
2. **Sesión de navegador:** Usar la ventana de Chrome ya abierta con la sesión de administrador iniciada. No cerrar sesión.
3. **NO ejecutar la Fase 2:** Al completar la última casilla de este archivo, DETENERSE e informar al usuario. NO tocar `PLAN_AGY_FASE2_STANDBY.md`, NO importar entradas antiguas ni subir lotes de imágenes.
4. **NO migrar a producción:** Mantener `localhost/proyecto-gsi/wordpress`. Todo enlace interno debe quedar en ruta relativa (`/slug/`). Mantener marcada la opción de disuadir a motores de búsqueda en *Ajustes → Lectura* si sigue en entorno local/REMUS.
5. **Protección de código:** Antes de editar `wp-config.php` o `pyl-dinamico.php`, crear copia `.bak` fuera del directorio de plugins (en `C:\wamp64\www\proyecto-gsi\backups_agy\`) y comprobar sintaxis con `php -l`.
6. **Checkpoints:** Marcar `[x]` inmediatamente al verificar cada tarea y añadir una línea breve con lo realizado. No tomar capturas innecesarias.

---

## TAREA 1 · Arreglar imágenes rotas en `localhost` (Escudo y Hero) y soporte túnel HTTPS
- [ ] **1.1 Diagnóstico rápido en Chrome:** Abrir `http://localhost/proyecto-gsi/wordpress/`, inspeccionar `src` y `srcset` de las 3 imágenes rotas (Escudo en cabecera y 2 fotos del Hero) y comprobar el motivo exacto (caché residual del túnel, `https://localhost`, o `srcset` sin prefijo `/proyecto-gsi/wordpress/`).
- [ ] **1.2 Corregir `wp-config.php`:** Asegurar que `localhost` y `127.0.0.1` resuelvan SIEMPRE en `http://`, mientras `devtunnels.ms` o proxies con `X-Forwarded-Proto: https` resuelvan en `https://`:
  ```php
  $pyl_host = !empty($_SERVER['HTTP_X_FORWARDED_HOST'])
      ? trim(explode(',', $_SERVER['HTTP_X_FORWARDED_HOST'])[0]) : ($_SERVER['HTTP_HOST'] ?? 'localhost');

  $pyl_is_local = in_array(strtolower(explode(':',$pyl_host)[0]), ['localhost', '127.0.0.1'], true);
  $pyl_is_https = !$pyl_is_local && (
      (!empty($_SERVER['HTTPS']) &&$_SERVER['HTTPS'] !== 'off') ||
      (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && stripos($_SERVER['HTTP_X_FORWARDED_PROTO'], 'https') !== false) ||
      stripos($pyl_host, 'devtunnels.ms') !== false
  );

  if ($pyl_is_https) {$_SERVER['HTTPS'] = 'on';
  }

  $pyl_scheme =$pyl_is_https ? 'https' : 'http';
  if (!defined('WP_HOME')) {
      define('WP_HOME', $pyl_scheme . '://' .$pyl_host . '/proyecto-gsi/wordpress');
  }
  if (!defined('WP_SITEURL')) {
      define('WP_SITEURL', $pyl_scheme . '://' .$pyl_host . '/proyecto-gsi/wordpress');
  }

* [ ] **1.3 Actualizar bloque 7 de `wp-content/plugins/pyl-dinamico/pyl-dinamico.php`:** Añadir soporte de reescritura para `srcset`, `poster` y `data-src` (además de `href`, `src`, `action`) y reemplazo al vuelo de `http(s)://localhost/proyecto-gsi/wordpress` cuando el host activo sea un túnel externo. Validar con `php -l`.
* [ ] **1.4 Limpiar caché y comprobar:** Vaciar `wp-content/cache/all/` (y purgar WP Fastest Cache desde Chrome admin; dejarlo desactivado temporalmente si se va a usar túnel), verificar en *Spectra → Settings → Asset Generation* que *File Generation* está desactivado (Inline CSS), recargar `http://localhost/proyecto-gsi/wordpress/` con caché vacía y confirmar que el Escudo y ambas fotos del Hero devuelven HTTP 200 y se muestran correctamente.

---

## TAREA 2 · Añadir YouTube y los 3 iconos SVG en el Footer

* [ ] **2.1 Actualizar el bloque de redes sociales del pie de página** (desde Chrome admin en *Apariencia → Personalizar → Maquetador de pies de página → Widget 1* o *Apariencia → Widgets → Footer Builder Widget 1*):
* Mantener las URLs ya configuradas de Instagram y X (no borrar sus `href` reales) y añadir el canal oficial de YouTube: `https://www.youtube.com/@HdadPurayLimpiadelPostigo`.
* Insertar iconos **SVG inline** (`width="15" height="15"`, `fill="currentColor"`, `aria-hidden="true"`) junto a cada nombre para no depender de fuentes externas ni librerías de iconos:
```html
<div class="footer-social-links">
  <a href="URL_INSTAGRAM_ACTUAL" target="_blank" rel="noopener noreferrer" aria-label="Instagram oficial de la Hermandad">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
    <span>Instagram</span>
  </a>
  <a href="URL_X_ACTUAL" target="_blank" rel="noopener noreferrer" aria-label="Perfil oficial en X de la Hermandad">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
    <span>X</span>
  </a>
  <a href="[https://www.youtube.com/@HdadPurayLimpiadelPostigo](https://www.youtube.com/@HdadPurayLimpiadelPostigo)" target="_blank" rel="noopener noreferrer" aria-label="Canal oficial de YouTube de la Hermandad">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
    <span>YouTube</span>
  </a>
</div>

```

* [ ] **2.2 Ajuste CSS en *Personalizar → CSS adicional*:** Añadir al final para alinear los 3 enlaces con sus iconos sin descolocar la columna 1:
```css
.footer-social-links {
  display: flex !important;
  flex-wrap: wrap !important;
  align-items: center !important;
  gap: 14px 18px !important;
}
.footer-social-links a {
  display: inline-flex !important;
  align-items: center !important;
  gap: 6px !important;
}
.footer-social-links a svg {
  flex-shrink: 0 !important;
}

```

* [ ] **2.3 Verificación en Chrome:** Comprobar que los 3 enlaces y sus 3 iconos se ven alineados en blanco, cambian a `#86C9E3` al pasar el ratón y abren en pestaña nueva.

---

## TAREA 3 · Añadir el XXV Aniversario de la Coronación Canónica (2025) a `/historia`

* [ ] **3.1 Revisar la estructura actual de `/historia` en Chrome admin** para replicar exactamente sus mismos bloques Spectra, espaciados, antetítulos en oro `#BA9450`, titulares en *Cormorant Garamond* `#19384B` y párrafos en *Inter* `#364F63`.
* [ ] **3.2 Añadir la nueva sección al final de la línea histórica** (manteniendo intactas las etapas previas I, II y III):
* **Antetítulo:** `2025 · EFEMÉRIDE EXTRAORDINARIA`
* **Título (H2):** `XXV Aniversario de la Coronación Canónica`
* **Maquetación editorial (sin muro de texto y sin inventar nada):**
* Párrafo introductorio (anuncio el 25 de febrero y cartel de N.H.D. José Tomás Pérez Indiano + inicio de las convocatorias de octubre en las capillas del Arenal).
* **Bloque visual de 3 tarjetas o subapartados cronológicos** (fondo `#FAF8F3` o `#FFFFFF` con borde `#D8CDB9` y acento `#BA9450`) para las tres acogidas fraternas del barrio del Arenal:
1. *5 al 10 de octubre · Capilla del Rosario (Hermandad de las Aguas)*
2. *11 al 17 de octubre · Capilla de la Carretería (Hermandad de la Carretería)*
3. *18 al 25 de octubre · Capilla de la Piedad (Hermandad del Baratillo) y regreso al Postigo*


* **Subapartado H3:** `Programa cultural y formativo` (exposición pictórica del 15 al 25 de octubre en el Real Círculo de Labradores, mesa redonda y audiovisual de Mariología del 24 de octubre).
* **Subapartado H3:** `Cultos de Regla extraordinarios y nuevo itinerario` (Novena con un predicador por día, Boletín de las Cofradías n.º 804 el 3 de diciembre, Función Principal presidida por el Arzobispo de Sevilla D. José Ángel Saiz Meneses y adopción del nuevo itinerario de la Solemne Procesión).


* **Imágenes relacionadas:** Si en la Biblioteca de Medios ya existen fotografías apropiadas de la Virgen o del aniversario, integrarlas de forma armónica con su `alt` descriptivo; si no existen aún, dejar el diseño limpio sin huecos rotos (se añadirán fotos en la Fase 2).
* **Texto íntegro oficial (con las 4 erratas corregidas, sin inventar ni omitir hechos):**
> En el año 2025 se celebró el XXV Aniversario de la Coronación Canónica de nuestra Amantísima Titular, cuyos actos y cultos, así como cartel conmemorativo, obra de N.H.D. José Tomás Pérez Indiano, se dieron a conocer el martes 25 de febrero.
> Tales convocatorias extraordinarias comenzaron en el mes de octubre mediante los traslados y estancias de la Santísima Virgen en las capillas del barrio del Arenal. En cada sede, las hermandades vecinas arroparon a nuestra Sagrada Titular con Eucaristías en su honor, el rezo del Ángelus y otras celebraciones conjuntas.
> La primera de estas acogidas comenzó el domingo 5 de octubre con el traslado de la Pura y Limpia en piadoso rosario a la Capilla del Rosario de la querida Hermandad de las Aguas. En este templo, se celebró el martes 7 Santa Misa conjunta por la festividad de Ntra. Sra. del Rosario, titular letífica de dicha corporación, en la que ambas Imágenes Sagradas compartieron presbiterio. De igual modo, entre el miércoles 8 y el viernes 10 se sucedieron varios rezos conjuntos del Bendita Sea Tu Pureza y del Santo Rosario con sus hermanos, quedando la última cita a cargo de los grupos jóvenes de las hermandades de nuestro viejo arrabal.
> Concluido este ciclo, el sábado 11 de octubre nuestra Madre inició su camino hacia la Capilla de la Carretería, sede canónica de la hermandad homónima. Al llegar a este templo y, una vez situada la Santísima Virgen en el altar, se procedió al rezo del Ángelus. Horas más tarde, se celebró una Eucaristía dedicada a los jóvenes de ambas corporaciones. Durante su estancia, dos días más tarde, se ofició una Misa de Acción de Gracias por su presencia y, en fecha distinta, tuvo lugar otra cita eucarística fraterna, seguida de una proyección fotográfica de su Coronación Canónica, obra de D. Manuel Jesús Rodríguez Rechi y D. Rafael Alcázar Otero, y un posterior momento de convivencia.
> Culminados estos encuentros y celebraciones, el sábado 18 de octubre, la Santísima Virgen Inmaculada fue trasladada mediante el rezo del Santo Rosario a la Capilla de la Piedad de la muy estimada Hermandad del Baratillo, iniciando así la tercera de las etapas de este peregrinar fraterno por el barrio del Arenal. Al igual que las anteriores hermandades, la corporación de la calle Adriano, para mayor honor y gloria de este gran acontecimiento, preparó distintos actos y celebraciones con los que venerar con filial devoción a la Santísima Virgen. En tal fecha, la Pura y Limpia fue recibida con solemne afecto por los hermanos baratilleros, quienes rezaron con unánime entrega el Ángelus, una vez colocada en las proximidades del altar, abriendo paso a un tiempo de oración compartida. Tras la acogida, el martes 21 de octubre se celebró, ocupando la sagrada cátedra el M. Iltre. Sr. D. Andrés Ybarra Satrústegui, director espiritual de esta hermandad, rector del Seminario Metropolitano de Sevilla y Canónigo de la Santa Iglesia Catedral, una Sagrada Eucaristía con la participación de ambas corporaciones. Al término, el Rvdo. P. D. Álvaro Román Villalón, doctor en teología, impartió una conferencia sobre la devoción a la Inmaculada Concepción en Sevilla, seguida de un bello momento de confraternidad. Durante este tiempo de convivencia, nuestros hermanos acudieron a la misa de hermandad de esta corporación, celebrada el miércoles 22 de octubre, y el viernes 24, nuestros jóvenes participaron en una vigilia de oración organizada por sus diputaciones de cultos y juventud. Llegado el sábado 25 de octubre, la Santísima Virgen emprendió el regreso a su Capilla del Postigo en Santo Rosario, escoltada por un nutrido cortejo baratillero.
> De igual manera, se desarrolló un programa de actos de índole cultural y formativa con motivo de tal efeméride. Así, el Real Círculo de Labradores acogió, del 15 al 25 de octubre, una exposición pictórica sobre la Inmaculada Concepción y la Pura y Limpia, en la que participaron artistas tales como Andrés Torrejón, Nuria Barrero Bellido, Javier Jiménez Sánchez-Dalp, Pablo Rosa o Rafael Torres, entre otros. Tras su acto inaugural, se celebró una mesa redonda conmemorativa de la Coronación Canónica en la misma sede de la calle Pedro Caravaca. A ello se sumó la proyección de un audiovisual de Mariología el viernes 24 de octubre en dicha asociación.
> A su vez, este aniversario estuvo muy presente en nuestros cultos de regla, especialmente en la Solemne Novena en honor a nuestra Amantísima Titular, donde cada jornada contaba de manera extraordinaria con un predicador. También cabe destacarse cómo el miércoles 3 de diciembre, séptimo día de este culto, se presentó el número 804 del Boletín de las Cofradías de Sevilla, dedicado a nuestra Titular con motivo de este aniversario. Además, nuestra Función Principal de Instituto contó con la sagrada cátedra del Excmo. y Rvdmo. Arzobispo de Sevilla, D. José Ángel Saiz Meneses, y en la Solemne Procesión se realizó un itinerario distinto al que era habitual, el cual ha quedado finalmente adoptado para los años venideros.


* [ ] **3.3 Verificación visual en Chrome (escritorio y móvil):** Confirmar que mantiene la estética editorial, buena jerarquía de encabezados (`H2`/`H3`) y sin desbordes.

---

## TAREA 4 · Optimización SEO completa con Yoast SEO (solo funciones gratuitas)

*Regla clave:* NO inventar datos ni alterar la idea visual de ninguna página. Solo optimizar títulos SEO, metadescripciones, frase clave objetivo, jerarquía de encabezados (`un único H1 por página`), atributos `alt` en imágenes, enlaces internos relativos y claridad redaccional donde Yoast detecte problemas de legibilidad o SEO.

* [ ] **4.1 Ajustes globales de Yoast SEO (versión gratuita):**
* *Representación del sitio:* Organización = `Hermandad de la Pura y Limpia del Postigo del Aceite`, logotipo corporativo y perfiles oficiales (Instagram, X y `https://www.youtube.com/@HdadPurayLimpiadelPostigo`).
* *Tipos de contenido (Páginas y Entradas):* Plantillas globales limpias (`Título %%sep%% %%sitename%%` y metadescripción por defecto `%%excerpt%%`).
* *Categorías y Archivos:* Desactivar *Archivos de autor* y *Archivos por fecha* en los resultados de búsqueda (evita contenido duplicado y exposición de `admin`); mantener indexables las categorías de noticias (*Cultos*, *Caridad*, *Vida de Hermandad*) con su descripción breve.
* *OpenGraph / Compartir en redes:* Activar OpenGraph con imagen por defecto corporativa.
* *Sitemap XML:* Verificar que el interruptor de Sitemap XML está activo.


* [ ] **4.2 Auditoría y optimización SEO página a página (marcar según se complete):**
* [ ] Inicio (`/`)
* [ ] Hermandad + Titular y Fines
* [ ] Historia (incluido el bloque nuevo de 2025)
* [ ] Junta de Gobierno
* [ ] Cultos de Regla + Reglas
* [ ] Cofradía
* [ ] Diputaciones (Diputado Mayor de Gobierno y Juventud + Diputación de Caridad / Proyecto Pura Caridad)
* [ ] Casa Hermandad (Mayordomía + Secretaría)
* [ ] Archivo Fotográfico + Noticias (`/noticias/`)
* [ ] Páginas Legales (`/aviso-legal/`, `/politica-de-privacidad/`, `/politica-de-cookies/`): verificar `H1` correcto y metadescripción sobria (o `noindex` si procede para Aviso Legal/Cookies, dejando indexable o limpio según criterio estándar).


* [ ] **4.3 Verificación final de Fase 1:** Comprobar que no hay errores en consola, que todas las imágenes de portada e historia cargan correctamente en `localhost` y que el footer muestra Instagram, X y YouTube con sus iconos. Generar un breve resumen al final de este archivo y DETENERSE.