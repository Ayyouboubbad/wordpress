<?php
/**
 * Admin interface for contact form submissions
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add admin menu
 */
function younes_cf_add_admin_menu()
{
    add_menu_page(
        __('Contact Form', 'younes-contact-form'),
        __('Contact Form', 'younes-contact-form'),
        'manage_options',
        'younes-contact-form',
        'younes_cf_admin_page',
        'dashicons-email',
        25
    );
}
add_action('admin_menu', 'younes_cf_add_admin_menu');

/**
 * Admin page display
 */
function younes_cf_admin_page()
{
    if (!current_user_can('manage_options')) {
        wp_die(__('Unauthorized', 'younes-contact-form'));
    }

    // Handle actions
    if (isset($_GET['action']) && isset($_GET['id'])) {
        $action = sanitize_text_field($_GET['action']);
        $id = intval($_GET['id']);

        if ($action === 'delete' && check_admin_referer('younes_cf_delete_' . $id)) {
            younes_cf_delete_submission($id);
            echo '<div class="notice notice-success"><p>' . esc_html__('Submission deleted.', 'younes-contact-form') . '</p></div>';
        } elseif ($action === 'mark_read' && check_admin_referer('younes_cf_read_' . $id)) {
            younes_cf_update_submission_status($id, 'read');
            echo '<div class="notice notice-success"><p>' . esc_html__('Marked as read.', 'younes-contact-form') . '</p></div>';
        }
    }

    $paged = isset($_GET['paged']) ? intval($_GET['paged']) : 1;
    $per_page = 20;
    $offset = ($paged - 1) * $per_page;

    $submissions = younes_cf_get_submissions($per_page, $offset);
    $total = younes_cf_get_submission_count();
    $total_pages = ceil($total / $per_page);
    ?>

    <div class="wrap">
        <h1><?php esc_html_e('Contact Form Submissions', 'younes-contact-form'); ?></h1>

        <table class="wp-list-table widefat striped">
            <thead>
                <tr>
                    <th><?php esc_html_e('Name', 'younes-contact-form'); ?></th>
                    <th><?php esc_html_e('Email', 'younes-contact-form'); ?></th>
                    <th><?php esc_html_e('Company', 'younes-contact-form'); ?></th>
                    <th><?php esc_html_e('Service', 'younes-contact-form'); ?></th>
                    <th><?php esc_html_e('Subject', 'younes-contact-form'); ?></th>
                    <th><?php esc_html_e('Status', 'younes-contact-form'); ?></th>
                    <th><?php esc_html_e('Date', 'younes-contact-form'); ?></th>
                    <th><?php esc_html_e('Actions', 'younes-contact-form'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($submissions) {
                    foreach ($submissions as $submission) {
                        $status_class = $submission->status === 'unread' ? 'unread' : 'read';
                        ?>
                        <tr class="<?php echo esc_attr($status_class); ?>">
                            <td><strong><?php echo esc_html($submission->name); ?></strong></td>
                            <td><?php echo esc_html($submission->email); ?></td>
                            <td><?php echo esc_html($submission->company); ?></td>
                            <td><?php echo esc_html($submission->service_interest); ?></td>
                            <td><?php echo esc_html($submission->subject); ?></td>
                            <td>
                                <span class="badge <?php echo esc_attr($status_class); ?>">
                                    <?php echo $submission->status === 'unread' ? esc_html__('Unread', 'younes-contact-form') : esc_html__('Read', 'younes-contact-form'); ?>
                                </span>
                            </td>
                            <td><?php echo esc_html(date_i18n(get_option('date_format'), strtotime($submission->created_at))); ?>
                            </td>
                            <td>
                                <a href="<?php echo esc_url(admin_url('admin.php?page=younes-contact-form&action=view&id=' . $submission->id)); ?>"
                                    class="button button-small">
                                    <?php esc_html_e('View', 'younes-contact-form'); ?>
                                </a>
                                <a href="<?php echo esc_url(wp_nonce_url(admin_url('admin.php?page=younes-contact-form&action=delete&id=' . $submission->id), 'younes_cf_delete_' . $submission->id)); ?>"
                                    class="button button-small"
                                    onclick="return confirm('<?php esc_attr_e('Are you sure?', 'younes-contact-form'); ?>');">
                                    <?php esc_html_e('Delete', 'younes-contact-form'); ?>
                                </a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    ?>
                    <tr>
                        <td colspan="8"><?php esc_html_e('No submissions yet.', 'younes-contact-form'); ?></td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>

        <?php
        if ($total_pages > 1) {
            echo '<div class="tablenav"><div class="tablenav-pages">';
            echo paginate_links(array(
                'base' => add_query_arg('paged', '%#%'),
                'format' => '',
                'prev_text' => __('← Previous', 'younes-contact-form'),
                'next_text' => __('Next →', 'younes-contact-form'),
                'total' => $total_pages,
                'current' => $paged,
            ));
            echo '</div></div>';
        }
        ?>
    </div>

    <style>
        .wp-list-table tr.unread {
            background-color: #f0f6fc;
        }

        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
        }

        .badge.unread {
            background-color: #ffeb3b;
            color: #000;
        }

        .badge.read {
            background-color: #4caf50;
            color: #fff;
        }
    </style>

    <?php
}
