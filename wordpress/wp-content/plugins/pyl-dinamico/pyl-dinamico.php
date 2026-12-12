<?php
/**
 * Plugin Name: Pura y Limpia - Cultos y Archivo Dinámicos
 * Description: Gestor visual de Cultos (calendario + portada) y sincronización dinámica del Archivo Fotográfico (FooGallery).
 * Version: 1.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/* =========================================================
   1. REGISTRO DEL TIPO DE CONTENIDO "CULTOS" EN WP-ADMIN
   ========================================================= */
add_action('init', function () {
    register_post_type('pyl_culto', [
        'labels' => [
            'name'               => 'Cultos',
            'singular_name'      => 'Culto',
            'add_new'            => 'Añadir culto',
            'add_new_item'       => 'Añadir nuevo culto',
            'edit_item'          => 'Editar culto',
            'new_item'           => 'Nuevo culto',
            'view_item'          => 'Ver culto',
            'search_items'       => 'Buscar cultos',
            'not_found'          => 'No hay cultos registrados.',
            'menu_name'          => 'Cultos y Agenda',
        ],
        'public'          => false,
        'show_ui'         => true,
        'show_in_menu'    => true,
        'menu_icon'       => 'dashicons-calendar-alt',
        'menu_position'   => 6,
        'supports'        => ['title'],
        'capability_type' => 'post', // Hereda permisos de Entradas (Admin, Editor, RRSS)
    ]);
});

/* =========================================================
   2. CAMPOS DEL CULTO (FECHA, HORA, LUGAR, DESCRIPCIÓN)
   ========================================================= */
add_action('add_meta_boxes', function () {
    add_meta_box(
        'pyl_culto_detalles',
        'Datos del Culto o Acto',
        'pyl_render_culto_metabox',
        'pyl_culto',
        'normal',
        'high'
    );
});

function pyl_render_culto_metabox($post) {
    wp_nonce_field('pyl_guardar_culto', 'pyl_culto_nonce');

    $fecha = get_post_meta($post->ID, '_pyl_culto_fecha', true);
    $hora  = get_post_meta($post->ID, '_pyl_culto_hora', true);
    $lugar = get_post_meta($post->ID, '_pyl_culto_lugar', true);
    $desc  = get_post_meta($post->ID, '_pyl_culto_desc', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="pyl_culto_fecha">Fecha del acto *</label></th>
            <td>
                <input type="date" id="pyl_culto_fecha" name="pyl_culto_fecha" value="<?php echo esc_attr($fecha); ?>" required>
            </td>
        </tr>
        <tr>
            <th><label for="pyl_culto_hora">Hora</label></th>
            <td>
                <input type="text" id="pyl_culto_hora" name="pyl_culto_hora" value="<?php echo esc_attr($hora); ?>" placeholder="Ej.: 20:00 h o 10:00 h a 20:00 h" class="regular-text">
            </td>
        </tr>
        <tr>
            <th><label for="pyl_culto_lugar">Lugar</label></th>
            <td>
                <input type="text" id="pyl_culto_lugar" name="pyl_culto_lugar" value="<?php echo esc_attr($lugar); ?>" placeholder="Ej.: Convento de la Encarnación" class="regular-text">
            </td>
        </tr>
        <tr>
            <th><label for="pyl_culto_desc">Descripción</label></th>
            <td>
                <textarea id="pyl_culto_desc" name="pyl_culto_desc" rows="4" class="large-text" placeholder="Detalles del culto, predicador, horario del Rosario..."><?php echo esc_textarea($desc); ?></textarea>
            </td>
        </tr>
    </table>
    <?php
}

add_action('save_post_pyl_culto', function ($post_id) {
    if (!isset($_POST['pyl_culto_nonce']) || !wp_verify_nonce($_POST['pyl_culto_nonce'], 'pyl_guardar_culto')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['pyl_culto_fecha'])) {
        update_post_meta($post_id, '_pyl_culto_fecha', sanitize_text_field($_POST['pyl_culto_fecha']));
    }
    if (isset($_POST['pyl_culto_hora'])) {
        update_post_meta($post_id, '_pyl_culto_hora', sanitize_text_field($_POST['pyl_culto_hora']));
    }
    if (isset($_POST['pyl_culto_lugar'])) {
        update_post_meta($post_id, '_pyl_culto_lugar', sanitize_text_field($_POST['pyl_culto_lugar']));
    }
    if (isset($_POST['pyl_culto_desc'])) {
        update_post_meta($post_id, '_pyl_culto_desc', sanitize_textarea_field($_POST['pyl_culto_desc']));
    }
});

/* Columnas informativas en el listado de Cultos del panel admin */
add_filter('manage_pyl_culto_posts_columns', function ($cols) {
    return [
        'cb'          => $cols['cb'],
        'title'       => 'Culto / Acto',
        'pyl_fecha'   => 'Fecha',
        'pyl_hora'    => 'Hora',
        'pyl_lugar'   => 'Lugar',
    ];
});

add_action('manage_pyl_culto_posts_custom_column', function ($col, $post_id) {
    if ($col === 'pyl_fecha') {
        $f = get_post_meta($post_id, '_pyl_culto_fecha', true);
        echo $f ? esc_html(date('d/m/Y', strtotime($f))) : '—';
    } elseif ($col === 'pyl_hora') {
        echo esc_html(get_post_meta($post_id, '_pyl_culto_hora', true) ?: '—');
    } elseif ($col === 'pyl_lugar') {
        echo esc_html(get_post_meta($post_id, '_pyl_culto_lugar', true) ?: '—');
    }
}, 10, 2);

/* Utilidad compartida para leer todos los cultos ordenados */
function pyl_obtener_cultos() {
    $posts = get_posts([
        'post_type'      => 'pyl_culto',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
    ]);

    $items = [];
    foreach ($posts as $p) {
        $fecha = get_post_meta($p->ID, '_pyl_culto_fecha', true);
        if (!$fecha || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
            continue;
        }
        $items[] = [
            'id'       => $p->ID,
            'title'    => get_the_title($p->ID),
            'date'     => $fecha,
            'time'     => get_post_meta($p->ID, '_pyl_culto_hora', true) ?: '',
            'place'    => get_post_meta($p->ID, '_pyl_culto_lugar', true) ?: '',
            'desc'     => get_post_meta($p->ID, '_pyl_culto_desc', true) ?: '',
            'modified' => get_post_modified_time('U', false, $p->ID),
        ];
    }

    usort($items, function ($a, $b) {
        $cmp = strcmp($a['date'], $b['date']);
        return $cmp !== 0 ? $cmp : strcmp($a['time'], $b['time']);
    });

    return $items;
}

function pyl_meses_es() {
    return [
        1  => ['name' => 'Enero',      'short' => 'ENE', 'upper' => 'ENERO'],
        2  => ['name' => 'Febrero',    'short' => 'FEB', 'upper' => 'FEBRERO'],
        3  => ['name' => 'Marzo',      'short' => 'MAR', 'upper' => 'MARZO'],
        4  => ['name' => 'Abril',      'short' => 'ABR', 'upper' => 'ABRIL'],
        5  => ['name' => 'Mayo',       'short' => 'MAY', 'upper' => 'MAYO'],
        6  => ['name' => 'Junio',      'short' => 'JUN', 'upper' => 'JUNIO'],
        7  => ['name' => 'Julio',      'short' => 'JUL', 'upper' => 'JULIO'],
        8  => ['name' => 'Agosto',     'short' => 'AGO', 'upper' => 'AGOSTO'],
        9  => ['name' => 'Septiembre', 'short' => 'SEP', 'upper' => 'SEPTIEMBRE'],
        10 => ['name' => 'Octubre',    'short' => 'OCT', 'upper' => 'OCTUBRE'],
        11 => ['name' => 'Noviembre',  'short' => 'NOV', 'upper' => 'NOVIEMBRE'],
        12 => ['name' => 'Diciembre',  'short' => 'DIC', 'upper' => 'DICIEMBRE'],
    ];
}

/* =========================================================
   3. SHORTCODE [pyl_calendario_cultos] (PÁGINA DE CULTOS)
   ========================================================= */
add_shortcode('pyl_calendario_cultos', function () {
    $cultos = pyl_obtener_cultos();
    $meses  = pyl_meses_es();

    // Agrupar por "YYYY-MM" y día
    $events_by_month = [];
    foreach ($cultos as $ev) {
        $ym  = substr($ev['date'], 0, 7);
        $day = (int) substr($ev['date'], 8, 2);
        $events_by_month[$ym][$day][] = [
            'title' => $ev['title'],
            'time'  => $ev['time'],
            'place' => $ev['place'],
            'desc'  => $ev['desc'],
        ];
    }

    // Mes inicial: el del próximo culto desde hoy, o el último con cultos si ya pasaron
    $hoy = current_time('Y-m-d');
    $initial_date = '';
    foreach ($cultos as $ev) {
        if ($ev['date'] >= $hoy) {
            $initial_date = $ev['date'];
            break;
        }
    }
    if (!$initial_date && !empty($cultos)) {
        $last = end($cultos);
        $initial_date = $last['date'];
    }
    if (!$initial_date) {
        $initial_date = $hoy;
    }

    $init_year  = (int) substr($initial_date, 0, 4);
    $init_month = (int) substr($initial_date, 5, 2);
    $init_day   = (int) substr($initial_date, 8, 2);

    ob_start();
    ?>
    <section class="pyl-cal-section">
      <div class="pyl-cultos-wrap pyl-cal-layout">

        <div class="pyl-cal-left">
          <p class="pyl-cal-kicker">CALENDARIO INTERACTIVO</p>
          <div class="pyl-cal-box">
            <div class="pyl-cal-header">
              <button type="button" class="pyl-cal-nav" id="pyl-prev-month" aria-label="Mes anterior">←</button>
              <div class="pyl-cal-month-title">
                <span id="pyl-month-name"></span>
                <span id="pyl-month-year"></span>
              </div>
              <button type="button" class="pyl-cal-nav" id="pyl-next-month" aria-label="Mes siguiente">→</button>
            </div>

            <div class="pyl-cal-weekdays">
              <span>L</span><span>M</span><span>X</span><span>J</span><span>V</span><span>S</span><span>D</span>
            </div>

            <div class="pyl-cal-days" id="pyl-cal-days-grid"></div>

            <div class="pyl-cal-legend">
              <span class="pyl-cal-dot-legend"></span>
              <span>Día con culto o acto</span>
            </div>
          </div>
        </div>

        <div class="pyl-cal-right">
          <div class="pyl-event-card" id="pyl-event-card">
            <div class="pyl-event-card-top">
              <span class="pyl-event-month-label" id="pyl-card-month-year"></span>
              <div class="pyl-event-big-date">
                <span class="pyl-event-big-day" id="pyl-card-day">—</span>
                <span class="pyl-event-big-mon" id="pyl-card-mon-short"></span>
              </div>
            </div>

            <h3 class="pyl-event-title" id="pyl-card-title">Sin cultos programados</h3>

            <div class="pyl-event-meta">
              <p class="pyl-event-time" id="pyl-card-time"></p>
              <p class="pyl-event-place" id="pyl-card-place"></p>
            </div>

            <p class="pyl-event-desc" id="pyl-card-desc"></p>

            <div class="pyl-event-others" id="pyl-card-others-wrap" style="display:none;">
              <p class="pyl-event-others-title">OTROS ACTOS DE ESTE DÍA</p>
              <div id="pyl-card-others-list"></div>
            </div>

            <div class="pyl-event-deco-circle"></div>
          </div>
        </div>

      </div>
    </section>

    <script>
    (function() {
      const eventsByMonth = <?php echo wp_json_encode($events_by_month); ?>;
      const meses = <?php echo wp_json_encode($meses); ?>;

      let currentYear = <?php echo (int) $init_year; ?>;
      let currentMonth = <?php echo (int) $init_month; ?>; // 1..12
      let selectedDay = <?php echo (int) $init_day; ?>;
      let selectedEventIndex = 0;

      const gridEl = document.getElementById("pyl-cal-days-grid");
      const monthNameEl = document.getElementById("pyl-month-name");
      const monthYearEl = document.getElementById("pyl-month-year");
      const prevBtn = document.getElementById("pyl-prev-month");
      const nextBtn = document.getElementById("pyl-next-month");

      const cardMonthYear = document.getElementById("pyl-card-month-year");
      const cardDay = document.getElementById("pyl-card-day");
      const cardMonShort = document.getElementById("pyl-card-mon-short");
      const cardTitle = document.getElementById("pyl-card-title");
      const cardTime = document.getElementById("pyl-card-time");
      const cardPlace = document.getElementById("pyl-card-place");
      const cardDesc = document.getElementById("pyl-card-desc");
      const cardOthersWrap = document.getElementById("pyl-card-others-wrap");
      const cardOthersList = document.getElementById("pyl-card-others-list");

      function getMonthKey(y, m) {
        return y + "-" + String(m).padStart(2, "0");
      }

      function renderCalendar() {
        const key = getMonthKey(currentYear, currentMonth);
        const monthEvents = eventsByMonth[key] || {};
        const info = meses[currentMonth];

        monthNameEl.textContent = info.name;
        monthYearEl.textContent = currentYear;
        gridEl.innerHTML = "";

        // Calcula inicio de semana en lunes (0=L ... 6=D) y días reales del mes
        const startOffset = (new Date(currentYear, currentMonth - 1, 1).getDay() + 6) % 7;
        const daysInMonth = new Date(currentYear, currentMonth, 0).getDate();

        for (let i = 0; i < startOffset; i++) {
          const emptyCell = document.createElement("div");
          emptyCell.className = "pyl-cal-cell is-empty";
          gridEl.appendChild(emptyCell);
        }

        for (let d = 1; d <= daysInMonth; d++) {
          const hasEvent = Boolean(monthEvents[d] && monthEvents[d].length);
          const cell = document.createElement("button");
          cell.type = "button";
          cell.className = "pyl-cal-cell";
          if (hasEvent) cell.classList.add("has-event");
          if (d === selectedDay && hasEvent) cell.classList.add("is-selected");

          const numSpan = document.createElement("span");
          numSpan.className = "pyl-cal-num";
          numSpan.textContent = d;
          cell.appendChild(numSpan);

          if (hasEvent) {
            const dot = document.createElement("span");
            dot.className = "pyl-cal-dot";
            cell.appendChild(dot);
            cell.addEventListener("click", function() {
              selectedDay = d;
              selectedEventIndex = 0;
              renderCalendar();
              renderCard();
            });
          } else {
            cell.disabled = true;
          }

          gridEl.appendChild(cell);
        }
      }

      function renderCard() {
        const key = getMonthKey(currentYear, currentMonth);
        const monthEvents = eventsByMonth[key] || {};
        const info = meses[currentMonth];
        const dayEvents = monthEvents[selectedDay];

        cardMonthYear.textContent = info.upper + " · " + currentYear;
        cardMonShort.textContent = info.short;
        cardOthersList.innerHTML = "";

        if (!dayEvents || !dayEvents.length) {
          cardDay.textContent = "—";
          cardTitle.textContent = "Sin cultos programados";
          cardTime.textContent = "";
          cardPlace.textContent = "";
          cardDesc.textContent = "No hay actos o cultos registrados para este mes. Navega por el calendario para consultar otras fechas.";
          cardOthersWrap.style.display = "none";
          return;
        }

        const activeEvent = dayEvents[selectedEventIndex] || dayEvents[0];
        cardDay.textContent = selectedDay;
        cardTitle.textContent = activeEvent.title;
        cardTime.textContent = activeEvent.time;
        cardPlace.textContent = activeEvent.place;
        cardDesc.textContent = activeEvent.desc;

        if (dayEvents.length > 1) {
          cardOthersWrap.style.display = "block";
          dayEvents.forEach(function(ev, idx) {
            if (idx === selectedEventIndex) return;
            const linkBtn = document.createElement("button");
            linkBtn.type = "button";
            linkBtn.className = "pyl-other-item";
            linkBtn.textContent = (ev.time ? ev.time + " · " : "") + ev.title + " →";
            linkBtn.addEventListener("click", function() {
              selectedEventIndex = idx;
              renderCard();
            });
            cardOthersList.appendChild(linkBtn);
          });
        } else {
          cardOthersWrap.style.display = "none";
        }
      }

      function selectFirstDayOfCurrentMonth() {
        const key = getMonthKey(currentYear, currentMonth);
        const days = Object.keys(eventsByMonth[key] || {}).map(Number).sort((a, b) => a - b);
        selectedDay = days.length ? days[0] : 0;
        selectedEventIndex = 0;
      }

      prevBtn.addEventListener("click", function() {
        currentMonth--;
        if (currentMonth < 1) {
          currentMonth = 12;
          currentYear--;
        }
        selectFirstDayOfCurrentMonth();
        renderCalendar();
        renderCard();
      });

      nextBtn.addEventListener("click", function() {
        currentMonth++;
        if (currentMonth > 12) {
          currentMonth = 1;
          currentYear++;
        }
        selectFirstDayOfCurrentMonth();
        renderCalendar();
        renderCard();
      });

      renderCalendar();
      renderCard();
    })();
    </script>
    <?php
    return ob_get_clean();
});

/* =========================================================
   4. SHORTCODE [pyl_index_cultos] (3 TARJETAS EN LA PORTADA)
   ========================================================= */
add_shortcode('pyl_index_cultos', function ($atts) {
    $atts = shortcode_atts([
        'limite' => 3,
        'orden'  => 'ultimos', // 'ultimos' (por fecha), 'proximos' (desde hoy) o 'modificados' (últimos editados)
        'url'    => '/hermandad/cultos-de-regla/',
    ], $atts);

    $cultos = pyl_obtener_cultos();
    $meses  = pyl_meses_es();
    $limite = max(1, (int) $atts['limite']);

    if ($atts['orden'] === 'proximos') {
        $hoy = current_time('Y-m-d');
        $proximos = array_values(array_filter($cultos, fn($e) => $e['date'] >= $hoy));
        $seleccion = !empty($proximos)
            ? array_slice($proximos, 0, $limite)
            : array_slice($cultos, -$limite);
    } elseif ($atts['orden'] === 'modificados') {
        usort($cultos, fn($a, $b) => $b['modified'] <=> $a['modified']);
        $seleccion = array_slice($cultos, 0, $limite);
    } else {
        // 'ultimos': los 3 últimos eventos del calendario (ordenados cronológicamente)
        $seleccion = array_slice($cultos, -$limite);
    }

    if (empty($seleccion)) {
        return '<p style="color:#4A6073;">Próximamente se publicará la agenda de cultos.</p>';
    }

    $destino = esc_url(home_url($atts['url']));

    ob_start();
    echo '<div class="pyl-index-agenda-grid">';
    foreach ($seleccion as $ev) {
        $year  = substr($ev['date'], 0, 4);
        $month = (int) substr($ev['date'], 5, 2);
        $day   = (int) substr($ev['date'], 8, 2);
        $meta  = trim($ev['time'] . ($ev['time'] && $ev['place'] ? ' · ' : '') . $ev['place']);
        ?>
        <a href="<?php echo $destino; ?>" class="pyl-agenda-card pyl-agenda-card-link">
            <div class="pyl-agenda-date-col">
                <span class="pyl-agenda-day"><?php echo esc_html($day); ?></span>
                <span class="pyl-agenda-mon"><?php echo esc_html($meses[$month]['short'] . ' ' . $year); ?></span>
            </div>
            <div class="pyl-agenda-info-col">
                <h3 class="pyl-agenda-title"><?php echo esc_html($ev['title']); ?></h3>
                <?php if ($meta) : ?>
                    <p class="pyl-agenda-meta"><?php echo esc_html($meta); ?></p>
                <?php endif; ?>
            </div>
        </a>
        <?php
    }
    echo '</div>';
    return ob_get_clean();
});

/* =========================================================
   5. SHORTCODE [pyl_index_archivo] (3 GALERÍAS DE FOOGALLERY)
   ========================================================= */
add_shortcode('pyl_index_archivo', function ($atts) {
    $atts = shortcode_atts([
        'limite'      => 3,
        'url_archivo' => '/archivo-fotografico/',
    ], $atts);

    $galerias = get_posts([
        'post_type'      => 'foogallery',
        'post_status'    => 'publish',
        'posts_per_page' => max(1, (int) $atts['limite']),
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);

    if (empty($galerias)) {
        return '<p style="color:#4A6073;">Aún no hay álbumes publicados en el archivo fotográfico.</p>';
    }

    $base_url = home_url($atts['url_archivo']);

    ob_start();
    echo '<div class="pyl-index-archive-grid">';
    foreach ($galerias as $gal) {
        $img_url = '';
        $thumb_id = get_post_thumbnail_id($gal->ID);

        if ($thumb_id) {
            $img_url = wp_get_attachment_image_url($thumb_id, 'large');
        } else {
            $attachments = get_post_meta($gal->ID, 'foogallery_attachments', true);
            if (is_array($attachments) && !empty($attachments)) {
                $img_url = wp_get_attachment_image_url((int) reset($attachments), 'large');
            }
        }

        $titulo = get_the_title($gal->ID);
        // Si el título empieza por año (ej. "2026 - Procesión..."), extrae ese año para la etiqueta
        if (preg_match('/^(\d{4})\s*[-–·]\s*(.+)$/', $titulo, $m)) {
            $anio = $m[1];
            $titulo_limpio = $m[2];
        } else {
            $anio = get_the_date('Y', $gal->ID);
            $titulo_limpio = $titulo;
        }

        $enlace = add_query_arg('gallery', $gal->post_name, $base_url);
        ?>
        <a href="<?php echo esc_url($enlace); ?>" class="pyl-archive-card">
            <div class="pyl-archive-thumb">
                <?php if ($img_url) : ?>
                    <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($titulo_limpio); ?>" loading="lazy">
                <?php endif; ?>
            </div>
            <p class="pyl-archive-kicker"><?php echo esc_html($anio . ' · ARCHIVO'); ?></p>
            <h3 class="pyl-archive-title"><?php echo esc_html($titulo_limpio); ?></h3>
        </a>
        <?php
    }
    echo '</div>';
    return ob_get_clean();
});

/* =========================================================
   5B. ENCOLADO DE DASHICONS EN FRONTEND
   ========================================================= */
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('dashicons');
});

/* =========================================================
   6. HEADER INTELIGENTE (OCULTAR AL BAJAR / MOSTRAR AL SUBIR)
   ========================================================= */
add_action('wp_footer', function () {
    ?>
    <script>
    (function () {
      const header = document.getElementById('masthead');
      if (!header) return;

      let lastY = window.scrollY;
      let ticking = false;
      const threshold = 8;

      function updateHeader() {
        const currentY = Math.max(0, window.scrollY);
        const headerHeight = header.offsetHeight || 120;
        const menuOpen = document.body.classList.contains('ast-main-header-nav-open');

        if (currentY > 10) {
          header.classList.add('pyl-header-scrolled');
        } else {
          header.classList.remove('pyl-header-scrolled');
        }

        if (menuOpen || currentY <= headerHeight) {
          header.classList.remove('pyl-header-hidden');
          lastY = currentY;
          ticking = false;
          return;
        }

        const delta = currentY - lastY;
        if (Math.abs(delta) >= threshold) {
          if (delta > 0) {
            header.classList.add('pyl-header-hidden');
          } else {
            header.classList.remove('pyl-header-hidden');
          }
          lastY = currentY;
        }
        ticking = false;
      }

      window.addEventListener('scroll', function () {
        if (!ticking) {
          window.requestAnimationFrame(updateHeader);
          ticking = true;
        }
      }, { passive: true });

      // Bloquear clic/salto a "#" en padres con desplegable del menú superior (y abrir submenú en móvil)
      document.querySelectorAll('.main-header-menu .menu-item-has-children > a.menu-link[href="#"]').forEach(function (link) {
        link.addEventListener('click', function (e) {
          e.preventDefault();
          const mobileDrawer = link.closest('#ast-mobile-popup, .ast-mobile-popup-content, .ast-mobile-header-wrap');
          if (mobileDrawer) {
            const li = link.closest('li.menu-item-has-children');
            const toggle = li ? li.querySelector(':scope > button.ast-menu-toggle') : null;
            if (toggle) toggle.click();
          }
        });
      });
    })();
    </script>
    <?php
});

/* =========================================================
   7. RUTAS RELATIVAS DINÁMICAS + SOPORTE TÚNEL EXTERNO HTTPS
   ========================================================= */
add_action('template_redirect', function () {
    if (is_admin() || wp_doing_ajax() || wp_is_json_request() || is_feed()) {
        return;
    }

    $home = rtrim(home_url(), '/');
    $base = rtrim((string) parse_url($home, PHP_URL_PATH), '/');
    $host = strtolower((string) parse_url($home, PHP_URL_HOST));

    $prefix_no_slash = ltrim($base, '/');
    $attr_pattern = $base !== ''
        ? '~\b(href|src|action|poster|data-src|data)=(["\'])/(?!/|' . preg_quote($prefix_no_slash, '~') . '(?:/|"|\'|\?|#|$))~i'
        : null;
    $srcset_pattern = $base !== ''
        ? '~\b(srcset|data-srcset)=(["\'])(.*?)\2~is'
        : null;
    $srcset_item_pattern = $base !== ''
        ? '~(^|,\s*)/(?!/|' . preg_quote($prefix_no_slash, '~') . '(?:/|\s|,|\?|#|$))~i'
        : null;

    ob_start(function ($html) use ($attr_pattern, $srcset_pattern, $srcset_item_pattern, $base, $home, $host) {
        if (stripos($html, '<html') === false) {
            return $html;
        }
        if ($host !== '' && !in_array($host, ['localhost', '127.0.0.1'], true)) {
            $home_escaped = str_replace('/', '\/', $home);
            $html = str_replace(
                [
                    'http://localhost/proyecto-gsi/wordpress',
                    'https://localhost/proyecto-gsi/wordpress',
                    'http://127.0.0.1/proyecto-gsi/wordpress',
                    'https://127.0.0.1/proyecto-gsi/wordpress',
                    'http:\/\/localhost\/proyecto-gsi\/wordpress',
                    'https:\/\/localhost\/proyecto-gsi\/wordpress',
                ],
                [
                    $home,
                    $home,
                    $home,
                    $home,
                    $home_escaped,
                    $home_escaped,
                ],
                $html
            );
        } elseif ($host === 'localhost' || $host === '127.0.0.1') {
            $html = str_replace('https://' . $host . '/proyecto-gsi/wordpress', $home, $html);
        }
        if ($attr_pattern !== null) {
            $fixed = preg_replace($attr_pattern, '$1=$2' . $base . '/', $html);
            if ($fixed !== null) {
                $html = $fixed;
            }
        }
        if ($srcset_pattern !== null && $srcset_item_pattern !== null) {
            $fixed_srcset = preg_replace_callback($srcset_pattern, function ($m) use ($srcset_item_pattern, $base) {
                $rewritten = preg_replace($srcset_item_pattern, '$1' . $base . '/', $m[3]);
                return $m[1] . '=' . $m[2] . ($rewritten !== null ? $rewritten : $m[3]) . $m[2];
            }, $html);
            if ($fixed_srcset !== null) {
                $html = $fixed_srcset;
            }
        }
        return $html;
    });
}, 1);

/* =========================================================
   8. EXPANSIÓN DE PATRONES SINCRONIZADOS EN ANÁLISIS YOAST SEO
   ========================================================= */
add_action('enqueue_block_editor_assets', function () {
    $blocks = get_posts([
        'post_type'      => 'wp_block',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
    ]);
    if (empty($blocks)) {
        return;
    }

    $map = [];
    foreach ($blocks as $b) {
        $map[(int) $b->ID] = $b->post_content;
    }

    wp_register_script('pyl-yoast-patterns', '', [], '1.0', true);
    wp_enqueue_script('pyl-yoast-patterns');
    wp_add_inline_script(
        'pyl-yoast-patterns',
        'window.pylSyncedPatterns = ' . wp_json_encode($map) . ";\n" . <<<'JS'
(function () {
  const patterns = window.pylSyncedPatterns || {};
  function expandSyncedPatterns(content, depth) {
    if (!content || typeof content !== 'string' || depth > 5) return content;
    return content.replace(/<!--\s*wp:block\s+\{[^}]*"ref"\s*:\s*(\d+)[^}]*\}\s*\/-->/g, function (match, id) {
      const replacement = patterns[id];
      return typeof replacement === 'string'
        ? expandSyncedPatterns(replacement, depth + 1)
        : match;
    });
  }

  function registerWithYoast() {
    if (!window.YoastSEO || !window.YoastSEO.app || typeof window.YoastSEO.app.registerPlugin !== 'function') {
      return false;
    }
    if (window.__pylYoastPatternsRegistered) return true;
    window.__pylYoastPatternsRegistered = true;

    window.YoastSEO.app.registerPlugin('PylSyncedPatterns', { status: 'ready' });
    window.YoastSEO.app.registerModification('content', function (data) {
      return expandSyncedPatterns(data, 0);
    }, 'PylSyncedPatterns', 10);

    if (typeof window.YoastSEO.app.refresh === 'function') {
      window.YoastSEO.app.refresh();
    }
    return true;
  }

  window.addEventListener('YoastSEO:ready', registerWithYoast);
  if (!registerWithYoast()) {
    let attempts = 0;
    const timer = setInterval(function () {
      attempts++;
      if (registerWithYoast() || attempts >= 60) {
        clearInterval(timer);
      }
    }, 250);
  }
})();
JS
    );
});