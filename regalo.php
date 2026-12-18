<?php
if (!defined('ABSPATH')) { exit; }

// Solo se carga con un cupón vigente. No publicar notas internas ni nombres de productos privados.
if (!function_exists('a21ef_oferta')) {
  function a21ef_oferta($c, $fin, $tienda) {
    $tipo = $c->get_discount_type();
    $valor = (float) $c->get_amount();
    $precio = static function ($importe) {
      return html_entity_decode(wp_strip_all_tags(wc_price($importe)), ENT_QUOTES, 'UTF-8');
    };
    $titulo = __('Your coupon for today', 'a21-efemerides');
    if ($valor > 0 && $tipo === 'percent') {
      /* translators: %s is the discount percentage without the percent sign. */
      $titulo = sprintf(__('Save %s%% on eligible items', 'a21-efemerides'),
        wc_format_localized_decimal($c->get_amount()));
    } elseif ($valor > 0 && $tipo === 'fixed_cart') {
      /* translators: %s is an amount including the currency. */
      $titulo = sprintf(__('Save %s on your order', 'a21-efemerides'), $precio($valor));
    } elseif ($valor > 0 && $tipo === 'fixed_product') {
      /* translators: %s is an amount including the currency. */
      $titulo = sprintf(__('Save %s per eligible item', 'a21-efemerides'), $precio($valor));
    } elseif ($c->get_free_shipping()) {
      $titulo = __('Free shipping for eligible destinations', 'a21-efemerides');
    } elseif (in_array($tipo, ['percent','fixed_cart','fixed_product'], true)) {
      return '';
    }
    $reglas = [];
    if ($fin) {
      $hasta = $fin->getTimestamp();
      // A medianoche termina el plazo. Mostrar el último día completo en la zona de la tienda.
      $medianoche = wp_date('H:i:s', $hasta) === '00:00:00';
      if ($medianoche) { $hasta--; }
      $fecha = '<time datetime="' . esc_attr(wp_date('c', $hasta)) . '" title="' .
        esc_attr(wp_date('l', $hasta)) . '">' . esc_html(wp_date('d/m/Y', $hasta)) . '</time>';
      if ($medianoche) {
        /* translators: %s is the last full day of the offer. */
        $reglas[] = sprintf(esc_html(__('Valid through %s, inclusive.', 'a21-efemerides')), $fecha);
      } else {
        /* translators: 1: date, 2: local time with UTC offset. */
        $reglas[] = sprintf(esc_html(__('Valid until %1$s at %2$s.', 'a21-efemerides')),
          $fecha, esc_html(wp_date('H:i (P)', $hasta)));
      }
    }
    $min = $c->get_minimum_amount();
    $max = $c->get_maximum_amount();
    if ($min > 0) {
      /* translators: %s is the minimum order amount. */
      $reglas[] = esc_html(sprintf(__('Minimum spend of %s.', 'a21-efemerides'), $precio($min)));
    }
    if ($max > 0) {
      /* translators: %s is the maximum order amount. */
      $reglas[] = esc_html(sprintf(__('Maximum spend of %s.', 'a21-efemerides'), $precio($max)));
    }
    if ($c->get_free_shipping() && $valor > 0) {
      $reglas[] = esc_html(__('Free shipping where available.', 'a21-efemerides'));
    }
    if ($c->get_individual_use()) {
      $reglas[] = esc_html(__('Cannot be combined with other coupons.', 'a21-efemerides'));
    }
    if ($c->get_exclude_sale_items()) {
      $reglas[] = esc_html(__('Sale items are excluded.', 'a21-efemerides'));
    }
    // Listas cortas en bloque. Evitar consultas por producto o enumerar catálogos enteros.
    $listas = [
      [$c->get_product_ids(), false, __('Included products', 'a21-efemerides')],
      [$c->get_excluded_product_ids(), false, __('Excluded products', 'a21-efemerides')],
      [$c->get_product_categories(), true, __('Included categories', 'a21-efemerides')],
      [$c->get_excluded_product_categories(), true, __('Excluded categories', 'a21-efemerides')],
    ];
    foreach ($listas as [$ids, $categorias, $etiqueta]) {
      if (!$ids) { continue; }
      $ids = array_slice($ids, 0, 6);
      if ($categorias) {
        $nombres = get_terms(['taxonomy'=>'product_cat', 'include'=>$ids, 'hide_empty'=>false,
          'fields'=>'names', 'number'=>5, 'update_term_meta_cache'=>false]);
        if (is_wp_error($nombres)) { $nombres = []; }
      } else {
        $productos = get_posts(['post_type'=>'product', 'post_status'=>'publish', 'post__in'=>$ids,
          'posts_per_page'=>5, 'has_password'=>false, 'update_post_meta_cache'=>false,
          'update_post_term_cache'=>true, 'suppress_filters'=>false]);
        $nombres = [];
        foreach ($productos as $producto) {
          $visibilidad = get_the_terms($producto, 'product_visibility');
          if (is_wp_error($visibilidad)) { continue; }
          if ($visibilidad && in_array('exclude-from-catalog', wp_list_pluck($visibilidad, 'slug'), true)) {
            continue;
          }
          $nombres[] = $producto->post_title;
        }
      }
      if (count($nombres) < count($ids)) {
        $nombres[] = __('check the selection in your cart', 'a21-efemerides');
      }
      $reglas[] = esc_html($etiqueta . ': ' . implode(', ', $nombres) . '.');
    }
    if ($c->get_usage_limit_per_user()) {
      /* translators: %d is the per-customer limit. */
      $reglas[] = esc_html(sprintf(__('Maximum uses per customer: %d.', 'a21-efemerides'), $c->get_usage_limit_per_user()));
    }
    if ($c->get_limit_usage_to_x_items() && $tipo !== 'fixed_cart') {
      /* translators: %d is the number of eligible units. */
      $reglas[] = esc_html(sprintf(__('Maximum units per order: %d.', 'a21-efemerides'), $c->get_limit_usage_to_x_items()));
    }
    if ($c->get_usage_limit()) {
      /* translators: %d is the total number of uses, not the remaining balance. */
      $reglas[] = esc_html(sprintf(__('Limited to %d uses in total.', 'a21-efemerides'), $c->get_usage_limit()));
    }
    wp_enqueue_script('a21ef-regalo', plugins_url('regalo.js', __FILE__), [], A21EF_VERSION, true);
    return '<div class="a21ef-regalo"><h2>' . esc_html($titulo) . '</h2><p>' .
      esc_html(__('Copy this discount code and apply it in your cart before paying. Check the final total before placing your order.', 'a21-efemerides')) .
      '</p><p><code>' . esc_html($c->get_code()) .
      '</code> <button type="button" hidden data-ok="' . esc_attr(__('Copied', 'a21-efemerides')) . '">' .
      esc_html(__('Copy code', 'a21-efemerides')) . '</button> <a href="' . esc_url($tienda) . '">' .
      esc_html(__('Go to the shop', 'a21-efemerides')) . '</a></p>' .
      ($reglas ? '<ul><li>' . implode('</li><li>', $reglas) . '</li></ul>' : '') . '</div>';
  }
}
