# PLAN DE EJECUCIÓN — FASE 2 (STANDBY / OPCIONAL)
# NO EJECUTAR HASTA QUE EL USUARIO LO INDIQUE EXPLÍCITAMENTE

## PRERREQUISITOS ANTES DE LANZAR ESTA FASE
- Carpeta `C:\wamp64\www\proyecto-gsi\lote_imagenes\` poblada con subcarpetas por álbum + archivo `catalogo_imagenes.md`.
- Archivo XML de entradas antiguas importado en WordPress (o ubicado en la carpeta del proyecto para preprocesarlo).
- Sesión de administrador abierta en Chrome y Fase 1 completada al 100%.

---

## BLOQUE A · Subida eficiente de batería de imágenes, ALT y álbumes FooGallery
- [ ] **A.1 Completar textos alternativos (`ALT`) faltantes:** Leer `lote_imagenes/catalogo_imagenes.md` y listar todas las imágenes de `lote_imagenes/`. Para cualquier imagen sin `ALT` definido, inspeccionar la imagen y rellenar un `ALT` descriptivo, sobrio y fiel (accesibilidad WCAG + SEO) en el propio `catalogo_imagenes.md`.
- [ ] **A.2 Importación masiva segura vía script PHP nativo de WordPress:** Crear y ejecutar un script puntual (borrándolo al terminar) que recorra `lote_imagenes/`, evite duplicados en Biblioteca de Medios, importe cada imagen mediante `media_handle_sideload()` (generando miniaturas estándar) y guarde su `ALT` en `_wp_attachment_image_alt`. Registrar en un log temporal el mapa `archivo -> attachment_id -> álbum`.
- [ ] **A.3 Agrupación en FooGallery:** Crear o actualizar las galerías correspondientes por álbum en **FooGallery** desde Chrome admin (agrupando TODAS las imágenes subidas) y verificar que aparecen dentro del álbum principal en `/archivo-fotografico/` con lightbox funcional.
- [ ] **A.4 Selección curada para secciones web:** Elegir únicamente las mejores fotografías (alta nitidez, buena orientación horizontal/vertical según el contenedor) para ilustrar secciones relevantes (*Historia — XXV Aniversario*, *Inicio*, *Cofradía*, *Junta de Gobierno* si corresponde), sin sobrecargar las páginas ni romper el diseño editorial.

---

## BLOQUE B · Auditoría y adaptación de todas las entradas importadas
- [ ] **B.1 Inventario automatizado de entradas (ahorro de créditos):** Ejecutar una consulta PHP de solo lectura que genere `inventario_entradas.md` listando para cada entrada publicada: ID, título, fecha, categorías actuales, si tiene imagen destacada, si contiene estilos inline (`style="..."`) o shortcodes antiguos rotos, y si tiene extracto.
- [ ] **B.2 Limpieza estética segura (sin alterar contenido ni inventar nada):** Limpiar mediante API nativa de WordPress (`wp_update_post`) atributos inline heredados, fuentes fijas antiguas o shortcodes obsoletos para que todas hereden el CSS editorial de `.single-post` (1080px, Cormorant Garamond + Inter).
- [ ] **B.3 Categorización exacta:** Asignar a cada entrada su categoría correcta entre **Cultos**, **Caridad** o **Vida de Hermandad** (eliminando *Sin categoría* / categorías duplicadas o incorrectas).
- [ ] **B.4 Optimización SEO y multimedia por entrada (Yoast SEO gratis):**
  - Revisar imágenes de cada entrada: añadir `ALT` descriptivo, asignar imagen destacada coherente si falta o retirar imágenes rotas/duplicadas que estropeen la maquetación.
  - Ajustar extracto/metadescripción (135–155 caracteres) y pequeños retoques de formato/subtítulos (`H2`/`H3`) para mejorar SEO y legibilidad **sin inventar ni cambiar hechos**.
- [ ] **B.5 Validación visual en Chrome:** Comprobar en `/noticias/` (con buscador Search & Filter) y en al menos 3 entradas individuales (escritorio y móvil) que las tarjetas, iconos de categoría y vistas de lectura son 100 % uniformes.