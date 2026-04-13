<?php
/**
 * Custom Post Types & Taxonomies
 *
 * @package wash-pdx
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ── Register CPTs ─────────────────────────────────────────────────────────────
function washpdx_register_cpts() {

    // Testimonial CPT
    register_post_type( 'testimonial', [
        'labels' => [
            'name'               => __( 'Testimonials',       'wash-pdx' ),
            'singular_name'      => __( 'Testimonial',        'wash-pdx' ),
            'add_new'            => __( 'Add Review',         'wash-pdx' ),
            'add_new_item'       => __( 'Add New Review',     'wash-pdx' ),
            'edit_item'          => __( 'Edit Review',        'wash-pdx' ),
            'all_items'          => __( 'All Reviews',        'wash-pdx' ),
            'search_items'       => __( 'Search Reviews',     'wash-pdx' ),
            'not_found'          => __( 'No reviews found.',  'wash-pdx' ),
        ],
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-star-filled',
        'supports'            => [ 'title', 'editor', 'custom-fields' ],
        'rewrite'             => false,
        'capability_type'     => 'post',
    ] );

    // Lead CPT (quote request submissions)
    register_post_type( 'lead', [
        'labels' => [
            'name'          => __( 'Leads',          'wash-pdx' ),
            'singular_name' => __( 'Lead',           'wash-pdx' ),
            'all_items'     => __( 'All Leads',      'wash-pdx' ),
            'not_found'     => __( 'No leads found.','wash-pdx' ),
        ],
        'public'          => false,
        'show_ui'         => true,
        'show_in_menu'    => true,
        'show_in_rest'    => false,
        'menu_icon'       => 'dashicons-email-alt',
        'supports'        => [ 'title', 'custom-fields' ],
        'rewrite'         => false,
        'capability_type' => 'post',
    ] );
}
add_action( 'init', 'washpdx_register_cpts' );

// ── Custom Columns — Testimonials ─────────────────────────────────────────────
function washpdx_testimonial_columns( $cols ) {
    return [
        'cb'         => $cols['cb'],
        'title'      => __( 'Reviewer Name', 'wash-pdx' ),
        'rating'     => __( 'Rating',        'wash-pdx' ),
        'source'     => __( 'Source',        'wash-pdx' ),
        'review_date'=> __( 'Date',          'wash-pdx' ),
        'date'       => __( 'Added',         'wash-pdx' ),
    ];
}
add_filter( 'manage_testimonial_posts_columns', 'washpdx_testimonial_columns' );

function washpdx_testimonial_column_data( $col, $post_id ) {
    switch ( $col ) {
        case 'rating':
            $r = (int) get_post_meta( $post_id, '_rating', true );
            echo str_repeat( '★', $r ) . str_repeat( '☆', 5 - $r );
            break;
        case 'source':
            echo esc_html( get_post_meta( $post_id, '_source', true ) ?: 'Google' );
            break;
        case 'review_date':
            echo esc_html( get_post_meta( $post_id, '_review_date', true ) );
            break;
    }
}
add_action( 'manage_testimonial_posts_custom_column', 'washpdx_testimonial_column_data', 10, 2 );

// ── Custom Columns — Leads ────────────────────────────────────────────────────
function washpdx_lead_columns( $cols ) {
    return [
        'cb'       => $cols['cb'],
        'title'    => __( 'Name',    'wash-pdx' ),
        'phone'    => __( 'Phone',   'wash-pdx' ),
        'service'  => __( 'Service', 'wash-pdx' ),
        'type'     => __( 'Type',    'wash-pdx' ),
        'date'     => __( 'Submitted','wash-pdx' ),
    ];
}
add_filter( 'manage_lead_posts_columns', 'washpdx_lead_columns' );

function washpdx_lead_column_data( $col, $post_id ) {
    switch ( $col ) {
        case 'phone':
            echo esc_html( get_post_meta( $post_id, '_phone', true ) );
            break;
        case 'service':
            $services = get_post_meta( $post_id, '_services', true );
            if ( is_array( $services ) ) echo esc_html( implode( ', ', $services ) );
            else echo esc_html( $services );
            break;
        case 'type':
            echo esc_html( get_post_meta( $post_id, '_property_type', true ) );
            break;
    }
}
add_action( 'manage_lead_posts_custom_column', 'washpdx_lead_column_data', 10, 2 );

// ── Meta Boxes ────────────────────────────────────────────────────────────────
function washpdx_add_meta_boxes() {
    add_meta_box( 'testimonial_details', __( 'Review Details', 'wash-pdx' ), 'washpdx_testimonial_meta_box', 'testimonial', 'side', 'high' );
}
add_action( 'add_meta_boxes', 'washpdx_add_meta_boxes' );

function washpdx_testimonial_meta_box( $post ) {
    wp_nonce_field( 'washpdx_testimonial_save', 'washpdx_testimonial_nonce' );
    $rating = get_post_meta( $post->ID, '_rating',      true ) ?: 5;
    $source = get_post_meta( $post->ID, '_source',      true ) ?: 'Google';
    $date   = get_post_meta( $post->ID, '_review_date', true );
    $service= get_post_meta( $post->ID, '_service',     true );
    ?>
    <p>
        <label><strong><?php esc_html_e( 'Star Rating (1–5)', 'wash-pdx' ); ?></strong></label><br>
        <select name="washpdx_rating">
            <?php for ( $i = 5; $i >= 1; $i-- ) : ?>
                <option value="<?php echo $i; ?>" <?php selected( $rating, $i ); ?>><?php echo $i; ?> Star<?php echo $i > 1 ? 's' : ''; ?></option>
            <?php endfor; ?>
        </select>
    </p>
    <p>
        <label><strong><?php esc_html_e( 'Source', 'wash-pdx' ); ?></strong></label><br>
        <select name="washpdx_source">
            <?php foreach ( [ 'Google', 'Yelp', 'Facebook', 'Nextdoor', 'HomeAdvisor' ] as $src ) : ?>
                <option value="<?php echo esc_attr( $src ); ?>" <?php selected( $source, $src ); ?>><?php echo esc_html( $src ); ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        <label><strong><?php esc_html_e( 'Review Date', 'wash-pdx' ); ?></strong></label><br>
        <input type="date" name="washpdx_review_date" value="<?php echo esc_attr( $date ); ?>" style="width:100%">
    </p>
    <p>
        <label><strong><?php esc_html_e( 'Service Reviewed', 'wash-pdx' ); ?></strong></label><br>
        <input type="text" name="washpdx_service" value="<?php echo esc_attr( $service ); ?>" style="width:100%" placeholder="e.g. Roof Cleaning">
    </p>
    <?php
}

function washpdx_save_testimonial_meta( $post_id ) {
    if ( ! isset( $_POST['washpdx_testimonial_nonce'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['washpdx_testimonial_nonce'], 'washpdx_testimonial_save' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    if ( isset( $_POST['washpdx_rating'] ) )      update_post_meta( $post_id, '_rating',      absint( $_POST['washpdx_rating'] ) );
    if ( isset( $_POST['washpdx_source'] ) )       update_post_meta( $post_id, '_source',      sanitize_text_field( $_POST['washpdx_source'] ) );
    if ( isset( $_POST['washpdx_review_date'] ) )  update_post_meta( $post_id, '_review_date', sanitize_text_field( $_POST['washpdx_review_date'] ) );
    if ( isset( $_POST['washpdx_service'] ) )      update_post_meta( $post_id, '_service',     sanitize_text_field( $_POST['washpdx_service'] ) );
}
add_action( 'save_post_testimonial', 'washpdx_save_testimonial_meta' );
