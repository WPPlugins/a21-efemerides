<?php
if (!defined('ABSPATH')) { exit; }
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/textos.php';
require_once __DIR__ . '/historias.php';

// Una página accesible por enlace directo, incluso sin animación o sin JavaScript.
if (!function_exists('a21ef_contenido')) {
  function a21ef_contenido($tag) {
    // Ambos shortcodes de la misma página comparten la lectura y el cálculo de hoy.
    static $sitios = [];
    $hoy = current_datetime()->setTime(12, 0);
    $clave = get_current_blog_id() . '/' . $hoy->format('Y-m-d');
    if (is_admin() || !isset($sitios[$clave])) {
      $p = a21ef_leer();
      if (is_wp_error($p)) { return ''; }
      $p['total'] = 1;
      $sitios[$clave] = [$p, a21ef_escena($hoy, $p)];
    }
    [$p, $id] = $sitios[$clave];
    if ($tag === 'a21ef_regalo') {
      return $id ? a21ef_regalo(absint($p['campana']['cupon'] ?? 0)) : '';
    }
    $dia = $hoy;
    $dias = 0;
    if (!$id) {
      // Si no queda ninguna fecha activa, no hace falta recorrer años vacíos.
      $activas = array_merge(array_keys($p['propias'] ?? []), array_keys(a21ef_indice()),
        array_column(a21ef_periodos(), 2), ['carnaval', 'santa']);
      $excluir = array_merge($p['inactivas'] ?? [], ['inocentes', 'recuerdo', 'adelanto', 'atraso']);
      if (!a21ef_fecha_web($p)) { $excluir[] = 'andy'; }
      $dias = 1;
      if (array_diff($activas, $excluir)) {
        // Un año más el margen de la Pascua móvil. Después solo cabe un 29 de febrero.
        for (; $dias <= 401; $dias++) {
          $dia = $dia->modify('+1 day');
          $id = a21ef_escena($dia, $p);
          if ($id) { break; }
        }
        if (!$id) {
          $ano = (int) $dia->format('Y');
          while (!checkdate(2, 29, $ano) || $dia->setDate($ano, 2, 29) <= $dia) { $ano++; }
          $dia = $dia->setDate($ano, 2, 29);
          $dias = $hoy->diff($dia)->days;
          $id = a21ef_escena($dia, $p);
        }
      }
    }
    $html = $dias ? '<p>' . esc_html(__('Today is a quiet day. Here we share stories about special dates and anniversaries.', 'a21-efemerides')) . '</p>' : '';
    if (!$id) { return $html; }
    $gem = $id === 'noelgem';
    $id = ['noelgem'=>'noel','recuerdo'=>'reyes','perseidasmax'=>'perseidas'][$id] ?? $id;
    $campos = ($p['textos'][$id] ?? []) + a21ef_campos($id, $p['propias'] ?? []);
    $ano = $p['propias'][$id]['ano'] ?? a21ef_indice()[$id][1] ?? a21ef_origen()[$id] ?? 0;
    if ($id === 'andy') { $ano = (int) substr(a21ef_fecha_web($p), 0, 4); }
    $edad = $ano ? (string) ((int) $dia->format('Y') - (int) $ano) : '';
    $titulo = $campos['titulo'];
    $lluvia = $dias ? '' : a21ef_lluvia($dia, $p);
    $saludo = $dias ? '' : a21ef_saludo($id, $campos, $p['textos'] ?? [],
      $gem, $lluvia, (int) $dia->format('Y'));
    if ($edad && strpos($titulo . $saludo, '{edad}') === false) {
      /* translators: %d is the number of years. */
      $titulo .= ' · ' . sprintf(_n('%d year', '%d years', (int) $edad, 'a21-efemerides'), (int) $edad);
    }
    $fecha = '<time datetime="' . esc_attr($dia->format('Y-m-d')) . '" title="' .
      esc_attr(wp_date('l', $dia->getTimestamp())) . '">' . esc_html($dia->format('d/m/Y')) . '</time>';
    if ($dias) {
      /* translators: %d is the number of days until the next event. */
      $fecha .= ' · ' . esc_html(sprintf(_n('In %d day', 'In %d days', $dias, 'a21-efemerides'), $dias));
    }
    $titulo = str_replace('{edad}', $edad, $titulo);
    $html .= '<h2>' . esc_html($titulo) . '</h2><p>' . $fecha . '</p>';
    if ($dias) { return $html; }
    $saludo = str_replace('{edad}', $edad, $saludo);
    $historia = $campos['descripcion'] ?? a21ef_historia($id);
    $historia = str_replace('{edad}', $edad, $historia);
    if ($saludo && !in_array($saludo, [$titulo, $historia], true)) {
      $html .= '<p><em>' . esc_html($saludo) . '</em></p>';
    }
    if ($historia) { $html .= '<p>' . esc_html($historia) . '</p>'; }
    // Explicar los meteoros sin repetir el saludo si ya lo dio el personaje principal.
    if ($lluvia && $lluvia !== $id) {
      $extra = ($p['textos'][$lluvia] ?? []) + a21ef_campos($lluvia);
      $relato = $extra['descripcion'] ?? a21ef_historia($lluvia);
      $html .= '<h2>' . esc_html($extra['titulo']) . '</h2><p>' .
        esc_html(__('The shooting stars in the animation celebrate a meteor shower active around this date.', 'a21-efemerides')) .
        ' ' . esc_html($relato) . '</p>';
    }
    $adios = str_replace('{edad}', $edad, $campos['adios']);
    if ($adios && !in_array($adios, [$titulo, $historia, $saludo,
      __('Until the next fun fact!', 'a21-efemerides')], true)) {
      $html .= '<p><em>' . esc_html($adios) . '</em></p>';
    }
    return $html;
  }
}

// Comprobar caducidad y límites antes de publicar. WooCommerce valida cada carrito.
if (!function_exists('a21ef_regalo')) {
  function a21ef_regalo($id) {
    if (!$id || !function_exists('wc_coupons_enabled') || !wc_coupons_enabled()
      || get_post_type($id) !== 'shop_coupon' || get_post_status($id) !== 'publish') { return ''; }
    $c = new WC_Coupon($id);
    $fin = $c->get_date_expires();
    $tienda = wc_get_page_permalink('shop');
    if (!$c->get_code() || !$tienda || $c->get_email_restrictions() || ($fin && $fin->getTimestamp() <= time())
      || ($c->get_usage_limit() && $c->get_usage_count() >= $c->get_usage_limit())) { return ''; }
    require_once __DIR__ . '/regalo.php';
    return a21ef_oferta($c, $fin, $tienda);
  }
}
