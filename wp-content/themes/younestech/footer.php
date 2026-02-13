<?php
/**
 * YounesTech Theme - Footer Template
 *
 * @package YounesTech
 * @since 1.0.0
 */

?>
<footer id="site-footer">
    <div class="container">
        <div class="footer-container">
            <div class="footer-section">
                <h4><?php esc_html_e('About YounesTech', 'YounesTech'); ?></h4>
                <p><?php esc_html_e('Transforming businesses through innovative technology solutions and strategic consulting.', 'YounesTech'); ?>
                </p>
            </div>

            <div class="footer-section">
                <h4><?php esc_html_e('Quick Links', 'YounesTech'); ?></h4>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'footer_menu',
                    'fallback_cb' => function () {
                        echo '<ul>';
                       echo '<li><a href="#home">' . esc_html__('Home', 'YounesTech') . '</a></li>';
                        echo '<li><a href="#services">' . esc_html__('Services', 'YounesTech') . '</a></li>';
                        echo '<li><a href="#about">' . esc_html__('About', 'YounesTech') . '</a></li>';
                        echo '<li><a href="#contact">' . esc_html__('Contact', 'YounesTech') . '</a></li>';
                        echo '</ul>';
                    },
                    'container' => false,
                    'depth' => 1,
                ));
                ?>
            </div>

            <div class="footer-section">
                <h4><?php esc_html_e('Contact Info', 'YounesTech'); ?></h4>
                <ul>
                    <li><?php esc_html_e('Email: info@YounesTech.com', 'YounesTech'); ?></li>
                    <li><?php esc_html_e('Phone: +212 6 61 44 35 54', 'YounesTech'); ?></li>
                    <li><?php esc_html_e('Hours: Mon-Fri 9AM-6PM EST', 'YounesTech'); ?></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4><?php esc_html_e('Follow Us', 'YounesTech'); ?></h4>
                <ul>
                    <li><a href="https://linkedin.com/company/"
                            target="_blank"><?php esc_html_e('LinkedIn', 'YounesTech'); ?></a></li>
                    <li><a href="https://twitter.com/"
                            target="_blank"><?php esc_html_e('Twitter', 'YounesTech'); ?></a></li>
                    <li><a href="https://facebook.com/"
                            target="_blank"><?php esc_html_e('Facebook', 'YounesTech'); ?></a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo esc_html(date('Y')); ?>
                <?php esc_html_e('YounesTech Consulting. All rights reserved.', 'YounesTech'); ?></p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>