<?php
/**
 * Plugin Name: YounesTech SEO Optimizer
 * Plugin URI: https://YounesTech.local
 * Description: Comprehensive SEO optimization plugin with meta tags, schema markup, and sitemap
 * Version: 1.0.0
 * Author: YounesTech Development
 * Author URI: https://YounesTech.local
 * License: GPL v2 or later
 * Text Domain: younes-seo
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

define('YOUNES_SEO_VERSION', '1.0.0');
define('YOUNES_SEO_PATH', plugin_dir_path(__FILE__));
define('YOUNES_SEO_URL', plugin_dir_url(__FILE__));

/**
 * Plugin activation
 */
function younes_seo_activate()
{
    add_option('younes_seo_version', YOUNES_SEO_VERSION);
}
register_activation_hook(__FILE__, 'younes_seo_activate');

/**
 * Admin menu
 */
function younes_seo_add_admin_menu()
{
    add_menu_page(
        __('SEO Settings', 'younes-seo'),
        __('SEO', 'younes-seo'),
        'manage_options',
        'younes-seo',
        'younes_seo_admin_page',
        'dashicons-search',
        30
    );

    add_submenu_page(
        'younes-seo',
        __('XML Sitemap', 'younes-seo'),
        __('XML Sitemap', 'younes-seo'),
        'manage_options',
        'younes-seo-sitemap',
        'younes_seo_sitemap_page'
    );

    add_submenu_page(
        'younes-seo',
        __('SEO Analysis', 'younes-seo'),
        __('Analysis', 'younes-seo'),
        'manage_options',
        'younes-seo-analysis',
        'younes_seo_analysis_page'
    );
}
add_action('admin_menu', 'younes_seo_add_admin_menu');

/**
 * Register meta boxes for post/page SEO
 */
function younes_seo_add_meta_boxes()
{
    $post_types = array('post', 'page', 'service', 'case_study');

    foreach ($post_types as $post_type) {
        add_meta_box(
            'younes_seo_meta_box',
            __('SEO Settings', 'younes-seo'),
            'younes_seo_meta_box_callback',
            $post_type,
            'normal',
            'high'
        );
    }
}
add_action('add_meta_boxes', 'younes_seo_add_meta_boxes');

/**
 * SEO meta box callback
 */
function younes_seo_meta_box_callback($post)
{
    wp_nonce_field('younes_seo_meta', 'younes_seo_nonce');

    $meta_title = get_post_meta($post->ID, '_younes_seo_title', true);
    $meta_description = get_post_meta($post->ID, '_younes_seo_description', true);
    $keywords = get_post_meta($post->ID, '_younes_seo_keywords', true);
    $canonical = get_post_meta($post->ID, '_younes_seo_canonical', true);
    $robots_index = get_post_meta($post->ID, '_younes_seo_robots_index', true) ?: 'index';
    ?>

    <div style="display: grid; gap: 20px;">
        <div>
            <label for="younes_seo_title"><strong><?php esc_html_e('Meta Title', 'younes-seo'); ?></strong></label>
            <input type="text" id="younes_seo_title" name="younes_seo_title" value="<?php echo esc_attr($meta_title); ?>"
                style="width:100%; padding: 8px;">
            <p style="font-size: 0.85rem; color: #666; margin-top: 5px;">
                <?php esc_html_e('Recommended: 50-60 characters', 'younes-seo'); ?>
                <span id="title-count"><?php echo strlen($meta_title); ?></span>/60
            </p>
        </div>

        <div>
            <label
                for="younes_seo_description"><strong><?php esc_html_e('Meta Description', 'younes-seo'); ?></strong></label>
            <textarea id="younes_seo_description" name="younes_seo_description"
                style="width:100%; padding: 8px; height: 80px;"><?php echo esc_textarea($meta_description); ?></textarea>
            <p style="font-size: 0.85rem; color: #666; margin-top: 5px;">
                <?php esc_html_e('Recommended: 150-160 characters', 'younes-seo'); ?>
                <span id="desc-count"><?php echo strlen($meta_description); ?></span>/160
            </p>
        </div>

        <div>
            <label
                for="younes_seo_keywords"><strong><?php esc_html_e('Keywords (comma-separated)', 'younes-seo'); ?></strong></label>
            <input type="text" id="younes_seo_keywords" name="younes_seo_keywords"
                value="<?php echo esc_attr($keywords); ?>" style="width:100%; padding: 8px;">
        </div>

        <div>
            <label for="younes_seo_canonical"><strong><?php esc_html_e('Canonical URL', 'younes-seo'); ?></strong></label>
            <input type="text" id="younes_seo_canonical" name="younes_seo_canonical"
                value="<?php echo esc_attr($canonical); ?>" style="width:100%; padding: 8px;">
        </div>

        <div>
            <label
                for="younes_seo_robots_index"><strong><?php esc_html_e('Search Engine Visibility', 'younes-seo'); ?></strong></label>
            <select id="younes_seo_robots_index" name="younes_seo_robots_index" style="padding: 8px;">
                <option value="index" <?php selected($robots_index, 'index'); ?>>
                    <?php esc_html_e('Index (Show in search results)', 'younes-seo'); ?>
                </option>
                <option value="noindex" <?php selected($robots_index, 'noindex'); ?>>
                    <?php esc_html_e('No Index (Hide from search results)', 'younes-seo'); ?>
                </option>
            </select>
        </div>
    </div>

    <script>
        document.getElementById('younes_seo_title').addEventListener('input', function () {
            document.getElementById('title-count').textContent = this.value.length;
        });
        document.getElementById('younes_seo_description').addEventListener('input', function () {
            document.getElementById('desc-count').textContent = this.value.length;
        });
    </script>

    <?php
}

/**
 * Save SEO meta box data
 */
function younes_seo_save_meta_box($post_id)
{
    if (!isset($_POST['younes_seo_nonce']) || !wp_verify_nonce($_POST['younes_seo_nonce'], 'younes_seo_meta')) {
        return;
    }

    if (wp_is_post_autosave($post_id) || wp_is_post_revision($post_id)) {
        return;
    }

    update_post_meta($post_id, '_younes_seo_title', sanitize_text_field($_POST['younes_seo_title'] ?? ''));
    update_post_meta($post_id, '_younes_seo_description', sanitize_textarea_field($_POST['younes_seo_description'] ?? ''));
    update_post_meta($post_id, '_younes_seo_keywords', sanitize_text_field($_POST['younes_seo_keywords'] ?? ''));
    update_post_meta($post_id, '_younes_seo_canonical', esc_url_raw($_POST['younes_seo_canonical'] ?? ''));
    update_post_meta($post_id, '_younes_seo_robots_index', sanitize_text_field($_POST['younes_seo_robots_index'] ?? 'index'));
}
add_action('save_post', 'younes_seo_save_meta_box');

/**
 * Frontend SEO tags
 */
function younes_seo_output_tags()
{
    if (!is_singular()) {
        return;
    }

    global $post;
    $post_id = get_the_ID();

    // Meta title
    $meta_title = get_post_meta($post_id, '_younes_seo_title', true);
    $meta_description = get_post_meta($post_id, '_younes_seo_description', true);
    $keywords = get_post_meta($post_id, '_younes_seo_keywords', true);
    $canonical = get_post_meta($post_id, '_younes_seo_canonical', true);
    $robots_index = get_post_meta($post_id, '_younes_seo_robots_index', true) ?: 'index';

    // Output meta description
    if ($meta_description) {
        echo '<meta name="description" content="' . esc_attr($meta_description) . '">' . "\n";
    }

    // Output keywords
    if ($keywords) {
        echo '<meta name="keywords" content="' . esc_attr($keywords) . '">' . "\n";
    }

    // Output robots directive
    echo '<meta name="robots" content="' . esc_attr($robots_index) . ', follow">' . "\n";

    // Open Graph Tags
    echo '<meta property="og:title" content="' . esc_attr($meta_title ?: get_the_title()) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($meta_description ?: wp_trim_words(get_the_excerpt(), 20)) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url(get_the_permalink()) . '">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";

    // Featured image for Open Graph
    if (has_post_thumbnail()) {
        $image = wp_get_attachment_image_src(get_post_thumbnail_id(), 'full');
        if ($image) {
            echo '<meta property="og:image" content="' . esc_url($image[0]) . '">' . "\n";
            echo '<meta property="og:image:width" content="' . intval($image[1]) . '">' . "\n";
            echo '<meta property="og:image:height" content="' . intval($image[2]) . '">' . "\n";
        }
    }

    // Twitter Card
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($meta_title ?: get_the_title()) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($meta_description ?: wp_trim_words(get_the_excerpt(), 20)) . '">' . "\n";

    // Canonical URL
    if ($canonical) {
        echo '<link rel="canonical" href="' . esc_url($canonical) . '">' . "\n";
    } else {
        echo '<link rel="canonical" href="' . esc_url(get_the_permalink()) . '">' . "\n";
    }

    // Schema.org Markup
    younes_seo_output_schema_markup($post);
}
add_action('wp_head', 'younes_seo_output_tags', 15);

/**
 * Output Schema.org markup
 */
function younes_seo_output_schema_markup($post)
{
    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => get_the_title(),
        'description' => wp_trim_words(get_the_excerpt(), 30),
        'datePublished' => get_the_date('c'),
        'dateModified' => get_the_modified_date('c'),
        'author' => array(
            '@type' => 'Person',
            'name' => get_the_author()
        ),
        'publisher' => array(
            '@type' => 'Organization',
            'name' => get_bloginfo('name'),
            'logo' => array(
                '@type' => 'ImageObject',
                'url' => get_template_directory_uri() . '/images/logo.png',
                'width' => '300',
                'height' => '300'
            )
        )
    );

    if (has_post_thumbnail()) {
        $image = wp_get_attachment_image_src(get_post_thumbnail_id(), 'full');
        if ($image) {
            $schema['image'] = array(
                '@type' => 'ImageObject',
                'url' => $image[0],
                'width' => $image[1],
                'height' => $image[2]
            );
        }
    }

    echo '<script type="application/ld+json">' . wp_json_encode($schema) . '</script>' . "\n";
}

/**
 * Admin page
 */
function younes_seo_admin_page()
{
    if (!current_user_can('manage_options')) {
        wp_die(__('Unauthorized', 'younes-seo'));
    }

    $site_name = get_bloginfo('name');
    $site_description = get_bloginfo('description');
    ?>

    <div class="wrap">
        <h1><?php esc_html_e('YounesTech SEO Settings', 'younes-seo'); ?></h1>

        <div class="card" style="margin-top: 20px; padding: 20px;">
            <h2><?php esc_html_e('Global SEO Settings', 'younes-seo'); ?></h2>
            <p><?php esc_html_e('Configure global SEO settings for your site.', 'younes-seo'); ?></p>

            <table class="form-table">
                <tr>
                    <th><label><?php esc_html_e('Site Name', 'younes-seo'); ?></label></th>
                    <td><?php echo esc_html($site_name); ?></td>
                </tr>
                <tr>
                    <th><label><?php esc_html_e('Site Description', 'younes-seo'); ?></label></th>
                    <td><?php echo esc_html($site_description); ?></td>
                </tr>
            </table>

            <h3><?php esc_html_e('SEO Features', 'younes-seo'); ?></h3>
            <ul style="list-style: disc; margin-left: 20px;">
                <li><?php esc_html_e('Meta title and description management', 'younes-seo'); ?></li>
                <li><?php esc_html_e('Open Graph and Twitter Card tags', 'younes-seo'); ?></li>
                <li><?php esc_html_e('Schema.org markup generation', 'younes-seo'); ?></li>
                <li><?php esc_html_e('XML sitemap generation', 'younes-seo'); ?></li>
                <li><?php esc_html_e('Canonical URL management', 'younes-seo'); ?></li>
                <li><?php esc_html_e('Search engine visibility control', 'younes-seo'); ?></li>
            </ul>
        </div>

        <div class="card" style="margin-top: 20px; padding: 20px;">
            <h2><?php esc_html_e('Quick Links', 'younes-seo'); ?></h2>
            <ul>
                <li><a
                        href="<?php echo esc_url(admin_url('admin.php?page=younes-seo-sitemap')); ?>"><?php esc_html_e('View XML Sitemap', 'younes-seo'); ?></a>
                </li>
                <li><a
                        href="<?php echo esc_url(admin_url('admin.php?page=younes-seo-analysis')); ?>"><?php esc_html_e('SEO Analysis', 'younes-seo'); ?></a>
                </li>
            </ul>
        </div>
    </div>

    <?php
}

/**
 * XML Sitemap page
 */
function younes_seo_sitemap_page()
{
    if (!current_user_can('manage_options')) {
        wp_die(__('Unauthorized', 'younes-seo'));
    }

    $sitemap_url = home_url('/sitemap.xml');
    ?>

    <div class="wrap">
        <h1><?php esc_html_e('XML Sitemap', 'younes-seo'); ?></h1>

        <div class="card" style="margin-top: 20px; padding: 20px;">
            <p><?php esc_html_e('Your XML sitemap is available at:', 'younes-seo'); ?></p>
            <p><code><?php echo esc_url($sitemap_url); ?></code></p>

            <h3><?php esc_html_e('Submit to Search Engines', 'younes-seo'); ?></h3>
            <ul style="list-style: disc; margin-left: 20px;">
                <li><a href="https://www.google.com/webmasters/tools/"
                        target="_blank"><?php esc_html_e('Google Search Console', 'younes-seo'); ?></a></li>
                <li><a href="https://www.bing.com/webmaster/"
                        target="_blank"><?php esc_html_e('Bing Webmaster Tools', 'younes-seo'); ?></a></li>
            </ul>
        </div>
    </div>

    <?php
}

/**
 * SEO Analysis page
 */
function younes_seo_analysis_page()
{
    if (!current_user_can('manage_options')) {
        wp_die(__('Unauthorized', 'younes-seo'));
    }

    $pages = get_pages(array('number' => 20));
    ?>

    <div class="wrap">
        <h1><?php esc_html_e('SEO Analysis', 'younes-seo'); ?></h1>

        <table class="wp-list-table widefat striped">
            <thead>
                <tr>
                    <th><?php esc_html_e('Page Title', 'younes-seo'); ?></th>
                    <th><?php esc_html_e('Meta Title', 'younes-seo'); ?></th>
                    <th><?php esc_html_e('Meta Description', 'younes-seo'); ?></th>
                    <th><?php esc_html_e('Keywords', 'younes-seo'); ?></th>
                    <th><?php esc_html_e('Status', 'younes-seo'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($pages as $page) {
                    $meta_title = get_post_meta($page->ID, '_younes_seo_title', true);
                    $meta_description = get_post_meta($page->ID, '_younes_seo_description', true);
                    $keywords = get_post_meta($page->ID, '_younes_seo_keywords', true);

                    $title_status = !empty($meta_title) && strlen($meta_title) >= 30 && strlen($meta_title) <= 60 ? '✓' : '✗';
                    $desc_status = !empty($meta_description) && strlen($meta_description) >= 120 && strlen($meta_description) <= 160 ? '✓' : '✗';

                    ?>
                    <tr>
                        <td><strong><?php echo esc_html($page->post_title); ?></strong></td>
                        <td><?php echo $meta_title ? esc_html(substr($meta_title, 0, 30)) . '...' : '<em>-</em>'; ?></td>
                        <td><?php echo $meta_description ? esc_html(substr($meta_description, 0, 30)) . '...' : '<em>-</em>'; ?>
                        </td>
                        <td><?php echo $keywords ? esc_html(substr($keywords, 0, 30)) . '...' : '<em>-</em>'; ?></td>
                        <td><?php echo $title_status . ' ' . $desc_status; ?></td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <?php
}

/**
 * Generate robots.txt
 */
add_action('init', function () {
    if ($GLOBALS['wp_rewrite']->using_permalinks()) {
        add_rewrite_rule('^robots\.txt$', 'index.php?robots=1', 'top');
    }
});

add_filter('query_vars', function ($vars) {
    $vars[] = 'robots';
    return $vars;
});

add_action('wp', function () {
    if (get_query_var('robots')) {
        header('Content-Type: text/plain');
        echo "User-agent: *\n";
        echo "Allow: /\n";
        echo "Disallow: /wp-admin/\n";
        echo "Sitemap: " . esc_url(home_url('/sitemap.xml')) . "\n";
        exit;
    }
});
