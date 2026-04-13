<?php
/**
 * Template Name: Contact / Quote Page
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
    <p class="page-hero__label">Free Estimates · No Obligation</p>
    <h1 class="page-hero__title">Get a Free Pressure Washing Quote</h1>
    <p class="page-hero__desc">Fill out the form below or call us — we'll respond within 1 business day with a detailed, transparent estimate.</p>
    <?php washpdx_breadcrumb(); ?>
  </div>
</header>

<section class="section-pad">
  <div class="container">
    <div class="contact-layout">

      <!-- Form -->
      <div>
        <h2 style="margin-bottom:1.5rem">Request Your Free Quote</h2>
        <?php washpdx_quote_form( 'default' ); ?>
      </div>

      <!-- Contact info sidebar -->
      <div style="display:flex;flex-direction:column;gap:1.5rem">

        <div class="contact-info-card">
          <h3>Contact Information</h3>
          <div class="contact-info-item">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8a19.79 19.79 0 01-3.07-8.63A2 2 0 012 .18h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
            <div>
              <strong>Phone</strong>
              <a href="tel:<?php echo esc_attr( $co['phone_raw'] ); ?>"><?php echo esc_html( $co['phone'] ); ?></a>
            </div>
          </div>
          <div class="contact-info-item">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <div>
              <strong>Email</strong>
              <a href="mailto:<?php echo esc_attr( $co['email'] ); ?>"><?php echo esc_html( $co['email'] ); ?></a>
            </div>
          </div>
          <div class="contact-info-item">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <div>
              <strong>Hours</strong>
              <span><?php echo esc_html( $co['hours'] ); ?></span>
            </div>
          </div>
          <div class="contact-info-item">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <div>
              <strong>Location</strong>
              <span><?php echo esc_html( $co['address'] ); ?></span>
            </div>
          </div>
        </div>

        <!-- Trust badges -->
        <div style="background:var(--gray-50);border:1px solid var(--gray-200);border-radius:var(--radius-lg);padding:1.5rem">
          <h4 style="margin-bottom:1rem">Why Choose Wash PDX</h4>
          <ul class="checklist">
            <li>5-Star Google Rating</li>
            <li><?php echo esc_html( $co['review_count'] ); ?>+ Verified Reviews</li>
            <li>Licensed &amp; Insured</li>
            <li>Free Estimates</li>
            <li>Satisfaction Guaranteed</li>
            <li>Eco-Friendly Products</li>
            <li>Residential &amp; Commercial</li>
          </ul>
        </div>

        <!-- Review snippet -->
        <?php
        $reviews = washpdx_get_reviews( 1 );
        if ( ! empty( $reviews ) ) :
          $r       = $reviews[0];
          $rating  = (int) get_post_meta( $r->ID, '_rating',      true ) ?: 5;
          $source  = get_post_meta( $r->ID, '_source', true ) ?: 'Google';
        ?>
          <div style="background:var(--white);border:1px solid var(--gray-200);border-radius:var(--radius-lg);padding:1.5rem">
            <?php echo washpdx_stars( $rating ); ?>
            <blockquote style="margin:1rem 0;font-style:italic;color:var(--gray-700);font-size:.9rem;border:none;padding:0">
              "<?php echo wp_kses_post( wp_trim_words( get_post_field( 'post_content', $r->ID ), 30 ) ); ?>"
            </blockquote>
            <strong style="font-size:.875rem">— <?php echo esc_html( get_the_title( $r->ID ) ); ?></strong>
            <span style="font-size:.78rem;color:var(--gray-400);display:block"><?php echo esc_html( $source ); ?> Review</span>
          </div>
        <?php endif; ?>

      </div><!-- sidebar -->

    </div><!-- .contact-layout -->
  </div>
</section>

</main>

<?php get_footer();
