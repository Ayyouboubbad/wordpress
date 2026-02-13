<?php
/**
 * Database operations for contact form
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Insert contact form submission
 */
function younes_cf_insert_submission($data)
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'younes_contact_forms';

    // Ensure table exists (fail-safe for manual loading)
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
        $charset_collate = $wpdb->get_charset_collate();
        $sql = "CREATE TABLE $table_name (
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
    }

    $wpdb->insert(
        $table_name,
        array(
            'name' => sanitize_text_field($data['name']),
            'email' => sanitize_email($data['email']),
            'phone' => sanitize_text_field($data['phone'] ?? ''),
            'subject' => sanitize_text_field($data['subject']),
            'message' => sanitize_textarea_field($data['message']),
            'company' => sanitize_text_field($data['company'] ?? ''),
            'service_interest' => sanitize_text_field($data['service_interest'] ?? ''),
            'ip_address' => sanitize_text_field($_SERVER['REMOTE_ADDR']),
            'user_agent' => sanitize_text_field($_SERVER['HTTP_USER_AGENT']),
            'status' => 'unread',
        ),
        array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')
    );

    return $wpdb->insert_id;
}

/**
 * Get all submissions
 */
function younes_cf_get_submissions($limit = 50, $offset = 0)
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'younes_contact_forms';

    return $wpdb->get_results(
        $wpdb->prepare(
            "SELECT * FROM $table_name ORDER BY created_at DESC LIMIT %d OFFSET %d",
            $limit,
            $offset
        )
    );
}

/**
 * Get total submission count
 */
function younes_cf_get_submission_count()
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'younes_contact_forms';
    return $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
}

/**
 * Get single submission
 */
function younes_cf_get_submission($id)
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'younes_contact_forms';

    return $wpdb->get_row(
        $wpdb->prepare(
            "SELECT * FROM $table_name WHERE id = %d",
            $id
        )
    );
}

/**
 * Update submission status
 */
function younes_cf_update_submission_status($id, $status)
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'younes_contact_forms';

    return $wpdb->update(
        $table_name,
        array('status' => $status),
        array('id' => $id),
        array('%s'),
        array('%d')
    );
}

/**
 * Delete submission
 */
function younes_cf_delete_submission($id)
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'younes_contact_forms';

    return $wpdb->delete(
        $table_name,
        array('id' => $id),
        array('%d')
    );
}

/**
 * Get unread count
 */
function younes_cf_get_unread_count()
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'younes_contact_forms';

    return $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'unread'");
}

