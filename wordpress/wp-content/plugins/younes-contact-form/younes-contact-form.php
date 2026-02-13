<?php
/**
 * Plugin Name: YounesTech Contact Form
 * Plugin URI: https://YounesTech.local
 * Description: Custom contact form with validation, email notifications, and admin storage
 * Version: 1.0.0
 * Author: YounesTech Development
 * Author URI: https://YounesTech.local
 * License: GPL v2 or later
 * Text Domain: younes-contact-form
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

define('YOUNES_CF_VERSION', '1.0.0');
define('YOUNES_CF_PATH', plugin_dir_path(__FILE__));
define('YOUNES_CF_URL', plugin_dir_url(__FILE__));

// Include admin functionality
require_once YOUNES_CF_PATH . 'includes/admin.php';
require_once YOUNES_CF_PATH . 'includes/database.php';
require_once YOUNES_CF_PATH . 'includes/form.php';

/**
 * Plugin activation hook
 */
function younes_cf_activate()
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'younes_contact_forms';

    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        name varchar(100) NOT NULL,
        email varchar(100) NOT NULL,
        phone varchar(20),
        subject varchar(255) NOT NULL,
        message longtext NOT NULL,
        company varchar(100),
        service_interest varchar(255),
        ip_address varchar(45),
        user_agent text,
        status varchar(20) DEFAULT 'unread',
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);

    add_option('younes_cf_version', YOUNES_CF_VERSION);
}
register_activation_hook(__FILE__, 'younes_cf_activate');

/**
 * Plugin deactivation hook
 */
function younes_cf_deactivate()
{
    // Cleanup if needed
}
register_deactivation_hook(__FILE__, 'younes_cf_deactivate');

/**
 * Shortcode for contact form
 */
function younes_contact_form_shortcode($atts = array())
{
    return younes_cf_render_form();
}
add_shortcode('younes_contact_form', 'younes_contact_form_shortcode');

/**
 * Enqueue admin styles and scripts
 */
function younes_cf_enqueue_admin_assets($hook)
{
    if (strpos($hook, 'younes-contact-form') !== false) {
        wp_enqueue_style(
            'younes-cf-admin',
            YOUNES_CF_URL . 'assets/admin.css',
            array(),
            YOUNES_CF_VERSION
        );
        wp_enqueue_script(
            'younes-cf-admin',
            YOUNES_CF_URL . 'assets/admin.js',
            array('jquery'),
            YOUNES_CF_VERSION,
            true
        );
    }
}
add_action('admin_enqueue_scripts', 'younes_cf_enqueue_admin_assets');

/**
 * Enqueue front-end styles
 */
function younes_cf_enqueue_front_assets()
{
    wp_enqueue_style(
        'younes-cf-form',
        YOUNES_CF_URL . 'assets/form.css',
        array(),
        time()
    );
    wp_enqueue_script(
        'younes-cf-form',
        YOUNES_CF_URL . 'assets/form.js',
        array('jquery'),
        time(),
        true
    );

    wp_localize_script(
        'younes-cf-form',
        'younes_cf_ajax',
        array('ajaxurl' => admin_url('admin-ajax.php'))
    );
}
add_action('wp_enqueue_scripts', 'younes_cf_enqueue_front_assets');

