<?php
if (!defined('ABSPATH')) { exit; }

if (!function_exists('a21ef_probar')) {
  function a21ef_probar($id) {
    $url = add_query_arg(['a21ef_ano' => a21ef_ano((int) current_datetime()->format('Y')), 'a21ef_escena' => $id, '_a21' => wp_create_nonce('a21ef_vista')], home_url('/'));
    printf('<button type="button" class="button-link a21ef-aqui" data-escena="%s">%s</button> ',
      esc_attr($id), esc_html__('Try here', 'a21-efemerides'));
    printf('<a target="_blank" rel="noopener" href="%s">%s</a>',
      esc_url($url), esc_html__('Homepage ↗', 'a21-efemerides'));
  }
}
if (!function_exists('a21ef_fecha_corta')) {
  function a21ef_fecha_corta($valor) {
    return sprintf('%02d/%02d', $valor % 100, intdiv($valor, 100));
  }
}

if (!function_exists('a21ef_anual')) {
  function a21ef_anual($ano, $pizarras, $propias = [], $rangos = []) {
    $fecha = new DateTimeImmutable("$ano-01-01", new DateTimeZone('UTC'));
    $fijos = a21ef_periodos();
    $moviles = a21ef_moviles($ano);
    // Dos días por cambio. Una zona con desfase fijo carece de transiciones.
    $zona = wp_timezone();
    $cambios = $zona->getTransitions($fecha->getTimestamp()-86400,
      $fecha->modify('+1 year +2 days')->getTimestamp());
    $horas = [];
    $previo = null;
    foreach ($cambios ?: [] as $cambio) {
      if ($previo !== null && $previo !== $cambio['offset']) {
        $id = $previo > $cambio['offset'] ? 'atraso' : 'adelanto';
        $local = $fecha->setTimestamp($cambio['ts'])->setTimezone($zona);
        foreach ([$local->modify('-1 day'), $local] as $diaLocal) {
          if ((int) $diaLocal->format('Y') === $ano) { $horas[(int) $diaLocal->format('md')] = $id; }
        }
      }
      $previo = $cambio['offset'];
    }
    // El editor muestra el periodo nominal, sin los cortes provocados por otras fiestas.
    $originales = [];
    $periodo = static function ($a, $b) {
      $md = static function ($n) { return sprintf('%02d-%02d', intdiv($n,100), $n % 100); };
      return ['inicio' => $md($a), 'fin' => $a === $b ? '' : $md($b)];
    };
    foreach (array_merge($fijos, $moviles) as [$a, $b, $id]) {
      if ($id === 'recuerdo') { continue; }
      if ($id === 'programador' && $fecha->format('L')) { $a = $b = 912; }
      $originales[$id] = $periodo($a,$b);
    }
    $originales['reyes'] = $periodo(1226,106);
    $dias = [];
    foreach ($pizarras as $id => [$regla]) {
      if ($regla === 'sid') {
        $regla = $fecha->modify("second tuesday of february $ano")->format('md');
      } elseif ($regla === 'gaad') {
        $regla = $fecha->modify("third thursday of may $ano")->format('md');
      }
      $originales[$id] = $periodo((int) $regla, (int) $regla);
      $dias[(int) $regla][] = $id;
    }
    $opciones = [];
    $tramos = [];
    $con = 0;
    $anterior = null;
    while ((int) $fecha->format('Y') === $ano) {
      $dia = (int) $fecha->format('md');
      $buscar = $dia;
      if ($fecha->format('L') && $dia === 912) { $buscar = 913; }
      if ($fecha->format('L') && $dia === 913) { $buscar = 0; }
      $candidatas = array_reverse($dias[$dia] ?? []);
      foreach ($moviles as [$a, $b, $id]) {
        if ($dia >= $a && $dia <= $b) { array_unshift($candidatas, $id); }
      }
      foreach ($fijos as [$a, $b, $id]) {
        if ($buscar < $a || $buscar > $b) { continue; }
        if (in_array($id, ['inocentes', 'recuerdo'], true)) { $id = 'reyes'; }
        if (in_array($id, ['liridas','perseidas','orionidas','geminidas'], true)) {
          $candidatas[] = $id;
        } else {
          array_unshift($candidatas, $id);
        }
      }
      if (isset($horas[$dia])) { array_unshift($candidatas, $horas[$dia]); }
      $dominio = in_array('andy', $candidatas, true);
      $candidatas = array_values(array_diff($candidatas, ['andy']));
      if ($rangos) {
        $candidatas = array_diff($candidatas, array_keys($rangos));
        $cambios = a21ef_reprogramadas($fecha, $rangos);
        $candidatas = array_values(array_unique(array_merge(array_keys($cambios), $candidatas)));
        if (isset($rangos['andy'])) { $dominio = a21ef_incluida($rangos['andy'], $fecha); }
      }
      if ($dominio && isset($pizarras['andy']) && $ano > $pizarras['andy'][1]) {
        array_unshift($candidatas, 'andy');
      }
      foreach (array_reverse($propias, true) as $clave => $evento) {
        if (a21ef_incluida($evento, $fecha)) { array_unshift($candidatas, $clave); }
      }
      if ($candidatas) { $opciones[$dia] = $candidatas; }
      $escena = $candidatas[0] ?? null;
      if ($escena) {
        ++$con;
        if (in_array($escena, ['inocentes','recuerdo'], true)) { $escena = 'reyes'; }
        if ($escena === $anterior) { $tramos[count($tramos) - 1][1] = $dia; }
        else { $tramos[] = [$dia, $dia, $escena]; }
      }
      $anterior = $escena;
      $fecha = $fecha->modify('+1 day');
    }
    // Diciembre y enero son una única temporada de Reyes.
    $ultimo = end($tramos);
    if (count($tramos) > 1 && $ultimo[1] === 1231 && $tramos[0][0] === 101 && $ultimo[2] === $tramos[0][2]) {
      $tramos[0][0] = $ultimo[0];
      array_pop($tramos);
    }
    return [$tramos, $con, $opciones, $originales];
  }
}
