<?php
/**
 * Form rendering and processing
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Render contact form
 */
function younes_cf_render_form()
{
    ob_start();
    ?>
    <div class="younes-contact-form-wrapper">
        <form id="younes-contact-form" class="younes-contact-form" method="POST" action="#">
            <?php wp_nonce_field('younes_cf_submit', 'younes_cf_nonce'); ?>

            <div class="form-intro">
                <p><?php esc_html_e('Fill out the form below and we will get back to you within 24 hours.', 'younes-contact-form'); ?>
                </p>
            </div>

            <div class="form-row">
                <div class="form-group col-half">
                    <label for="cf_name"><?php esc_html_e('Full Name', 'younes-contact-form'); ?> <span
                            class="required">*</span></label>
                    <input type="text" id="cf_name" name="cf_name" required class="form-control"
                        placeholder="<?php esc_attr_e('John Doe', 'younes-contact-form'); ?>">
                </div>

                <div class="form-group col-half">
                    <label for="cf_email"><?php esc_html_e('Email Address', 'younes-contact-form'); ?> <span
                            class="required">*</span></label>
                    <input type="email" id="cf_email" name="cf_email" required class="form-control"
                        placeholder="<?php esc_attr_e('younes@younestech.com', 'younes-contact-form'); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-half">
                    <label for="cf_phone"><?php esc_html_e('Phone Number', 'younes-contact-form'); ?></label>
                    <input type="tel" id="cf_phone" name="cf_phone" class="form-control"
                        placeholder="<?php esc_attr_e('+212 6 00 00 00 00', 'younes-contact-form'); ?>">
                </div>

                <div class="form-group col-half">
                    <label for="cf_company"><?php esc_html_e('Company Name', 'younes-contact-form'); ?></label>
                    <input type="text" id="cf_company" name="cf_company" class="form-control"
                        placeholder="<?php esc_attr_e('Company Ltd.', 'younes-contact-form'); ?>">
                </div>
            </div>

            <div class="form-group col-full">
                <label for="cf_service"><?php esc_html_e('Service Interested In', 'younes-contact-form'); ?></label>
                <select id="cf_service" name="cf_service" class="form-control">
                    <option value=""><?php esc_html_e('Select a service...', 'younes-contact-form'); ?></option>
                    <option value="cloud-migration"><?php esc_html_e('Cloud Migration', 'younes-contact-form'); ?></option>
                    <option value="digital-transformation">
                        <?php esc_html_e('Digital Transformation', 'younes-contact-form'); ?>
                    </option>
                    <option value="it-strategy"><?php esc_html_e('IT Strategy', 'younes-contact-form'); ?></option>
                    <option value="cybersecurity"><?php esc_html_e('Cybersecurity', 'younes-contact-form'); ?></option>
                    <option value="other"><?php esc_html_e('Other', 'younes-contact-form'); ?></option>
                </select>
            </div>

            <div class="form-group col-full">
                <label for="cf_subject"><?php esc_html_e('Subject', 'younes-contact-form'); ?> <span
                        class="required">*</span></label>
                <input type="text" id="cf_subject" name="cf_subject" required class="form-control"
                    placeholder="<?php esc_attr_e('How can we help?', 'younes-contact-form'); ?>">
            </div>

            <div class="form-group col-full">
                <label for="cf_message"><?php esc_html_e('Message', 'younes-contact-form'); ?> <span
                        class="required">*</span></label>
                <textarea id="cf_message" name="cf_message" required rows="5" class="form-control"
                    placeholder="<?php esc_attr_e('Tell us about your project...', 'younes-contact-form'); ?>"></textarea>
            </div>

            <button type="submit" class="btn btn-primary submit-btn">
                <?php esc_html_e('Send Message', 'younes-contact-form'); ?>
            </button>
        </form>
        <div id="younes-form-message" class="younes-form-message"></div>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Process form submission via AJAX
 */
function younes_cf_process_submission()
{
    check_ajax_referer('younes_cf_submit', 'nonce');

    // Validate required fields
    if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['subject']) || empty($_POST['message'])) {
        wp_send_json_error(array(
            'message' => __('Please fill in all required fields.', 'younes-contact-form')
        ));
    }

    // Validate email
    if (!is_email($_POST['email'])) {
        wp_send_json_error(array(
            'message' => __('Please enter a valid email address.', 'younes-contact-form')
        ));
    }

    // Anti-spam check (honeypot)
    if (!empty($_POST['website'])) {
        wp_send_json_error(array(
            'message' => __('Invalid submission.', 'younes-contact-form')
        ));
    }

    // Rate limiting - prevent more than 5 submissions per hour from same IP
    $submissions = younes_cf_check_rate_limit($_SERVER['REMOTE_ADDR']);
    if ($submissions >= 5) {
        wp_send_json_error(array(
            'message' => __('Too many submissions. Please try again later.', 'younes-contact-form')
        ));
    }

    $submission_data = array(
        'name' => sanitize_text_field($_POST['name']),
        'email' => sanitize_email($_POST['email']),
        'phone' => sanitize_text_field($_POST['phone'] ?? ''),
        'subject' => sanitize_text_field($_POST['subject']),
        'message' => sanitize_textarea_field($_POST['message']),
        'company' => sanitize_text_field($_POST['company'] ?? ''),
        'service_interest' => sanitize_text_field($_POST['service_interest'] ?? ''),
    );

    // Insert into database
    $result = younes_cf_insert_submission($submission_data);

    if ($result) {
        // Send email notification
        younes_cf_send_notification_email($submission_data);

        // Send confirmation email to user
        younes_cf_send_confirmation_email($submission_data);

        wp_send_json_success(array(
            'message' => __('Thank you! Your message has been sent successfully. We will contact you soon.', 'younes-contact-form')
        ));
    } else {
        wp_send_json_error(array(
            'message' => __('An error occurred. Please try again later.', 'younes-contact-form')
        ));
    }
}
add_action('wp_ajax_younes_cf_submit', 'younes_cf_process_submission');
add_action('wp_ajax_nopriv_younes_cf_submit', 'younes_cf_process_submission');

/**
 * Check rate limiting
 */
function younes_cf_check_rate_limit($ip_address)
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'younes_contact_forms';
    $one_hour_ago = date('Y-m-d H:i:s', strtotime('-1 hour'));

    return $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM $table_name WHERE ip_address = %s AND created_at > %s",
        $ip_address,
        $one_hour_ago
    ));
}

/**
 * Send notification email to admin
 */
function younes_cf_send_notification_email($data)
{
    $admin_email = get_option('admin_email');
    $site_name = get_bloginfo('name');

    $subject = sprintf(
        __('[%s] New Contact Form Submission from %s', 'younes-contact-form'),
        $site_name,
        $data['name']
    );

    $message = sprintf(
        __(
            "You have received a new contact form submission:\n\n" .
            "Name: %s\n" .
            "Email: %s\n" .
            "Phone: %s\n" .
            "Company: %s\n" .
            "Service: %s\n" .
            "Subject: %s\n\n" .
            "Message:\n%s\n\n" .
            "View submissions: %s",
            'younes-contact-form'
        ),
        $data['name'],
        $data['email'],
        $data['phone'],
        $data['company'],
        $data['service_interest'],
        $data['subject'],
        $data['message'],
        admin_url('admin.php?page=younes-contact-form')
    );

    wp_mail($admin_email, $subject, $message);
}

/**
 * Send confirmation email to user
 */
function younes_cf_send_confirmation_email($data)
{
    $subject = sprintf(
        __('Thank you for contacting %s', 'younes-contact-form'),
        get_bloginfo('name')
    );

    $message = sprintf(
        __(
            "Hi %s,\n\n" .
            "Thank you for reaching out to us. We have received your message and will get back to you shortly.\n\n" .
            "Your submitted information:\n" .
            "Name: %s\n" .
            "Email: %s\n" .
            "Subject: %s\n\n" .
            "Best regards,\n%s",
            'younes-contact-form'
        ),
        $data['name'],
        $data['name'],
        $data['email'],
        $data['subject'],
        get_bloginfo('name')
    );

    wp_mail($data['email'], $subject, $message);
}
