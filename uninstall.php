<?php
if (!defined('ABSPATH') || !defined('WP_UNINSTALL_PLUGIN')) { exit; }

// Solo se elimina la configuración propia y únicamente si el administrador lo permite.
if (!function_exists('a21ef_desinstalar_sitio')) {
  function a21ef_desinstalar_sitio() {
    wp_clear_scheduled_hook('a21_efemerides_renovar');
    $subidas = wp_get_upload_dir();
    if (empty($subidas['basedir']) || !empty($subidas['error'])) { return; }
    $dir = trailingslashit($subidas['basedir']) . 'a21-efemerides';
    $ruta = $dir . '/ajustes.json';
    if (!is_file($ruta)) { $ruta = $dir . '/.anterior.json'; }
    if (is_link($dir) || is_link($ruta) || !is_readable($ruta)) { return; }
    $datos = json_decode((string) file_get_contents($ruta), true);
    if (!isset($datos['total'], $datos['minutos']) || ($datos['borrar'] ?? true) !== true) { return; }
    foreach (glob($dir . '/.dia-[0-9][0-9][0-9][0-9]') ?: [] as $marca) {
      if (!is_link($marca)) { wp_delete_file_from_directory($marca, $dir); }
    }
    foreach (['ajustes.json', '.anterior.json', '.nuevo.json'] as $nombre) {
      $archivo = $dir . '/' . $nombre;
      if (!is_link($archivo) && is_file($archivo)) { wp_delete_file_from_directory($archivo, $dir); }
    }
    if (is_dir($dir)) {
      require_once ABSPATH . 'wp-admin/includes/class-wp-filesystem-base.php';
      require_once ABSPATH . 'wp-admin/includes/class-wp-filesystem-direct.php';
      $archivos = new WP_Filesystem_Direct(null);
      $candado = $dir . '/.guardando';
      if (is_dir($candado) && !is_link($candado)) { $archivos->rmdir($candado, false); }
      if (scandir($dir) === ['.', '..']) { $archivos->rmdir($dir, false); }
    }
  }
}
if (!is_multisite()) {
  a21ef_desinstalar_sitio();
  return;
}
$a21ef_desplazamiento = 0;
do {
  $a21ef_sitios = get_sites(['fields' => 'ids', 'number' => 100, 'offset' => $a21ef_desplazamiento]);
  foreach ($a21ef_sitios as $a21ef_sitio) {
    switch_to_blog($a21ef_sitio);
    try {
      a21ef_desinstalar_sitio();
    } finally {
      restore_current_blog();
    }
  }
  $a21ef_desplazamiento += 100;
} while (count($a21ef_sitios) === 100);
