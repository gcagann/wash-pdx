<?php
/**
 * SEO: meta title, description, canonical, Open Graph, Twitter Card
 * Falls back gracefully when Yoast / RankMath is active (they take over wp_head).
 *
 * @package wash-pdx
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ── Only run if no SEO plugin is active ───────────────────────────────────────
function washpdx_seo_active() {
    return ! ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEOP_VERSION' ) );
}

// ── Remove default title tag so we control it ─────────────────────────────────
function washpdx_seo_init() {
    if ( ! washpdx_seo_active() ) return;
    remove_action( 'wp_head', '_wp_render_title_tag', 1 );
    add_action( 'wp_head', 'washpdx_output_meta_tags', 1 );
}
add_action( 'init', 'washpdx_seo_init' );

// ── Build title ───────────────────────────────────────────────────────────────
function washpdx_get_seo_title() {
    $co   = washpdx_company();
    $site = $co['name'] . ' — Portland Pressure Washing';

    if ( is_front_page() ) {
        return $co['name'] . ' | Portland\'s #1 Pressure Washing & Roof Cleaning';
    }
    if ( is_singular() ) {
        $custom = get_post_meta( get_queried_object_id(), '_seo_title', true );
        if ( $custom ) return $custom . ' | ' . $co['name'];

        // Auto-generate for service pages
        $slug     = get_post_field( 'post_name', get_queried_object_id() );
        $services = washpdx_services();
        foreach ( $services as $svc ) {
            if ( $svc['slug'] === $slug ) {
                return $svc['name'] . ' in Portland, OR | ' . $co['name'];
            }
        }
        return get_the_title() . ' | ' . $co['name'];
    }
    if ( is_archive() ) {
        return 'Pressure Washing Tips & Resources | ' . $co['name'];
    }
    if ( is_search() ) {
        return 'Search Results for "' . esc_html( get_search_query() ) . '" | ' . $co['name'];
    }
    if ( is_404() ) {
        return 'Page Not Found | ' . $co['name'];
    }
    return $site;
}

// ── Build description ──────────────────────────────────────────────────────────
function washpdx_get_seo_description() {
    $co = washpdx_company();
    $default = 'Wash PDX — Portland\'s top-rated pressure washing, roof cleaning, moss removal, gutter cleaning, and deck cleaning company. Serving Portland, Beaverton, Hillsboro, Lake Oswego & beyond. Get a free quote today!';

    if ( is_front_page() ) return $default;

    if ( is_singular() ) {
        $custom = get_post_meta( get_queried_object_id(), '_seo_description', true );
        if ( $custom ) return $custom;

        $slug     = get_post_field( 'post_name', get_queried_object_id() );
        $services = washpdx_services();
        foreach ( $services as $svc ) {
            if ( $svc['slug'] === $slug ) {
                return 'Professional ' . $svc['name'] . ' in Portland, OR. ' . $svc['short'] . ' Call Wash PDX for a free estimate today.';
            }
        }
        $excerpt = get_the_excerpt();
        return $excerpt ? wp_trim_words( $excerpt, 30 ) : $default;
    }

    if ( is_archive() ) {
        return 'Expert pressure washing tips, how-to guides, and educational articles from Wash PDX — Portland\'s top-rated exterior cleaning company.';
    }

    return $default;
}

// ── Output all meta tags ───────────────────────────────────────────────────────
function washpdx_output_meta_tags() {
    $title       = washpdx_get_seo_title();
    $description = washpdx_get_seo_description();
    $canonical   = is_singular() ? get_permalink() : ( is_front_page() ? home_url( '/' ) : '' );
    $og_image    = is_singular() && has_post_thumbnail()
        ? get_the_post_thumbnail_url( null, 'large' )
        : WASHPDX_URI . '/assets/images/wash-pdx-og.jpg';
    ?>
    <!-- SEO Meta — Wash PDX -->
    <title><?php echo esc_html( $title ); ?></title>
    <meta name="description" content="<?php echo esc_attr( $description ); ?>">
    <?php if ( $canonical ) : ?>
    <link rel="canonical" href="<?php echo esc_url( $canonical ); ?>">
    <?php endif; ?>

    <!-- Open Graph -->
    <meta property="og:type"        content="<?php echo is_singular( 'post' ) ? 'article' : 'website'; ?>">
    <meta property="og:title"       content="<?php echo esc_attr( $title ); ?>">
    <meta property="og:description" content="<?php echo esc_attr( $description ); ?>">
    <meta property="og:url"         content="<?php echo esc_url( $canonical ?: home_url( '/' ) ); ?>">
    <meta property="og:image"       content="<?php echo esc_url( $og_image ); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height"content="630">
    <meta property="og:site_name"   content="Wash PDX">
    <meta property="og:locale"      content="en_US">

    <!-- Twitter Card -->
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="<?php echo esc_attr( $title ); ?>">
    <meta name="twitter:description" content="<?php echo esc_attr( $description ); ?>">
    <meta name="twitter:image"       content="<?php echo esc_url( $og_image ); ?>">

    <!-- Geo / Local -->
    <meta name="geo.region"         content="US-OR">
    <meta name="geo.placename"      content="Portland, Oregon">
    <meta name="geo.position"       content="45.5051;-122.6750">
    <meta name="ICBM"               content="45.5051, -122.6750">
    <?php
}

// ── Meta box for custom SEO fields on pages/posts ─────────────────────────────
function washpdx_seo_meta_box() {
    if ( ! washpdx_seo_active() ) return;
    add_meta_box( 'washpdx_seo', __( 'SEO Settings', 'wash-pdx' ), 'washpdx_seo_meta_box_html', [ 'page', 'post' ], 'normal', 'low' );
}
add_action( 'add_meta_boxes', 'washpdx_seo_meta_box' );

function washpdx_seo_meta_box_html( $post ) {
    wp_nonce_field( 'washpdx_seo_save', 'washpdx_seo_nonce' );
    $title = get_post_meta( $post->ID, '_seo_title',       true );
    $desc  = get_post_meta( $post->ID, '_seo_description', true );
    ?>
    <p>
        <label><strong><?php esc_html_e( 'SEO Title', 'wash-pdx' ); ?></strong> <em>(leave blank to auto-generate)</em></label><br>
        <input type="text" name="washpdx_seo_title" value="<?php echo esc_attr( $title ); ?>" style="width:100%" maxlength="70">
    </p>
    <p>
        <label><strong><?php esc_html_e( 'Meta Description', 'wash-pdx' ); ?></strong></label><br>
        <textarea name="washpdx_seo_description" rows="3" style="width:100%" maxlength="160"><?php echo esc_textarea( $desc ); ?></textarea>
    </p>
    <?php
}

function washpdx_save_seo_meta( $post_id ) {
    if ( ! isset( $_POST['washpdx_seo_nonce'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['washpdx_seo_nonce'], 'washpdx_seo_save' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    update_post_meta( $post_id, '_seo_title',       sanitize_text_field( $_POST['washpdx_seo_title'] ?? '' ) );
    update_post_meta( $post_id, '_seo_description', sanitize_textarea_field( $_POST['washpdx_seo_description'] ?? '' ) );
}
add_action( 'save_post', 'washpdx_save_seo_meta' );
