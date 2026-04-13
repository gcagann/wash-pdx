<?php
$co       = washpdx_company();
$services = washpdx_services();
?>

<footer class="site-footer" role="contentinfo">
  <div class="footer-main container">

    <!-- Brand column -->
    <div class="footer-brand">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" aria-label="Wash PDX Home">
        <div class="site-logo__mark" aria-hidden="true">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/>
            <path d="M12 8v4l3 3"/>
            <path d="M7 12h2"/>
            <path d="M15 12h2"/>
          </svg>
        </div>
        <div class="site-logo__text">
          <div class="site-logo__name">Wash PDX</div>
          <div class="site-logo__sub">Portland Pressure Washing</div>
        </div>
      </a>
      <p>Portland's #1 rated pressure washing, roof cleaning, moss removal, and gutter cleaning company. Serving the Portland Oregon Metro area since <?php echo esc_html( $co['founded'] ); ?>.</p>
      <div class="footer-social">
        <?php if ( $co['facebook'] ) : ?>
          <a href="<?php echo esc_url( $co['facebook'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Facebook">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
          </a>
        <?php endif; ?>
        <?php if ( $co['instagram'] ) : ?>
          <a href="<?php echo esc_url( $co['instagram'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Instagram">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
          </a>
        <?php endif; ?>
      </div>
    </div>

    <!-- Services column -->
    <div class="footer-col">
      <h4>Our Services</h4>
      <ul>
        <?php foreach ( $services as $svc ) : ?>
          <li><a href="<?php echo esc_url( home_url( '/' . $svc['slug'] ) ); ?>"><?php echo esc_html( $svc['name'] ); ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <!-- Service Areas column -->
    <div class="footer-col">
      <h4>Service Areas</h4>
      <ul>
        <?php foreach ( $co['service_areas'] as $area ) : ?>
          <?php $slug = sanitize_title( $area ); ?>
          <li><a href="<?php echo esc_url( home_url( '/service-areas/' . $slug ) ); ?>"><?php echo esc_html( $area ); ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <!-- Contact column -->
    <div class="footer-col footer-contact">
      <h4>Contact Us</h4>
      <p>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8a19.79 19.79 0 01-3.07-8.63A2 2 0 012 .18h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
        <a href="tel:<?php echo esc_attr( $co['phone_raw'] ); ?>"><?php echo esc_html( $co['phone'] ); ?></a>
      </p>
      <p>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        <a href="mailto:<?php echo esc_attr( $co['email'] ); ?>"><?php echo esc_html( $co['email'] ); ?></a>
      </p>
      <p>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
        <?php echo esc_html( $co['address'] ); ?>
      </p>
      <p>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        <?php echo esc_html( $co['hours'] ); ?>
      </p>
      <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--primary" style="margin-top:.75rem">Get a Free Quote</a>
    </div>

  </div><!-- .footer-main -->

  <div class="footer-bottom">
    <div class="container" style="display:flex;flex-direction:column;gap:.75rem;align-items:center;text-align:center;width:100%">
      <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:1rem;align-items:center">
        <span>&copy; <?php echo date( 'Y' ); ?> <?php echo esc_html( $co['name'] ); ?>. All rights reserved.</span>
        <span>&middot;</span>
        <a href="<?php echo esc_url( home_url( '/privacy-policy' ) ); ?>">Privacy Policy</a>
        <span>&middot;</span>
        <a href="<?php echo esc_url( home_url( '/sitemap_index.xml' ) ); ?>">Sitemap</a>
      </div>
      <div class="footer-trust">
        <span class="trust-badge">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="#F59E0B" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          <?php echo esc_html( $co['rating'] ); ?> Stars on Google
        </span>
        <span class="trust-badge">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0EA5E9" stroke-width="2" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          Licensed &amp; Insured
        </span>
        <span class="trust-badge">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#16A34A" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
          <?php echo esc_html( $co['license'] ); ?>
        </span>
      </div>
    </div>
  </div>

</footer>

<?php wp_footer(); ?>
</body>
</html>
