<?php
/**
 * YounesTech Theme - Page Template
 *
 * @package YounesTech
 * @since 1.0.0
 */

get_header();
?>

<main id="main-content" class="main-content">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 300px; gap: 3rem; margin: 3rem 0;">
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <h1 class="entry-title"><?php the_title(); ?></h1>
                    <div class="entry-meta">
                        <?php 
                        echo 'Published on ' . esc_html(get_the_date('F j, Y')); 
                        if (get_the_author()) {
                            echo ' by ' . esc_html(get_the_author());
                        }
                        ?>
                    </div>
                </header>

                <?php
                if (has_post_thumbnail()) {
                    echo '<div style="margin: 2rem 0;">';
                    the_post_thumbnail('full', array('style' => 'max-width: 100%; height: auto; border-radius: 8px;'));
                    echo '</div>';
                }
                ?>

                <div class="entry-content">
                    <?php
                    the_content();
                    wp_link_pages(array(
                        'before' => '<div class="page-links">',
                        'after'  => '</div>',
                    ));
                    ?>
                </div>

                <footer class="entry-footer">
                    <?php
                    $categories = get_the_category();
                    if ($categories) {
                        echo '<p><strong>' . esc_html__('Categories:', 'YounesTech') . '</strong> ';
                        echo implode(', ', array_map(function($cat) {
                            return '<a href="' . esc_url(get_category_link($cat->term_id)) . '">' . esc_html($cat->name) . '</a>';
                        }, $categories));
                        echo '</p>';
                    }

                    $tags = get_the_tags();
                    if ($tags) {
                        echo '<p><strong>' . esc_html__('Tags:', 'YounesTech') . '</strong> ';
                        echo implode(', ', array_map(function($tag) {
                            return '<a href="' . esc_url(get_tag_link($tag->term_id)) . '">' . esc_html($tag->name) . '</a>';
                        }, $tags));
                        echo '</p>';
                    }
                    ?>
                </footer>
            </article>

            <aside id="sidebar" class="sidebar">
                <?php
                if (is_active_sidebar('primary-sidebar')) {
                    dynamic_sidebar('primary-sidebar');
                }
                ?>
            </aside>
        </div>
    </div>
</main>

<?php get_footer();

