<?php
/**
 * The main template file — fallback for all unmatched queries.
 *
 * @package wash-pdx
 */
get_header(); ?>

<main id="main" class="site-main">
    <div class="container section-pad">
        <?php if ( have_posts() ) : ?>
            <div class="posts-grid">
                <?php while ( have_posts() ) : the_post(); ?>
                    <?php get_template_part( 'template-parts/card', 'post' ); ?>
                <?php endwhile; ?>
            </div>
            <?php the_posts_navigation(); ?>
        <?php else : ?>
            <div class="no-results">
                <h1><?php esc_html_e( 'Nothing Found', 'wash-pdx' ); ?></h1>
                <p><?php esc_html_e( 'It looks like nothing was found at this location.', 'wash-pdx' ); ?></p>
                <?php get_search_form(); ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php get_footer();
