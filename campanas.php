<?php
if (!defined('ABSPATH')) { exit; }

// Solo al crear la página. Respetar la plantilla predeterminada si hay dudas.
if (!function_exists('a21ef_plantilla')) {
  function a21ef_plantilla($plantillas) {
    if (isset($plantillas['templates/fullwidth.php'])) { return 'templates/fullwidth.php'; }
    $opciones = [];
    foreach ($plantillas as $ruta => $nombre) {
      $archivo = sanitize_title(pathinfo($ruta, PATHINFO_FILENAME));
      if (preg_match('/^(?:(?:page|template|page-template)-)?full-?width$/', $archivo)
        || in_array(sanitize_title($nombre), ['fullwidth','full-width','ancho-completo'], true)) {
        $opciones[] = $ruta;
      }
    }
    return count($opciones) === 1 ? $opciones[0] : '';
  }
}

// Las páginas de la 2.0.0 conservan su huella original sin modificar los datos guardados.
if (!function_exists('a21ef_huella_guardada')) {
  function a21ef_huella_guardada($id) {
    $actual = get_post_meta($id, '_a21ef_original', true);
    return $actual ?: get_post_meta($id, '_a21_efemerides_original', true);
  }
}

// La huella ignora el paso de borrador a publicada y detecta cambios editoriales.
if (!function_exists('a21ef_huella')) {
  function a21ef_huella($post) {
    return hash('sha256', wp_json_encode([$post->post_title, $post->post_name, $post->post_content,
      $post->post_excerpt, $post->post_parent, get_post_thumbnail_id($post), get_page_template_slug($post)]));
  }
}
add_action('wp_ajax_a21ef_pagina', static function () {
  check_ajax_referer('a21ef_ajustes', 'nonce');
  if (!current_user_can('manage_options') || !current_user_can('edit_pages')) { wp_send_json_error(null, 403); }
  $p = a21ef_leer();
  if (is_wp_error($p)) { wp_send_json_error(null, 409); }
  foreach (['operacion','slug','huella','pagina'] as $key) {
    if (isset($_POST[$key]) && !is_string($_POST[$key]) && !is_int($_POST[$key])) { wp_send_json_error(null,400); }
  }
  $accion = sanitize_key(wp_unslash($_POST['operacion'] ?? ''));
  $id = absint($p['campana']['pagina'] ?? 0);
  if ($accion === 'crear') {
    $slug = sanitize_title(sanitize_text_field(wp_unslash($_POST['slug'] ?? '')));
    if (!$slug || strlen($slug) > 180 || ($id && get_post($id) && get_post_status($id) !== 'trash')
      || get_page_by_path($slug) || wp_unique_post_slug($slug, 0, 'publish', 'page', 0) !== $slug) {
      wp_send_json_error(__('Choose an unused slug.', 'a21-efemerides'), 409);
    }
    $bloques = [];
    foreach (['a21ef_foto_grupo','a21ef_hoy','a21ef_regalo'] as $tag) {
      $bloques[] = "<!-- wp:shortcode -->\n[$tag]\n<!-- /wp:shortcode -->";
    }
    $plantilla = a21ef_plantilla(wp_get_theme()->get_page_templates());
    $nueva = ['post_type'=>'page', 'post_status'=>'draft', 'post_name'=>$slug,
      'post_title'=>__('What are we celebrating today?', 'a21-efemerides'),
      'post_content'=>implode("\n\n", $bloques)];
    if ($plantilla) { $nueva['page_template'] = $plantilla; }
    $id = wp_insert_post($nueva, true);
    if (is_wp_error($id)) { wp_send_json_error(null, 500); }
    update_post_meta($id, '_a21ef_original', a21ef_huella(get_post($id)));
    $p['campana']['pagina'] = $id;
  } elseif ($accion === 'publicar') {
    $post = $id ? get_post($id) : null;
    if (!$post || $post->post_type !== 'page' || $post->post_status !== 'draft'
      || !current_user_can('publish_pages') || !current_user_can('edit_post',$id)
      || absint($_POST['pagina'] ?? 0) !== $id || $post->post_password !== ''
      || !a21ef_huella_guardada($id)
      || a21ef_huella($post) !== sanitize_text_field(wp_unslash($_POST['huella'] ?? ''))) {
      wp_send_json_error(__('The draft changed. Reload and review it first.', 'a21-efemerides'),409);
    }
    $publicado = wp_update_post(['ID'=>$id,'post_status'=>'publish'],true);
    if (is_wp_error($publicado) || get_post_status($id)!=='publish') { wp_send_json_error(null,500); }
    wp_send_json_success();
  } elseif ($accion === 'papelera') {
    $post = $id ? get_post($id) : null;
    if (!$post || $post->post_type !== 'page' || $post->post_status === 'trash'
      || !EMPTY_TRASH_DAYS || !current_user_can('delete_post', $id)
      || !a21ef_huella_guardada($id)
      || absint($_POST['pagina'] ?? 0) !== $id
      || a21ef_huella($post) !== sanitize_text_field(wp_unslash($_POST['huella'] ?? ''))) {
      wp_send_json_error(__('The page changed. Reload before continuing.', 'a21-efemerides'), 409);
    }
    if (!wp_trash_post($id)) { wp_send_json_error(null, 500); }
    unset($p['campana']['pagina']);
  } else { wp_send_json_error(null, 400); }
  if (!a21ef_escribir($p)) {
    wp_send_json_error(__('Check Pages and file permissions.', 'a21-efemerides'), 500);
  }
  wp_send_json_success();
});

// Mantener el valor elegido aunque quede fuera de los resultados de la búsqueda.
if (!function_exists('a21ef_resultados')) {
  function a21ef_resultados($campo, $texto = '', $pagina = 1) {
    $cupon = $campo === 'cupon';
    if ($cupon && (!class_exists('WC_Coupon') || !current_user_can('manage_woocommerce'))) { return []; }
    $consulta = new WP_Query([
      'post_type'=>$cupon ? 'shop_coupon' : 'page',
      'post_status'=>$cupon ? 'publish' : ['publish','draft','pending','future','private'],
      's'=>$texto, 'search_columns'=>['post_title'], 'posts_per_page'=>21,
      'offset'=>20 * ($pagina - 1), 'no_found_rows'=>true, 'update_post_term_cache'=>false,
      'update_post_meta_cache'=>false, 'orderby'=>['title'=>'ASC','ID'=>'ASC'],
    ]);
    $items = [];
    foreach (array_slice($consulta->posts, 0, 20) as $post) {
      if (!current_user_can('edit_post', $post->ID)) { continue; }
      $items[] = ['id'=>$post->ID, 'nombre'=>$post->post_title . ' · #' . $post->ID];
    }
    return ['items'=>$items,'mas'=>count($consulta->posts)>20];
  }
}
add_action('wp_ajax_a21ef_buscar', static function () {
  check_ajax_referer('a21ef_ajustes', 'nonce');
  if (!current_user_can('manage_options')) { wp_send_json_error(null,403); }
  if (!is_string($_POST['campo'] ?? null) || !is_string($_POST['texto'] ?? null)
    || !is_string($_POST['pagina'] ?? null)) { wp_send_json_error(null,400); }
  $campo = sanitize_key(wp_unslash($_POST['campo'] ?? ''));
  $texto = sanitize_text_field(wp_unslash($_POST['texto'] ?? ''));
  $pagina = absint($_POST['pagina'] ?? 0);
  if (!in_array($campo,['pagina','cupon'],true) || !$pagina || $pagina>1000 || strlen($texto)>250) {
    wp_send_json_error(null,400);
  }
  wp_send_json_success(a21ef_resultados($campo,$texto,$pagina));
});
if (!function_exists('a21ef_selector')) {
  function a21ef_selector($campo, $id, $nombre, $vacio) {
    $r = a21ef_resultados($campo);
    ?>
    <div class="a21ef-selector">
      <label for="a21ef-sel-<?php echo esc_attr($campo); ?>"><?php echo esc_html($nombre); ?></label>
      <select id="a21ef-sel-<?php echo esc_attr($campo); ?>" data-campo="<?php echo esc_attr($campo); ?>">
        <option value="0"><?php echo esc_html($vacio); ?></option>
        <?php if ($id && !in_array($id,array_column($r['items'],'id'),true)) {
          $etiqueta = current_user_can('edit_post',$id) && get_post_type($id) === ($campo==='pagina'?'page':'shop_coupon')
            ? get_the_title($id) : __('Unavailable', 'a21-efemerides'); ?>
          <option value="<?php echo (int) $id; ?>" selected><?php echo esc_html($etiqueta . ' · #' . $id); ?></option>
        <?php }
        foreach ($r['items'] as $item) { ?>
          <option value="<?php echo (int) $item['id']; ?>" <?php selected($id,$item['id']); ?>><?php echo esc_html($item['nombre']); ?></option>
        <?php } ?>
      </select>
      <?php if ($r['mas']) { ?>
        <details><summary class="button-link"><?php echo esc_html(__('Search the full list', 'a21-efemerides')); ?></summary>
          <input type="search" maxlength="60" aria-label="<?php echo esc_attr($nombre); ?>">
          <button type="button" class="button"><?php echo esc_html(__('Search', 'a21-efemerides')); ?></button>
          <button type="button" class="button" hidden><?php echo esc_html(__('More results', 'a21-efemerides')); ?></button>
          <span role="status"></span>
        </details>
      <?php } ?>
    </div>
    <?php
  }
}

if (!function_exists('a21ef_panel')) {
  function a21ef_panel($datos) {
    $c = $datos['campana'] ?? [];
    $id = absint($c['pagina'] ?? 0);
    $post = $id ? get_post($id) : null;
    if (!$post || $post->post_type !== 'page' || $post->post_status === 'trash') { $post = null; $id = 0; }
    $cupon = absint($c['cupon'] ?? 0);
    ?>
    <section class="a21ef-preferencias" id="a21ef-campana">
      <h2><?php echo esc_html(__('Walk and campaign', 'a21-efemerides')); ?></h2>
      <div class="a21ef-datos">
        <div>
          <div class="a21ef-posiciones">
            <?php foreach (['salida'=>__('Greeting', 'a21-efemerides'), 'llegada'=>__('Farewell', 'a21-efemerides')] as $k=>$label) { ?>
              <label for="a21ef-pos-<?php echo esc_attr($k); ?>"><?php echo esc_html($label); ?>
                <output for="a21ef-pos-<?php echo esc_attr($k); ?>"><?php echo (int) ($c[$k] ?? ($k==='salida'?33:67)); ?> %</output>
              </label>
            <?php } ?>
          </div>
          <div class="a21ef-recorrido" dir="ltr">
            <?php foreach (['salida'=>[20,45,33], 'llegada'=>[55,80,67]] as $k=>[$min,$max,$def]) { ?>
              <input id="a21ef-pos-<?php echo esc_attr($k); ?>" type="range" data-campo="<?php echo esc_attr($k); ?>"
                min="<?php echo (int) $min; ?>" max="<?php echo (int) $max; ?>" value="<?php echo (int) ($c[$k] ?? $def); ?>">
            <?php } ?>
          </div>
          <div class="a21ef-regla" aria-hidden="true" dir="ltr"><span>0 %</span><span>25 %</span><span>50 %</span><span>75 %</span><span>100 %</span></div>
          <p class="description"><?php echo esc_html(__('Positions are measured from the side where the character enters.', 'a21-efemerides')); ?></p>
          <p><?php echo esc_html(__('Click a character to see its link. Customize it in the calendar.', 'a21-efemerides')); ?></p>
          <label><input type="checkbox" data-campo="auto" <?php checked(!empty($c['auto'])); ?>>
            <?php echo esc_html(__('Also show the link at farewell', 'a21-efemerides')); ?></label>
        </div>
        <div>
          <?php a21ef_selector('pagina',$id,__('Daily page', 'a21-efemerides'),__('No page', 'a21-efemerides')); ?>
          <?php if (!$post && current_user_can('edit_pages')) { ?>
            <div class="a21ef-crear"><label><?php echo esc_html(__('Page slug', 'a21-efemerides')); ?>
              <input type="text" id="a21ef-slug" value="hoy" maxlength="180"></label>
              <button type="button" class="button" data-operacion="crear"><?php echo esc_html(__('Create draft', 'a21-efemerides')); ?></button>
            </div>
          <?php } elseif ($post && current_user_can('edit_post',$id)) { ?>
            <?php $publica = $post->post_status === 'publish';
            $base = a21ef_huella_guardada($id);
            $hash = a21ef_huella($post);
            $estado = $base === $hash ? __('Original content', 'a21-efemerides') : __('Manual changes detected', 'a21-efemerides'); ?>
            <div class="a21ef-acciones-pagina">
              <a class="button" target="_blank" rel="noopener" href="<?php echo esc_url($publica ? get_permalink($id) : get_preview_post_link($id)); ?>"><?php echo esc_html($publica ? __('View page ↗', 'a21-efemerides') : __('Preview ↗', 'a21-efemerides')); ?></a>
              <a class="button" href="<?php echo esc_url(get_edit_post_link($id)); ?>"><?php echo esc_html(__('Edit page', 'a21-efemerides')); ?></a>
              <?php if ($base && $post->post_status === 'draft' && !$post->post_password && current_user_can('publish_pages')) { ?>
                <button type="button" class="button button-primary" data-operacion="publicar" data-huella="<?php echo esc_attr($hash); ?>"
                  data-aviso="<?php echo esc_attr($estado . ' · ' . $post->post_title . ' · ' . __('Publish for everyone?', 'a21-efemerides')); ?>"><?php echo esc_html(__('Publish', 'a21-efemerides')); ?></button>
              <?php } ?>
            </div>
            <?php if ($base && EMPTY_TRASH_DAYS && current_user_can('delete_post',$id)) { ?>
              <p><?php echo esc_html($estado); ?> · <button class="button-link-delete" type="button"
                data-operacion="papelera" data-huella="<?php echo esc_attr($hash); ?>"
                data-aviso="<?php echo esc_attr($estado . ' · ' . $post->post_title . ' · ' . __('Move to trash?', 'a21-efemerides')); ?>"><?php echo esc_html(__('Move to trash', 'a21-efemerides')); ?></button></p>
            <?php } ?>
          <?php } ?>
          <p class="description"><?php echo esc_html(__('The default link works after publication. Uninstalling keeps the page.', 'a21-efemerides')); ?></p>
          <?php if (class_exists('WC_Coupon') && current_user_can('manage_woocommerce')) { ?>
            <?php a21ef_selector('cupon',$cupon,__('Public coupon for all events', 'a21-efemerides'),__('No gift', 'a21-efemerides')); ?>
          <?php } else { ?>
            <input type="hidden" data-campo="cupon" value="<?php echo (int) $cupon; ?>">
          <?php } ?>
        </div>
      </div>
      <div class="a21ef-pie-campana">
        <p class="description"><code>[a21ef_hoy]</code> <?php echo esc_html(__('Daily story or next event. Exclude the page from your cache.', 'a21-efemerides')); ?></p>
        <?php if (class_exists('WC_Coupon')) { ?>
          <p class="description"><code>[a21ef_regalo]</code> <?php echo esc_html(__('Only choose a coupon intended for public use.', 'a21-efemerides')); ?></p>
        <?php } ?>
      </div>
    </section>
    <?php
  }
}
