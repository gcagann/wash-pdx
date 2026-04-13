<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0A1628">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
$co       = washpdx_company();
$services = washpdx_services();
?>

<header class="site-header" id="siteHeader" role="banner">

  <!-- Top utility bar -->
  <div class="header-top">
    <div class="container">
      <div class="header-top__left">
        <span style="display:flex;align-items:center;gap:.35rem">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
          Portland, OR Metro Area
        </span>
        <span style="display:flex;align-items:center;gap:.35rem">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          <?php echo esc_html( $co['hours'] ); ?>
        </span>
        <span style="display:flex;align-items:center;gap:.35rem;color:#F59E0B">
          ★★★★★
          <span style="color:var(--gray-300)"><?php echo esc_html( $co['rating'] ); ?> (<?php echo esc_html( $co['review_count'] ); ?>+ Reviews)</span>
        </span>
      </div>
      <div class="header-top__right">
        <?php if ( $co['facebook'] ) : ?>
          <a href="<?php echo esc_url( $co['facebook'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
          </a>
        <?php endif; ?>
        <?php if ( $co['instagram'] ) : ?>
          <a href="<?php echo esc_url( $co['instagram'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
          </a>
        <?php endif; ?>
        <a href="mailto:<?php echo esc_attr( $co['email'] ); ?>">
          <?php echo esc_html( $co['email'] ); ?>
        </a>
      </div>
    </div>
  </div>

  <!-- Main nav bar -->
  <nav class="header-main" aria-label="Main navigation">
    <div class="container">

      <!-- Logo -->
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" aria-label="<?php echo esc_attr( $co['name'] ); ?> — Home">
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

      <!-- Desktop nav -->
      <ul class="primary-nav" role="list">
        <li class="primary-nav__item">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="primary-nav__link <?php echo is_front_page() ? 'active' : ''; ?>">Home</a>
        </li>
        <li class="primary-nav__item">
          <button class="primary-nav__link" aria-haspopup="true" aria-expanded="false">
            Services
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <ul class="nav-dropdown" role="list">
            <?php foreach ( $services as $svc ) : ?>
              <li><a href="<?php echo esc_url( home_url( '/' . $svc['slug'] ) ); ?>"><?php echo esc_html( $svc['name'] ); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </li>
        <li class="primary-nav__item">
          <a href="<?php echo esc_url( home_url( '/service-areas' ) ); ?>" class="primary-nav__link">Service Areas</a>
        </li>
        <li class="primary-nav__item">
          <a href="<?php echo esc_url( home_url( '/articles' ) ); ?>" class="primary-nav__link">Articles</a>
        </li>
        <li class="primary-nav__item">
          <a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="primary-nav__link">About</a>
        </li>
      </ul>

      <!-- Header CTA -->
      <div class="header-cta">
        <a href="tel:<?php echo esc_attr( $co['phone_raw'] ); ?>" class="header-phone" aria-label="Call <?php echo esc_attr( $co['phone'] ); ?>">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:inline-block;vertical-align:middle;margin-right:5px" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8a19.79 19.79 0 01-3.07-8.63A2 2 0 012 .18h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
          <?php echo esc_html( $co['phone'] ); ?>
        </a>
        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--primary">Get a Free Quote</a>
      </div>

      <!-- Mobile toggle -->
      <button
        class="menu-toggle"
        id="menuToggle"
        aria-controls="mobileNav"
        aria-expanded="false"
        aria-label="Toggle navigation menu"
      >
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
          <line x1="3" y1="6"  x2="21" y2="6"  class="bar"/>
          <line x1="3" y1="12" x2="21" y2="12" class="bar"/>
          <line x1="3" y1="18" x2="21" y2="18" class="bar"/>
        </svg>
      </button>

    </div><!-- .container -->
  </nav>

  <!-- Mobile nav drawer -->
  <div id="mobileNav" class="mobile-nav" role="navigation" aria-label="Mobile navigation">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
    <div class="mobile-nav__section-head">Services</div>
    <?php foreach ( $services as $svc ) : ?>
      <a href="<?php echo esc_url( home_url( '/' . $svc['slug'] ) ); ?>" class="mobile-nav__sub"><?php echo esc_html( $svc['name'] ); ?></a>
    <?php endforeach; ?>
    <a href="<?php echo esc_url( home_url( '/service-areas' ) ); ?>">Service Areas</a>
    <a href="<?php echo esc_url( home_url( '/articles' ) ); ?>">Articles</a>
    <a href="<?php echo esc_url( home_url( '/about' ) ); ?>">About Us</a>
    <div class="mobile-nav__cta">
      <a href="tel:<?php echo esc_attr( $co['phone_raw'] ); ?>" class="btn btn--secondary btn--lg">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8a19.79 19.79 0 01-3.07-8.63A2 2 0 012 .18h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
        Call <?php echo esc_html( $co['phone'] ); ?>
      </a>
      <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--primary btn--lg">Get a Free Quote</a>
    </div>
  </div>

</header><!-- .site-header -->

<!-- Mobile floating CTA bar (bottom of screen) -->
<div class="mobile-cta-bar" role="complementary" aria-label="Quick contact">
  <a href="tel:<?php echo esc_attr( $co['phone_raw'] ); ?>" class="mobile-cta-bar__call">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8a19.79 19.79 0 01-3.07-8.63A2 2 0 012 .18h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
    Call Now
  </a>
  <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="mobile-cta-bar__quote">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
    Free Quote
  </a>
</div>
