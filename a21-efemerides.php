<?php
/**
 * Plugin Name: A21 Efemérides – Marketing estacional
 * Description: Surprise visitors with animated characters and custom greetings on special dates. Bring your site to life and support seasonal marketing campaigns.
 * Version: 2.0.2
 * Autor: Andy Garcia - Andy21.com - v2.0.2 (17/12/2026 09:28) · Europe/Madrid
 * Author: Andy García
 * Author URI: https://www.andy21.com/
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Domain Path: /languages
 * Text Domain: a21-efemerides
 */

if (!defined('ABSPATH')) { exit; }

// La traducción incluida solo se abre cuando hay texto que mostrar.
if (!function_exists('a21ef_idioma')) {
  function a21ef_idioma() {
    if (is_textdomain_loaded('a21-efemerides')) { return; }
    $locale = determine_locale();
    if (strpos($locale, 'es_') !== 0 && $locale !== 'es') { return; }
    // Dar prioridad al paquete de idioma del directorio para la variante elegida.
    $archivo = WP_LANG_DIR . '/plugins/a21-efemerides-' . $locale . '.mo';
    if (is_readable($archivo) || is_readable(substr($archivo, 0, -3) . '.l10n.php')) {
      if (load_textdomain('a21-efemerides', $archivo, $locale)) { return; }
    }
    load_textdomain('a21-efemerides', __DIR__ . '/languages/a21-efemerides-es_ES.mo', $locale);
  }
}
add_action('load-plugins.php', 'a21ef_idioma', 1);
// --- 00. Configuración y catálogo ---
if (!defined('A21EF_VERSION')) { define('A21EF_VERSION', '2.0.2'); }
// --- 01. Escenas fijas por prioridad (incluidos ambos extremos) ---
if (!function_exists('a21ef_periodos')) {
  function a21ef_periodos() {
    return [
      [119,119,'unix'], [520,520,'medida'], [630,630,'segundo'],
      [101,106,'reyes'], [208,208,'gemini'], [228,228,'andalucia'], [314,314,'claude'],
      [331,331,'backup'], [423,423,'quijote'],
      [430,430,'web'], [504,504,'astrobot'], [527,527,'wp'], [608,608,'php'],
      [913,913,'programador'], [927,927,'woo'],
      [1031,1031,'gato'], [1103,1103,'grok'],
      [1130,1130,'chatgpt'], [1206,1225,'noel'], [1226,1227,'reyes'],
      [1228,1228,'inocentes'], [1229,1229,'recuerdo'], [1230,1231,'reyes'],
      // Al final, los intervalos completos para recuperar los días de las fiestas apagadas.
      [416,425,'liridas'], [717,824,'perseidas'], [1002,1107,'orionidas'], [1204,1217,'geminidas'],
    ];
  }
}
// --- H1. Fechas de Carnaval según la Pascua gregoriana ---
if (!function_exists('a21ef_moviles')) {
  function a21ef_moviles($ano) {
    // Cómputo gregoriano de Meeus: epacta y corrección del domingo de Pascua.
    $a = $ano % 19;
    $b = intdiv($ano, 100);
    $c = $ano % 100;
    $h = (19 * $a + $b - intdiv($b, 4) - intdiv($b - intdiv($b + 8, 25) + 1, 3) + 15) % 30;
    $l = (32 + 2 * ($b % 4) + 2 * intdiv($c, 4) - $h - $c % 4) % 7;
    $base = $h + $l - 7 * intdiv($a + 11 * $h + 22 * $l, 451) + 114;
    $pascua = new DateTimeImmutable(sprintf('%04d-%02d-%02d', $ano, intdiv($base, 31),
      $base % 31 + 1), new DateTimeZone('UTC'));
    $rangos = [];
    foreach ([[51, 47, 'carnaval'], [7, 0, 'santa']] as [$desde, $hasta, $id]) {
      $inicio = (int) $pascua->modify("-$desde days")->format('md');
      $fin = (int) $pascua->modify("-$hasta days")->format('md');
      $rangos[] = [$inicio, $fin, $id];
    }
    return $rangos;
  }
}

if (!function_exists('a21ef_indice')) {
  function a21ef_indice() {
    return [
      'iphone' => ['109', 2007],
      'logica' => ['114', 0],
      'drupalwiki' => ['115', 2001],
      'privacidad' => ['128', 0],
      'internetsegura' => ['sid', 0],
      'mujerciencia' => ['211', 0],
      'ingenieria' => ['304', 0],
      'propuestaweb' => ['312', 1989],
      'aprendizaje' => ['319', 0],
      'agua' => ['322', 0],
      'meteo' => ['323', 0],
      'git' => ['407', 2005],
      'gagarin' => ['412', 1961],
      'genoma' => ['414', 2003],
      'luz' => ['516', 0],
      'telecom' => ['517', 0],
      'accesibilidad' => ['gaad', 0],
      'ambiente' => ['605', 0],
      'tereshkova' => ['616', 1963],
      'turing' => ['623', 1912],
      'linux' => ['825', 1991],
      'chrome' => ['902', 2008],
      'google' => ['904', 1998],
      'polilla' => ['909', 1947],
      'ozono' => ['916', 0],
      'nasa' => ['1001', 1958],
      'rayosx' => ['1108', 1895],
      'firefox' => ['1109', 2004],
      'diaciencia' => ['1110', 0],
      'windows' => ['1120', 1985],
      'darwin' => ['1124', 1859],
      'sms' => ['1203', 1992],
      'github' => ['410', 2008],
      'dominio' => ['315', 1985],
      'ethernet' => ['522', 1973],
      'ipvseis' => ['606', 2012],
      'appstore' => ['710', 2008],
      'jquery' => ['826', 2006],
      'css' => ['512', 1998],
      'pdf' => ['615', 1993],
      'arpanet' => ['1029', 1969],
      'bitcoin' => ['112', 2009],
      'ethereum' => ['730', 2015],
      'letsencrypt' => ['914', 2015],
      'joomla' => ['917', 2005],
      'instagram' => ['1006', 2010],
      'morris' => ['1102', 1988],
      'aes' => ['1126', 2001],
      'facebook' => ['204', 2004],
      'twitter' => ['321', 2006],
      'linkedin' => ['505', 2003],
      'gatos' => ['808', 0],
      'aspirador' => ['918', 2002],
      'wannacry' => ['512', 2017],
      'videofalsa' => ['626', 2024],
      'extorsion' => ['827', 2025],
      'dyn' => ['1021', 2016],
      'espionaje' => ['1113', 2025],
      'andy' => ['domain', 0],
    ];
  }
}
if (!function_exists('a21ef_archivo')) {
  function a21ef_archivo() {
    $subidas = wp_get_upload_dir();
    return trailingslashit($subidas['basedir']) . 'a21-efemerides/ajustes.json';
  }
}
if (!function_exists('a21ef_limites')) {
  function a21ef_limites($total, $minutos) {
    return is_int($total) && $total >= 0 && $total <= 10
      && is_int($minutos) && $minutos >= 1 && $minutos <= 10;
  }
}
if (!function_exists('a21ef_fecha_valida')) {
  function a21ef_fecha_valida($fecha) {
    if ($fecha === '') { return true; }
    if (!is_string($fecha) || !preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $fecha)) { return false; }
    return checkdate((int) substr($fecha, 5, 2), (int) substr($fecha, 8), (int) substr($fecha, 0, 4));
  }
}
// Se usa un año bisiesto para permitir fechas anuales como el 29 de febrero.
if (!function_exists('a21ef_rango_valido')) {
  function a21ef_rango_valido($rango) {
    return is_array($rango) && count($rango) === 2 && isset($rango['inicio'], $rango['fin'])
      && is_string($rango['inicio']) && is_string($rango['fin'])
      && a21ef_fecha_valida('2000-' . $rango['inicio'])
      && ($rango['fin'] === '' || a21ef_fecha_valida('2000-' . $rango['fin']));
  }
}
if (!function_exists('a21ef_leer')) {
  function a21ef_leer() {
    $ruta = a21ef_archivo();
    if (is_link($ruta) || is_link(dirname($ruta))) { return new WP_Error('ajustes'); }
    $json = is_file($ruta) ? @file_get_contents($ruta) : false;
    if ($json === false) {
      // Una sustitución concurrente puede haber movido el original hace un instante.
      $previo = dirname($ruta) . '/.anterior.json';
      if (is_file($previo) && !is_link($previo)) { $json = @file_get_contents($previo); }
      if ($json === false) {
        clearstatcache(true, $ruta);
        if (!is_file($ruta)) { return ['total' => 1, 'minutos' => 5]; }
        $json = @file_get_contents($ruta);
      }
    }
    $datos = json_decode((string) $json, true);
    if (!a21ef_limites($datos['total'] ?? null, $datos['minutos'] ?? null)) {
      return new WP_Error('ajustes', __('Could not read the current settings.', 'a21-efemerides'));
    }
    if (isset($datos['inactivas']) && !is_array($datos['inactivas'])) {
      return new WP_Error('ajustes', __('Invalid event list.', 'a21-efemerides'));
    }
    if (isset($datos['textos']) && !is_array($datos['textos'])) {
      return new WP_Error('ajustes', __('Invalid messages.', 'a21-efemerides'));
    }
    if (!a21ef_fecha_valida($datos['fecha'] ?? '')) { return new WP_Error('ajustes'); }
    if (isset($datos['propias']) && !is_array($datos['propias'])) { return new WP_Error('ajustes'); }
    if (isset($datos['rangos'])) {
      if (!is_array($datos['rangos'])) { return new WP_Error('ajustes'); }
      foreach ($datos['rangos'] as $rango) {
        if (!a21ef_rango_valido($rango)) { return new WP_Error('ajustes'); }
      }
    }
    if (!is_admin()) { return $datos; }
    foreach ($datos['inactivas'] ?? [] as $id) {
      if (!is_string($id)) { return new WP_Error('ajustes'); }
    }
    foreach ($datos['textos'] ?? [] as $grupo) {
      if (!is_array($grupo)) { return new WP_Error('ajustes'); }
      foreach ($grupo as $valor) {
        if (!is_string($valor)) { return new WP_Error('ajustes'); }
      }
    }
    return $datos;
  }
}
// Las tareas antiguas no tienen callback y se retiran al abrir los ajustes.
register_deactivation_hook(__FILE__, static function () {
  wp_clear_scheduled_hook('a21_efemerides_renovar');
});
if (is_admin()) {
  if (!function_exists('a21ef_admin')) {
    function a21ef_admin() {
      a21ef_idioma();
      require_once __DIR__ . '/funciones.php';
      require_once __DIR__ . '/extras.php';
      require_once __DIR__ . '/textos.php';
      require_once __DIR__ . '/calendario.php';
      require_once __DIR__ . '/preferencias.php';
      require_once __DIR__ . '/campanas.php';
      require_once __DIR__ . '/administracion.php';
    }
  }
  add_action('admin_menu', static function () {
    add_options_page('A21 Efemérides – Marketing estacional', 'A21 Efemérides', 'manage_options', 'a21-efemerides',
      'a21ef_pagina');
  });
  add_filter('plugin_action_links_a21-efemerides/a21-efemerides.php', static function ($enlaces) {
    if (current_user_can('manage_options')) {
      array_unshift($enlaces, sprintf('<a href="%s">%s</a>',
        esc_url(admin_url('options-general.php?page=a21-efemerides')),
        esc_html__('Settings', 'a21-efemerides')));
    }
    return $enlaces;
  });
  add_action('load-settings_page_a21-efemerides', 'a21ef_admin', 1);
  add_action('load-plugins.php', static function () {
    require_once __DIR__ . '/preferencias.php';
  }, 1);
  add_action('wp_ajax_a21ef_buscar', 'a21ef_admin', 1);
  add_action('wp_ajax_a21ef_pagina', 'a21ef_admin', 1);
  add_action('wp_ajax_a21ef_usos', 'a21ef_admin', 1);
  add_action('wp_ajax_a21ef_ver', 'a21ef_admin', 1);
  add_action('wp_ajax_a21ef_registro', 'a21ef_admin', 1);
  add_action('wp_ajax_a21ef_guardar', 'a21ef_admin', 1);
  add_action('load-plugins.php', 'a21ef_inicializar');
  add_action('load-settings_page_a21-efemerides', 'a21ef_inicializar');
}

// --- 02. Enlace del autor ---
add_filter('plugin_row_meta', static function ($meta, $archivo) {
  if ($archivo !== plugin_basename(__FILE__)) { return $meta; }
  foreach ($meta as &$item) {
    if (strpos($item, 'href="https://www.andy21.com/"') === false) { continue; }
    $item = str_replace('<a ', '<a title="Programador Web SEO" ', $item);
  }
  unset($item);
  return $meta;
}, 10, 2);

// --- 03. Foto compartida por Ajustes y el shortcode; sin JavaScript público ---
if (!function_exists('a21ef_foto')) {
  function a21ef_foto() {
    a21ef_idioma();
    // La foto se comparte con el shortcode. Evitar que se reutilice una versión anterior.
    $url = add_query_arg('ver', A21EF_VERSION, plugins_url('foto-grupo.webp', __FILE__));
    $alt = __('The cast at the observatory with Mickey and Minnie playing on a robot vacuum.', 'a21-efemerides');
    return sprintf('<a href="%1$s"><img src="%1$s" width="1280" height="360" alt="%2$s" loading="lazy" decoding="async" style="display:block;max-width:100%%;height:auto" /></a>',
      esc_url($url), esc_attr($alt));
  }
}
// El mismo margen para los tres bloques públicos, sin huecos si falta el regalo.
if (!function_exists('a21ef_bloque')) {
  function a21ef_bloque($html) {
    if ($html === '') { return ''; }
    return '<div class="a21-efemerides-bloque" style="margin:1.5rem 0">' . $html . '</div>';
  }
}
add_shortcode('a21ef_foto_grupo', static function () {
  return a21ef_bloque(a21ef_foto());
});

// --- 04. Resolver una fecha sin construir los 365 días ni traducir el catálogo ---
if (!function_exists('a21ef_hoy')) {
  function a21ef_hoy($fecha, $apagadas) {
    $dia = (int) $fecha->format('md');
    $buscar = $dia;
    if ($fecha->format('L') && $dia === 912) { $buscar = 913; }
    if ($fecha->format('L') && $dia === 913) { $buscar = 0; }
    $lluvia = '';
    foreach (a21ef_periodos() as [$a, $b, $id]) {
      if ($buscar < $a || $buscar > $b) { continue; }
      $clave = in_array($id, ['recuerdo', 'inocentes'], true) ? 'reyes' : $id;
      if (in_array($clave, $apagadas, true)) { continue; }
      if (!in_array($id, ['liridas','perseidas','orionidas','geminidas'], true)) { return $id; }
      $lluvia = $id;
    }
    if ($dia >= 130 && $dia <= 425) {
      foreach (a21ef_moviles((int) $fecha->format('Y')) as [$a, $b, $id]) {
        if ($dia >= $a && $dia <= $b && !in_array($id, $apagadas, true)) { return $id; }
      }
    }
    $regla = '';
    if ($dia >= 208 && $dia <= 214 && $fecha->format('N') === '2') { $regla = 'sid'; }
    if ($dia >= 515 && $dia <= 521 && $fecha->format('N') === '4') { $regla = 'gaad'; }
    foreach (a21ef_indice() as $id => [$d]) {
      if ($d !== (string) $dia && $d !== $regla) { continue; }
      if ($id === 'andy') { continue; }
      if (!in_array($id, $apagadas, true)) { $lluvia = $id; }
    }
    return $lluvia;
  }
}
// Las simulaciones de administración admiten el año actual y los tres siguientes.
if (!function_exists('a21ef_ano')) {
  function a21ef_ano($actual) {
    // El selector solo cambia la vista. Los guardados validan su propio nonce.
    $ano = filter_input(INPUT_GET, 'a21ef_ano', FILTER_VALIDATE_INT);
    return $ano >= $actual && $ano <= $actual + 3 ? $ano : $actual;
  }
}
if (!function_exists('a21ef_fecha_prueba')) {
  function a21ef_fecha_prueba($fecha) {
    return $fecha->setDate(a21ef_ano((int) $fecha->format('Y')), 1, 1);
  }
}
if (!function_exists('a21ef_vista_autorizada')) {
  function a21ef_vista_autorizada() {
    $prueba = '';
    if (isset($_GET['a21ef_escena'], $_GET['_a21']) && is_string($_GET['_a21'])
      && wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_a21'])), 'a21ef_vista')
      && current_user_can('manage_options') && is_string($_GET['a21ef_escena'])) {
      $prueba = sanitize_key(wp_unslash($_GET['a21ef_escena']));
    }
    return $prueba;
  }
}
if (!function_exists('a21ef_cargar')) {
  function a21ef_cargar() {
    if (is_admin() || is_feed() || is_embed() || wp_doing_ajax() || wp_doing_cron()) { return; }
    if (function_exists('is_checkout') && is_checkout()) { return; }
    $prueba = a21ef_vista_autorizada();
    $fecha = current_datetime();
    $p = a21ef_leer();
    if (is_wp_error($p) || (!$prueba && !$p['total'])) { return; }
    require_once __DIR__ . '/funciones.php';
    if (!$prueba && !a21ef_visible($p)) { return; }
    if ($prueba) { $fecha = a21ef_fecha_prueba($fecha); }
    a21ef_idioma();
    require_once __DIR__ . '/textos.php';
    require_once __DIR__ . '/salida.php';
    a21ef_imprimir_escena($p, $prueba, $fecha);
  }
}
add_action('wp_footer', 'a21ef_cargar', 18);

// --- Compatibilidad con el contenido anterior a la publicación en el directorio ---
// Convertir solo al presentar el contenido. Respetar ejemplos escapados y etiquetas de terceros.
if (!function_exists('a21ef_etiquetas_anteriores')) {
  function a21ef_etiquetas_anteriores($texto) {
    if (!is_string($texto) || strpos($texto, '[a21_') === false) { return $texto; }
    $mapa = [
      'a21_foto_grupo' => 'a21ef_foto_grupo',
      'a21_efemeride_hoy' => 'a21ef_hoy',
      'a21_regalo' => 'a21ef_regalo',
    ];
    foreach ($mapa as $antes => $ahora) {
      if (shortcode_exists($antes)) { continue; }
      $texto = preg_replace('~(?<!\[)\[(/?)' . $antes . '(?=[\s/\]])~', '[$1' . $ahora, $texto);
    }
    return $texto;
  }
}
add_filter('the_content', 'a21ef_etiquetas_anteriores', 8);
add_filter('widget_text_content', 'a21ef_etiquetas_anteriores', 8);
add_filter('widget_block_content', 'a21ef_etiquetas_anteriores', 8);

// La página informativa es independiente de las reproducciones y de la sesión.
foreach (['a21ef_hoy', 'a21ef_regalo'] as $a21ef_etiqueta) {
  add_shortcode($a21ef_etiqueta, static function ($atts, $contenido, $etiqueta) {
    a21ef_idioma();
    require_once __DIR__ . '/hoy.php';
    return a21ef_bloque(a21ef_contenido($etiqueta));
  });
}
unset($a21ef_etiqueta);
add_action('template_redirect', static function () {
  if (!a21ef_vista_autorizada()) {
    if (!is_singular()) { return; }
    $texto = (string) get_post_field('post_content', get_queried_object_id(), 'raw');
    $texto = a21ef_etiquetas_anteriores($texto);
    if (strpos($texto, '[a21ef_hoy') === false && strpos($texto, '[a21ef_regalo') === false) { return; }
  }
  // Constante compartida con plugins de caché. Su nombre forma parte de esa integración.
  if (!defined('DONOTCACHEPAGE')) { define('DONOTCACHEPAGE', true); }
  nocache_headers();
});
