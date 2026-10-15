<?php
/**
 * The storefront badge. A finished address the console wrote to one product meta key, placed
 * on the product page as a small badge (the mark and the words Digital Product Passport) and
 * offered as a block. Nothing here composes an address: a renderer that could build one could
 * send a customer to the wrong record and have it look right.
 */
if (!defined('ABSPATH')) {
    exit;
}

// Registered for every page, enqueued in the head of a product page, and named by the block,
// so the badge never paints unstyled first.
function activate_digital_badge_style() {
    wp_register_style('activate-digital-badge', plugins_url('assets/activatedigital-badge.css', __FILE__), array(),
        ACTIVATE_DIGITAL_VERSION);
    if (function_exists('is_product') && is_product()) {
        wp_enqueue_style('activate-digital-badge');
    }
}
add_action('wp_enqueue_scripts', 'activate_digital_badge_style');

function activate_digital_link_html($product_id) {
    $href = (string) get_post_meta((int) $product_id, 'activate_digital_passport_link', true);
    if ($href === '') {
        return '';
    }
    $words = activate_digital_words();
    return '<p class="activate-digital-passport"><a class="activate-digital-badge" href="' . esc_url($href) . '">'
        . '<img src="' . esc_url(plugins_url('assets/mark.svg', __FILE__)) . '" alt="" width="22" height="22">'
        . '<span>' . esc_html($words['platform.woocommerce.badge']) . '</span>'
        . '<span class="activate-digital-badge__go" aria-hidden="true">&#8599;</span></a></p>';
}

function activate_digital_summary_link() {
    global $product;
    if (!($product instanceof WC_Product)) {
        return;
    }
    echo wp_kses_post(activate_digital_link_html($product->get_id()));
}
add_action('woocommerce_single_product_summary', 'activate_digital_summary_link', 35);

function activate_digital_render_block($attributes, $content, $block) {
    $product_id = isset($block->context['postId']) ? (int) $block->context['postId'] : get_the_ID();
    return activate_digital_link_html($product_id);
}

function activate_digital_register_block() {
    $words = activate_digital_words();
    register_block_type('activate-digital/passport-link', array(
        'api_version' => 3,
        'title' => $words['steps.collect.storefront'],
        'category' => 'woocommerce',
        'uses_context' => array('postId'),
        'render_callback' => 'activate_digital_render_block',
        'style_handles' => array('activate-digital-badge'),
    ));
}
add_action('init', 'activate_digital_register_block');
