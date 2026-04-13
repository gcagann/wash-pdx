<?php
/**
 * Template Name: Service Area Page
 * City-level landing pages for local SEO.
 * Uses page title as the city name.
 *
 * @package wash-pdx
 */
get_header();
$co       = washpdx_company();
$services = washpdx_services();
$city     = get_the_title();
$state    = ( stripos( $city, 'Vancouver' ) !== false ) ? 'WA' : 'OR';
$map_q    = urlencode( $city . ' ' . $state . ' pressure washing' );
?>

<main id="main" class="site-main">

<!-- ── Page Hero ────────────────────────────────────────────────────────────── -->
<header class="page-hero">
  <div class="container">
    <p class="page-hero__label">Service Area — Portland Metro</p>
    <h1 class="page-hero__title">Pressure Washing in <?php echo esc_html( $city ); ?>, <?php echo esc_html( $state ); ?></h1>
    <p class="page-hero__desc">Professional pressure washing, roof cleaning, moss removal, gutter cleaning, and deck cleaning for <?php echo esc_html( $city ); ?> homeowners and businesses.</p>
    <div style="display:flex;gap:1rem;flex-wrap:wrap;margin-top:1.25rem">
      <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--primary btn--lg">Get a Free Quote in <?php echo esc_html( $city ); ?></a>
      <a href="tel:<?php echo esc_attr( $co['phone_raw'] ); ?>" class="btn btn--outline-white">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8a19.79 19.79 0 01-3.07-8.63A2 2 0 012 .18h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
        <?php echo esc_html( $co['phone'] ); ?>
      </a>
    </div>
    <?php washpdx_breadcrumb(); ?>
  </div>
</header>

<section class="section-pad">
  <div class="container">

    <!-- Custom content OR default content -->
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
      <?php if ( get_the_content() ) : ?>
        <div class="prose mb-8"><?php the_content(); ?></div>
      <?php else : ?>

        <div style="max-width:780px;margin-bottom:3rem">
          <h2>Wash PDX Serves <?php echo esc_html( $city ); ?>, <?php echo esc_html( $state ); ?></h2>
          <p>Wash PDX is proud to serve <?php echo esc_html( $city ); ?> residents and businesses with professional exterior cleaning services. Whether you need your driveway pressure washed, your roof cleaned, moss removed, or your gutters cleared, our team is ready to help.</p>
          <p>We understand the unique challenges that <?php echo esc_html( $city ); ?> homeowners face — the Pacific Northwest climate means constant moss, algae, and organic growth on roofs, driveways, and siding. Our treatments are specifically formulated for this region.</p>

          <h3>Services Available in <?php echo esc_html( $city ); ?></h3>
          <div class="services-grid" style="margin-top:1.25rem">
            <?php foreach ( $services as $svc ) : ?>
              <a href="<?php echo esc_url( home_url( '/' . $svc['slug'] ) ); ?>" class="service-card">
                <h4 style="margin-bottom:.4rem;color:var(--navy)"><?php echo esc_html( $svc['name'] ); ?></h4>
                <p style="font-size:.875rem;color:var(--gray-500);margin-bottom:.75rem"><?php echo esc_html( $svc['short'] ); ?></p>
                <span style="color:var(--blue);font-size:.875rem;font-weight:600">Learn more →</span>
              </a>
            <?php endforeach; ?>
          </div>

          <h3 style="margin-top:2.5rem">Why <?php echo esc_html( $city ); ?> Homeowners Choose Wash PDX</h3>
          <ul class="checklist">
            <li>5-Star rated with <?php echo esc_html( $co['review_count'] ); ?>+ Google reviews across the Portland metro</li>
            <li>Local team — we live and work in the <?php echo esc_html( $city ); ?> area</li>
            <li>Free, no-obligation quotes</li>
            <li>Licensed, bonded, and insured (<?php echo esc_html( $co['license'] ); ?>)</li>
            <li>Eco-friendly cleaning products safe for landscaping and pets</li>
            <li>Residential and commercial service</li>
            <li>Satisfaction guaranteed</li>
          </ul>
        </div>

      <?php endif; ?>
    <?php endwhile; endif; ?>

    <!-- Google Map -->
    <div style="margin-bottom:3rem">
      <h2>Our <?php echo esc_html( $city ); ?> Service Coverage</h2>
      <p style="margin-bottom:1.25rem;color:var(--gray-500)">We serve all neighborhoods in and around <?php echo esc_html( $city ); ?>, <?php echo esc_html( $state ); ?>. Not sure if we cover your area? Call us — we likely do!</p>
      <div class="area-map">
        <iframe
          src="https://maps.google.com/maps?q=<?php echo esc_attr( $map_q ); ?>&output=embed"
          allowfullscreen
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          title="Wash PDX service area map for <?php echo esc_attr( $city ); ?>"
        ></iframe>
      </div>
    </div>

    <!-- Other service areas -->
    <div>
      <h3>Other Areas We Serve</h3>
      <div class="areas-grid" style="margin-top:1rem">
        <?php foreach ( $co['service_areas'] as $area ) :
          if ( $area === $city ) continue;
          $area_slug = sanitize_title( $area );
        ?>
          <a href="<?php echo esc_url( home_url( '/service-areas/' . $area_slug ) ); ?>" class="area-card">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <?php echo esc_html( $area ); ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
</section>

<!-- ── Quote CTA ──────────────────────────────────────────────────────────────── -->
<?php washpdx_cta_banner( 'Get a Free Quote in ' . $city, 'Serving ' . $city . ' and the entire Portland metro area. Call or fill out our form — same-day estimates available.' ); ?>

<!-- ── Reviews ───────────────────────────────────────────────────────────────── -->
<?php washpdx_reviews_section(); ?>

</main>

<?php get_footer();
