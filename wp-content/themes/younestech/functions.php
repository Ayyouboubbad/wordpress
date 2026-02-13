<?php
/**
 * YounesTech Theme Functions and Definitions
 *
 * @package YounesTech
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Force load YounesTech Contact Form if not active
 * This fixes the issue where the shortcode appears as text
 */
if (!function_exists('younes_cf_render_form')) {
    $younes_cf_path = WP_CONTENT_DIR . '/plugins/younes-contact-form/younes-contact-form.php';
    if (file_exists($younes_cf_path)) {
        require_once $younes_cf_path;
    }
}

/* ==========================================================================
   Theme Setup
   ========================================================================== */

function YounesTech_theme_setup()
{
    // Add support for title tags
    add_theme_support('title-tag');

    // Add support for post thumbnails
    add_theme_support('post-thumbnails');
    set_post_thumbnail_size(200, 200, true);

    // Add support for HTML5
    add_theme_support('html5', array(
        'comment-list',
        'comment-form',
        'search-form',
        'gallery',
        'caption',
        'style',
        'script'
    ));

    // Add support for custom logo
    add_theme_support('custom-logo', array(
        'height' => 100,
        'width' => 400,
        'flex-height' => true,
        'flex-width' => true,
    ));

    // Add support for widgets
    add_theme_support('widgets');

    // Automatic feed links
    add_theme_support('automatic-feed-links');
}
add_action('after_setup_theme', 'YounesTech_theme_setup');

/* ==========================================================================
   Menus Registration
   ========================================================================== */

function YounesTech_register_menus()
{
    register_nav_menus(array(
        'primary_menu' => esc_html__('Primary Menu', 'YounesTech'),
        'footer_menu' => esc_html__('Footer Menu', 'YounesTech'),
        'social_menu' => esc_html__('Social Links', 'YounesTech')
    ));
}
add_action('init', 'YounesTech_register_menus');

/* ==========================================================================
   Widgets Registration
   ========================================================================== */

function YounesTech_widgets_init()
{
    register_sidebar(array(
        'name' => esc_html__('Primary Sidebar', 'YounesTech'),
        'id' => 'primary-sidebar',
        'description' => esc_html__('Main sidebar widget area', 'YounesTech'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));

    register_sidebar(array(
        'name' => esc_html__('Footer Area 1', 'YounesTech'),
        'id' => 'footer-1',
        'description' => esc_html__('First footer widget area', 'YounesTech'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4>',
        'after_title' => '</h4>',
    ));

    register_sidebar(array(
        'name' => esc_html__('Footer Area 2', 'YounesTech'),
        'id' => 'footer-2',
        'description' => esc_html__('Second footer widget area', 'YounesTech'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4>',
        'after_title' => '</h4>',
    ));

    register_sidebar(array(
        'name' => esc_html__('Footer Area 3', 'YounesTech'),
        'id' => 'footer-3',
        'description' => esc_html__('Third footer widget area', 'YounesTech'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4>',
        'after_title' => '</h4>',
    ));
}
add_action('widgets_init', 'YounesTech_widgets_init');

/* ==========================================================================
   Enqueue Styles and Scripts
   ========================================================================== */

function YounesTech_enqueue_assets()
{
    // Enqueue theme stylesheet
    wp_enqueue_style(
        'YounesTech-style',
        get_stylesheet_uri(),
        array(),
        filemtime(get_template_directory() . '/style.css')
    );

    // Enqueue theme scripts
    wp_enqueue_script(
        'YounesTech-main',
        get_template_directory_uri() . '/js/main.js',
        array('jquery'),
        filemtime(get_template_directory() . '/js/main.js'),
        true
    );

    // Localize script
    wp_localize_script('YounesTech-main', 'YounesTechData', array(
        'homeUrl' => esc_url(home_url('/')),
        'siteUrl' => esc_url(site_url()),
        'adminUrl' => esc_url(admin_url()),
    ));

    // Dequeue WordPress default styles
    wp_dequeue_style('wp-block-library');
}
add_action('wp_enqueue_scripts', 'YounesTech_enqueue_assets');

/* ==========================================================================
   Custom Post Types
   ========================================================================== */

function YounesTech_register_custom_post_types()
{
    // Case Studies Post Type
    register_post_type('case_study', array(
        'labels' => array(
            'name' => _x('Case Studies', 'Post Type General Name', 'YounesTech'),
            'singular_name' => _x('Case Study', 'Post Type Singular Name', 'YounesTech'),
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'case-studies'),
        'show_in_rest' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_position' => 5,
        'menu_icon' => 'dashicons-book',
    ));

    // Testimonials Post Type
    register_post_type('testimonial', array(
        'labels' => array(
            'name' => _x('Testimonials', 'Post Type General Name', 'YounesTech'),
            'singular_name' => _x('Testimonial', 'Post Type Singular Name', 'YounesTech'),
        ),
        'public' => true,
        'has_archive' => false,
        'show_in_rest' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_position' => 6,
        'menu_icon' => 'dashicons-format-quote',
    ));

    // Services Post Type
    register_post_type('service', array(
        'labels' => array(
            'name' => _x('Services', 'Post Type General Name', 'YounesTech'),
            'singular_name' => _x('Service', 'Post Type Singular Name', 'YounesTech'),
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'services'),
        'show_in_rest' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_position' => 4,
        'menu_icon' => 'dashicons-briefcase',
    ));
}
add_action('init', 'YounesTech_register_custom_post_types');

/* ==========================================================================
   Taxonomies
   ========================================================================== */

function YounesTech_register_taxonomies()
{
    // Service Category
    register_taxonomy('service_category', 'service', array(
        'labels' => array(
            'name' => _x('Service Categories', 'Taxonomy General Name', 'YounesTech'),
            'singular_name' => _x('Service Category', 'Taxonomy Singular Name', 'YounesTech'),
        ),
        'hierarchical' => true,
        'public' => true,
        'show_in_rest' => true,
        'rewrite' => array('slug' => 'service-category'),
    ));

    // Case Study Category
    register_taxonomy('case_study_category', 'case_study', array(
        'labels' => array(
            'name' => _x('Case Study Categories', 'Taxonomy General Name', 'YounesTech'),
            'singular_name' => _x('Case Study Category', 'Taxonomy Singular Name', 'YounesTech'),
        ),
        'hierarchical' => true,
        'public' => true,
        'show_in_rest' => true,
        'rewrite' => array('slug' => 'case-category'),
    ));
}
add_action('init', 'YounesTech_register_taxonomies');

/* ==========================================================================
   Custom Meta Boxes
   ========================================================================== */

function YounesTech_add_custom_meta_boxes()
{
    // Service Details
    add_meta_box(
        'service_details',
        __('Service Details', 'YounesTech'),
        'YounesTech_service_meta_box_callback',
        'service',
        'normal',
        'high'
    );

    // Testimonial Details
    add_meta_box(
        'testimonial_details',
        __('Testimonial Details', 'YounesTech'),
        'YounesTech_testimonial_meta_box_callback',
        'testimonial',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'YounesTech_add_custom_meta_boxes');

function YounesTech_service_meta_box_callback($post)
{
    wp_nonce_field('YounesTech_service_meta', 'YounesTech_service_meta_nonce');
    $icon = get_post_meta($post->ID, '_service_icon', true);
    $technologies = get_post_meta($post->ID, '_service_technologies', true);
    ?>
    <p>
        <label for="service_icon"><?php esc_html_e('Icon Class (FontAwesome):', 'YounesTech'); ?></label>
        <input type="text" id="service_icon" name="service_icon" value="<?php echo esc_attr($icon); ?>" style="width:100%;">
    </p>
    <p>
        <label for="service_technologies"><?php esc_html_e('Technologies Used:', 'YounesTech'); ?></label>
        <textarea id="service_technologies" name="service_technologies"
            style="width:100%;height:100px;"><?php echo esc_attr($technologies); ?></textarea>
    </p>
    <?php
}

function YounesTech_testimonial_meta_box_callback($post)
{
    wp_nonce_field('YounesTech_testimonial_meta', 'YounesTech_testimonial_meta_nonce');
    $author = get_post_meta($post->ID, '_testimonial_author', true);
    $role = get_post_meta($post->ID, '_testimonial_role', true);
    $company = get_post_meta($post->ID, '_testimonial_company', true);
    $rating = get_post_meta($post->ID, '_testimonial_rating', true);
    ?>
    <p>
        <label for="testimonial_author"><?php esc_html_e('Author Name:', 'YounesTech'); ?></label>
        <input type="text" id="testimonial_author" name="testimonial_author" value="<?php echo esc_attr($author); ?>"
            style="width:100%;">
    </p>
    <p>
        <label for="testimonial_role"><?php esc_html_e('Job Title:', 'YounesTech'); ?></label>
        <input type="text" id="testimonial_role" name="testimonial_role" value="<?php echo esc_attr($role); ?>"
            style="width:100%;">
    </p>
    <p>
        <label for="testimonial_company"><?php esc_html_e('Company:', 'YounesTech'); ?></label>
        <input type="text" id="testimonial_company" name="testimonial_company" value="<?php echo esc_attr($company); ?>"
            style="width:100%;">
    </p>
    <p>
        <label for="testimonial_rating"><?php esc_html_e('Rating (1-5):', 'YounesTech'); ?></label>
        <select id="testimonial_rating" name="testimonial_rating">
            <option value="1" <?php selected($rating, 1); ?>>1 Star</option>
            <option value="2" <?php selected($rating, 2); ?>>2 Stars</option>
            <option value="3" <?php selected($rating, 3); ?>>3 Stars</option>
            <option value="4" <?php selected($rating, 4); ?>>4 Stars</option>
            <option value="5" <?php selected($rating, 5); ?>>5 Stars</option>
        </select>
    </p>
    <?php
}

// Save meta box data
function YounesTech_save_meta_boxes($post_id)
{
    if (!isset($_POST['YounesTech_service_meta_nonce']) && !isset($_POST['YounesTech_testimonial_meta_nonce'])) {
        return;
    }

    if (isset($_POST['YounesTech_service_meta_nonce']) && wp_verify_nonce($_POST['YounesTech_service_meta_nonce'], 'YounesTech_service_meta')) {
        update_post_meta($post_id, '_service_icon', sanitize_text_field($_POST['service_icon'] ?? ''));
        update_post_meta($post_id, '_service_technologies', sanitize_textarea_field($_POST['service_technologies'] ?? ''));
    }

    if (isset($_POST['YounesTech_testimonial_meta_nonce']) && wp_verify_nonce($_POST['YounesTech_testimonial_meta_nonce'], 'YounesTech_testimonial_meta')) {
        update_post_meta($post_id, '_testimonial_author', sanitize_text_field($_POST['testimonial_author'] ?? ''));
        update_post_meta($post_id, '_testimonial_role', sanitize_text_field($_POST['testimonial_role'] ?? ''));
        update_post_meta($post_id, '_testimonial_company', sanitize_text_field($_POST['testimonial_company'] ?? ''));
        update_post_meta($post_id, '_testimonial_rating', intval($_POST['testimonial_rating'] ?? 5));
    }
}
add_action('save_post', 'YounesTech_save_meta_boxes');

/* ==========================================================================
   SEO Meta Tags
   ========================================================================== */

function YounesTech_add_meta_tags()
{
    if (is_singular()) {
        $post_id = get_queried_object_id();
        $meta_description = get_post_meta($post_id, '_meta_description', true);
        $keywords = get_post_meta($post_id, '_keywords', true);

        if ($meta_description) {
            echo '<meta name="description" content="' . esc_attr($meta_description) . '">' . "\n";
        }
        if ($keywords) {
            echo '<meta name="keywords" content="' . esc_attr($keywords) . '">' . "\n";
        }

        // Open Graph Tags
        echo '<meta property="og:type" content="website">' . "\n";
        echo '<meta property="og:url" content="' . esc_url(get_the_permalink($post_id)) . '">' . "\n";
        echo '<meta property="og:title" content="' . esc_attr(get_the_title($post_id)) . '">' . "\n";
        if (has_post_thumbnail($post_id)) {
            echo '<meta property="og:image" content="' . esc_url(get_the_post_thumbnail_url($post_id)) . '">' . "\n";
        }
    }
}
add_action('wp_head', 'YounesTech_add_meta_tags');

/* ==========================================================================
   Helper Functions
   ========================================================================== */

/**
 * Get custom logo
 */
function YounesTech_get_logo()
{
    $custom_logo_id = get_theme_mod('custom_logo');
    $html = wp_get_attachment_image($custom_logo_id, 'full');
    return $html;
}

/**
 * Display breadcrumbs
 */
function YounesTech_breadcrumbs()
{
    if (!is_front_page()) {
        echo '<nav class="breadcrumbs">';
        echo '<a href="' . esc_url(home_url('/')) . '">' . esc_html__('Home', 'YounesTech') . '</a> &raquo; ';

        if (is_page()) {
            echo get_the_title();
        } elseif (is_single()) {
            the_category(', ');
            echo ' &raquo; ';
            echo get_the_title();
        } elseif (is_archive()) {
            echo esc_html(get_the_archive_title());
        }

        echo '</nav>';
    }
}

/**
 * Get featured image with fallback
 */
function YounesTech_get_featured_image($post_id, $size = 'full')
{
    if (has_post_thumbnail($post_id)) {
        return get_the_post_thumbnail($post_id, $size);
    }
    return '<img src="' . esc_url(get_template_directory_uri() . '/images/placeholder.jpg') . '" alt="' . esc_attr(get_the_title($post_id)) . '">';
}

