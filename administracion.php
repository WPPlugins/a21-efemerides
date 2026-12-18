<?php
if (!defined('ABSPATH')) { exit; }

add_action('admin_enqueue_scripts', static function ($pantalla) {
  if ($pantalla !== 'settings_page_a21-efemerides') { return; }
  $url = plugin_dir_url(__FILE__);
  wp_enqueue_style('a21ef-admin', $url . 'admin.css', [], A21EF_VERSION);
  wp_enqueue_script('a21ef-admin', $url . 'admin.js', [], A21EF_VERSION, true);
});
if (!function_exists('a21ef_pagina')) {
  function a21ef_pagina() {
    if (!current_user_can('manage_options')) { return; }
    $idioma = [
      'aqui' => __('Preview panel', 'a21-efemerides'),
      'anual' => str_replace('{zone}', wp_timezone_string(), __('Calendar time zone · {zone}. Clock alerts follow the visitor’s local time.', 'a21-efemerides')),
      'sinCambio' => __('No time change on this site', 'a21-efemerides'),
      'exportar' => __('Download', 'a21-efemerides'),
      'perfil' => __('Walking', 'a21-efemerides'),
      'frente' => __('Greeting', 'a21-efemerides'),
      'falloImagen' => __('Image unavailable. Try again.', 'a21-efemerides'),
      'consulta' => __('Find uses', 'a21-efemerides'),
      'sinUsos' => __('No direct matches', 'a21-efemerides'),
      'confirmarLote' => __('{action} · {scope}. This changes {n} of {total} switches. Other settings stay as they are. Continue?', 'a21-efemerides'),
      'hecho' => __('Saved changes to {n} switches.', 'a21-efemerides'),
      'deshecho' => __('Batch changes reverted.', 'a21-efemerides'),
      'sinCambios' => __('No switches to change.', 'a21-efemerides'),
      'avisoAlta' => __('Event created.', 'a21-efemerides'),
      'avisoBaja' => __('Event deleted.', 'a21-efemerides'),
      'deshacer' => __('Undo', 'a21-efemerides'),
      'nuevo' => __('Create event', 'a21-efemerides'),
      'editarFicha' => __('Save changes', 'a21-efemerides'),
      'reloj' => __('Example for a one-hour time change. Keep {when}, {from} and {to} to show local times.', 'a21-efemerides'),
      'perder' => __('Leave without saving this event?', 'a21-efemerides'),
      'fechaCielo' => __('Approximate dates. Activity and peak dates vary by year. Adjust the dates here if needed.', 'a21-efemerides'),
      'cerrarAviso' => __('Dismiss notice', 'a21-efemerides'),
      'recuerdo' => __('The day after the prank', 'a21-efemerides'),
      'broma' => __('Prank', 'a21-efemerides'),
      'inocencia' => __('The prank uses the same switch as the Kings. The paper figure stays the next day.', 'a21-efemerides'),
      'soloBisiesto' => __('February 29 only occurs in leap years.', 'a21-efemerides'),
      'solapada' => __('Overlaps another event. The calendar shows which one will appear.', 'a21-efemerides'),
      'unDia' => __('Leave the end blank for one day. An earlier end continues into the next year.', 'a21-efemerides'),
      'fechar' => __('Apply dates', 'a21-efemerides'),
      'reponer' => __('Restore dates', 'a21-efemerides'),
      'ajustada' => __('Custom dates', 'a21-efemerides'),
      'predeterminada' => __('Default dates', 'a21-efemerides'),
      'hasta' => __('End (optional)', 'a21-efemerides'),
      'desde' => __('Start (day/month)', 'a21-efemerides'),
      'periodo' => __('Annual dates', 'a21-efemerides'),
      'limite' => __('Visibility', 'a21-efemerides'),
      'ids' => __('Enter 1 to 100 post or page IDs, separated by commas.', 'a21-efemerides'),
      'ninguna' => __('No matches. Try another filter.', 'a21-efemerides'),
      'aprox' => __('Approximate annual activity. Peak dates vary.', 'a21-efemerides'),
      'fallored' => __('Changes not confirmed. Your draft is still here.', 'a21-efemerides'),
      'menos' => __('Collapse dates', 'a21-efemerides'),
      'mas' => __('Show all periods', 'a21-efemerides'),
      'filas' => __('{n} of {total} rows', 'a21-efemerides'),
      'reintentar' => __('Retry', 'a21-efemerides'),
      'avisocta' => __('Choose a published page or enter a link.', 'a21-efemerides'),
      'edad2' => __('years', 'a21-efemerides'),
      'edad1' => __('year', 'a21-efemerides'),
      'reproducir' => __('Play animation', 'a21-efemerides'),
      'enlace' => __('Enter a valid HTTP(S) URL or a path starting with /.', 'a21-efemerides'),
      'invalida' => __('Enter a valid day and month.', 'a21-efemerides'),
      'conflicto' => __('Overlapping dates. Custom events take priority in creation order.', 'a21-efemerides'),
      'modificar' => __('Edit dates and name', 'a21-efemerides'),
      'confirmar' => __('Delete this event and its messages?', 'a21-efemerides'),
      'quitar' => __('Delete event', 'a21-efemerides'),
      'url' => __('Link (https:// or /path/)', 'a21-efemerides'),
      'cta' => __('Button text (optional)', 'a21-efemerides'),
      'cobertura' => __('In {year}, {a} days have animations ({pa}) and {b} days have none ({pb}).', 'a21-efemerides'),
      'usado' => __('Copied', 'a21-efemerides'),
      'registro' => __('Use this registration date', 'a21-efemerides'),
      'vacio' => __('Date unavailable. You can enter it manually.', 'a21-efemerides'),
      'borrado' => __('Saved settings', 'a21-efemerides'),
      'apagadas' => __('Disabled events', 'a21-efemerides'),
      'cambios' => __('Custom fields', 'a21-efemerides'),
      'errorVista' => __('Preview unavailable.', 'a21-efemerides'),
      'errorConexion' => __('Could not connect to the server. Try again.', 'a21-efemerides'),
      'errorRespuesta' => __('Unexpected server response (HTTP {status}). Reload or try again.', 'a21-efemerides'),
      'errorRecursos' => __('Could not load the animation files. Try again.', 'a21-efemerides'),
      'fechaWeb' => __('Domain anniversary', 'a21-efemerides'),
      'hoy' => __('Today', 'a21-efemerides'),
      'anterior' => __('Previous', 'a21-efemerides'),
      'siguiente' => __('Next', 'a21-efemerides'),
      'prueba' => __('Preview only this year', 'a21-efemerides'),
      'titulo' => __('Title', 'a21-efemerides'),
      'saludo' => __('Greeting', 'a21-efemerides'),
      'adios' => __('Farewell', 'a21-efemerides'),
      'lluvia' => __('Geminids greeting', 'a21-efemerides'),
      'izquierda' => __('Left screen', 'a21-efemerides'),
      'derecha' => __('Right screen', 'a21-efemerides'),
      'editar' => __('Edit messages', 'a21-efemerides'),
      'propio' => __('Edit custom messages', 'a21-efemerides'),
      'restaurar' => __('Restore default', 'a21-efemerides'),
      'personal' => __('Custom message', 'a21-efemerides'),
      'normal' => __('Default message', 'a21-efemerides'),
      'nota' => __('Saved automatically. Use {edad} for the number of years on anniversaries.', 'a21-efemerides'),
      'cerrar' => __('Close', 'a21-efemerides'),
      'cero' => __('Animations are disabled for visitors. You can still preview them in the calendar.', 'a21-efemerides'),
      'una' => __('One greeting per session, even across pages and tabs.', 'a21-efemerides'),
      'guardando' => __('Saving…', 'a21-efemerides'),
      'guardado' => __('Saved', 'a21-efemerides'),
      'cifras' => __('{on} enabled · {off} disabled', 'a21-efemerides'),
      'veces' => __('Appearances per session', 'a21-efemerides'),
      'minutos' => __('Interval in minutes', 'a21-efemerides'),
      'varias' => __('Up to {n} appearances per session, at least {m} min apart. Playback waits until the visitor returns to the tab.', 'a21-efemerides'),
    ];
    $datos = a21ef_leer();
    $error = is_wp_error($datos);
    if ($error) {
      echo '<div class="notice notice-error inline"><p>';
      esc_html_e('Could not read JSON. Check permissions before changing settings.', 'a21-efemerides');
      echo '</p></div>';
      return;
    }
    $hoy = current_datetime();
    $dia = (int) $hoy->format('md');
    $catalogo = a21ef_catalogo();
    $escenas = count($catalogo) - count(a21ef_relojes()) + 7; // Seis escenas de presentación y un reloj.
    $actual = (int) $hoy->format('Y');
    $ano = a21ef_ano($actual);
    if ($ano !== $actual) { $dia = 0; }
    $pizarras = a21ef_pizarras($datos);
    $web = a21ef_fecha_web($datos);
    $propias = $datos['propias'] ?? [];
    $rangos = $datos['rangos'] ?? [];
    [$tramos, $con, $opciones, $originales] = a21ef_anual($ano, $pizarras, $propias, $rangos);
    $sin = 365 + (int) $hoy->setDate($ano,1,1)->format('L') - $con;
    $origen = a21ef_origen();
    foreach ($pizarras as $id => [$regla, $inicio, $titulo, $mensaje]) {
      $nombre = $id === 'andy' ? $catalogo['web'][0] : a21ef_presentadora($id);
      $catalogo[$id] = [$nombre, $titulo];
      if ($inicio) { $origen[$id] = $inicio; }
    }
    foreach ($propias as $clave => $evento) {
      $catalogo[$clave] = [__('Presenter', 'a21-efemerides'), $evento['nombre']];
      if ($evento['ano']) { $origen[$clave] = (int) $evento['ano']; }
    }
    require_once __DIR__ . '/historias.php';
    $idioma['descripcion'] = __('Story on the daily page', 'a21-efemerides');
    $idioma['intervalo'] = __('Show one more interval', 'a21-efemerides');
    $idioma['intervalos'] = __('Show {n} more intervals', 'a21-efemerides');
    $idioma['resultados'] = __('Matches in this batch: {n}', 'a21-efemerides');
    $idioma['enlaceBase'] = __('More information', 'a21-efemerides');
    $idioma['ocultar'] = __('Hide the link for this event', 'a21-efemerides');
    $idioma['destino'] = a21ef_pagina_url($datos);
    $idioma['reiniciar'] = __('Restore the original settings? Custom events and messages will be removed. Pages and coupons will be kept.', 'a21-efemerides');
    $idioma['sustituir'] = __('Replace settings and custom events with this copy? Check the links before importing.', 'a21-efemerides');
    $idioma['fallo'] = __('Could not complete the operation.', 'a21-efemerides');
    $bases = [];
    foreach (array_keys($catalogo) as $clave) {
      $bases[$clave] = a21ef_campos($clave, $propias);
      $bases[$clave]['descripcion'] = a21ef_historia($clave);
    }
    $inactivas = $datos['inactivas'] ?? [];
    $filas = [];
    foreach ($tramos as [$inicio, $fin, $id]) {
      $rango = a21ef_fecha_corta($inicio);
      if ($inicio !== $fin) { $rango .= ' – ' . a21ef_fecha_corta($fin); }
      $filas[$id][] = [$inicio, $fin, $rango];
    }
    // Las pruebas siguen disponibles aunque una fiesta móvil ocupe esa fecha este año.
    foreach ($pizarras as $id => $evento) {
      if (!isset($filas[$id])) { $filas[$id] = []; }
    }
    foreach (array_keys($catalogo) as $clave) {
      if ($clave !== 'inocentes' && !isset($filas[$clave])) { $filas[$clave] = []; }
    }
    ?>
    <div class="wrap a21ef-panel">
      <div class="a21ef-portada">
        <div class="a21ef-salto">
          <h1>A21 Efemérides – Marketing estacional</h1>
          <span class="a21ef-version">v<?php echo esc_html(A21EF_VERSION); ?></span>
        </div>
        <p><?php esc_html_e('Surprise visitors with animated characters and custom greetings on special dates. Bring your site to life and support seasonal marketing campaigns.', 'a21-efemerides'); ?></p>
        <div id="a21ef-avisos" aria-live="polite"></div>
        <figure id="a21ef-foto"><?php echo wp_kses_post(a21ef_foto()); ?>
          <figcaption><?php esc_html_e('To display the photo on a page, use this shortcode', 'a21-efemerides'); ?> <code>[a21ef_foto_grupo]</code>
            <button type="button" class="button-link" id="a21ef-copiar" aria-live="polite"><?php esc_html_e('Copy', 'a21-efemerides'); ?></button>
            <span><button type="button" class="button-link" id="a21ef-usos"><?php echo esc_html($idioma['consulta']); ?></button>
              <span role="status" id="a21ef-enlaces"></span></span>
          </figcaption>
        </figure>
      </div>
      <section class="a21ef-preferencias" data-url="<?php echo esc_url(admin_url('admin-ajax.php')); ?>"
        data-nonce="<?php echo esc_attr(wp_create_nonce('a21ef_ajustes')); ?>">
        <h2><?php esc_html_e('Automatic playback', 'a21-efemerides'); ?></h2>
        <div class="a21ef-barras">
        <?php
        $barras = [
          'total' => [__('Appearances per session', 'a21-efemerides'), 0],
          'minutos' => [__('Interval between appearances', 'a21-efemerides'), 1],
        ];
        foreach ($barras as $clave => [$texto, $min]) {
          $inactivo = $clave === 'minutos' && $datos['total'] < 2;
          ?>
          <div class="a21ef-control">
            <label for="a21ef-<?php echo esc_attr($clave); ?>"><?php echo esc_html($texto); ?></label>
            <output for="a21ef-<?php echo esc_attr($clave); ?>"><?php echo esc_html($datos[$clave] .
              ($clave === 'minutos' ? ' min' : '')); ?></output>
            <input id="a21ef-<?php echo esc_attr($clave); ?>" type="range" min="<?php echo (int) $min; ?>"
              max="10" step="1" value="<?php echo (int) $datos[$clave]; ?>" <?php disabled($inactivo); ?>>
            <div class="a21ef-escala" aria-hidden="true">
              <?php for ($paso = $min; $paso <= 10; $paso++) { ?>
                <span><?php echo (int) $paso; ?></span>
              <?php } ?>
            </div>
          </div><?php
        }
        ?></div>
        <p class="a21ef-resumen" aria-live="polite"></p>
        <p class="description"><?php echo esc_html(__('Cached pages switch scenes for up to 31 days. Clear page caches after edits or updates.', 'a21-efemerides')); ?></p>
        <details class="a21ef-alcance"><summary><?php echo esc_html(__('Where to show the animations', 'a21-efemerides')); ?> · <span></span></summary>
          <select id="a21ef-lugar" data-actual="<?php echo esc_attr($datos['lugar'] ?? 'all'); ?>" aria-label="<?php esc_attr_e('Visibility', 'a21-efemerides'); ?>"><option value="all"><?php echo esc_html(__('Entire site', 'a21-efemerides')); ?></option><option value="home"><?php echo esc_html(__('Homepage', 'a21-efemerides')); ?></option><option value="blog"><?php echo esc_html(__('Blog and posts', 'a21-efemerides')); ?></option><option value="shop"><?php echo esc_html(__('WooCommerce shop', 'a21-efemerides')); ?></option><option value="only"><?php echo esc_html(__('Only selected IDs', 'a21-efemerides')); ?></option><option value="except"><?php echo esc_html(__('Exclude selected IDs', 'a21-efemerides')); ?></option></select>
          <label hidden><?php echo esc_html(__('Page or post IDs', 'a21-efemerides')); ?>
          <input id="a21ef-ids" type="text" placeholder="12, 35, 108" value="<?php echo esc_attr(implode(', ', $datos['ids'] ?? [])); ?>"></label>
          <p><?php echo esc_html(__('The checkout page stays excluded. Shop requires WooCommerce.', 'a21-efemerides')); ?></p>
        </details>
        <p class="a21ef-estado"  role="status"></p>
      </section>
      <section class="a21ef-preferencias a21ef-extra">
        <div><h2><label for="a21ef-fecha-web"><?php esc_html_e('Domain anniversary', 'a21-efemerides'); ?></label> · <?php echo esc_html(a21ef_dominio()); ?></h2>
          <input type="date" id="a21ef-fecha-web" value="<?php echo esc_attr($web); ?>"
            max="<?php echo esc_attr($hoy->format('Y-m-d')); ?>">
          <button type="button" class="button" id="a21ef-rdap"><?php esc_html_e('Look up registration date', 'a21-efemerides'); ?></button>
          <p class="description"><?php echo esc_html(__('Optional IANA/RDAP lookup. Registration may predate launch.', 'a21-efemerides')); ?></p>
          <div role="status" id="a21ef-propuesta"></div>
        </div>
        <div><h2><?php echo esc_html(__('Custom events', 'a21-efemerides')); ?></h2>
          <button type="button" class="button button-primary" id="a21ef-nueva" <?php disabled(count($propias) >= 20); ?>><?php echo esc_html(__('+ Add event', 'a21-efemerides')); ?></button>
          <button class="button" type="button" id="a21ef-propias" <?php disabled(!$propias); ?>><?php echo esc_html(__('View custom events', 'a21-efemerides')); ?> (<?php echo (int) count($propias); ?>/20)</button>
          <p class="description"><?php echo esc_html(__('Annual dates or ranges. Your events take priority, oldest first.', 'a21-efemerides')); ?></p>
        </div>
      </section>
      <form class="a21ef-preferencias" id="a21ef-alta" hidden>
        <div class="a21ef-datos">
          <label><?php echo esc_html(__('Event name', 'a21-efemerides')); ?><input type="text" required maxlength="60" name="nombre"></label>
          <label><?php echo esc_html(__('Start (day/month)', 'a21-efemerides')); ?><input type="text" name="inicio" placeholder="15/05" required maxlength="5"></label>
          <label><?php echo esc_html(__('End (optional)', 'a21-efemerides')); ?><input type="text" name="fin" placeholder="20/05" maxlength="5"></label>
          <label><?php echo esc_html(__('Origin year (optional)', 'a21-efemerides')); ?><input name="ano" type="number" min="1000" max="<?php echo (int) $actual; ?>" placeholder="1998"></label>
        </div>
        <div id="a21ef-borrador"></div>
        <button type="submit" class="button button-primary"><?php echo esc_html($idioma['nuevo']); ?></button>
        <button class="button" type="reset"><?php echo esc_html(__('Cancel', 'a21-efemerides')); ?></button>
      </form>
      <?php a21ef_panel($datos); ?>
      <section class="a21ef-calendario" id="a21ef-calendario"
        data-nuevo="<?php echo esc_attr(wp_json_encode(a21ef_campos('nuevo', ['nuevo'=>['nombre'=>'']]))); ?>"
        data-originales="<?php echo esc_attr(wp_json_encode($originales)); ?>"
        data-rangos="<?php echo esc_attr(wp_json_encode((object) $rangos)); ?>"
        data-propias="<?php echo esc_attr(wp_json_encode((object) $propias)); ?>"
        data-origen="<?php echo esc_attr(wp_json_encode($origen)); ?>"
        data-idioma="<?php echo esc_attr(wp_json_encode($idioma)); ?>"
        data-bases="<?php echo esc_attr(wp_json_encode($bases)); ?>"
        data-textos="<?php echo esc_attr(wp_json_encode((object) ($datos['textos'] ?? []))); ?>" data-opciones="<?php echo esc_attr(wp_json_encode($opciones)); ?>"
        data-ano="<?php echo (int) $ano; ?>" data-dias="<?php echo (int) ($con + $sin); ?>" data-hoy="<?php echo (int) $dia; ?>">
        <div class="a21ef-cabecera"><h2><?php echo esc_html(__('Events and campaigns calendar', 'a21-efemerides')); ?></h2>
          <label><?php echo esc_html(__('Year', 'a21-efemerides')); ?> <select id="a21ef-ano">
            <?php for ($y=$actual; $y<=$actual+3; $y++) { ?>
              <option <?php selected($ano,$y); ?>><?php echo (int) $y; ?></option>
            <?php } ?>
          </select></label>
          <span class="a21ef-cobertura" aria-live="polite"><?php
            /* translators: 1: year, 2: active days, 3: remaining days. */
            printf(esc_html__('%1$d · %2$d days with animations · %3$d days without animations',
            'a21-efemerides'), (int) $ano, (int) $con, (int) $sin); ?></span>
        </div>
        <p class="a21ef-contadores"><strong><?php
          /* translators: 1: illustrated scenes, 2: events. */
          printf(esc_html__('%1$d illustrated scenes · %2$d events',
          'a21-efemerides'), (int) $escenas, count($catalogo) + (int) isset($catalogo['drupalwiki'])); ?></strong>
          <span id="a21ef-cifras" aria-live="polite"></span></p>
        <p class="description"><?php echo esc_html($idioma['anual']); ?></p>
        <div class="a21ef-filtros">
          <input id="a21ef-buscar" type="search" aria-label="<?php esc_attr_e('Search', 'a21-efemerides'); ?>" placeholder="<?php esc_attr_e('Search', 'a21-efemerides'); ?>…">
          <select id="a21ef-mes" aria-label="<?php esc_attr_e('Month', 'a21-efemerides'); ?>"><option value=""><?php echo esc_html(__('All months', 'a21-efemerides')); ?></option>
            <?php for ($m = 1; $m <= 12; $m++) { ?>
              <option value="<?php echo (int) $m; ?>"><?php echo esc_html(wp_date('F', $hoy->setDate($ano,$m,1)->getTimestamp())); ?></option>
            <?php } ?>
          </select>
          <select id="a21ef-tema" aria-label="<?php esc_attr_e('Topic', 'a21-efemerides'); ?>"><option value=""><?php echo esc_html(__('All topics', 'a21-efemerides')); ?></option><option value="security"><?php echo esc_html(__('Cybersecurity', 'a21-efemerides')); ?></option><option value="tech"><?php echo esc_html(__('Technology', 'a21-efemerides')); ?></option><option value="science"><?php echo esc_html(__('Science', 'a21-efemerides')); ?></option><option value="sky"><?php echo esc_html(__('Astronomy', 'a21-efemerides')); ?></option><option value="fest"><?php echo esc_html(__('Celebrations', 'a21-efemerides')); ?></option><option value="own"><?php echo esc_html(__('Own dates', 'a21-efemerides')); ?></option></select>
          <select id="a21ef-estado" aria-label="<?php esc_attr_e('Status', 'a21-efemerides'); ?>"><option value=""><?php echo esc_html(__('All statuses', 'a21-efemerides')); ?></option><option value="on"><?php echo esc_html(__('Enabled', 'a21-efemerides')); ?></option><option value="off"><?php echo esc_html(__('Disabled', 'a21-efemerides')); ?></option><option value="propias"><?php echo esc_html(__('Custom events', 'a21-efemerides')); ?></option><option value="edit"><?php echo esc_html(__('Customized', 'a21-efemerides')); ?></option><option value="dates"><?php esc_html_e('Custom dates', 'a21-efemerides'); ?></option><option value="cta"><?php echo esc_html(__('With button', 'a21-efemerides')); ?></option></select>
          <details class="a21ef-lote">
            <summary class="button"><?php echo esc_html(__('Bulk actions', 'a21-efemerides')); ?></summary>
            <div>
              <label><?php echo esc_html(__('Apply to', 'a21-efemerides')); ?><select id="a21ef-grupo">
                <option value="visible"><?php echo esc_html(__('Filtered rows', 'a21-efemerides')); ?></option>
                <option value="all"><?php echo esc_html(__('Entire calendar', 'a21-efemerides')); ?></option>
              </select></label>
              <label><?php echo esc_html(__('Action', 'a21-efemerides')); ?><select id="a21ef-accion">
                <option value="on"><?php echo esc_html(__('Enable', 'a21-efemerides')); ?></option>
                <option value="off"><?php echo esc_html(__('Disable', 'a21-efemerides')); ?></option>
                <option value="flip"><?php echo esc_html(__('Invert selection', 'a21-efemerides')); ?></option>
              </select></label>
              <button class="button button-primary" id="a21ef-aplicar" type="button"><?php esc_html_e('Apply','a21-efemerides'); ?></button>
            </div>
          </details>
        </div>
        <div class="a21ef-cuenta"><span class="a21ef-resultados" role="status"></span>
          <button type="button" class="button-link" id="a21ef-reset" hidden><?php echo esc_html(__('Clear filters', 'a21-efemerides')); ?></button>
          <button type="button" class="button-link" id="a21ef-deshacer" hidden><?php echo esc_html($idioma['deshacer']); ?></button>
        </div>
        <table class="widefat striped"><thead><tr><th class="a21ef-num" scope="col">#</th><th><?php esc_html_e('Active', 'a21-efemerides'); ?></th><th><?php esc_html_e('Date', 'a21-efemerides'); ?></th><th><?php esc_html_e('Event', 'a21-efemerides'); ?></th><th><?php esc_html_e('Character', 'a21-efemerides'); ?></th><th class="a21ef-prueba" scope="col"><?php echo esc_html(__('Previews', 'a21-efemerides')); ?></th></tr></thead><tbody>
        <?php foreach ($filas as $id => $rangos) { ?>
          <tr data-tema="<?php echo esc_attr(a21ef_tema($id)); ?>"><td class="a21ef-num"></td><td class="a21ef-activar">
            <input class="a21ef-interruptor a21ef-evento" type="checkbox" role="switch"
              value="<?php echo esc_attr($id); ?>" aria-label="<?php echo esc_attr($catalogo[$id][1]); ?>"
              <?php checked(!in_array($id, $inactivas, true)); ?>>
          </td><td class="a21ef-fecha">
            <?php if (!$rangos) { esc_html_e('Preview only this year', 'a21-efemerides'); } ?>
            <?php foreach ($rangos as [$inicio, $fin, $rango]) { ?>
              <span class="a21ef-tramo" data-inicio="<?php echo (int) $inicio; ?>" data-fin="<?php echo (int) $fin; ?>">
                <?php echo esc_html($rango); ?>
              </span>
            <?php } ?>
          </td>
          <td class="a21ef-titulo"><button type="button" class="button-link a21ef-editar"
            aria-expanded="false" aria-label="<?php echo esc_attr(__('Edit messages', 'a21-efemerides') . ' · ' . $catalogo[$id][1]); ?>"
            title="<?php esc_attr_e('Edit messages', 'a21-efemerides'); ?>" ><span aria-hidden="true" class="dashicons dashicons-edit"></span><span><?php echo esc_html($catalogo[$id][1]); ?></span></button><?php
            if (isset($origen[$id])) {
              $edad = $ano - (int) $origen[$id];
              /* translators: %d is the anniversary number in the selected year. */
              $aniversario = sprintf(__('Anniversary number %d', 'a21-efemerides'), $edad);
              if ($edad === 1) { $aniversario = __('First anniversary', 'a21-efemerides'); }
              echo ' <span class="a21ef-aniversario">(' . (int) $origen[$id] . ') · ' . esc_html($aniversario) . '</span>';
            } ?></td>
          <td class="a21ef-personaje"><?php echo esc_html($catalogo[$id][0]); ?></td>
          <td class="a21ef-prueba"><?php if (in_array($id, ['reyes', 'noel'], true)) { ?>
            <details class="a21ef-variantes">
              <summary class="button-link"><?php esc_html_e('Preview', 'a21-efemerides'); ?></summary>
              <ul>
              <?php
              $variantes = $id === 'noel' ? [
                'noel' => __('Regular walk', 'a21-efemerides'),
                'noelgem' => __('With Geminids (Dec 13 and 14)', 'a21-efemerides'),
              ] : [
                'reyes' => __('Regular walk', 'a21-efemerides'),
                'inocentes' => __('Holy Innocents’ prank (Dec 28)', 'a21-efemerides'),
                'recuerdo' => __('King with paper figure (Dec 29)', 'a21-efemerides'),
              ];
              foreach ($variantes as $variante => $nombre) { ?>
                <li><span><?php echo esc_html($nombre); ?></span>
                  <?php a21ef_probar($variante); ?></li>
              <?php } ?>
              </ul>
            </details>
          <?php } else { a21ef_probar($id); } ?></td></tr>
        <?php } ?></tbody></table>
      </section>
      <section class="a21ef-preferencias a21ef-limpieza">
        <label><input id="a21ef-borrar" class="a21ef-interruptor" type="checkbox" role="switch"
          aria-describedby="a21ef-explica" <?php checked($datos['borrar'] ?? true); ?>>
          <strong><?php esc_html_e('Delete settings on uninstall', 'a21-efemerides'); ?></strong></label>
        <p id="a21ef-explica"><?php esc_html_e('When enabled, deleting the plugin through WordPress removes its settings. Deactivation always preserves them.', 'a21-efemerides'); ?></p>
        <details id="a21ef-detalle" data-bytes="<?php echo (int) wp_filesize(a21ef_archivo()); ?>">
          <summary></summary><ul></ul>
        </details>
        <button id="a21ef-restablecer" type="button" class="button"><?php echo esc_html(__('Restore defaults', 'a21-efemerides')); ?></button>
        <button id="a21ef-exportar" type="button" class="button"><?php echo esc_html(__('Export settings', 'a21-efemerides')); ?></button>
        <button id="a21ef-importar" type="button" class="button"><?php echo esc_html(__('Import settings', 'a21-efemerides')); ?></button>
        <input hidden type="file" id="a21ef-archivo" accept=".json">
        <button id="a21ef-recuperar" aria-describedby="a21ef-previos" type="button" class="button" hidden><?php echo esc_html(__('Recover previous settings', 'a21-efemerides')); ?></button>
        <p id="a21ef-previos" class="description" hidden><?php echo esc_html(__('Restores the copy saved before the last reset or import in this tab.', 'a21-efemerides')); ?></p>
      </section>
      <div class="a21ef-autor">
        <section>
          <img loading="lazy" src="<?php echo esc_url(plugins_url('andy-garcia.webp', __FILE__)); ?>" width="80" height="80" alt="">
          <h2><?php echo esc_html(__('Andy García', 'a21-efemerides')); ?></h2>
          <p><?php echo esc_html(__('Web and high-performance eCommerce developer by vocation. WordPress, SEO and AI. No magic potions or miracles.', 'a21-efemerides')); ?></p>
          <a class="button button-primary" href="https://www.andy21.com/bio/" target="_blank" rel="noopener noreferrer"><?php echo esc_html(__('Meet Andy García', 'a21-efemerides')); ?></a>
        </section>
        <section>
          <img loading="lazy" src="<?php echo esc_url(plugins_url('curso.webp', __FILE__)); ?>" width="80" height="80" alt="">
          <h2><?php echo esc_html(__('Learn WordPress from scratch', 'a21-efemerides')); ?></h2>
          <p><?php echo esc_html(__('Personal training to create and run your website, blog or online store with WordPress and AI.', 'a21-efemerides')); ?></p>
          <a class="button button-primary" href="https://www.andy21.com/aprende-wordpress-desde-cero/" target="_blank" rel="noopener noreferrer"><?php echo esc_html(__('Explore the WordPress course', 'a21-efemerides')); ?></a>
        </section>
        <section>
          <img loading="lazy" src="<?php echo esc_url(plugins_url('andy21.png', __FILE__)); ?>" width="80" height="80" alt="">
          <h2><?php echo esc_html('Andy21.com'); ?></h2>
          <p><?php echo esc_html(__('I bring over 30 years of experience and custom tools to your website so you can focus on selling.', 'a21-efemerides')); ?></p>
          <a class="button button-primary" href="https://www.andy21.com/contactar/" target="_blank" rel="noopener noreferrer"><?php echo esc_html(__('Contact Andy21.com', 'a21-efemerides')); ?></a>
        </section>
      </div>
    </div>
    <?php
  }
}

// La ayuda se registra solo al cargar esta pantalla.
add_action('load-settings_page_a21-efemerides', static function () {
  if (wp_next_scheduled('a21_efemerides_renovar')) { wp_clear_scheduled_hook('a21_efemerides_renovar'); }
  $pantalla = get_current_screen();
  if (!$pantalla) { return; }
  $temas = [
    [__('How it works', 'a21-efemerides'),
      __('Choose zero to stop automatic walks without disabling previews or shortcodes. One visit shares the limit across tabs of this site. For repeats, the interval starts when the walk ends. The next walk waits for a visible tab.', 'a21-efemerides'),
      __('Both stops are measured from the side the character enters. Click or tap to reveal its link, or show it at farewell too. Pause, resume or skip the walk. Escape skips it. Reduced motion is respected. Checkout is excluded.', 'a21-efemerides')],
    [__('Calendar', 'a21-efemerides'),
      __('The year selector previews coverage. Edits apply every year. Use the name or pencil to edit dates and messages. Restore the original dates for movable events. Use {edad} for anniversaries. Test here or on the homepage and download poses from the preview.', 'a21-efemerides'),
      __('Add up to 20 events in day/month format. Leave the end empty for one day. An earlier end crosses New Year. Filters only change the view. Review the scope before confirming a batch. Undo it before reloading or running another batch.', 'a21-efemerides'),
      __('Custom dates take priority in creation order, followed by the domain anniversary and edited dates. Clock changes follow the visitor’s time zone. Meteor windows are approximate. When a shower coincides with another event, the daily story also explains the meteors.', 'a21-efemerides')],
    [__('Daily page and gift', 'a21-efemerides'),
      __('Select a page or create a draft. New drafts use a full-width template when clearly available. Preview before publishing. Default links need a public page. Custom links take priority. Search or load more results to find pages and coupons.', 'a21-efemerides'),
      __('[a21ef_foto_grupo] displays the photo. [a21ef_hoy] shows the greeting, story and farewell, or the next event on quiet days. Exclude the daily page from full-page caching. Uninstalling keeps the page. Check for manual edits before moving it to the trash.', 'a21-efemerides'),
      __('[a21ef_regalo] offers the same public WooCommerce coupon on active dates. Copying the code does not apply it. The cart checks the discount and any extra rules. Email-restricted, expired or exhausted coupons stay hidden.', 'a21-efemerides')],
    [__('Storage and performance', 'a21-efemerides'),
      __('Automatic playback needs HTTPS, Web Locks and session storage. The drawing and player load only when needed. Refresh page caches after edits and at least every 31 days. Upcoming messages are public. The optional domain lookup contacts IANA and the registry.', 'a21-efemerides'),
      __('Export omits page and coupon IDs. Check both after importing. The last import or reset can be undone in this tab if session storage is available. Deactivating keeps the settings file in uploads. The uninstall switch controls its removal.', 'a21-efemerides')],
  ];
  foreach ($temas as $n => $tema) {
    $titulo = array_shift($tema);
    $pantalla->add_help_tab(['id' => 'a21ef-ayuda-' . $n, 'title' => $titulo,
      'content' => '<p>' . implode('</p><p>', array_map('esc_html', $tema)) . '</p>']);
  }
}, 20);
