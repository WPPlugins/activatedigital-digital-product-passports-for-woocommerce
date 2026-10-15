<?php
/**
 * Plugin Name: ActivateDigital: Digital Product Passports for WooCommerce
 * Description: Build Digital Product Passports from the product data your WooCommerce store already holds. ActivateDigital resolves what can be established and asks only for what genuinely remains.
 * Version: 0.4.3
 * Author: ActivateDigital
 * License: GPL-2.0-or-later
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 8.0
 * WC tested up to: 11.2
 * Text Domain: activatedigital-digital-product-passports-for-woocommerce
 *
 * Thin by design. This plugin connects the store to the console by WooCommerce's own key
 * exchange, draws its own page in WordPress admin and places a finished passport badge on a
 * product page. It reads no product, decides nothing about one and holds no secret.
 */
if (!defined('ABSPATH')) {
    exit;
}

define('ACTIVATE_DIGITAL_VERSION', '0.4.3');

$activate_digital_config = __DIR__ . '/config.php';
if (is_readable($activate_digital_config)) {
    require_once $activate_digital_config;
}

require_once __DIR__ . '/words.php';
require_once __DIR__ . '/admin.php';
require_once __DIR__ . '/storefront.php';

// The plugin stores nothing on orders, so it is compatible with HPOS and the block checkout.
add_action('before_woocommerce_init', function () {
    if (class_exists('\\Automattic\\WooCommerce\\Utilities\\FeaturesUtil')) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('cart_checkout_blocks', __FILE__, true);
    }
});
