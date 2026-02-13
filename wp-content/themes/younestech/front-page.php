<?php
/**
 * The front page template file
 *
 * @package YounesTech
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main">

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <h1><?php esc_html_e('Transform Your Business with Cutting-Edge Technology Solutions', 'YounesTech'); ?>
                </h1>
                <p><?php esc_html_e('Strategic consulting and digital transformation services for enterprises ready to innovate', 'YounesTech'); ?>
                </p>
                <a href="#contact" class="btn btn-primary"><?php esc_html_e('Get Started', 'YounesTech'); ?></a>
                <a href="#about" class="btn btn-outline"><?php esc_html_e('Learn More', 'YounesTech'); ?></a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <div class="container">
            <div class="section-title">
                <h2><?php esc_html_e('Our Services', 'YounesTech'); ?></h2>
                <p><?php esc_html_e('Comprehensive technology solutions tailored to your business needs', 'YounesTech'); ?>
                </p>
            </div>

            <div class="grid grid-4">
                <div class="card service-card">
                    <div class="service-icon">&#9729;<!-- Cloud --></div>
                    <h3><?php esc_html_e('Cloud Solutions', 'YounesTech'); ?></h3>
                    <p><?php esc_html_e('Scalable cloud infrastructure design and migration services.', 'YounesTech'); ?></p>
                </div>
                <div class="card service-card">
                    <div class="service-icon">&#128640;<!-- Rocket --></div>
                    <h3><?php esc_html_e('Digital Transformation', 'YounesTech'); ?></h3>
                    <p><?php esc_html_e('Modernize your legacy systems and business processes.', 'YounesTech'); ?></p>
                </div>
                <div class="card service-card">
                    <div class="service-icon">&#128274;<!-- Lock --></div>
                    <h3><?php esc_html_e('Cybersecurity', 'YounesTech'); ?></h3>
                    <p><?php esc_html_e('Protect your digital assets with advanced security measures.', 'YounesTech'); ?>
                    </p>
                </div>
                <div class="card service-card">
                    <div class="service-icon">&#128202;<!-- Chart --></div>
                    <h3><?php esc_html_e('Data Analytics', 'YounesTech'); ?></h3>
                    <p><?php esc_html_e('Turn your data into actionable business insights.', 'YounesTech'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-preview" id="about">
        <div class="container">
            <div class="grid grid-2">
                <div>
                    <h2><?php esc_html_e('Why Choose YounesTech', 'YounesTech'); ?></h2>
                    <p><?php esc_html_e('With over a decade of experience in technology consulting, YounesTech has successfully transformed hundreds of businesses across various industries.', 'YounesTech'); ?>
                    </p>
                    <ul style="list-style: none; padding-left: 0;">
                        <li style="margin-bottom: 1rem;"><strong>&#10003;</strong>
                            <?php esc_html_e('Industry-leading expertise', 'YounesTech'); ?></li>
                        <li style="margin-bottom: 1rem;"><strong>&#10003;</strong>
                            <?php esc_html_e('Proven track record of success', 'YounesTech'); ?></li>
                        <li style="margin-bottom: 1rem;"><strong>&#10003;</strong>
                            <?php esc_html_e('24/7 customer support', 'YounesTech'); ?></li>
                        <li style="margin-bottom: 1rem;"><strong>&#10003;</strong>
                            <?php esc_html_e('Custom solutions for every business', 'YounesTech'); ?></li>
                    </ul>
                    <a href="#contact"
                        class="btn btn-primary"><?php esc_html_e('Work With Us', 'YounesTech'); ?></a>
                </div>
                <div>
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/images/pic.avif'); ?>"
                        alt="<?php esc_attr_e('YounesTech Team', 'YounesTech'); ?>"
                        style="width: 100%; border-radius: 8px;">
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <div class="section-title">
                <h2><?php esc_html_e('Client Success Stories', 'YounesTech'); ?></h2>
            </div>
            <div class="grid grid-3">
                <?php
                $testimonials = array(
                    array(
                        'text' => 'YounesTech completely transformed our cloud infrastructure. Their expertise saved us thousands in operational costs.',
                        'author' => 'Mohamed eljaafary',
                        'role' => 'CTO',
                        'company' => 'Tech Innovations Inc.',
                        'rating' => 5
                    ),
                    array(
                        'text' => 'We were struggling with legacy systems until YounesTech stepped in. The digital transformation process was seamless.',
                        'author' => 'Ayyoub oubbad',
                        'role' => 'CEO',
                        'company' => 'Global Logistics',
                        'rating' => 5
                    ),
                    array(
                        'text' => 'Their cybersecurity audit revealed critical vulnerabilities we had no idea about. Highly recommended!',
                        'author' => 'Younes Neami',
                        'role' => 'IT Director',
                        'company' => 'Finance Secure',
                        'rating' => 5
                    ),
                );

                foreach ($testimonials as $testimonial) :
                ?>
                <div class="card testimonial">
                    <div class="stars"><?php echo str_repeat('&#9733;', $testimonial['rating']); ?></div>
                    <p class="testimonial-content">"<?php echo esc_html($testimonial['text']); ?>"</p>
                    <div class="testimonial-author"><?php echo esc_html($testimonial['author']); ?></div>
                    <div class="testimonial-role"><?php echo esc_html($testimonial['role']); ?> -
                        <?php echo esc_html($testimonial['company']); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Contact Section with Form -->
    <section class="contact-section" id="contact" style="background-color: #f9f9f9;">
        <div class="container">
            <div class="section-title">
                <h2><?php esc_html_e('Get In Touch', 'YounesTech'); ?></h2>
                <p><?php esc_html_e('Have a project in mind? Let\'s discuss how we can help you.', 'YounesTech'); ?></p>
            </div>
            <div style="max-width: 800px; margin: 0 auto; background: white; padding: 2.5rem; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                <?php echo do_shortcode('[younes_contact_form]'); ?>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
