<?php
/**
 * Wash PDX Theme Functions
 *
 * @package wash-pdx
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'WASHPDX_VERSION', '1.0.0' );
define( 'WASHPDX_DIR', get_template_directory() );
define( 'WASHPDX_URI', get_template_directory_uri() );

// ── Includes ──────────────────────────────────────────────────────────────────
require_once WASHPDX_DIR . '/inc/cpt.php';
require_once WASHPDX_DIR . '/inc/schema.php';
require_once WASHPDX_DIR . '/inc/seo.php';
require_once WASHPDX_DIR . '/inc/reviews.php';
require_once WASHPDX_DIR . '/inc/forms.php';

// ── Theme Setup ───────────────────────────────────────────────────────────────
function washpdx_setup() {
    load_theme_textdomain( 'wash-pdx', WASHPDX_DIR . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_image_size( 'washpdx-hero',    1920, 900,  true );
    add_image_size( 'washpdx-card',     640, 400,  true );
    add_image_size( 'washpdx-thumb',    400, 300,  true );

    register_nav_menus( [
        'primary'  => __( 'Primary Navigation', 'wash-pdx' ),
        'footer'   => __( 'Footer Navigation',  'wash-pdx' ),
        'services' => __( 'Services Menu',      'wash-pdx' ),
    ] );
}
add_action( 'after_setup_theme', 'washpdx_setup' );

// ── Enqueue Assets ────────────────────────────────────────────────────────────
function washpdx_scripts() {
    // Google Fonts
    wp_enqueue_style(
        'washpdx-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@700;800;900&display=swap',
        [],
        null
    );

    // Main stylesheet
    wp_enqueue_style( 'washpdx-main', WASHPDX_URI . '/assets/css/main.css', [ 'washpdx-fonts' ], WASHPDX_VERSION );
    wp_enqueue_style( 'washpdx-utils', WASHPDX_URI . '/assets/css/utilities.css', [ 'washpdx-main' ], WASHPDX_VERSION );

    // Scripts (defer)
    wp_enqueue_script( 'washpdx-main', WASHPDX_URI . '/assets/js/main.js', [], WASHPDX_VERSION, true );
    wp_enqueue_script( 'washpdx-reviews', WASHPDX_URI . '/assets/js/reviews-slider.js', [], WASHPDX_VERSION, true );

    // Pass AJAX URL + nonce to JS
    wp_localize_script( 'washpdx-main', 'washpdxData', [
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'washpdx_form_nonce' ),
        'siteUrl' => home_url(),
    ] );
}
add_action( 'wp_enqueue_scripts', 'washpdx_scripts' );

// ── Widgets / Sidebars ────────────────────────────────────────────────────────
function washpdx_widgets_init() {
    register_sidebar( [
        'name'          => __( 'Blog Sidebar', 'wash-pdx' ),
        'id'            => 'blog-sidebar',
        'description'   => __( 'Widgets in this area appear on article pages.', 'wash-pdx' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ] );
}
add_action( 'widgets_init', 'washpdx_widgets_init' );

// ── Body Classes ──────────────────────────────────────────────────────────────
function washpdx_body_classes( $classes ) {
    if ( is_singular() ) {
        $classes[] = 'singular';
    }
    if ( is_front_page() ) {
        $classes[] = 'home-page';
    }
    return $classes;
}
add_filter( 'body_class', 'washpdx_body_classes' );

// ── Excerpt ───────────────────────────────────────────────────────────────────
function washpdx_excerpt_length( $length ) {
    return 25;
}
add_filter( 'excerpt_length', 'washpdx_excerpt_length' );

function washpdx_excerpt_more( $more ) {
    return '&hellip;';
}
add_filter( 'excerpt_more', 'washpdx_excerpt_more' );

// ── Company Data Helper ───────────────────────────────────────────────────────
function washpdx_company() {
    return [
        'name'        => 'Wash PDX',
        'tagline'     => 'Portland\'s #1 Rated Pressure Washing Company',
        'phone'       => '(503) 555-0100',
        'phone_raw'   => '5035550100',
        'email'       => 'hello@washpdx.com',
        'address'     => '123 NW Example St, Portland, OR 97209',
        'city'        => 'Portland',
        'state'       => 'OR',
        'zip'         => '97209',
        'lat'         => '45.5051',
        'lng'         => '-122.6750',
        'hours'       => 'Mon–Sat 7am–6pm',
        'rating'      => '5.0',
        'review_count'=> '120',
        'google_cid'  => '', // Fill in your Google Place ID
        'facebook'    => 'https://facebook.com/washpdx',
        'instagram'   => 'https://instagram.com/washpdx',
        'nextdoor'    => '',
        'license'     => 'CCB #123456',
        'insured'     => true,
        'founded'     => '2015',
        'service_areas' => [
            'Portland', 'Beaverton', 'Hillsboro', 'Lake Oswego',
            'Tigard', 'Gresham', 'Tualatin', 'Vancouver, WA',
        ],
    ];
}

// ── Services Data Helper ──────────────────────────────────────────────────────
function washpdx_services() {
    return [
        [
            'name'        => 'Pressure Washing',
            'slug'        => 'pressure-washing',
            'icon'        => 'icon-pressure',
            'short'       => 'Blast away years of dirt, grime, and stains from any surface.',
            'description' => 'Professional pressure washing for driveways, sidewalks, siding, fences, and more. We use industry-grade equipment and eco-friendly detergents to restore surfaces to like-new condition.',
        ],
        [
            'name'        => 'Roof Cleaning',
            'slug'        => 'roof-cleaning',
            'icon'        => 'icon-roof',
            'short'       => 'Safe, low-pressure soft washing that extends roof life by years.',
            'description' => 'Our soft-wash roof cleaning method safely removes black streaks, algae, and biological growth without damaging shingles. We treat and prevent future growth.',
        ],
        [
            'name'        => 'Moss Removal & Treatment',
            'slug'        => 'moss-removal',
            'icon'        => 'icon-moss',
            'short'       => 'Remove existing moss and prevent regrowth with lasting treatment.',
            'description' => 'Portland\'s wet climate makes moss a constant battle. We remove all existing moss and apply professional-grade zinc or biodegradable treatments to keep it away for 1–3 years.',
        ],
        [
            'name'        => 'Gutter Cleaning',
            'slug'        => 'gutter-cleaning',
            'icon'        => 'icon-gutter',
            'short'       => 'Keep gutters clear and flowing to protect your foundation.',
            'description' => 'Clogged gutters lead to water damage, foundation issues, and roof rot. We clean gutters by hand, flush downspouts, and do a full inspection with every service.',
        ],
        [
            'name'        => 'Deck & Patio Cleaning',
            'slug'        => 'deck-patio-cleaning',
            'icon'        => 'icon-deck',
            'short'       => 'Restore your outdoor living space to its original beauty.',
            'description' => 'We clean wood decks, composite decking, concrete patios, pavers, and stone surfaces. Perfect prep before staining, sealing, or just enjoying your outdoor space again.',
        ],
        [
            'name'        => 'Commercial Cleaning',
            'slug'        => 'commercial-cleaning',
            'icon'        => 'icon-commercial',
            'short'       => 'Parking garages, retail centers, and commercial property cleaning.',
            'description' => 'Wash PDX provides professional exterior cleaning for commercial properties across the Portland metro area. We work around your schedule to minimize business disruption.',
        ],
    ];
}

// ── Reusable Template Parts ────────────────────────────────────────────────────
function washpdx_cta_banner( $heading = null, $subtext = null ) {
    $co = washpdx_company();
    $h  = $heading  ?? 'Ready for a Free Quote?';
    $s  = $subtext  ?? 'Portland\'s top-rated pressure washing team is ready to help. Call or click — same-day estimates available.';
    ?>
    <section class="cta-banner">
        <div class="container cta-banner__inner">
            <div class="cta-banner__text">
                <h2><?php echo esc_html( $h ); ?></h2>
                <p><?php echo esc_html( $s ); ?></p>
            </div>
            <div class="cta-banner__actions">
                <a href="tel:<?php echo esc_attr( $co['phone_raw'] ); ?>" class="btn btn--white btn--lg">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8a19.79 19.79 0 01-3.07-8.63A2 2 0 012 .18h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                    <?php echo esc_html( $co['phone'] ); ?>
                </a>
                <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--outline-white btn--lg">Get a Free Quote</a>
            </div>
        </div>
    </section>
    <?php
}

// ── Flush Rewrite Rules on Activate ──────────────────────────────────────────
function washpdx_rewrite_flush() {
    washpdx_register_cpts();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'washpdx_rewrite_flush' );
