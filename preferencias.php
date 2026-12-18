<?php
if (!defined('ABSPATH')) { exit; }

// --- 01. Guardar con copia de recuperación durante la sustitución ---
if (!function_exists('a21ef_escribir')) {
  function a21ef_escribir($datos, $inicial = false) {
    if (!a21ef_fecha_valida($datos['fecha'] ?? '')) { return false; }
    $ruta = a21ef_archivo();
    $dir = dirname($ruta);
    if (is_link($dir) || !wp_mkdir_p($dir)) { return false; }
    require_once ABSPATH . 'wp-admin/includes/class-wp-filesystem-base.php';
    require_once ABSPATH . 'wp-admin/includes/class-wp-filesystem-direct.php';
    $fs = new WP_Filesystem_Direct(null);
    $respaldo = $dir . '/.anterior.json';
    $tmp = $dir . '/.nuevo.json';
    // El bloqueo se toma solo al guardar. Nunca se bloquea una visita.
    $candado = $dir . '/.guardando';
    if (is_link($candado)) { return false; }
    // Recuperación tras una interrupción del proceso. Solo se borra un directorio vacío.
    if (is_dir($candado) && $fs->mtime($candado) < time() - 180) {
      $fs->rmdir($candado, false);
    }
    if (!$fs->mkdir($candado, 0700)) { return false; }
    try {
      foreach ([$ruta, $tmp, $respaldo] as $archivo) {
        clearstatcache(true, $archivo);
        if (is_link($archivo) || (file_exists($archivo) && !is_file($archivo))) { return false; }
      }
      if ($inicial && (is_file($ruta) || is_file($respaldo))) { return true; }
      $json = wp_json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
      if ($json === false) { return false; }
      $json .= "\n";
      if (!$fs->put_contents($tmp, $json, 0644) || $fs->get_contents($tmp) !== $json) {
        if (is_file($tmp)) { wp_delete_file($tmp); }
        return false;
      }
      // Al mover el original se mantiene legible hasta validar el nuevo.
      if (is_file($ruta)) {
        if (is_file($respaldo)) { wp_delete_file($respaldo); }
        if (!$fs->move($ruta, $respaldo, false)) { wp_delete_file($tmp); return false; }
      }
      $ok = $fs->move($tmp, $ruta, false) && $fs->get_contents($ruta) === $json;
      if (!$ok && is_file($respaldo)) { $fs->move($respaldo, $ruta, true); }
      if ($ok) {
        foreach (glob($dir . '/.dia-[0-9][0-9][0-9][0-9]') ?: [] as $anterior) {
          if (!is_link($anterior)) { wp_delete_file($anterior); }
        }
      }
      if ($ok && is_file($respaldo)) { wp_delete_file($respaldo); }
      if (is_file($tmp)) { wp_delete_file($tmp); }
      return $ok;
    } finally {
      $fs->rmdir($candado, false);
    }
  }
}
if (!function_exists('a21ef_inicializar')) {
  function a21ef_inicializar() {
    if (!is_file(a21ef_archivo())) {
      a21ef_escribir(['total' => 1, 'minutos' => 5], true);
    }
  }
}
// El permiso autoriza el cambio global. El nonce comprueba el origen de la solicitud.
add_action('wp_ajax_a21ef_guardar', static function () {
  if (!current_user_can('manage_options')) { wp_send_json_error(null, 403); }
  check_ajax_referer('a21ef_ajustes', 'nonce');
  $antes = a21ef_leer();
  if (is_wp_error($antes)) { wp_send_json_error(null, 409); }
  $total = filter_var(wp_unslash($_POST['total'] ?? ''), FILTER_VALIDATE_INT);
  $minutos = filter_var(wp_unslash($_POST['minutos'] ?? ''), FILTER_VALIDATE_INT);
  if (!a21ef_limites($total, $minutos)) { wp_send_json_error(null, 400); }
  $lista = isset($_POST['inactivas']) && is_string($_POST['inactivas'])
    ? sanitize_text_field(wp_unslash($_POST['inactivas'])) : null;
  $borrar = isset($_POST['borrar']) && is_string($_POST['borrar'])
    ? sanitize_text_field(wp_unslash($_POST['borrar'])) : null;
  if (!is_string($lista) || !in_array($borrar, ['0', '1'], true)) { wp_send_json_error(null, 400); }
  $inactivas = json_decode($lista, true);
  // Claves estables y un máximo de veinte campañas por sitio.
  $propias = $antes['propias'] ?? [];
  if (isset($_POST['propias'])) {
    if (!is_string($_POST['propias'])) { wp_send_json_error(null, 400); }
    $lista = json_decode(sanitize_text_field(wp_unslash($_POST['propias'])), true, 4);
    if (!is_array($lista) || count($lista) > 20) { wp_send_json_error(null, 400); }
    $propias = [];
    foreach ($lista as $id => $obj) {
      if (!preg_match('/^local[a-f0-9]{12}$/D', $id) || !is_array($obj)) { wp_send_json_error(null, 400); }
      foreach (['nombre','inicio','fin','ano'] as $k) {
        if (!isset($obj[$k]) || !is_string($obj[$k])) { wp_send_json_error(null, 400); }
        $propias[$id][$k] = sanitize_text_field($obj[$k]);
      }
      $e = $propias[$id];
      if (!$e['nombre'] || preg_match_all('/./us', $e['nombre']) > 60
        || !a21ef_fecha_valida('2000-' . $e['inicio'])
        || ($e['fin'] !== '' && !a21ef_fecha_valida('2000-' . $e['fin']))
        || ($e['ano'] !== '' && (!preg_match('/^[1-9][0-9]{3}$/D', $e['ano'])
        || (int) $e['ano'] > (int) current_datetime()->format('Y')))) { wp_send_json_error(null, 400); }
    }
  }
  $catalogo = a21ef_catalogo() + a21ef_indice() + $propias;
  unset($catalogo['inocentes']);
  if (!is_array($inactivas) || count($inactivas) > count($catalogo)) {
    wp_send_json_error(null, 400);
  }
  foreach ($inactivas as $id) {
    if (!is_string($id) || !isset($catalogo[$id])) { wp_send_json_error(null, 400); }
  }
  $datos = [
    'total' => $total, 'minutos' => $minutos,
    'inactivas' => array_values(array_unique($inactivas)), 'borrar' => $borrar === '1',
  ];
  $lugar = isset($_POST['lugar']) && is_string($_POST['lugar'])
    ? sanitize_key(wp_unslash($_POST['lugar'])) : ($antes['lugar'] ?? 'all');
  if (!in_array($lugar, ['all','home','blog','shop','only','except'], true)) { wp_send_json_error(null, 400); }
  if ($lugar !== 'all') { $datos['lugar'] = $lugar; }
  if (in_array($lugar, ['only','except'], true)) {
    $ids = isset($_POST['ids']) && is_string($_POST['ids'])
      ? sanitize_text_field(wp_unslash($_POST['ids'])) : '';
    if (!preg_match('/^[0-9, ]{1,1000}$/D', $ids)) { wp_send_json_error(null, 400); }
    $lista = array_filter(array_unique(array_map('absint', preg_split('/[ ,]+/', $ids))));
    if (!$lista || count($lista) > 100) { wp_send_json_error(null, 400); }
    $datos['ids'] = array_values($lista);
  }
  if ($propias) { $datos['propias'] = $propias; }
  // Los campos se validan después de decodificar el objeto para conservar emojis y comillas.
  $personal = [];
  if (isset($_POST['textos'])) {
    if (!is_string($_POST['textos'])) { wp_send_json_error(null, 400); }
    $entrada = sanitize_text_field(wp_unslash($_POST['textos']));
    $personal = json_decode($entrada, true, 5);
  }
  if (!is_array($personal) || count($personal) > count($catalogo) + 1) { wp_send_json_error(null, 400); }
  foreach ($personal as $id => $grupo) {
    $base = a21ef_campos($id, $propias);
    if (!$base || !is_array($grupo)) { wp_send_json_error(null, 400); }
    $base += ['cta' => '', 'url' => '', 'descripcion' => '', 'ocultar' => ''];
    foreach ($grupo as $clave => $texto) {
      if (!isset($base[$clave]) || !is_string($texto)) { wp_send_json_error(null, 400); }
      $limite = ['izquierda' => 6, 'derecha' => 6, 'titulo' => 60, 'adios' => 60, 'cta' => 32, 'url' => 1024, 'descripcion' => 500, 'ocultar' => 1][$clave] ?? 80;
      if ($clave === 'ocultar' && $texto !== '1') { wp_send_json_error(null, 400); }
      if ($clave === 'url' && $texto !== '') {
        $texto = a21ef_destino($texto);
        if (!$texto) { wp_send_json_error(null, 400); }
      } else {
        $texto = sanitize_text_field($texto);
      }
      if (preg_match_all('/./us', $texto) > $limite && $texto !== ($antes['textos'][$id][$clave] ?? '')) { wp_send_json_error(null, 400); }
      if ($texto !== '' && $texto !== $base[$clave]) { $datos['textos'][$id][$clave] = $texto; }
    }
  }
  $fecha = a21ef_fecha_web($antes);
  if (isset($_POST['fecha'])) {
    if (!is_string($_POST['fecha'])) { wp_send_json_error(null, 400); }
    $fecha = sanitize_text_field(wp_unslash($_POST['fecha']));
    if (!a21ef_fecha_valida($fecha) || $fecha > current_datetime()->format('Y-m-d')) {
      wp_send_json_error(null, 400);
    }
    $datos['fecha'] = $fecha;
  } elseif (isset($antes['fecha'])) { $datos['fecha'] = $fecha; }
  if (!$fecha) {
    unset($datos['textos']['andy']);
    $datos['inactivas'] = array_values(array_diff($datos['inactivas'], ['andy']));
  }
  // Solo se aceptan fechas para escenas incluidas en el catálogo, nunca nuevas claves.
  $rangos = $antes['rangos'] ?? [];
  if (isset($_POST['rangos'])) {
    if (!is_string($_POST['rangos'])) { wp_send_json_error(null, 400); }
    $entrada = json_decode(sanitize_text_field(wp_unslash($_POST['rangos'])), true, 4);
    $validas = a21ef_catalogo() + a21ef_indice();
    unset($validas['adelanto'], $validas['atraso']);
    if (!is_array($entrada) || count($entrada) > count($validas)) { wp_send_json_error(null, 400); }
    $rangos = [];
    foreach ($entrada as $id => $rango) {
      if (!isset($validas[$id]) || !a21ef_rango_valido($rango)) {
        wp_send_json_error(null, 400);
      }
      $rangos[$id] = ['inicio' => $rango['inicio'], 'fin' => $rango['fin']];
    }
  }
  if (!$fecha) { unset($rangos['andy']); }
  if ($rangos) { $datos['rangos'] = $rangos; }
  if ($fecha) { $datos['manual'] = true; }
  // Los identificadores locales nunca forman parte de una importación entre webs.
  $campana = $antes['campana'] ?? [];
  if (isset($_POST['campana'])) {
    if (!is_string($_POST['campana'])) { wp_send_json_error(null, 400); }
    $valores = json_decode(sanitize_text_field(wp_unslash($_POST['campana'])), true, 3);
    if (!is_array($valores)) { wp_send_json_error(null, 400); }
    $campana = [];
    foreach (['salida'=>[20,45,33], 'llegada'=>[55,80,67], 'auto'=>[0,1,0],
      'pagina'=>[0,PHP_INT_MAX,0], 'cupon'=>[0,PHP_INT_MAX,0]] as $campo => [$min,$max,$normal]) {
      $n = $valores[$campo] ?? $normal;
      if (!is_int($n) || $n < $min || $n > $max) { wp_send_json_error(null, 400); }
      if ($n === $normal) { continue; }
      if ($campo === 'pagina' && ($n !== ($antes['campana']['pagina'] ?? 0))
        && (get_post_type($n) !== 'page' || !current_user_can('edit_post', $n))) {
        wp_send_json_error(null, 403);
      }
      if ($campo === 'cupon' && $n !== ($antes['campana']['cupon'] ?? 0)
        && (!current_user_can('manage_woocommerce') || !current_user_can('edit_post', $n)
        || get_post_type($n) !== 'shop_coupon' || get_post_status($n) !== 'publish')) {
        wp_send_json_error(null, 403);
      }
      $campana[$campo] = $n;
    }
  }
  if ($campana) { $datos['campana'] = $campana; }
  if (!a21ef_escribir($datos)) { wp_send_json_error(null, 500); }
  if ($rangos !== ($antes['rangos'] ?? []) || isset($_POST['recalcular'])) {
    $anual = a21ef_anual(a21ef_ano((int) current_datetime()->format('Y')),
      a21ef_pizarras($datos), $propias, $rangos);
    $datos['opciones'] = $anual[2];
  }
  $datos['bytes'] = (int) wp_filesize(a21ef_archivo());
  wp_send_json_success($datos);
});
