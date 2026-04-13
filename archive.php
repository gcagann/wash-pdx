<?php
/**
 * Articles archive template.
 *
 * @package wash-pdx
 */
get_header();
$co = washpdx_company();
?>

<main id="main" class="site-main">

<!-- ── Archive Header ────────────────────────────────────────────────────────── -->
<header class="page-hero page-hero--simple">
  <div class="container">
    <p class="page-hero__label">Tips, Guides &amp; Resources</p>
    <h1 class="page-hero__title">
      <?php
      if ( is_category() ) {
          echo esc_html( single_cat_title( '', false ) );
      } elseif ( is_tag() ) {
          echo 'Articles Tagged: ' . esc_html( single_tag_title( '', false ) );
      } elseif ( is_search() ) {
          echo 'Search Results: ' . esc_html( get_search_query() );
      } else {
          echo 'Pressure Washing Tips &amp; Resources';
      }
      ?>
    </h1>
    <p class="page-hero__desc">Expert advice from Portland's top-rated exterior cleaning team — helping you protect and maintain your property.</p>
    <?php washpdx_breadcrumb(); ?>
  </div>
</header>

<section class="section-pad">
  <div class="container">

    <!-- Category filter -->
    <?php
    $cats = get_categories( [ 'hide_empty' => true ] );
    if ( ! empty( $cats ) ) :
    ?>
      <div style="display:flex;flex-wrap:wrap;gap:.5rem;margin-bottom:2.5rem">
        <a href="<?php echo esc_url( home_url( '/articles' ) ); ?>" class="btn btn--sm <?php echo ( ! is_category() && ! is_tag() ) ? 'btn--primary' : 'btn--outline'; ?>">All Articles</a>
        <?php foreach ( $cats as $cat ) : ?>
          <a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="btn btn--sm <?php echo is_category( $cat->term_id ) ? 'btn--primary' : 'btn--outline'; ?>">
            <?php echo esc_html( $cat->name ); ?>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if ( have_posts() ) : ?>

      <div class="articles-grid">
        <?php while ( have_posts() ) : the_post(); ?>
          <article class="article-card" id="post-<?php the_ID(); ?>">
            <div class="article-card__img">
              <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'washpdx-card', [ 'loading' => 'lazy', 'alt' => esc_attr( get_the_title() ) ] ); ?>
              <?php else : ?>
                <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--navy),#0EA5E9);min-height:200px"></div>
              <?php endif; ?>
            </div>
            <div class="article-card__body">
              <?php $cats = get_the_category(); if ( ! empty( $cats ) ) : ?>
                <span class="article-card__cat"><?php echo esc_html( $cats[0]->name ); ?></span>
              <?php endif; ?>
              <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
              <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
              <div class="article-card__meta">
                <time datetime="<?php echo get_the_date( 'c' ); ?>"><?php echo get_the_date( 'M j, Y' ); ?></time>
                <span>&middot;</span>
                <span><?php echo esc_html( get_the_author() ); ?></span>
              </div>
            </div>
          </article>
        <?php endwhile; ?>
      </div>

      <!-- Pagination -->
      <div class="pagination" role="navigation" aria-label="Articles pagination">
        <?php
        echo paginate_links( [
            'prev_text' => '&laquo;',
            'next_text' => '&raquo;',
            'type'      => 'list',
        ] );
        ?>
      </div>

    <?php else : ?>

      <div class="no-results text-center" style="padding:3rem 0">
        <h2>No Articles Found</h2>
        <p style="color:var(--gray-500);margin-bottom:1.5rem">We haven't published any articles yet — check back soon for tips, how-tos, and exterior cleaning guides.</p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary">Go to Homepage</a>
      </div>

    <?php endif; ?>

  </div>
</section>

<!-- ── Seed article prompts (visible only in admin preview) ────────────────── -->
<?php if ( current_user_can( 'edit_posts' ) && ! have_posts() ) : ?>
  <div style="background:#fffbeb;border:2px dashed #F59E0B;border-radius:var(--radius-lg);padding:2rem;margin:2rem auto;max-width:800px">
    <h3 style="color:#92400E">Suggested Starter Articles</h3>
    <p style="color:#78350F;margin-bottom:1rem">Create these posts in WP Admin → Posts → Add New to populate your articles section:</p>
    <ul style="list-style:disc;margin-left:1.5rem;color:#92400E;font-size:.9rem;display:flex;flex-direction:column;gap:.4rem">
      <li>How Often Should You Pressure Wash Your Home in the Pacific Northwest?</li>
      <li>Portland Moss Problem: Why Oregon Homeowners Need Annual Roof Treatment</li>
      <li>Before Hiring a Pressure Washing Company in Portland: 7 Questions to Ask</li>
      <li>Commercial Property Maintenance Guide for Portland Landlords &amp; Property Managers</li>
      <li>Gutter Cleaning vs. Gutter Guards: What Portland Homeowners Should Know</li>
      <li>Soft Wash vs. Pressure Wash: Which Is Right for Your Portland Home?</li>
      <li>Deck Cleaning and Prep Before Staining: A Portland Homeowner's Guide</li>
    </ul>
  </div>
<?php endif; ?>

</main>

<?php
washpdx_cta_banner( 'Ready to Get Started?', 'Portland\'s most trusted exterior cleaning company is ready to help. Get your free quote today.' );
get_footer();
