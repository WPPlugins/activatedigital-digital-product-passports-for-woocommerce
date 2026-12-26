<?php
/**
 * Every sentence this plugin shows, keyed by its path in the console words pack.
 * A copy bound to the pack by tests/adapters/test_woocommerce_plugin.py, so the two cannot
 * drift. Nothing a person reads is written anywhere else in this plugin. Each one is
 * translatable under the plugin's text domain, which is its WordPress directory slug.
 */
if (!defined('ABSPATH')) {
    exit;
}

function activate_digital_words() {
    return array(
        'platform.woocommerce.title' => __('ActivateDigital Digital Product Passports', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.tagline' => __('Digital Product Passports for your WooCommerce products, each at its own permanent address.', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.next' => __('What to do next', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.connect.heading' => __('Connect this shop', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.connect_note' => __('We read what your shop already holds, put each published passport\'s address on its product and ask your shop to tell us when a product changes. Nothing else is changed.', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.next_connect' => __('It takes about a minute. You approve it on WooCommerce\'s own screen, and nothing secret is kept on this page.', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.connect.upload_instead' => __('You can upload a file instead, at any time.', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.heading' => __('Your WooCommerce shop is connected', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.promise' => __('Start with the product data you already have. ActivateDigital builds each passport and asks only for the facts it could not establish.', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.next_open' => __('Open your products in the ActivateDigital console. It shows what each passport still needs, and you publish from there.', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.open' => __('Open my products', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.step_connect' => __('Connect this shop', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.step_answer' => __('Answer what is missing', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.step_publish' => __('Publish, and the badge shows on the product page', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.connection' => __('Shop connection', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.connected' => __('Connected', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.not_connected' => __('Not connected yet', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.badge_card' => __('Product page badge', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.badge_note' => __('Appears on each product once its passport is published.', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.stored_card' => __('What ActivateDigital keeps here', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.stored_note' => __('Only each published passport\'s address, on its product.', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.uninstall.note' => __('Every passport you published keeps resolving at its address. Nothing new is read from your shop and nothing new is published until you connect again.', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.console' => __('Open the ActivateDigital console for products, passports and billing', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.published_on' => __('Passports published on', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.stay_heading' => __('If you disconnect, your passports stay live', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.help' => __('Help', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.badge' => __('Digital Product Passport', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.review_ask' => __('Your first passport is live. If ActivateDigital has saved you time, a short review helps other shops find it.', 'activatedigital-digital-product-passports-for-woocommerce'),
        'platform.woocommerce.review_go' => __('Leave a review', 'activatedigital-digital-product-passports-for-woocommerce'),
        'steps.collect.storefront' => __('Storefront link', 'activatedigital-digital-product-passports-for-woocommerce'),
    );
}
