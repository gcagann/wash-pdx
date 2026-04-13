<?php
/**
 * Reviews / Testimonials helpers
 * Approach A: manual CPT-based reviews (default, no API key needed)
 * Approach B: Google Places API live pull (activate by setting WASHPDX_GOOGLE_PLACES_KEY)
 *
 * @package wash-pdx
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ── Fetch reviews from CPT ────────────────────────────────────────────────────
function washpdx_get_reviews( $count = 10 ) {
    $args = [
        'post_type'      => 'testimonial',
        'post_status'    => 'publish',
        'posts_per_page' => $count,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'meta_query'     => [
            [
                'key'     => '_rating',
                'value'   => 4,
                'compare' => '>=',
                'type'    => 'NUMERIC',
            ],
        ],
    ];
    return get_posts( $args );
}

// ── Render star rating HTML ───────────────────────────────────────────────────
function washpdx_stars( $rating = 5 ) {
    $rating = (int) $rating;
    $html   = '<div class="stars" aria-label="' . $rating . ' out of 5 stars">';
    for ( $i = 1; $i <= 5; $i++ ) {
        $html .= '<svg class="star' . ( $i <= $rating ? ' star--filled' : '' ) . '" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>';
    }
    $html .= '</div>';
    return $html;
}

// ── Render the reviews carousel section ───────────────────────────────────────
function washpdx_reviews_section() {
    $reviews = washpdx_get_reviews( 12 );
    $co      = washpdx_company();
    if ( empty( $reviews ) ) return;
    ?>
    <section class="reviews-section" id="reviews">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-label">Our Customers Love Us</span>
                <h2>
                    <?php echo str_repeat( '★', 5 ); ?>
                    <span><?php echo esc_html( $co['rating'] ); ?> Stars on Google</span>
                </h2>
                <p><?php echo esc_html( $co['review_count'] ); ?>+ verified 5-star reviews from happy Portland homeowners and businesses.</p>
            </div>

            <div class="reviews-slider" id="reviewsSlider" role="region" aria-label="Customer reviews">
                <div class="reviews-track" id="reviewsTrack">
                    <?php foreach ( $reviews as $review ) : ?>
                        <?php
                        $rating  = (int) get_post_meta( $review->ID, '_rating',      true ) ?: 5;
                        $source  = get_post_meta( $review->ID, '_source',      true ) ?: 'Google';
                        $service = get_post_meta( $review->ID, '_service',     true );
                        $date    = get_post_meta( $review->ID, '_review_date', true );
                        ?>
                        <div class="review-card" role="article">
                            <div class="review-card__top">
                                <?php echo washpdx_stars( $rating ); ?>
                                <span class="review-card__source">
                                    <?php if ( 'Google' === $source ) : ?>
                                        <svg width="16" height="16" viewBox="0 0 24 24" aria-label="Google" role="img"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
                                    <?php else : ?>
                                        <?php echo esc_html( $source ); ?>
                                    <?php endif; ?>
                                </span>
                            </div>
                            <blockquote class="review-card__body">
                                <?php echo wp_kses_post( wpautop( get_post_field( 'post_content', $review->ID ) ) ); ?>
                            </blockquote>
                            <footer class="review-card__footer">
                                <div class="review-card__avatar" aria-hidden="true">
                                    <?php echo esc_html( mb_substr( get_the_title( $review->ID ), 0, 1 ) ); ?>
                                </div>
                                <div>
                                    <strong class="review-card__name"><?php echo esc_html( get_the_title( $review->ID ) ); ?></strong>
                                    <?php if ( $service ) : ?>
                                        <span class="review-card__service"><?php echo esc_html( $service ); ?></span>
                                    <?php endif; ?>
                                    <?php if ( $date ) : ?>
                                        <time class="review-card__date" datetime="<?php echo esc_attr( $date ); ?>">
                                            <?php echo esc_html( date( 'F Y', strtotime( $date ) ) ); ?>
                                        </time>
                                    <?php endif; ?>
                                </div>
                            </footer>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Slider controls -->
                <div class="reviews-slider__controls">
                    <button class="slider-btn slider-btn--prev" id="reviewsPrev" aria-label="Previous reviews">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
                    </button>
                    <div class="slider-dots" id="reviewsDots" aria-label="Review pages"></div>
                    <button class="slider-btn slider-btn--next" id="reviewsNext" aria-label="Next reviews">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                    </button>
                </div>
            </div>

            <div class="reviews-cta text-center">
                <a href="<?php echo esc_url( 'https://search.google.com/local/reviews?placeid=' . esc_attr( $co['google_cid'] ) ); ?>" class="btn btn--outline" target="_blank" rel="noopener noreferrer">
                    Read All <?php echo esc_html( $co['review_count'] ); ?>+ Google Reviews
                </a>
            </div>
        </div>
    </section>
    <?php
}

// ── Approach B scaffold: Google Places API ────────────────────────────────────
// To activate: define( 'WASHPDX_GOOGLE_PLACES_KEY', 'your-api-key' ); in wp-config.php
// This function fetches live reviews and caches them for 24 hours.
function washpdx_fetch_google_reviews() {
    if ( ! defined( 'WASHPDX_GOOGLE_PLACES_KEY' ) || ! defined( 'WASHPDX_GOOGLE_PLACE_ID' ) ) {
        return [];
    }

    $cached = get_transient( 'washpdx_google_reviews' );
    if ( false !== $cached ) return $cached;

    $api_key  = WASHPDX_GOOGLE_PLACES_KEY;
    $place_id = WASHPDX_GOOGLE_PLACE_ID;
    $url      = "https://maps.googleapis.com/maps/api/place/details/json?place_id={$place_id}&fields=reviews,rating,user_ratings_total&key={$api_key}";

    $response = wp_remote_get( $url, [ 'timeout' => 10 ] );
    if ( is_wp_error( $response ) ) return [];

    $data = json_decode( wp_remote_retrieve_body( $response ), true );
    $reviews = $data['result']['reviews'] ?? [];

    set_transient( 'washpdx_google_reviews', $reviews, DAY_IN_SECONDS );
    return $reviews;
}
