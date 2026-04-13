<?php
/**
 * Template Name: Service Page
 * Reusable template for all 6 service pages.
 * Reads service data from functions.php washpdx_services() based on page slug.
 *
 * @package wash-pdx
 */
get_header();
$co       = washpdx_company();
$services = washpdx_services();
$slug     = get_post_field( 'post_name', get_queried_object_id() );

// Match service data by slug
$svc = null;
foreach ( $services as $s ) {
    if ( $s['slug'] === $slug ) { $svc = $s; break; }
}
if ( ! $svc ) { $svc = $services[0]; } // fallback

// Get FAQs from post meta (admin can add JSON array: [{"q":"...","a":"..."}])
$faqs_raw = get_post_meta( get_queried_object_id(), '_faqs', true );
$faqs     = is_array( $faqs_raw ) ? $faqs_raw : json_decode( $faqs_raw ?: '[]', true );

// Related services (all except current)
$related = array_filter( $services, fn( $s ) => $s['slug'] !== $slug );
?>

<main id="main" class="site-main">

<!-- ── Page Hero ────────────────────────────────────────────────────────────── -->
<header class="page-hero">
  <div class="container">
    <p class="page-hero__label"><?php echo esc_html( $co['name'] ); ?> · Portland, OR</p>
    <h1 class="page-hero__title"><?php echo esc_html( $svc['name'] ); ?> in Portland, OR</h1>
    <p class="page-hero__desc"><?php echo esc_html( $svc['short'] ); ?></p>
    <div style="display:flex;gap:1rem;flex-wrap:wrap;margin-top:1.25rem">
      <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--primary btn--lg">Get a Free Quote</a>
      <a href="tel:<?php echo esc_attr( $co['phone_raw'] ); ?>" class="btn btn--outline-white btn--lg">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8a19.79 19.79 0 01-3.07-8.63A2 2 0 012 .18h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
        <?php echo esc_html( $co['phone'] ); ?>
      </a>
    </div>
    <?php washpdx_breadcrumb(); ?>
  </div>
</header>

<!-- ── Main Content ──────────────────────────────────────────────────────────── -->
<section class="section-pad">
  <div class="container">
    <div class="service-content">

      <!-- Main column -->
      <div class="service-main">

        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

          <?php if ( get_the_content() ) : ?>
            <div class="prose"><?php the_content(); ?></div>
          <?php else : ?>
            <!-- Default content when no custom content set -->
            <p class="lead"><?php echo esc_html( $svc['description'] ); ?></p>

            <h2>Professional <?php echo esc_html( $svc['name'] ); ?> Services in Portland</h2>
            <p>Wash PDX provides professional <?php echo esc_html( strtolower( $svc['name'] ) ); ?> services to homeowners, property managers, and commercial property owners throughout the Portland metro area. We use commercial-grade equipment and environmentally responsible cleaning solutions to deliver results that last.</p>

            <h3>What's Included With Every Service</h3>
            <ul class="checklist">
              <li>Free on-site or virtual estimate before any work begins</li>
              <li>Pre-treatment with eco-friendly cleaning solutions</li>
              <li>Professional-grade equipment and techniques</li>
              <li>Thorough rinse and cleanup of surrounding area</li>
              <li>Post-service walkthrough and satisfaction check</li>
              <li>Before &amp; after photos provided on request</li>
            </ul>

            <h3>Our Process</h3>
            <div class="process-steps">
              <div class="process-step">
                <div class="process-step__num" aria-label="Step 1"></div>
                <div class="process-step__body">
                  <h4>Free Estimate</h4>
                  <p>Tell us about your property and we'll provide a detailed, no-obligation quote — usually within 24 hours.</p>
                </div>
              </div>
              <div class="process-step">
                <div class="process-step__num" aria-label="Step 2"></div>
                <div class="process-step__body">
                  <h4>We Show Up On Time</h4>
                  <p>You'll get a reminder the day before and a 2-hour arrival window so you're never left waiting.</p>
                </div>
              </div>
              <div class="process-step">
                <div class="process-step__num" aria-label="Step 3"></div>
                <div class="process-step__body">
                  <h4>Professional Service</h4>
                  <p>Our trained technicians complete the job safely, efficiently, and with attention to every detail.</p>
                </div>
              </div>
              <div class="process-step">
                <div class="process-step__num" aria-label="Step 4"></div>
                <div class="process-step__body">
                  <h4>You're Satisfied — Guaranteed</h4>
                  <p>We don't leave until you're happy. If something isn't right, we'll come back and fix it at no cost.</p>
                </div>
              </div>
            </div>

            <h3>Service Areas</h3>
            <p>We provide <?php echo esc_html( strtolower( $svc['name'] ) ); ?> services throughout the Portland metro area, including:</p>
            <ul class="checklist col-list-2">
              <?php foreach ( $co['service_areas'] as $area ) : ?>
                <li><?php echo esc_html( $area ); ?></li>
              <?php endforeach; ?>
            </ul>

          <?php endif; ?>

        <?php endwhile; endif; ?>

        <!-- FAQ Section -->
        <?php if ( ! empty( $faqs ) ) : ?>
          <h2 style="margin-top:3rem"><?php echo esc_html( $svc['name'] ); ?> — Frequently Asked Questions</h2>
          <div class="faq-list" role="list">
            <?php foreach ( $faqs as $i => $faq ) : ?>
              <div class="faq-item" role="listitem">
                <button class="faq-question" aria-expanded="false" aria-controls="faq-answer-<?php echo $i; ?>">
                  <?php echo esc_html( $faq['q'] ); ?>
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div class="faq-answer" id="faq-answer-<?php echo $i; ?>">
                  <?php echo wp_kses_post( $faq['a'] ); ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else : ?>
          <!-- Default FAQs when none are set in admin -->
          <h2 style="margin-top:3rem">Frequently Asked Questions</h2>
          <div class="faq-list">
            <div class="faq-item">
              <button class="faq-question" aria-expanded="false">
                How much does <?php echo esc_html( strtolower( $svc['name'] ) ); ?> cost in Portland?
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
              </button>
              <div class="faq-answer">
                Pricing depends on the size of your property, the level of buildup, and the specific services needed. We offer free, no-obligation estimates — contact us and we'll provide a transparent, itemized quote with no hidden fees.
              </div>
            </div>
            <div class="faq-item">
              <button class="faq-question" aria-expanded="false">
                How long does the service take?
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
              </button>
              <div class="faq-answer">
                Most residential jobs take 2–4 hours depending on the size and condition of the property. Larger commercial properties may take a full day or multiple visits. We'll give you a time estimate with your quote.
              </div>
            </div>
            <div class="faq-item">
              <button class="faq-question" aria-expanded="false">
                Are your cleaning products safe for plants and pets?
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
              </button>
              <div class="faq-answer">
                Yes. We use biodegradable, low-VOC detergents that are safe for your landscaping, pets, and family once dry. We'll pre-wet and rinse any sensitive plants before and after the job.
              </div>
            </div>
            <div class="faq-item">
              <button class="faq-question" aria-expanded="false">
                How often should I have this service done in Portland?
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
              </button>
              <div class="faq-answer">
                Portland's wet climate accelerates moss, algae, and grime growth. We generally recommend annual or biannual service for most residential properties, with preventive treatments lasting 1–3 years depending on the product used.
              </div>
            </div>
          </div>
        <?php endif; ?>

      </div><!-- .service-main -->

      <!-- Sidebar -->
      <aside class="service-sidebar">

        <!-- Quote CTA card -->
        <div class="sidebar-card sidebar-card--cta">
          <h4>Get a Free Quote</h4>
          <p>Same-day estimates available. No pushy sales tactics — just a fair, transparent price.</p>
          <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--primary btn--full btn--lg">Request a Quote</a>
          <a href="tel:<?php echo esc_attr( $co['phone_raw'] ); ?>" class="btn btn--outline-white btn--full" style="margin-top:.75rem">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8a19.79 19.79 0 01-3.07-8.63A2 2 0 012 .18h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
            <?php echo esc_html( $co['phone'] ); ?>
          </a>
        </div>

        <!-- Trust signals -->
        <div class="sidebar-card">
          <h4>Why Choose Wash PDX</h4>
          <ul class="checklist">
            <li>5-Star Google Rating (<?php echo esc_html( $co['review_count'] ); ?>+ reviews)</li>
            <li>Licensed &amp; Insured — <?php echo esc_html( $co['license'] ); ?></li>
            <li>Free estimates, transparent pricing</li>
            <li>Eco-friendly products</li>
            <li>Satisfaction guaranteed</li>
            <li>Locally owned &amp; operated</li>
            <li>Residential &amp; commercial</li>
          </ul>
        </div>

        <!-- Other services -->
        <div class="sidebar-card">
          <h4>Other Services</h4>
          <ul style="display:flex;flex-direction:column;gap:.4rem">
            <?php foreach ( $related as $rs ) : ?>
              <li>
                <a href="<?php echo esc_url( home_url( '/' . $rs['slug'] ) ); ?>" style="color:var(--blue);font-size:.875rem;font-weight:500;display:flex;align-items:center;gap:.4rem">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                  <?php echo esc_html( $rs['name'] ); ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Hours -->
        <div class="sidebar-card">
          <h4>Hours</h4>
          <p style="font-size:.875rem;color:var(--gray-500)"><?php echo esc_html( $co['hours'] ); ?></p>
          <p style="font-size:.875rem;color:var(--gray-500);margin-top:.5rem">Emergency &amp; commercial services available outside regular hours — call for availability.</p>
        </div>

      </aside><!-- .service-sidebar -->

    </div><!-- .service-content -->
  </div>
</section>

<!-- ── CTA Banner ─────────────────────────────────────────────────────────────── -->
<?php washpdx_cta_banner(); ?>

<!-- ── Reviews ───────────────────────────────────────────────────────────────── -->
<?php washpdx_reviews_section(); ?>

</main>

<?php get_footer();
