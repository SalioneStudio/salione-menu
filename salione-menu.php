<?php
/**
 * Plugin Name: Salione Category Menu for WooCommerce
 * Version: 0.2.0
 * Author: Salione
 * License: GPL-2.0-or-later
 * Requires Plugins: woocommerce
 * Requires PHP: 7.4
 */
defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', static function () {
    if (taxonomy_exists('product_cat')) {
        wp_enqueue_style('salione-menu', plugins_url('menu.css', __FILE__), [], '0.2.0');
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
            $image = get_option('slm_images',1) ? wp_get_attachment_image_url((int)get_term_meta($term->term_id,'thumbnail_id',true),'thumbnail') : '';
            $rows[] = [(int) $term->term_id, (int) $term->parent,
                wp_specialchars_decode($term->name, ENT_QUOTES), esc_url_raw($url, ['http', 'https']), esc_url_raw($image ?: '')];
        }
    }
    if (!$rows) {
        return '';
    }
    wp_enqueue_script('salione-menu', plugins_url('menu.js', __FILE__), [], '0.2.0', true);
    $fa = substr(get_locale(),0,2);
    return sprintf('<div class="slm" data-theme="%s" data-api="%s" dir="%s" data-lang="%s" data-items="%s"><button type="button" aria-haspopup="dialog">%s</button></div>',
        esc_attr(get_option('slm_theme','auto')),
        get_option('slm_products',1) ? esc_url(rest_url('wc/store/v1/products')) : '',
        is_rtl() ? 'rtl' : 'ltr', esc_attr($fa), esc_attr(wp_json_encode($rows)),
        $fa === 'fa' ? 'دسته‌بندی محصولات' : ($fa === 'ar' ? 'فئات المنتجات' : 'Product categories'));
});

add_action('admin_init', static function () {
    register_setting('slm_options', 'slm_theme', ['sanitize_callback'=>static function ($v) {
        return in_array($v,['light','dark','auto'],true) ? $v : 'auto';
    }]);
    foreach (['slm_images','slm_products'] as $name) {
        register_setting('slm_options',$name,['sanitize_callback'=>'absint']);
    }
});
add_action('admin_menu', static function () {
    add_options_page('Salione Menu','Salione Menu','manage_options','salione-menu',static function () {
        echo '<div class="wrap"><h1>Salione Menu</h1><p><code>[salione_menu]</code></p><form method="post" action="options.php">';
        settings_fields('slm_options');
        echo '<label>Theme <select name="slm_theme">';
        foreach (['auto','light','dark'] as $v) {
            echo '<option '.selected(get_option('slm_theme','auto'),$v,false).'>'.esc_html($v).'</option>';
        }
        echo '</select></label>';
        foreach (['slm_images'=>'Category thumbnails','slm_products'=>'Live product search'] as $key=>$label) {
            printf('<p><label><input type="hidden" name="%1$s" value="0"><input type="checkbox" name="%1$s" value="1" %2$s> %3$s</label></p>',esc_attr($key),checked(get_option($key,1),1,false),esc_html($label));
        }
        submit_button();
        echo '</form></div>';
    });
});
