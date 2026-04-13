<?php
/**
 * Search results template.
 *
 * @package wash-pdx
 */
get_header(); ?>

<main id="main" class="site-main">
  <header class="page-hero page-hero--simple">
    <div class="container">
      <h1 class="page-hero__title">Search Results for "<?php echo esc_html( get_search_query() ); ?>"</h1>
    </div>
  </header>
  <section class="section-pad">
    <div class="container">
      <?php if ( have_posts() ) : ?>
        <div class="articles-grid">
          <?php while ( have_posts() ) : the_post(); ?>
            <article class="article-card">
              <div class="article-card__img">
                <?php if ( has_post_thumbnail() ) the_post_thumbnail( 'washpdx-card', [ 'loading' => 'lazy' ] );
                else echo '<div style="width:100%;min-height:200px;background:linear-gradient(135deg,var(--navy),#0EA5E9)"></div>'; ?>
              </div>
              <div class="article-card__body">
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
              </div>
            </article>
          <?php endwhile; ?>
        </div>
        <?php the_posts_pagination(); ?>
      <?php else : ?>
        <div class="text-center" style="padding:3rem 0">
          <p>No results found for "<?php echo esc_html( get_search_query() ); ?>". Try a different search term.</p>
          <?php get_search_form(); ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php get_footer();
