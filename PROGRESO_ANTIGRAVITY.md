# PROGRESO Y AUDITORÍA FINAL — HERMANDAD PURA Y LIMPIA DEL POSTIGO

## REGLAS DE EJECUCIÓN Y AHORRO DE CRÉDITOS
1. **Entorno:** WordPress 7.1.4 local en WampServer (`http://localhost/proyecto-gsi/wordpress/`). Acceso admin en `/acceso-administradores/` (o `/wp-admin/` si WPS Hide Login está desactivado en local).
2. **NO migrar a producción:** Mantener la URL local actual. Asegurar que todo enlace interno nuevo use rutas relativas a la raíz (`/ruta/`) gestionadas por `pyl-dinamico.php`.
3. **Sistema de checkpoints:** Tras completar y guardar cada casilla, cambia inmediatamente `[ ]` por `[x]` en este archivo y anota una línea breve con el cambio aplicado.
4. **Ahorro de cuota:** No tomes capturas de pantalla en bucle. Solo inspecciona en el navegador para verificar visualmente cada bloque modificado o cuando exista un fallo de renderizado.
5. **No inventar datos:** No añadir fechas, horarios, teléfonos, cuentas reales ni información histórica fuera de los textos oficiales ya existentes o indicados abajo.
6. **Caché y estilos:** Al terminar modificaciones de CSS o páginas, purga WP Fastest Cache (si está activo) y regenera assets en Spectra si procede.

---

## BLOQUE 1 · CAMBIOS PENDIENTES OBLIGATORIOS

- [x] **1. Pie de página (Barra inferior legal)**
  - *Aplicado:* Eliminado el texto provisional en `footer-html-1`, colocado `© 2026 Hermandad de la Pura y Limpia del Postigo del Aceite · Sevilla` (`.footer-bottom-left`) a la izquierda y `Aviso legal · Privacidad · Cookies` (`.footer-bottom-right` con rutas relativas) alineado a la derecha en escritorio y centrado en móvil.
  - En *Apariencia → Personalizar → Maquetador de pies de página (Below Footer)*, eliminar el texto `"Propuesta editorial · datos y documentos oficiales pendientes de validación"`.
  - Reorganizar la barra inferior para que `Aviso legal · Privacidad · Cookies` quede equilibrado y alineado tras quitar ese texto:
    - **Opción preferida:** Colocar a la izquierda el texto institucional limpio `© 2026 Hermandad de la Pura y Limpia del Postigo del Aceite · Sevilla` (con clase `.footer-bottom-left`) y mantener a la derecha `Aviso legal · Privacidad · Cookies` (con clase `.footer-bottom-right` y enlaces relativos `/aviso-legal/`, `/politica-de-privacidad/`, `/politica-de-cookies/`).
    - **Si se prefiere barra de una sola columna sin texto a la izquierda:** Centrar los enlaces legales horizontalmente con CSS (`.site-below-footer-wrap .ast-builder-grid-row { display: flex !important; justify-content: center !important; }`) para que no queden pegados a un lateral.

- [x] **2. `/junta-de-gobierno` (Placeholders de fotos y alineación de textos)**
  - *Aplicado:* Estandarizadas las 13 tarjetas en el patrón sincronizado `180` y CSS `.pyl-junta-*` con placeholders `core/image` `1:1` (`168×168px`, `object-fit: cover`, `#FAF8F3`, borde `1px solid #D8CDB9`), cargos en `Inter` mayúsculas `#BA9450`, nombres en `Cormorant Garamond` `#19384B` y alturas/líneas base idénticas por fila en escritorio y móvil.
  - Revisar todas las tarjetas de oficiales del Cabildo de Oficiales.
  - Garantizar que cada miembro tenga un bloque de imagen placeholder uniforme listo para sustituir por la foto real desde la Biblioteca de Medios: misma relación de aspecto (`aspect-ratio: 3 / 4` o `1 / 1` consistente en todas), `object-fit: cover`, fondo suave (`#FAF8F3` o `#EEF3F7`) y borde sutil (`1px solid #D8CDB9`).
  - Alinear correctamente la jerarquía de textos en todas las tarjetas (cargo en mayúsculas con `Inter` en `#BA9450` o `#4D91AD`, nombre completo en `Cormorant Garamond` `#19384B`) asegurando alturas uniformes por fila y correcta visualización en escritorio y móvil.

- [x] **3. `/reglas` (Texto introductorio antes del PDF)**
  - *Aplicado:* Añadido bloque editorial introductorio (`MARCO NORMATIVO`, `H2`, separador dorado y párrafo oficial) encima del visor y botón de descarga del PDF en el patrón sincronizado `447` (`/hermandad/reglas/` y `/hermandad/`).
  - Añadir un bloque introductorio breve y sobrio encima del visor/botón de descarga del PDF para que la página no quede vacía, manteniendo la estética editorial de las demás subpáginas de *Hermandad*.
  - Texto sugerido (sin datos inventados):
    > *Las Reglas constituyen el marco normativo que ordena la vida corporativa, el culto público a nuestra Sagrada Titular, el régimen de gobierno y los fines asistenciales y formativos de la Hermandad. En este espacio se pone a disposición de hermanos y devotos el texto oficial vigente para su consulta y descarga.*

- [x] **4. `/mayordomia` (Estructura completa en orden estricto de arriba a abajo)**
  - *Aplicado:* Maquetada `/casa-hermandad/mayordomia/` en orden vertical estricto (1. Introducción → 2. Caja destacada Bizum → 3. Caja destacada IBAN con idéntica geometría `760px` y jerarquía → 4. Las 5 funciones exactas de la Mayordomía).
  - Maquetar la página respetando exactamente este orden vertical:
    1. **Introducción:** Breve presentación de la Mayordomía como órgano encargado de la administración económica y el sostenimiento de los cultos, la caridad y el patrimonio de la Hermandad.
    2. **Caja destacada de Bizum para donativos:** Bloque centrado, con tipografía mediano-grande y alto contraste dentro de la paleta editorial (`#FAF8F3` o `#EAF4F7` con borde `#BA9450` / `#D8CDB9`), mostrando el placeholder claramente editable (ej.: título `Donativos por Bizum`, código destacado `Código Bizum: [00000 · Pendiente de confirmación]`, breve nota de concepto `Donativo Hermandad`).
    3. **Caja destacada de Número de Cuenta (IBAN):** Exactamente el **mismo formato, tamaño, centrado y jerarquía visual** que el bloque de Bizum, mostrando el placeholder `ESXX XXXX XXXX XXXX XXXX XXXX` y titular `Hermandad de la Pura y Limpia del Postigo del Aceite`.
    4. **Funciones de la Mayordomía:** Explicación clara y estructurada en tarjetas o lista limpia **sin inventar datos ni requisitos adicionales**, ceñida estrictamente a las funciones definidas en el proyecto:
       - Gestión económica, financiera y contable de la Hermandad.
       - Administración y cobro de las cuotas de hermanos (mediante domiciliación bancaria o transferencia).
       - Recepción y gestión de donativos destinados al sostenimiento de los cultos y la obra social.
       - Conservación, inventario y cuidado del patrimonio material de la corporación.
       - Atención y orientación a los hermanos en cualquier gestión económica o actualización de datos bancarios.

- [x] **5. `/secretaria` y `/cofradia` (Unificación de listas con puntos dorados y mismo tamaño)**
  - *Aplicado:* Unificadas ambas listas bajo `ul.wp-block-list.pyl-gold-list` tomando la tipografía de referencia de Secretaría (`Inter` `18px`, `line-height: 1.65`, `#203B50`) y viñeta circular dorada idéntica (`8×8px` `#BA9450`).
  - Revisar las listas de `/secretaria` y `/cofradia`.
  - En `/secretaria`, aplicar el color dorado corporativo (`#BA9450` / `#B79A62`) a los puntos/viñetas de la lista igual que en `/cofradia`.
  - Igualar el tamaño tipográfico, el interlineado y el tamaño del punto/viñeta en **ambas páginas** tomando como referencia el tamaño actual de la lista de `/secretaria` (preferiblemente mediante una clase CSS compartida en *CSS adicional*, por ejemplo `.pyl-gold-list`, aplicada a ambas listas para evitar desfases futuros).

- [x] **6. `/archivo-fotografico` (Texto introductorio)**
  - *Aplicado:* Insertado el bloque introductorio (`p.pyl-archivo-intro`) entre el separador dorado y `[foogallery-album id="71"]` manteniendo el espaciado compacto, regenerados los assets de Spectra y purgada la caché de WP Fastest Cache.
  - Añadir un breve bloque introductorio entre el encabezado de la página y el álbum de FooGallery, cuidando que no rompa el espaciado reducido ya ajustado en CSS.
  - Texto sugerido:
    > *Este archivo recoge la memoria visual compartida de la Hermandad, organizada por años y acontecimientos. Explora cada álbum para acceder a las galerías completas de nuestros cultos, la procesión del 6 de diciembre y la vida diaria de la corporación.*

---

## BLOQUE 2 · AUDITORÍA PÁGINA POR PÁGINA (CONCORDANCIA CON REM v2.0 Y ANÁLISIS v2.0)

Para cada página comprobar: (a) sin textos *Lorem ipsum* ni errores de dominio (*Miércoles Santo / Estación de Penitencia*), (b) todos los botones/enlaces internos en ruta relativa (`/slug/`), (c) coherencia visual de paleta (`#19384B` / `#203B50`, `#BA9450`, `#FAF8F3`, `#EAF4F7`) y fuentes (`Cormorant Garamond` + `Inter`), (d) cabecera inteligente y footer permanente visibles, (e) vista visitante (incógnito/sin loguear) sin iconos rotos.

- [ ] **Inicio (`/`)**: 8 bloques (sin panel de 6 accesos ni 3 álbumes dinámicos), cultos dinámicos `[pyl_index_cultos]`, 3 últimas noticias, bloque explicativo de Archivo Fotográfico con botón a `/archivo-fotografico/`, botón Donativos -> Mayordomía y descarga PDF inscripción.
- [ ] **Hermandad (`/hermandad/`) y Titular y Fines**: Atribución a Pedro Duque Cornejo y 3 fines estatutarios; enlaces internos relativos.
- [ ] **Historia**: 3 etapas históricas bien maquetadas y sin enlaces rotos.
- [ ] **Junta de Gobierno**: Placeholders de fotos uniformes y textos alineados (verificado tras Bloque 1).
- [ ] **Cultos de Regla**: Cartel con ruta relativa (`/wp-content/uploads/...`), calendario dinámico `[pyl_calendario_cultos]` funcional y programa de la Novena (27 nov – 5 dic) y procesión del 6 dic.
- [ ] **Reglas**: Texto introductorio añadido + descarga PDF oficial funcional.
- [ ] **Cofradía**: Enfoque Hermandad de Gloria (6 de diciembre, sin menciones a Miércoles Santo/penitencia) y lista dorada con tamaño unificado al de Secretaría.
- [ ] **Diputaciones (Diputado Mayor de Gobierno y Juventud + Diputación de Caridad / Proyecto Pura Caridad)**: Solo estas dos áreas (concordando con IRQ-0004), textos limpios y botones relativos.
- [ ] **Casa Hermandad — Mayordomía**: Orden exacto (Intro → Bizum → Cuenta `ESXX (...)` → Funciones) y estética coherente.
- [ ] **Casa Hermandad — Secretaría**: Lista con puntos dorados y tamaño unificado, descarga de impresos funcional.
- [ ] **Archivo Fotográfico**: Texto introductorio + álbumes FooGallery funcionando con lightbox.
- [ ] **Histórico de Noticias (`/noticias/`) y entrada individual**: Buscador `[searchandfilter ...]` visible sin loguear, iconos de categoría y calendario uniformes, tarjetas unificadas Astra/Spectra, entrada individual limpia (1080px, sin `By admin` ni comentarios, textos en español).
- [ ] **Páginas Legales (`/aviso-legal/`, `/politica-de-privacidad/`, `/politica-de-cookies/`)**: Publicadas, con su CSS `.pyl-legal-*`, enlazadas desde el footer y *Política de Privacidad* asignada en *Ajustes → Privacidad*.
- [ ] **Plugins y privacidad (verificación rápida en WP-Admin)**:
  - `WP Statistics`: Anonymize IP + Hash IP activos y purga <= 25 meses.
  - `Download Monitor`: registro de IPs desactivado.
  - `Spectra`: `Load Google Fonts Locally` activado y `File Generation` desactivado (CSS Inline).
  - `PublishPress Capabilities`: rol *Encargado de Comunicación* con acceso limitado a Noticias, Cultos (`pyl_culto`), Medios y FooGallery.