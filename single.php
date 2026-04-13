<?php
/**
 * Single article / blog post template.
 *
 * @package wash-pdx
 */
get_header();
$co = washpdx_company();
?>

<main id="main" class="site-main">
<?php while ( have_posts() ) : the_post(); ?>

<!-- ── Article Header ────────────────────────────────────────────────────────── -->
<header class="article-header">
  <div class="container">
    <?php
    $cats = get_the_category();
    if ( ! empty( $cats ) ) :
    ?>
      <p class="article-header__label"><?php echo esc_html( $cats[0]->name ); ?></p>
    <?php endif; ?>
    <h1 class="article-header__title"><?php the_title(); ?></h1>
    <div class="article-header__meta">
      <span>By <?php the_author(); ?></span>
      <span>&middot;</span>
      <time datetime="<?php echo get_the_date( 'c' ); ?>"><?php echo get_the_date( 'F j, Y' ); ?></time>
      <?php if ( get_the_modified_date() !== get_the_date() ) : ?>
        <span>&middot; Updated <?php echo get_the_modified_date( 'F j, Y' ); ?></span>
      <?php endif; ?>
    </div>
    <?php washpdx_breadcrumb(); ?>
  </div>
</header>

<!-- ── Featured Image ────────────────────────────────────────────────────────── -->
<?php if ( has_post_thumbnail() ) : ?>
  <div class="container" style="padding-top:2.5rem">
    <div style="border-radius:var(--radius-lg);overflow:hidden;max-height:480px">
      <?php the_post_thumbnail( 'washpdx-hero', [ 'loading' => 'lazy', 'style' => 'width:100%;height:100%;object-fit:cover' ] ); ?>
    </div>
  </div>
<?php endif; ?>

<!-- ── Article Body ───────────────────────────────────────────────────────────── -->
<div class="container article-layout">

  <article class="article-body prose">
    <?php the_content(); ?>

    <!-- Article tags / categories -->
    <?php
    $tags = get_the_tags();
    if ( $tags ) :
    ?>
      <div style="margin-top:2.5rem;padding-top:1.5rem;border-top:1px solid var(--gray-200)">
        <strong style="font-size:.85rem;color:var(--gray-500);margin-right:.5rem">Topics:</strong>
        <?php foreach ( $tags as $tag ) : ?>
          <a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" style="display:inline-block;margin:.25rem;padding:.25rem .7rem;background:var(--gray-100);border-radius:100px;font-size:.78rem;color:var(--gray-700);font-weight:500"><?php echo esc_html( $tag->name ); ?></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- Author box -->
    <div style="margin-top:2.5rem;background:var(--gray-50);border:1px solid var(--gray-200);border-radius:var(--radius-lg);padding:1.5rem;display:flex;gap:1.25rem;align-items:flex-start">
      <div style="width:56px;height:56px;background:var(--blue);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;color:white;font-weight:800;font-size:1.2rem">
        W
      </div>
      <div>
        <strong style="display:block;margin-bottom:.25rem"><?php echo esc_html( $co['name'] ); ?> Team</strong>
        <p style="font-size:.875rem;color:var(--gray-500);margin:0">Portland's top-rated pressure washing, roof cleaning, and exterior cleaning professionals serving the Portland metro area since <?php echo esc_html( $co['founded'] ); ?>.</p>
      </div>
    </div>

    <!-- Post navigation -->
    <div class="post-navigation" style="margin-top:2rem">
      <?php
      $prev = get_previous_post();
      $next = get_next_post();
      if ( $prev ) : ?>
        <a href="<?php echo esc_url( get_permalink( $prev->ID ) ); ?>" style="display:flex;align-items:center;gap:.5rem">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
          <?php echo esc_html( wp_trim_words( $prev->post_title, 6 ) ); ?>
        </a>
      <?php endif;
      if ( $next ) : ?>
        <a href="<?php echo esc_url( get_permalink( $next->ID ) ); ?>" style="display:flex;align-items:center;gap:.5rem;margin-left:auto">
          <?php echo esc_html( wp_trim_words( $next->post_title, 6 ) ); ?>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
        </a>
      <?php endif; ?>
    </div>
  </article>

  <!-- Sidebar -->
  <aside class="service-sidebar">

    <!-- Quote CTA -->
    <div class="sidebar-card sidebar-card--cta">
      <h4>Get a Free Quote</h4>
      <p>Ready to get your property cleaned? Call or fill out our form — same-day estimates available.</p>
      <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--primary btn--full">Request a Quote</a>
      <a href="tel:<?php echo esc_attr( $co['phone_raw'] ); ?>" class="btn btn--outline-white btn--full" style="margin-top:.75rem">
        <?php echo esc_html( $co['phone'] ); ?>
      </a>
    </div>

    <!-- Services -->
    <div class="sidebar-card">
      <h4>Our Services</h4>
      <ul style="display:flex;flex-direction:column;gap:.4rem">
        <?php foreach ( washpdx_services() as $svc ) : ?>
          <li>
            <a href="<?php echo esc_url( home_url( '/' . $svc['slug'] ) ); ?>" style="color:var(--blue);font-size:.875rem;font-weight:500;display:flex;align-items:center;gap:.4rem">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
              <?php echo esc_html( $svc['name'] ); ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <!-- Related posts -->
    <?php
    $related = get_posts( [
        'numberposts' => 3,
        'post_status' => 'publish',
        'post__not_in'=> [ get_the_ID() ],
    ] );
    if ( ! empty( $related ) ) :
    ?>
      <div class="sidebar-card">
        <h4>More Articles</h4>
        <ul style="display:flex;flex-direction:column;gap:.75rem">
          <?php foreach ( $related as $rp ) : ?>
            <li>
              <a href="<?php echo esc_url( get_permalink( $rp->ID ) ); ?>" style="font-size:.875rem;font-weight:500;color:var(--navy);line-height:1.4;display:block">
                <?php echo esc_html( $rp->post_title ); ?>
              </a>
              <span style="font-size:.75rem;color:var(--gray-400)"><?php echo get_the_date( 'M j, Y', $rp->ID ); ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <?php if ( is_active_sidebar( 'blog-sidebar' ) ) : ?>
      <?php dynamic_sidebar( 'blog-sidebar' ); ?>
    <?php endif; ?>

  </aside>

</div>

<?php endwhile; ?>
</main>

<?php
washpdx_cta_banner();
get_footer();
