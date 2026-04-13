<?php
/**
 * Home page template.
 *
 * @package wash-pdx
 */
get_header();
$co       = washpdx_company();
$services = washpdx_services();
?>

<main id="main" class="site-main">

<!-- ═══════════════════════════════════════════════
     HERO
═══════════════════════════════════════════════ -->
<section class="hero" aria-label="Hero">
  <div class="hero__gradient"></div>
  <div class="container hero__container">

    <!-- Left: Copy -->
    <div class="hero__content">
      <div class="hero__badge">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="#F59E0B" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        <?php echo esc_html( $co['rating'] ); ?>-Star Rated · <?php echo esc_html( $co['review_count'] ); ?>+ Google Reviews
      </div>
      <h1 class="hero__title">
        Portland's #1<br>
        <em>Pressure Washing</em><br>
        Company
      </h1>
      <p class="hero__desc">Professional pressure washing, roof cleaning, moss removal, gutter cleaning, and deck cleaning for residential and commercial properties across the Portland Metro area.</p>
      <div class="hero__actions">
        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--primary btn--lg">Get a Free Quote</a>
        <a href="tel:<?php echo esc_attr( $co['phone_raw'] ); ?>" class="btn btn--outline-white btn--lg">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8a19.79 19.79 0 01-3.07-8.63A2 2 0 012 .18h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
          <?php echo esc_html( $co['phone'] ); ?>
        </a>
      </div>
      <div class="hero__trust">
        <div class="hero__trust-item">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
          Licensed &amp; Insured
        </div>
        <div class="hero__trust-item">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
          Free Estimates
        </div>
        <div class="hero__trust-item">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
          Eco-Friendly Products
        </div>
        <div class="hero__trust-item">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
          Satisfaction Guaranteed
        </div>
      </div>
    </div>

    <!-- Right: Quote form -->
    <div class="hero__form-card">
      <h3>Get Your Free Quote</h3>
      <p class="subtext">Usually responds within 1 business day</p>
      <?php washpdx_quote_form( 'compact' ); ?>
    </div>

  </div>
</section>

<!-- ═══════════════════════════════════════════════
     STATS BAR
═══════════════════════════════════════════════ -->
<div class="stats-bar" role="region" aria-label="Company stats">
  <div class="container">
    <div class="stats-grid">
      <div class="stat-item">
        <div class="stat-item__number">5★</div>
        <div class="stat-item__label">Google Rating</div>
      </div>
      <div class="stat-item">
        <div class="stat-item__number"><?php echo esc_html( $co['review_count'] ); ?>+</div>
        <div class="stat-item__label">Verified Reviews</div>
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

<!-- ═══════════════════════════════════════════════
     SERVICES
═══════════════════════════════════════════════ -->
<section class="services-section section-pad" id="services">
  <div class="container">
    <div class="section-header text-center">
      <span class="section-label">What We Do</span>
      <h2>Portland's Complete Exterior Cleaning Services</h2>
      <p>From rooftop to driveway, we clean every surface of your property using professional equipment and eco-friendly detergents.</p>
    </div>
    <div class="services-grid">
      <?php foreach ( $services as $svc ) : ?>
        <a href="<?php echo esc_url( home_url( '/' . $svc['slug'] ) ); ?>" class="service-card">
          <div class="service-card__icon" aria-hidden="true">
            <?php echo washpdx_service_icon( $svc['icon'] ); ?>
          </div>
          <h3><?php echo esc_html( $svc['name'] ); ?></h3>
          <p><?php echo esc_html( $svc['short'] ); ?></p>
          <span class="service-card__link">
            Learn more
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════
     WHY CHOOSE US
═══════════════════════════════════════════════ -->
<section class="why-section section-pad" id="why-us">
  <div class="container">
    <div class="section-header text-center">
      <span class="section-label" style="color:var(--blue-light)">Why Wash PDX</span>
      <h2>Portland's Most Trusted Exterior Cleaning Team</h2>
      <p style="color:var(--gray-400)">We've earned our 5-star reputation the old-fashioned way — by showing up on time, doing excellent work, and treating every property like our own.</p>
    </div>
    <div class="why-grid">
      <div class="why-item">
        <div class="why-item__icon">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        </div>
        <h3>5-Star Rated</h3>
        <p><?php echo esc_html( $co['review_count'] ); ?>+ Google reviews from satisfied Portland homeowners and businesses.</p>
      </div>
      <div class="why-item">
        <div class="why-item__icon">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <h3>Licensed &amp; Insured</h3>
        <p>Fully licensed, bonded, and insured so your property is always protected. <?php echo esc_html( $co['license'] ); ?>.</p>
      </div>
      <div class="why-item">
        <div class="why-item__icon">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <h3>On Time, Every Time</h3>
        <p>We respect your schedule. You'll get a reminder the day before and an arrival window on the day of service.</p>
      </div>
      <div class="why-item">
        <div class="why-item__icon">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22c10-5.3 10-11 10-16V2L12 0 2 2v4c0 5 0 10.7 10 16z"/></svg>
        </div>
        <h3>Eco-Friendly</h3>
        <p>We use biodegradable, low-VOC cleaning solutions that are safe for your family, pets, and landscaping.</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════
     CTA BANNER #1
═══════════════════════════════════════════════ -->
<?php washpdx_cta_banner( 'Same-Day Estimates Available', 'Call or fill out our form — we\'ll get back to you fast with a clear, itemized quote. No surprise charges.' ); ?>

<!-- ═══════════════════════════════════════════════
     REVIEWS
═══════════════════════════════════════════════ -->
<?php washpdx_reviews_section(); ?>

<!-- ═══════════════════════════════════════════════
     SERVICE AREAS
═══════════════════════════════════════════════ -->
<section class="areas-section section-pad" id="service-areas">
  <div class="container">
    <div class="section-header text-center">
      <span class="section-label">Where We Work</span>
      <h2>Serving the Greater Portland Metro Area</h2>
      <p>We provide professional exterior cleaning services throughout the Portland, Oregon metro area and Southwest Washington.</p>
    </div>
    <div class="areas-grid">
      <?php foreach ( $co['service_areas'] as $area ) : ?>
        <?php $slug = sanitize_title( $area ); ?>
        <a href="<?php echo esc_url( home_url( '/service-areas/' . $slug ) ); ?>" class="area-card">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
          <?php echo esc_html( $area ); ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════
     RECENT ARTICLES
═══════════════════════════════════════════════ -->
<?php
$recent_posts = get_posts( [ 'numberposts' => 3, 'post_status' => 'publish' ] );
if ( ! empty( $recent_posts ) ) :
?>
<section class="articles-preview section-pad" style="background:var(--gray-50)">
  <div class="container">
    <div class="section-header text-center">
      <span class="section-label">Tips &amp; Resources</span>
      <h2>Learn From Portland's Exterior Cleaning Experts</h2>
      <p>Practical guides, seasonal tips, and how-tos to help you maintain your home or commercial property.</p>
    </div>
    <div class="articles-grid">
      <?php foreach ( $recent_posts as $post ) : setup_postdata( $post ); ?>
        <article class="article-card">
          <div class="article-card__img">
            <?php if ( has_post_thumbnail() ) : ?>
              <?php the_post_thumbnail( 'washpdx-card', [ 'loading' => 'lazy', 'alt' => esc_attr( get_the_title() ) ] ); ?>
            <?php else : ?>
              <div style="width:100%;height:100%;background:linear-gradient(135deg,#16294E,#0EA5E9);min-height:200px"></div>
            <?php endif; ?>
          </div>
          <div class="article-card__body">
            <?php $cats = get_the_category(); if ( ! empty( $cats ) ) : ?>
              <span class="article-card__cat"><?php echo esc_html( $cats[0]->name ); ?></span>
            <?php endif; ?>
            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
            <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
            <div class="article-card__meta">
              <span><?php echo get_the_date( 'M j, Y' ); ?></span>
            </div>
          </div>
        </article>
      <?php endforeach; wp_reset_postdata(); ?>
    </div>
    <div class="text-center" style="margin-top:2.5rem">
      <a href="<?php echo esc_url( home_url( '/articles' ) ); ?>" class="btn btn--outline btn--lg">View All Articles</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ═══════════════════════════════════════════════
     FINAL CTA — FULL QUOTE FORM
═══════════════════════════════════════════════ -->
<section class="section-pad" id="quote" style="background:var(--white)">
  <div class="container">
    <div style="max-width:740px;margin:0 auto">
      <div class="section-header text-center">
        <span class="section-label">Get Started Today</span>
        <h2>Request Your Free, No-Obligation Quote</h2>
        <p>Fill out the form below and we'll get back to you within 1 business day with a detailed estimate — no pushy sales tactics, ever.</p>
      </div>
      <?php washpdx_quote_form( 'default' ); ?>
    </div>
  </div>
</section>

</main>

<?php get_footer(); ?>

<?php
// ── Service icon SVG helper ──────────────────────────────────────────────────
function washpdx_service_icon( $icon ) {
    $icons = [
        'icon-pressure'   => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>',
        'icon-roof'       => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="3 12 12 3 21 12"/><path d="M5 10v9a1 1 0 001 1h12a1 1 0 001-1v-9"/></svg>',
        'icon-moss'       => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22V12"/><path d="M5 17c0-3 7-7 7-7s7 4 7 7"/><path d="M5 12c0-3 7-7 7-7s7 4 7 7"/></svg>',
        'icon-gutter'     => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="7" width="20" height="4" rx="1"/><line x1="8" y1="11" x2="8" y2="20"/><line x1="16" y1="11" x2="16" y2="20"/></svg>',
        'icon-deck'       => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="14" width="18" height="7" rx="1"/><line x1="6" y1="14" x2="6" y2="21"/><line x1="10" y1="14" x2="10" y2="21"/><line x1="14" y1="14" x2="14" y2="21"/><line x1="18" y1="14" x2="18" y2="21"/><polyline points="3 14 7 7 17 7 21 14"/></svg>',
        'icon-commercial' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="1"/><path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/></svg>',
    ];
    return $icons[ $icon ] ?? $icons['icon-pressure'];
}
