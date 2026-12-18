<?php
if (!defined('ABSPATH')) { exit; }

// --- H1. Fechas del sitio y calendario de renovaciones ---
if (!function_exists('a21ef_dominio')) {
  function a21ef_dominio() {
    return preg_replace('/^www\./', '', strtolower((string) wp_parse_url(home_url('/'), PHP_URL_HOST)));
  }
}
if (!function_exists('a21ef_fecha_web')) {
  function a21ef_fecha_web($datos) {
    // La versión anterior podía guardar el valor de fábrica al mover otra barra.
    if (empty($datos['manual']) && ($datos['fecha'] ?? '') === '1999-06-28'
      && a21ef_dominio() === 'andy21.com') { return ''; }
    return $datos['fecha'] ?? '';
  }
}
// Las fechas editadas sustituyen las originales. Inocentes comparte interruptor con los Reyes.
if (!function_exists('a21ef_reprogramadas')) {
  function a21ef_reprogramadas($fecha, $rangos) {
    $eventos = [];
    if (isset($rangos['inocentes'])) {
      $broma = $rangos['inocentes'];
      if (a21ef_incluida($broma, $fecha)) { $eventos['reyes'] = 'inocentes'; }
      elseif (a21ef_incluida($broma, $fecha->modify('-1 day'))) {
        $eventos['reyes'] = 'recuerdo';
      }
    }
    foreach ($rangos as $id => $rango) {
      if ($id === 'inocentes' || $id === 'andy' || isset($eventos[$id])) { continue; }
      if (!a21ef_incluida($rango, $fecha)) { continue; }
      $eventos[$id] = $id;
      if ($id === 'reyes' && !isset($rangos['inocentes'])) {
        if ($fecha->format('md') === '1228') { $eventos[$id] = 'inocentes'; }
        if ($fecha->format('md') === '1229') { $eventos[$id] = 'recuerdo'; }
      }
    }
    return $eventos;
  }
}
if (!function_exists('a21ef_escena')) {
  function a21ef_escena($fecha, $p) {
    if (!$p['total']) { return ''; }
    $off = $p['inactivas'] ?? [];
    foreach ($p['propias'] ?? [] as $clave => $evento) {
      if (!in_array($clave, $off, true) && a21ef_incluida($evento, $fecha)) { return $clave; }
    }
    $rangos = $p['rangos'] ?? [];
    $web = a21ef_fecha_web($p);
    if ($web && $fecha->format('Y') > substr($web, 0, 4) && !in_array('andy', $off, true)) {
      if (isset($rangos['andy']) ? a21ef_incluida($rangos['andy'], $fecha)
        : $fecha->format('m-d') === substr($web, 5)) { return 'andy'; }
    }
    $id = '';
    if ($rangos) {
      foreach (a21ef_reprogramadas($fecha, $rangos) as $clave => $escena) {
        if (!in_array($clave, $off, true)) { $id = $escena; break; }
      }
    }
    if (!$id) {
      $id = a21ef_hoy($fecha, array_merge($off, array_keys($rangos)));
      if (isset($rangos['inocentes']) && in_array($id, ['inocentes','recuerdo'], true)) {
        $id = 'reyes';
      }
    }
    if ($id === 'noel' && in_array($fecha->format('md'), ['1213','1214'], true)
      && !in_array('geminidas', $off, true) && (!isset($rangos['geminidas'])
      || a21ef_incluida($rangos['geminidas'], $fecha))) { return 'noelgem'; }
    if ($id === 'perseidas' && in_array($fecha->format('md'), ['0811','0812','0813'], true)) {
      return 'perseidasmax';
    }
    return $id;
  }
}

// Los intervalos que terminan en enero pueden empezar en diciembre.
if (!function_exists('a21ef_incluida')) {
  function a21ef_incluida($evento, $fecha) {
    $dia = $fecha->format('m-d');
    $a = $evento['inicio'];
    $b = $evento['fin'] ?: $a;
    return $a <= $b ? $dia >= $a && $dia <= $b : $dia >= $a || $dia <= $b;
  }
}
if (!function_exists('a21ef_destino')) {
  function a21ef_destino($url) {
    if (!is_string($url) || !$url || preg_match('~[[:space:][:cntrl:]]~', $url)
      || strpos($url, chr(92)) !== false) { return ''; }
    if ($url[0] === '/' && substr($url, 0, 2) !== '//') { $url = home_url($url); }
    if (!preg_match('~^https?://~i', $url) || !wp_parse_url($url, PHP_URL_HOST)
      || wp_parse_url($url, PHP_URL_USER) !== null) { return ''; }
    return esc_url_raw($url, ['https', 'http']);
  }
}

// Fuera del ámbito elegido no se genera el calendario ni se carga el motor.
if (!function_exists('a21ef_visible')) {
  function a21ef_visible($p) {
    $lugar = $p['lugar'] ?? 'all';
    if ($lugar === 'all') { return true; }
    if ($lugar === 'home') { return is_front_page(); }
    if ($lugar === 'blog') { return is_home() || is_singular('post') || is_category() || is_tag(); }
    if ($lugar === 'shop') { return function_exists('is_woocommerce') && is_woocommerce(); }
    $incluida = is_singular() && in_array(get_queried_object_id(), $p['ids'] ?? [], true);
    return $lugar === 'only' ? $incluida : !$incluida;
  }
}
if (!function_exists('a21ef_tema')) {
  function a21ef_tema($id) {
    if (in_array($id, ['wannacry','videofalsa','extorsion','dyn','espionaje','morris','aes',
      'letsencrypt','internetsegura','privacidad','backup'], true)) { return 'security'; }
    if ($id === 'gatos') { return 'fest'; }
    if (strpos($id, 'local') === 0 || $id === 'andy') { return 'own'; }
    if (in_array($id, ['adelanto','atraso','noel','reyes','inocentes','andalucia','carnaval','santa','quijote','gato'], true)) {
      return 'fest';
    }
    if (in_array($id, ['perseidas','liridas','orionidas','geminidas','nasa','gagarin','tereshkova'], true)) {
      return 'sky';
    }
    if (in_array($id, ['medida','segundo','mujerciencia','logica','agua','meteo','genoma','luz','ambiente','ozono',
      'rayosx','diaciencia','darwin','aprendizaje'], true)) { return 'science'; }
    return 'tech';
  }
}
if (!function_exists('a21ef_presenta')) {
  function a21ef_presenta($id) {
    if (in_array($id, ['gatos','aspirador'], true)) { return 'mascotas'; }
    if (a21ef_tema($id) === 'security') { return 'ciber'; }
    if (a21ef_tema($id) === 'science') { return 'ciencia'; }
    if (in_array($id, ['ingenieria','gagarin','tereshkova','nasa','ethernet','iphone','sms','arpanet',
      'ipvseis','polilla','ethereum','bitcoin','telecom'], true)) { return 'robot'; }
    if (in_array($id, ['drupalwiki','propuestaweb','git','turing','linux','css','github','jquery',
      'joomla','firefox','windows','chrome','appstore','google','accesibilidad'], true)) {
      return 'codigo';
    }
    return 'pizarra';
  }
}

// El tiempo civil del visitante se resuelve en su dispositivo. La tabla usa la zona del sitio.
if (!function_exists('a21ef_relojes')) {
  function a21ef_relojes() {
    return ['unix','medida','segundo','adelanto','atraso'];
  }
}

// El destino se resuelve por ID para que cambiar el slug no rompa los enlaces.
if (!function_exists('a21ef_pagina_url')) {
  function a21ef_pagina_url($p) {
    $id = absint($p['campana']['pagina'] ?? 0);
    if (!$id || get_post_type($id) !== 'page' || get_post_status($id) !== 'publish'
      || get_post_field('post_password', $id, 'raw') || (!is_admin() && is_page($id))) { return ''; }
    return a21ef_destino(get_permalink($id));
  }
}
if (!function_exists('a21ef_lluvia')) {
  function a21ef_lluvia($fecha, $p) {
    $dia = (int) $fecha->format('md');
    foreach (array_slice(a21ef_periodos(), -4) as [$a,$b,$id]) {
      if (in_array($id, $p['inactivas'] ?? [], true)) { continue; }
      if (isset($p['rangos'][$id]) ? a21ef_incluida($p['rangos'][$id], $fecha)
        : ($dia >= $a && $dia <= $b)) { return $id; }
    }
    return '';
  }
}
