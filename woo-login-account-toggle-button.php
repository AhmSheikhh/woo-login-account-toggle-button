<?php
/*
Plugin Name: WooCommerce Login & My Account Button
Description: A simple shortcode to display a dynamic Login/Account button that toggles based on user status.
Author: Sheikh Muhammad Ahmad
Version: 1.0
*/

if (!defined('ABSPATH')) exit;

/**
 * Dynamic Button Shortcode
 * Usage: [woo_account_btn login_text="Sign In" account_text="Dashboard"]
 */
function wc_login_account_button_shortcode($atts) {
    // 1. Setup default attributes
    $atts = shortcode_atts([
        'login_text'   => 'Login',
        'account_text' => 'My Account',
        'class'        => 'wc-nav-button'
    ], $atts);

    // 2. Safety check: Ensure WooCommerce is active
    if (!class_exists('WooCommerce')) {
        return '';
    }

    $url = wc_get_page_permalink('myaccount');
    $is_logged_in = is_user_logged_in();
    
    // 3. Determine text and extra class based on status
    $text = $is_logged_in ? $atts['account_text'] : $atts['login_text'];
    $status_class = $is_logged_in ? 'status-logged-in' : 'status-logged-out';

    return sprintf(
        '<a class="%s %s" href="%s">%s</a>',
        esc_attr($atts['class']),
        $status_class,
        esc_url($url),
        esc_html($text)
    );
}
add_shortcode('woo_account_btn', 'wc_login_account_button_shortcode');

/**
 * Default Styling
 * Uses the Manrope font to match your existing design language.
 */
add_action('wp_head', function() {
    ?>
    <style>
        .wc-nav-button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #C61E61;
            color: #ffffff !important;
            border-radius: 4px;
            text-decoration: none;
            font-family: 'Manrope', sans-serif;
            font-weight: 700;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .wc-nav-button:hover {
            opacity: 0.85;
            transform: translateY(-1px);
        }
    </style>
    <?php
});