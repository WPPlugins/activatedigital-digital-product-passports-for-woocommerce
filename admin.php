<?php
/**
 * The admin page. Our own page inside WordPress admin's frame, with the governed sentences,
 * saying on every screen what the merchant does next. The connect button opens the console's
 * platform door with this store's host and the way back; the console sends the merchant on to
 * WooCommerce's own approval screen, and the store posts the key pair to the console. Nothing
 * here touches that pair. The addresses are configuration, written into config.php by packaging.
 */
if (!defined('ABSPATH')) {
    exit;
}

function activate_digital_setting($name) {
    return defined($name) ? (string) constant($name) : '';
}

function activate_digital_console_host() {
    return activate_digital_setting('ACTIVATE_DIGITAL_CONSOLE_HOST');
}

function activate_digital_admin_page() {
    return admin_url('admin.php?page=activate-digital');
}

function activate_digital_connect_url() {
    $query = array(
        'platform' => 'woocommerce',
        'store' => wp_parse_url(home_url(), PHP_URL_HOST),
        'return' => activate_digital_admin_page(),
    );
    return add_query_arg($query, activate_digital_console_host() . '/connect/platform');
}

function activate_digital_admin_menu() {
    if (activate_digital_console_host() === '') {
        return;
    }
    $words = activate_digital_words();
    add_submenu_page('woocommerce', $words['platform.woocommerce.title'], $words['platform.woocommerce.title'],
        'manage_woocommerce', 'activate-digital', 'activate_digital_render_admin');
}
add_action('admin_menu', 'activate_digital_admin_menu');

function activate_digital_admin_styles($hook) {
    if ($hook !== 'woocommerce_page_activate-digital') {
        return;
    }
    // The light values of the design system's tokens, then our own sheet, on this page alone.
    foreach (array('tokens', 'activatedigital-admin') as $sheet) {
        wp_enqueue_style('activate-digital-' . $sheet,
            plugins_url('assets/' . $sheet . '.css', __FILE__), array(), ACTIVATE_DIGITAL_VERSION);
    }
}
add_action('admin_enqueue_scripts', 'activate_digital_admin_styles');

function activate_digital_returned() {
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- set by Woo's auth redirect.
    $returned = isset($_GET['success']) ? sanitize_text_field(wp_unslash($_GET['success'])) : '';
    return $returned === '1';
}

function activate_digital_connected() {
    if (activate_digital_returned()) {
        return true;
    }
    // The console makes these webhooks when it connects; finding one is the only state read.
    try {
        $found = WC_Data_Store::load('webhook')->search_webhooks(
            array('search' => 'ActivateDigital passports', 'status' => 'active', 'limit' => 1));
    } catch (Exception $refused) {
        return false;
    }
    return !empty($found);
}

function activate_digital_mark($size) {
    return '<img class="ad-mark" src="' . esc_url(plugins_url('assets/mark.svg', __FILE__)) . '" alt="" width="'
        . (int) $size . '" height="' . (int) $size . '">';
}

function activate_digital_card($label, $value, $tone) {
    echo '<div class="ad-card ad-card--' . esc_attr($tone) . '"><span class="ad-card__label">' . esc_html($label)
        . '</span><strong class="ad-card__value">' . esc_html($value) . '</strong></div>';
}

// Asked once per person, on this page alone, after the first product carries a passport.
function activate_digital_review_ask($words) {
    $review = activate_digital_setting('ACTIVATE_DIGITAL_REVIEW');
    $user = get_current_user_id();
    $live = $review !== '' && get_user_meta($user, 'activate_digital_review_asked', true) === '' && get_posts(array(
        'post_type' => array('product', 'product_variation'), 'post_status' => 'any', 'fields' => 'ids', 'posts_per_page' => 1,
        'meta_key' => 'activate_digital_passport_link', 'no_found_rows' => true)); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
    if ($live && update_user_meta($user, 'activate_digital_review_asked', gmdate('Y-m-d'))) {
        echo '<div class="notice notice-info is-dismissible"><p>' . esc_html($words['platform.woocommerce.review_ask'])
            . ' <a target="_blank" rel="noopener" href="' . esc_url($review) . '">' . esc_html($words['platform.woocommerce.review_go']) . '&nbsp;&#8599;</a></p></div>';
    }
}

function activate_digital_render_admin() {
    $words = activate_digital_words();
    $console = activate_digital_console_host();
    $passports = activate_digital_setting('ACTIVATE_DIGITAL_PASSPORT_HOST');
    $connected = activate_digital_connected();
    echo '<div class="wrap ad-wrap"><header class="ad-strip">' . wp_kses_post(activate_digital_mark(44));
    echo '<div><h1 class="ad-strip__title">' . esc_html($words['platform.woocommerce.title']) . '</h1>';
    echo '<p class="ad-strip__line">' . esc_html($words['platform.woocommerce.tagline']) . '</p></div></header>';
    echo '<hr class="wp-header-end">';
    activate_digital_review_ask($words);
    echo '<section class="ad-next"><p class="ad-eyebrow">' . esc_html($words['platform.woocommerce.next']) . '</p>';
    if ($connected) {
        echo '<h2>' . esc_html($words['platform.woocommerce.heading']) . '</h2>';
        echo '<p>' . esc_html($words['platform.woocommerce.next_open']) . '</p>';
        echo '<p class="ad-actions"><a class="ad-button" target="_blank" rel="noopener" href="' . esc_url($console . '/creator') . '">'
            . esc_html($words['platform.woocommerce.open']) . '&nbsp;&#8599;</a></p>';
    } else {
        echo '<h2>' . esc_html($words['platform.connect.heading']) . '</h2>';
        echo '<p>' . esc_html($words['platform.woocommerce.promise']) . '</p>';
        echo '<p class="ad-small">' . esc_html($words['platform.woocommerce.next_connect']) . '</p>';
        echo '<p class="ad-actions"><a class="ad-button" target="_top" href="' . esc_url(activate_digital_connect_url()) . '">'
            . esc_html($words['platform.woocommerce.step_connect']) . '</a><a class="ad-link" target="_blank" rel="noopener" href="'
            . esc_url($console . '/creator?view=add') . '">' . esc_html($words['platform.connect.upload_instead']) . '</a></p>';
        echo '<p class="ad-small">' . esc_html($words['platform.woocommerce.connect_note']) . '</p>';
    }
    echo '</section><ol class="ad-steps">';
    $steps = array($words['platform.woocommerce.step_connect'], $words['platform.woocommerce.step_answer'],
        $words['platform.woocommerce.step_publish']);
    foreach ($steps as $at => $step) {
        $state = $at === 0 ? ($connected ? 'done' : 'now') : ($at === 1 && $connected ? 'now' : 'later');
        echo '<li class="ad-step ad-step--' . esc_attr($state) . '">' . esc_html($step) . '</li>';
    }
    echo '</ol><div class="ad-cards">';
    // Each card escapes its own label and value.
    activate_digital_card($words['platform.woocommerce.connection'],
        $connected ? $words['platform.woocommerce.connected'] : $words['platform.woocommerce.not_connected'],
        $connected ? 'good' : 'asks');
    activate_digital_card($words['platform.woocommerce.badge_card'], $words['platform.woocommerce.badge_note'], 'ours');
    activate_digital_card($words['platform.woocommerce.stored_card'], $words['platform.woocommerce.stored_note'], 'ours');
    echo '</div><div class="ad-note"><h2>' . esc_html($words['platform.woocommerce.stay_heading']) . '</h2>';
    echo '<p>' . esc_html($words['platform.uninstall.note']) . '</p></div>';
    echo '<p class="ad-console"><a target="_blank" rel="noopener" href="' . esc_url($console) . '">'
        . esc_html($words['platform.woocommerce.console']) . '&nbsp;&#8599;</a></p>';
    echo '<footer class="ad-foot">' . wp_kses_post(activate_digital_mark(18));
    if ($passports !== '') {
        echo '<span>' . esc_html($words['platform.woocommerce.published_on']) . ' <a target="_blank" rel="noopener" href="'
            . esc_url($passports) . '">' . esc_html((string) wp_parse_url($passports, PHP_URL_HOST)) . '&nbsp;&#8599;</a></span>'
            . '<span aria-hidden="true">&middot;</span>';
    }
    $help = activate_digital_setting('ACTIVATE_DIGITAL_HELP');
    if ($help !== '') {
        echo '<a target="_blank" rel="noopener" href="' . esc_url($help) . '">'
            . esc_html($words['platform.woocommerce.help']) . '&nbsp;&#8599;</a>';
    }
    echo '</footer></div>';
}
