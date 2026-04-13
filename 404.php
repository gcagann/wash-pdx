<?php
/**
 * 404 Not Found template.
 *
 * @package wash-pdx
 */
get_header();
$co = washpdx_company();
?>

<main id="main" class="site-main">
    <section class="error-404 section-pad">
        <div class="container text-center">
            <div class="error-404__icon">
                <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#0EA5E9" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            </div>
            <h1 class="error-404__heading">Page Not Found</h1>
            <p class="error-404__text">The page you're looking for doesn't exist. Let's get you back on track.</p>
            <div class="error-404__actions">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary btn--lg">Go Home</a>
                <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--outline btn--lg">Get a Quote</a>
            </div>
            <div class="error-404__services">
                <p>Or jump straight to a service:</p>
                <ul>
                    <?php foreach ( washpdx_services() as $s ) : ?>
                        <li><a href="<?php echo esc_url( home_url( '/' . $s['slug'] ) ); ?>"><?php echo esc_html( $s['name'] ); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </section>
</main>

<?php get_footer();
