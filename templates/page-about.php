<?php
/**
 * Template Name: About Page
 *
 * @package wash-pdx
 */
get_header();
$co = washpdx_company();
?>

<main id="main" class="site-main">

<!-- ── Page Hero ────────────────────────────────────────────────────────────── -->
<header class="page-hero page-hero--simple">
  <div class="container">
    <p class="page-hero__label">Portland's Most Trusted Exterior Cleaning Team</p>
    <h1 class="page-hero__title">About Wash PDX</h1>
    <p class="page-hero__desc">Family-owned and locally operated since <?php echo esc_html( $co['founded'] ); ?>. We've built our reputation on hard work, honest pricing, and results that speak for themselves.</p>
    <?php washpdx_breadcrumb(); ?>
  </div>
</header>

<section class="section-pad">
  <div class="container">

    <!-- Our Story -->
    <div class="about-grid" style="margin-bottom:5rem">
      <div class="about-img">
        <?php
        if ( has_post_thumbnail() ) {
            the_post_thumbnail( 'large', [ 'loading' => 'lazy', 'style' => 'width:100%;height:auto;border-radius:var(--radius-lg)' ] );
        } else {
        ?>
          <div style="width:100%;min-height:380px;background:linear-gradient(135deg,var(--navy),#0EA5E9);border-radius:var(--radius-lg);display:flex;align-items:center;justify-content:center">
            <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.4)" stroke-width="1" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/><path d="M12 8v4l3 3"/></svg>
          </div>
        <?php } ?>
      </div>
      <div>
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
          <?php if ( get_the_content() ) : ?>
            <div class="prose"><?php the_content(); ?></div>
          <?php else : ?>
            <h2>Portland's Exterior Cleaning Experts Since <?php echo esc_html( $co['founded'] ); ?></h2>
            <p>Wash PDX was founded with a simple mission: provide Portland homeowners and businesses with the highest quality exterior cleaning services at honest, transparent prices. We've grown from a one-truck operation into one of the most trusted names in Portland's pressure washing industry — but our values haven't changed.</p>
            <p>We're a local, family-owned business. We know Portland's unique climate challenges — the constant rain, the moss that creeps in every fall, the organic buildup on roofs and driveways. We've developed our service methods specifically for the Pacific Northwest.</p>
            <p>Every member of our team is thoroughly trained, background-checked, and committed to treating your property with care and respect. When we leave, your property should look better than it has in years — and we stand behind that with our satisfaction guarantee.</p>
          <?php endif; ?>
        <?php endwhile; endif; ?>

        <div class="credential-badges" style="margin-top:1.5rem">
          <span class="badge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            Licensed &amp; Insured
          </span>
          <span class="badge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            Since <?php echo esc_html( $co['founded'] ); ?>
          </span>
          <span class="badge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            5-Star Google Rating
          </span>
          <span class="badge"><?php echo esc_html( $co['license'] ); ?></span>
          <span class="badge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22c10-5.3 10-11 10-16V2L12 0 2 2v4c0 5 0 10.7 10 16z"/></svg>
            Eco-Friendly Products
          </span>
          <span class="badge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            Satisfaction Guaranteed
          </span>
        </div>
      </div>
    </div>

    <!-- Stats -->
    <div class="stats-bar" style="border-radius:var(--radius-lg);margin-bottom:5rem">
      <div style="padding:2.5rem">
        <div class="stats-grid">
          <div class="stat-item">
            <div class="stat-item__number">5★</div>
            <div class="stat-item__label">Google Rating</div>
          </div>
          <div class="stat-item">
            <div class="stat-item__number"><?php echo esc_html( $co['review_count'] ); ?>+</div>
            <div class="stat-item__label">5-Star Reviews</div>
          </div>
          <div class="stat-item">
            <div class="stat-item__number">2,000+</div>
            <div class="stat-item__label">Properties Cleaned</div>
          </div>
          <div class="stat-item">
            <div class="stat-item__number"><?php echo date( 'Y' ) - (int) $co['founded']; ?>+</div>
            <div class="stat-item__label">Years in Business</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Our Values -->
    <div style="margin-bottom:5rem">
      <div class="section-header text-center">
        <span class="section-label">Our Values</span>
        <h2>The Wash PDX Way</h2>
      </div>
      <div class="why-grid" style="margin-top:2rem">
        <div class="why-item" style="background:var(--gray-50);border-radius:var(--radius-lg);padding:2rem">
          <div class="why-item__icon" style="background:var(--blue-pale);border-color:rgba(14,165,233,.2)">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
          </div>
          <h3 style="color:var(--navy)">Honest Pricing</h3>
          <p style="color:var(--gray-500)">No hidden fees, no surprise charges. You get a detailed quote upfront — and that's what you pay.</p>
        </div>
        <div class="why-item" style="background:var(--gray-50);border-radius:var(--radius-lg);padding:2rem">
          <div class="why-item__icon" style="background:var(--blue-pale);border-color:rgba(14,165,233,.2)">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          </div>
          <h3 style="color:var(--navy)">Reliability</h3>
          <p style="color:var(--gray-500)">We show up when we say we will. Every time. You'll get a reminder the day before and an arrival window on the day of service.</p>
        </div>
        <div class="why-item" style="background:var(--gray-50);border-radius:var(--radius-lg);padding:2rem">
          <div class="why-item__icon" style="background:var(--blue-pale);border-color:rgba(14,165,233,.2)">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          </div>
          <h3 style="color:var(--navy)">Quality Work</h3>
          <p style="color:var(--gray-500)">We don't cut corners. We use the right equipment and technique for every surface, and we don't leave until the job is done right.</p>
        </div>
        <div class="why-item" style="background:var(--gray-50);border-radius:var(--radius-lg);padding:2rem">
          <div class="why-item__icon" style="background:var(--blue-pale);border-color:rgba(14,165,233,.2)">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22c10-5.3 10-11 10-16V2L12 0 2 2v4c0 5 0 10.7 10 16z"/></svg>
          </div>
          <h3 style="color:var(--navy)">Community</h3>
          <p style="color:var(--gray-500)">We're Portland locals. We care about this community and strive to be a business our neighbors are proud to recommend.</p>
        </div>
      </div>
    </div>

    <!-- Service Areas -->
    <div>
      <div class="section-header text-center">
        <span class="section-label">Where We Work</span>
        <h2>Our Service Coverage</h2>
        <p>We serve homeowners and businesses throughout the Portland metro area and Southwest Washington.</p>
      </div>
      <div class="areas-grid" style="margin-top:1.5rem">
        <?php foreach ( $co['service_areas'] as $area ) : ?>
          <?php $slug = sanitize_title( $area ); ?>
          <a href="<?php echo esc_url( home_url( '/service-areas/' . $slug ) ); ?>" class="area-card">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <?php echo esc_html( $area ); ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
</section>

<!-- ── Reviews ───────────────────────────────────────────────────────────────── -->
<?php washpdx_reviews_section(); ?>

<!-- ── CTA ───────────────────────────────────────────────────────────────────── -->
<?php washpdx_cta_banner( 'Ready to Work With Portland\'s Best?', 'Join thousands of satisfied Portland homeowners and businesses. Get your free quote today.' ); ?>

</main>

<?php get_footer();
