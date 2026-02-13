<?php
/**
 * YounesTech Theme - Index Template (Fallback)
 *
 * @package YounesTech
 * @since 1.0.0
 */

get_header();
?>

<main id="main-content" class="main-content">
    <div class="container">
        <div style="margin: 3rem 0;">
            <h1><?php esc_html_e('Blog', 'YounesTech'); ?></h1>

            <?php
            if (have_posts()) {
                while (have_posts()) {
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('post-item'); ?>
                        style="margin-bottom: 3rem; padding-bottom: 2rem; border-bottom: 1px solid #e0e0e0;">
                        <header class="entry-header">
                            <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                            <div class="entry-meta" style="color: #666; font-size: 0.9rem;">
                                <?php echo esc_html(get_the_date('F j, Y')); ?>
                                <?php if (get_the_author()) {
                                    echo ' by ' . esc_html(get_the_author());
                                } ?>
                            </div>
                        </header>

                        <?php
                        if (has_post_thumbnail()) {
                            echo '<div style="margin: 1rem 0;">';
                            echo '<a href="' . esc_url(get_the_permalink()) . '">';
                            the_post_thumbnail('medium', array('style' => 'max-width: 100%; height: auto; border-radius: 5px;'));
                            echo '</a></div>';
                        }
                        ?>

                        <div class="entry-excerpt">
                            <?php the_excerpt(); ?>
                        </div>

                        <a href="<?php the_permalink(); ?>" class="btn btn-secondary"
                            style="margin-top: 1rem;"><?php esc_html_e('Read More', 'YounesTech'); ?></a>
                    </article>
                    <?php
                }

                // Pagination
                the_posts_pagination(array(
                    'prev_text' => esc_html__('Previous', 'YounesTech'),
                    'next_text' => esc_html__('Next', 'YounesTech'),
                ));
            } else {
                echo '<p>' . esc_html__('No posts found.', 'YounesTech') . '</p>';
            }
            ?>
        </div>
    </div>
</main>

<?php get_footer();

