<?php
/**
 * YounesTech Theme - Header Template
 *
 * @package YounesTech
 * @since 1.0.0
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header id="site-header">
        <div class="header-container">
            <div class="logo">
                <?php
                if (function_exists('the_custom_logo')) {
                    $custom_logo_id = get_theme_mod('custom_logo');
                    if ($custom_logo_id) {
                        echo wp_get_attachment_image($custom_logo_id, 'full');
                    } else {
                        echo '<span>' . esc_html(get_bloginfo('name')) . '</span>';
                    }
                } else {
                    echo '<span>' . esc_html(get_bloginfo('name')) . '</span>';
                }
                ?>
            </div>

            <nav class="main-nav" id="main-nav">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary_menu',
                    'fallback_cb' => function () {
                        echo '<ul>';
                        echo '<li><a href="#home">' . esc_html__('Home', 'YounesTech') . '</a></li>';
                        echo '<li><a href="#services">' . esc_html__('Services', 'YounesTech') . '</a></li>';
                        echo '<li><a href="#about">' . esc_html__('About', 'YounesTech') . '</a></li>';
                        echo '<li><a href="#contact">' . esc_html__('Contact', 'YounesTech') . '</a></li>';
                        echo '</ul>';
                    },
                    'container' => false,
                    'depth' => 2,
                ));
                ?>
            </nav>

            <button class="hamburger" id="hamburger-menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>