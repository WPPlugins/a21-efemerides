<?php
if (!defined('ABSPATH')) { exit; }

// --- H2. Solo se buscan usos en la pantalla de ajustes y en contenido accesible ---
if (!function_exists('a21ef_usos')) {
  function a21ef_usos() {
    $tipos = array_values(get_post_types(['public' => true]));
    $tipos = array_diff($tipos, ['attachment']);
    $tipos[] = 'wp_block';
    $titulos = [];
    $pagina = 1;
    do {
      $entradas = get_posts([
        'post_type' => array_values($tipos), 'posts_per_page' => 80, 'paged' => $pagina++,
        'post_status' => ['publish','draft','private','future','pending'],
        's' => 'foto_grupo', 'search_columns' => ['post_content'],
        'update_post_meta_cache' => false, 'update_post_term_cache' => false,
      ]);
      foreach ($entradas as $entrada) {
        if (!current_user_can('edit_post', $entrada->ID)) { continue; }
        $contenido = a21ef_etiquetas_anteriores($entrada->post_content);
        $contenido = str_replace('[[a21ef_foto_grupo]]', '', $contenido);
        if (!has_shortcode($contenido, 'a21ef_foto_grupo')) { continue; }
        $enlace = get_edit_post_link($entrada->ID);
        if ($enlace) {
          $titulos[] = sprintf('<a href="%s">%s</a>', esc_url($enlace),
            esc_html($entrada->post_title ?: '#' . $entrada->ID));
        }
      }
    } while (count($entradas) === 80);
    return implode(' · ', $titulos);
  }
}

// --- H3. Consulta voluntaria al registro asignado por IANA, sin direcciones del visitante ---
if (!function_exists('a21ef_rdap')) {
  function a21ef_rdap() {
    $host = a21ef_dominio();
    if (!filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)
      || filter_var($host, FILTER_VALIDATE_IP) || strpos($host, '.') === false) { return ''; }
    $tld = substr(strrchr($host, '.'), 1);
    $args = ['timeout' => 7, 'redirection' => 0, 'limit_response_size' => 524288,
      'user-agent' => 'A21 Efemerides/' . A21EF_VERSION];
    $res = wp_safe_remote_get('https://data.iana.org/rdap/dns.json', $args);
    if (wp_remote_retrieve_response_code($res) !== 200) { return ''; }
    $mapa = json_decode(wp_remote_retrieve_body($res), true);
    if (!is_array($mapa['services'] ?? null)) { return ''; }
    foreach ($mapa['services'] as $servicio) {
      if (!is_array($servicio[0] ?? null) || !is_array($servicio[1] ?? null)) { continue; }
      [$zonas, $urls] = $servicio;
      if (!in_array($tld, $zonas, true)) { continue; }
      foreach ($urls as $url) {
        if (!is_string($url) || strpos($url, 'https://') !== 0) { continue; }
        $r = wp_safe_remote_get(trailingslashit($url) . 'domain/' . rawurlencode($host), $args);
        if (wp_remote_retrieve_response_code($r) !== 200) { continue; }
        $ficha = json_decode(wp_remote_retrieve_body($r), true);
        if (!is_string($ficha['ldhName'] ?? null) || strtolower($ficha['ldhName']) !== $host
          || !is_array($ficha['events'] ?? null)) { continue; }
        foreach ($ficha['events'] ?? [] as $evento) {
          if (($evento['eventAction'] ?? '') !== 'registration') { continue; }
          if (!is_string($evento['eventDate'] ?? null)) { continue; }
          $fecha = substr($evento['eventDate'], 0, 10);
          if (a21ef_fecha_valida($fecha)) { return $fecha; }
        }
        break;
      }
    }
    return '';
  }
}
add_action('wp_ajax_a21ef_registro', static function () {
  if (!current_user_can('manage_options')) { wp_send_json_error(null, 403); }
  check_ajax_referer('a21ef_ajustes', 'nonce');
  wp_send_json_success(a21ef_rdap());
});
// Las dos vistas de administración comparten la configuración de la escena.
add_action('wp_ajax_a21ef_ver', static function () {
  if (!current_user_can('manage_options')) {
    wp_send_json_error(__('You do not have permission to preview scenes.', 'a21-efemerides'), 403);
  }
  if (!check_ajax_referer('a21ef_ajustes', 'nonce', false)) {
    wp_send_json_error(__('Your session has expired. Reload the settings page.', 'a21-efemerides'), 403);
  }
  $prueba = isset($_POST['escena']) && is_string($_POST['escena'])
    ? sanitize_key(wp_unslash($_POST['escena'])) : '';
  if (!$prueba) { wp_send_json_error(__('No scene selected.', 'a21-efemerides'), 400); }
  $fecha = a21ef_fecha_prueba(current_datetime());
  $p = a21ef_leer();
  if (is_wp_error($p)) {
    wp_send_json_error(__('Could not read JSON. Check permissions before changing settings.', 'a21-efemerides'), 409);
  }
  if ($prueba === 'borrador') { $p['propias']['borrador'] = ['nombre'=>'…','ano'=>'']; }
  require_once __DIR__ . '/salida.php';
  $config = a21ef_imprimir_escena($p, $prueba, $fecha, true);
  if (!$config) { wp_send_json_error(__('Scene not available. Check the event settings.', 'a21-efemerides'), 404); }
  wp_send_json_success($config);
});

// La búsqueda de usos puede recorrer muchos artículos. Solo se ejecuta a petición.
add_action('wp_ajax_a21ef_usos', static function () {
  if (!current_user_can('manage_options')) { wp_send_json_error(null, 403); }
  check_ajax_referer('a21ef_ajustes', 'nonce');
  wp_send_json_success(wp_kses_post(a21ef_usos()));
});
