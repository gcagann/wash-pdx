<?php
/**
 * Generic page template.
 *
 * @package wash-pdx
 */
get_header(); ?>

<main id="main" class="site-main">
    <?php while ( have_posts() ) : the_post(); ?>
        <div class="page-hero page-hero--simple">
            <div class="container">
                <h1 class="page-hero__title"><?php the_title(); ?></h1>
                <?php washpdx_breadcrumb(); ?>
            </div>
        </div>
        <div class="container section-pad prose">
            <?php the_content(); ?>
        </div>
    <?php endwhile; ?>
</main>

<?php
washpdx_cta_banner();
get_footer();
