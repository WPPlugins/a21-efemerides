<?php
if (!defined('ABSPATH')) { exit; }

if (!function_exists('a21ef_imprimir_escena')) {
  function a21ef_imprimir_escena($p, $prueba, $fecha, $solo_config = false) {
    // Las fechas siguen la zona del sitio salvo los avisos locales de cambio de hora.
    // Una sola copia de los datos compartidos por el calendario de caché.
    $base = plugin_dir_url(__FILE__);
    $campana = $p['campana'] ?? [];
    $destino = a21ef_pagina_url($p);
    $comun = [
      'paradas' => [$campana['salida'] ?? 33, $campana['llegada'] ?? 67],
      'auto' => !empty($campana['auto']),
      'total' => $p['total'], 'minutos' => $p['minutos'], 'prueba' => (bool) $prueba,
      'ruta' => $base . 'escenas/', 'version' => A21EF_VERSION,
      'motor' => $base . 'motor.js?v=' . A21EF_VERSION,
      /* translators: %s is the character name. */
      'despedir' => __('Interact with %s', 'a21-efemerides'),
      'pausa' => __('Pause', 'a21-efemerides'), 'seguir' => __('Resume', 'a21-efemerides'),
      'omitir' => __('Skip', 'a21-efemerides'),
    ];
    $preparar = static function ($id, $fecha, $lluvia = '') use ($p, $prueba, $destino) {
      // Solo se prepara el contenido de la escena seleccionada.
      $variante = $id;
      $dia = (int) $fecha->format('md');
      if ($id === 'reyes') { $dia = 0; }
      if ($id === 'recuerdo') { $id = 'reyes'; $dia = 1229; }
      elseif ($id === 'noelgem') { $id = 'noel'; $dia = 1213; }
      elseif ($prueba) { $dia = 0; }
      $propias = $p['propias'] ?? [];
      if ($id === 'perseidasmax') { $id = 'perseidas'; $dia = 811; }
      $campos = a21ef_campos($id, $propias);
      if (!$campos || ($id === 'andy' && !a21ef_fecha_web($p))) { return; }
      $personal = $p['textos'] ?? [];
      foreach ($campos as $clave => $valor) {
        if (isset($personal[$id][$clave]) && is_string($personal[$id][$clave])) {
          $campos[$clave] = $personal[$id][$clave];
        }
      }
      $indice = a21ef_indice();
      $dibujo = $id === 'andy' ? 'web' : (isset($indice[$id]) || isset($propias[$id]) ? a21ef_presenta($id) : $id);
      if (in_array($id, a21ef_relojes(), true)) { $dibujo = 'reloj'; }
      $origen = $indice[$id][1] ?? a21ef_origen()[$id] ?? 0;
      if ($id === 'andy') { $origen = (int) substr(a21ef_fecha_web($p), 0, 4); }
      if (isset($propias[$id])) { $origen = (int) $propias[$id]['ano']; }
      $edad = (int) $fecha->format('Y') - $origen;
      $gem = $variante === 'noelgem';
      $frase = a21ef_saludo($id, $campos, $personal, $gem, $lluvia, (int) $fecha->format('Y'));
      $titulo = $campos['titulo'];
      if ($prueba && in_array($id, ['adelanto','atraso'], true)) {
        $avanza = $id === 'adelanto';
        $frase = strtr($frase, ['{cuando}' => 'Mañana', '{when}' => 'Tomorrow',
          '{desde}' => $avanza ? '02:00' : '03:00', '{from}' => $avanza ? '02:00' : '03:00',
          '{hasta}' => $avanza ? '03:00' : '02:00', '{to}' => $avanza ? '03:00' : '02:00']);
      }
      if ($origen && strpos($titulo . $frase, '{edad}') === false) {
        /* translators: %d is the number of years since the event. */
        $titulo .= ' · ' . sprintf(_n('%d year', '%d years', $edad, 'a21-efemerides'), $edad);
      }
      $nombre = isset($propias[$id]) ? __('Presenter', 'a21-efemerides') : a21ef_ficha($id === 'andy' ? 'web' : $id)[0];
      if (in_array($dibujo, ['ciencia','codigo','robot','ciber','mascotas'], true)) {
        $nombre = a21ef_presentadora($id);
      }
      $config = [
        'id' => $id,
        'desde' => $fecha->setTime(0,0)->getTimestamp() * 1000,
        'hasta' => $fecha->modify('tomorrow')->getTimestamp() * 1000,
        'dibujo' => $dibujo,
        'textos' => str_replace('{edad}', $origen ? (string) $edad : '',
          [$titulo, $frase, $campos['adios'], $nombre]),
      ];
      if (isset($propias[$id]) || $id === 'andy' || isset($p['rangos'][$id])) { $config['prioridad'] = true; }
      if ($gem || $lluvia) { $config['gem'] = true; }
      if ($dibujo === 'wp') { $config['year'] = (int) $fecha->format('Y'); }
      if ($id === 'reyes' || $id === 'perseidas') { $config['dia'] = $dia; }
      if (in_array($id, ['programador','chatgpt'], true)) { $config['hola'] = __('Hi!', 'a21-efemerides'); }
      if ($id === 'inocentes') { $config['papel'] = __('the paper prank figure', 'a21-efemerides'); }
      $url = a21ef_destino($personal[$id]['url'] ?? $destino);
      if ($url && empty($personal[$id]['ocultar'])) {
        $config['cta'] = [$personal[$id]['cta'] ?? __('More information', 'a21-efemerides'), $url,
          __('Keep open', 'a21-efemerides'), __('Resume', 'a21-efemerides')];
      }
      if ($dibujo === 'web') {
        $pantallas = a21ef_campos('web');
        foreach (['izquierda','derecha'] as $lado) {
          $valor = $personal['web'][$lado] ?? null;
          $config['pantallas'][] = is_string($valor) ? $valor : $pantallas[$lado];
        }
      }
      return $config;
    };
    $config = [];
    if ($prueba) {
      $vista = $preparar($prueba, $fecha);
      if (!$vista) { return; }
      // AJAX recibe los datos sin imprimir HTML. La portada conserva su salida habitual.
      if ($solo_config) { return $vista + $comun; }
      $config[] = $vista;
    } else {
      // Ventana de caché de 31 días. Se agrupan días seguidos de la misma escena.
      $anterior = '';
      for ($i = 0; $i < 32; $i++) {
        $clave = a21ef_escena($fecha, $p);
        $lluvia = $clave ? a21ef_lluvia($fecha, $p) : '';
        $actual = $clave . '-' . $fecha->format('Y') . '-' . $lluvia;
        $manana = $fecha->modify('tomorrow');
        if ($clave && $actual === $anterior && $config) {
          $config[count($config) - 1]['hasta'] = $manana->getTimestamp() * 1000;
        } elseif ($clave) {
          $vista = $preparar($clave, $fecha, $lluvia);
          if ($vista) { $config[] = $vista; }
        }
        $anterior = $actual;
        $fecha = $manana;
      }
    }
    // El navegador decide el cambio horario sin cookies, geolocalización ni peticiones.
    $horas = [];
    if (!$prueba) {
      foreach (['adelanto','atraso'] as $tipo) {
        if (in_array($tipo, $p['inactivas'] ?? [], true)) { continue; }
        $horas[$tipo] = $preparar($tipo, $fecha);
        unset($horas[$tipo]['desde'], $horas[$tipo]['hasta']);
      }
    }
    if (!$config && !$horas) { return; }
    // La sesión se comparte entre pestañas hasta cerrar la última.
    // El temporizador cubre pestañas visibles. Al volver del segundo plano se reevalúa la fecha.
    // Solo se comparan los desfases locales. El cálculo de la hora exacta se difiere al motor.
    // La comprobación de sesión viaja en el HTML. El motor solo se importa al obtener turno.
    $inicio = <<<'JS'
(async ({lista,horas,sitio,comun}) => {
  function cambio() {
    if (!horas.adelanto && !horas.atraso) return;
    const ahora = new Date();
    const dia = n => new Date(ahora.getFullYear(),ahora.getMonth(),ahora.getDate()+n).getTime();
    const zona = t => new Date(t).getTimezoneOffset();
    const a=dia(0)-1, b=dia(2)-1;
    const inicial=zona(a), final=zona(b);
    if (inicial===final) return;
    const base=horas[inicial>final?'adelanto':'atraso'];
    if (!base) return;
    return {...base, desde:dia(0), hasta:dia(1), cambio:[a,b,inicial,final]};
  }
  const elegir = () => {
    const normal=lista.find(x=>comun.prueba || (Date.now()>=x.desde && Date.now()<x.hasta));
    const escena=normal?.prioridad || comun.prueba ? normal : cambio() || normal;
    return escena && {...comun,...escena,gem:escena.gem || normal?.gem};
  };
  let c;
  if (window !== top || !window.ResizeObserver) return;
  let motor, activo = true, turno = false, reloj, fin, liberar, marca = '', canal;
  const clave = sitio+'/visita', prefijo = sitio+'/estado/';
  const vigente = () => c && Date.now() >= c.desde && Date.now() < c.hasta;
  const ocupado = () => !activo || document.hidden || !vigente() ||
    document.activeElement?.isContentEditable ||
    document.activeElement?.matches('input:not([type=button]):not([type=submit]),textarea,select');
  const cargar = async () => {
    if (!motor) motor = (await import(c.motor)).preparar(c, ocupado, terminar);
    return motor;
  };
  if (comun.prueba) {
    c = elegir();
    await (await cargar()).mostrar();
    return;
  }
  if (!navigator.locks) return;
  const leer = valor => {
    const [n,t] = String(valor || '').split('.').map(Number);
    return Number.isInteger(n) && n >= 0 && n <= 10 && Number.isSafeInteger(t) ? [n,t] : [0,0];
  };
  async function conservar(valor) {
    if (!activo || marca === valor) return;
    sessionStorage.setItem(clave,valor);
    liberar?.();
    await new Promise((ok,error) => {
      navigator.locks.request(prefijo+valor,{mode:'shared'},() => {
        if (!activo) return ok();
        marca = valor;
        return new Promise(fin => { liberar = fin; ok(); });
      }).catch(error);
    });
  }
  function terminar() {
    if (!fin) return;
    const resolver = fin;
    fin = null;
    resolver(Date.now());
  }
  // Capturar el contador antes de esperar el turno. La otra página puede salir por el enlace.
  async function sincronizar() {
    const {held} = await navigator.locks.query();
    let [n,t] = leer(sessionStorage.getItem(clave));
    for (const l of held) {
      if (!l.name.startsWith(prefijo)) continue;
      const [m,u] = leer(l.name.slice(prefijo.length));
      if (m > n || (m === n && u > t)) { n = m; t = u; }
    }
    if (n) await conservar(n+'.'+t);
    return [n,t];
  }
  async function comprobar() {
    if (!activo || !vigente() || fin) return;
    const [n,t] = await sincronizar();
    if (n >= c.total || ocupado()) return;
    const falta = t + c.minutos*60000 - Date.now();
    if (n && falta > 0) { reloj = setTimeout(revisar,falta); return; }
    await cargar();
    if (ocupado() || !await motor.mostrar() || !activo) return;
    // Mantener el turno durante toda la escena, incluidas las pausas de lectura.
    // Al navegar, la pestaña conserva su contador sin esperar otra tarea asíncrona.
    const mostrado = (n+1)+'.'+Date.now();
    const final = new Promise(resolve => { fin = resolve; });
    sessionStorage.setItem(clave,mostrado);
    canal?.postMessage(mostrado);
    // Las pestañas abiertas a mitad del paseo deben conocerlo aunque aún no haya terminado.
    await conservar(mostrado);
    const valor = (n+1)+'.'+await final;
    sessionStorage.setItem(clave,valor);
    if (!activo) return;
    await conservar(valor);
    canal?.postMessage(valor);
    if (n+1 < c.total) reloj = setTimeout(revisar,c.minutos*60000);
  }
  function revisar() {
    if (!activo || turno || fin) return;
    if (!vigente() || (c && !c.prioridad && !c.cambio && cambio())) {
      c = elegir();
      motor = null;
      if (!c) return;
      if (!canal && window.BroadcastChannel) {
        canal = new BroadcastChannel(sitio+'/canal');
        canal.onmessage = e => {
          const [n,t] = leer(e.data);
          const [m,u] = leer(sessionStorage.getItem(clave));
          if (n > m || (n === m && t > u)) sessionStorage.setItem(clave,e.data);
          revisar();
        };
      }
    }
    // Una pestaña en segundo plano hereda el contador sin descargar el reproductor.
    if (document.hidden) { sincronizar().catch(()=>{}); return; }
    clearTimeout(reloj);
    turno = true;
    // Si el turno está libre basta una lectura. Si está ocupado, conservar la sesión al esperar.
    navigator.locks.request(sitio+'/turno',{ifAvailable:true},async bloqueo => {
      if (bloqueo) return comprobar();
      const [n] = await sincronizar();
      if (activo && n < c.total) return navigator.locks.request(sitio+'/turno',comprobar);
    }).catch(()=>{}).finally(()=>{ turno=false; });
  }
  function pausa() { motor?.limpiar(); terminar(); }
  addEventListener('pagehide',() => {
    activo=false; clearTimeout(reloj); clearTimeout(cambioDia); pausa(); liberar?.(); marca=''; canal?.close(); canal=null;
  });
  addEventListener('pageshow',e => { if (e.persisted) { activo=true; programar(); revisar(); } });
  document.addEventListener('visibilitychange',() => document.hidden ? pausa() : revisar());
  document.addEventListener('focusin',() => { if (c && ocupado()) pausa(); });
  document.addEventListener('focusout',() => { if (c) setTimeout(revisar,0); });
  // Renovar el aviso al cambiar de día también en pestañas que nunca se ocultan.
  let cambioDia;
  function programar() {
    clearTimeout(cambioDia);
    const ahora = Date.now();
    let proxima = lista.find(x => x.desde > ahora)?.desde || Infinity;
    if (horas.adelanto || horas.atraso) {
      proxima = Math.min(proxima,new Date(ahora).setHours(24,0,0,0));
    }
    if (Number.isFinite(proxima)) cambioDia = setTimeout(()=>{
      revisar();
      programar();
    },Math.min(proxima-ahora+50,2147483647));
  }
  programar();
  revisar();
})(
JS;
    $sitio = 'a21-efemerides/' . substr(md5(home_url('/')), 0, 12);
    $json = wp_json_encode(['comun' => $comun, 'lista' => $config, 'horas' => $horas, 'sitio' => $sitio], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    if ($json) { wp_print_inline_script_tag($inicio . $json . ').catch(()=>{});', ['id' => 'a21ef-inicio']); }
  }
}
