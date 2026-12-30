<?php
/**
 * Plugin Name: Salione Category Menu for WooCommerce
 * Version: 0.1.0
 * Author: Salione
 * License: GPL-2.0-or-later
 * Requires Plugins: woocommerce
 * Requires PHP: 7.4
 */
defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', static function () {
    if (taxonomy_exists('product_cat')) {
        wp_enqueue_style('salione-menu', plugins_url('menu.css', __FILE__), [], '0.1.0');
    }
});

add_shortcode('salione_menu', static function () {
    if (!taxonomy_exists('product_cat')) {
        return '';
    }
    $terms = get_terms(['taxonomy' => 'product_cat', 'hide_empty' => true]);
    if (is_wp_error($terms) || !$terms) {
        return '';
    }
    $rows = [];
    foreach ($terms as $term) {
        $url = get_term_link($term);
        if (!is_wp_error($url) && esc_url_raw($url, ['http', 'https'])) {
            $rows[] = [(int) $term->term_id, (int) $term->parent,
                wp_specialchars_decode($term->name, ENT_QUOTES), esc_url_raw($url, ['http', 'https'])];
        }
    }
    if (!$rows) {
        return '';
    }
    wp_enqueue_script('salione-menu', plugins_url('menu.js', __FILE__), [], '0.1.0', true);
    $fa = strpos(get_locale(), 'fa') === 0;
    return sprintf('<div class="slm" dir="%s" data-fa="%d" data-items="%s"><button type="button" aria-haspopup="dialog">%s</button></div>',
        is_rtl() ? 'rtl' : 'ltr', (int) $fa, esc_attr(wp_json_encode($rows)),
        $fa ? 'دسته‌بندی محصولات' : 'Product categories');
});
