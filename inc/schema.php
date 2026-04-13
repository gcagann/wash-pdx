<?php
/**
 * JSON-LD Schema Markup
 * Outputs LocalBusiness, Service, BreadcrumbList, FAQPage, and Article schema.
 *
 * @package wash-pdx
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ── Output schema in <head> ───────────────────────────────────────────────────
function washpdx_output_schema() {
    $schemas = [];
    $co      = washpdx_company();

    // LocalBusiness on every page
    $schemas[] = washpdx_schema_local_business( $co );

    // Service schema on service pages
    if ( is_page() ) {
        $slug = get_post_field( 'post_name', get_queried_object_id() );
        $services = washpdx_services();
        foreach ( $services as $svc ) {
            if ( $svc['slug'] === $slug ) {
                $schemas[] = washpdx_schema_service( $svc, $co );
                // FAQPage schema
                $faqs = get_post_meta( get_queried_object_id(), '_faqs', true );
                if ( ! empty( $faqs ) ) {
                    $schemas[] = washpdx_schema_faq( $faqs );
                }
                break;
            }
        }
    }

    // Article schema on single posts
    if ( is_single() ) {
        $schemas[] = washpdx_schema_article( $co );
    }

    // BreadcrumbList on interior pages
    if ( ! is_front_page() ) {
        $schemas[] = washpdx_schema_breadcrumb();
    }

    foreach ( $schemas as $schema ) {
        if ( ! empty( $schema ) ) {
            echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>' . "\n";
        }
    }
}
add_action( 'wp_head', 'washpdx_output_schema' );

// ── LocalBusiness Schema ──────────────────────────────────────────────────────
function washpdx_schema_local_business( $co ) {
    $reviews      = washpdx_get_reviews( 5 );
    $review_items = [];
    foreach ( $reviews as $r ) {
        $review_items[] = [
            '@type'        => 'Review',
            'author'       => [ '@type' => 'Person', 'name' => get_the_title( $r->ID ) ],
            'datePublished'=> get_post_meta( $r->ID, '_review_date', true ),
            'reviewRating' => [
                '@type'       => 'Rating',
                'ratingValue' => (int) get_post_meta( $r->ID, '_rating', true ),
                'bestRating'  => 5,
            ],
            'reviewBody' => wp_strip_all_tags( get_post_field( 'post_content', $r->ID ) ),
        ];
    }

    $schema = [
        '@context'          => 'https://schema.org',
        '@type'             => [ 'LocalBusiness', 'PressureWashingService' ],
        '@id'               => home_url( '/#business' ),
        'name'              => $co['name'],
        'description'       => 'Portland\'s #1 rated pressure washing, roof cleaning, moss removal, and gutter cleaning company serving the Portland Oregon Metro area.',
        'url'               => home_url( '/' ),
        'telephone'         => $co['phone'],
        'email'             => $co['email'],
        'image'             => WASHPDX_URI . '/assets/images/wash-pdx-og.jpg',
        'logo'              => WASHPDX_URI . '/assets/images/logo.svg',
        'address'           => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => $co['address'],
            'addressLocality' => $co['city'],
            'addressRegion'   => $co['state'],
            'postalCode'      => $co['zip'],
            'addressCountry'  => 'US',
        ],
        'geo'               => [
            '@type'     => 'GeoCoordinates',
            'latitude'  => $co['lat'],
            'longitude' => $co['lng'],
        ],
        'openingHoursSpecification' => [
            [
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => [ 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday' ],
                'opens'     => '07:00',
                'closes'    => '18:00',
            ],
        ],
        'areaServed'        => array_map( fn( $area ) => [ '@type' => 'City', 'name' => $area ], $co['service_areas'] ),
        'priceRange'        => '$$',
        'foundingDate'      => $co['founded'],
        'sameAs'            => array_filter( [ $co['facebook'], $co['instagram'], $co['nextdoor'] ] ),
    ];

    if ( ! empty( $reviews ) ) {
        $schema['aggregateRating'] = [
            '@type'       => 'AggregateRating',
            'ratingValue' => $co['rating'],
            'reviewCount' => $co['review_count'],
            'bestRating'  => '5',
            'worstRating' => '1',
        ];
        if ( ! empty( $review_items ) ) {
            $schema['review'] = $review_items;
        }
    }

    return $schema;
}

// ── Service Schema ────────────────────────────────────────────────────────────
function washpdx_schema_service( $svc, $co ) {
    return [
        '@context'    => 'https://schema.org',
        '@type'       => 'Service',
        'name'        => $svc['name'] . ' in Portland, OR',
        'description' => $svc['description'],
        'provider'    => [
            '@type' => 'LocalBusiness',
            '@id'   => home_url( '/#business' ),
            'name'  => $co['name'],
        ],
        'areaServed'  => [
            '@type' => 'State',
            'name'  => 'Oregon',
        ],
        'url'         => home_url( '/' . $svc['slug'] ),
        'serviceType' => $svc['name'],
    ];
}

// ── FAQ Schema ────────────────────────────────────────────────────────────────
function washpdx_schema_faq( $faqs ) {
    if ( empty( $faqs ) || ! is_array( $faqs ) ) return [];
    $entities = [];
    foreach ( $faqs as $faq ) {
        $entities[] = [
            '@type'          => 'Question',
            'name'           => $faq['q'],
            'acceptedAnswer' => [ '@type' => 'Answer', 'text' => $faq['a'] ],
        ];
    }
    return [
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => $entities,
    ];
}

// ── Article Schema ────────────────────────────────────────────────────────────
function washpdx_schema_article( $co ) {
    if ( ! is_single() ) return [];
    global $post;
    return [
        '@context'         => 'https://schema.org',
        '@type'            => 'Article',
        'headline'         => get_the_title(),
        'description'      => get_the_excerpt(),
        'image'            => get_the_post_thumbnail_url( null, 'full' ) ?: WASHPDX_URI . '/assets/images/wash-pdx-og.jpg',
        'datePublished'    => get_the_date( 'c' ),
        'dateModified'     => get_the_modified_date( 'c' ),
        'author'           => [ '@type' => 'Organization', 'name' => $co['name'] ],
        'publisher'        => [
            '@type' => 'Organization',
            'name'  => $co['name'],
            'logo'  => [ '@type' => 'ImageObject', 'url' => WASHPDX_URI . '/assets/images/logo.svg' ],
        ],
        'url'              => get_permalink(),
        'mainEntityOfPage' => [ '@type' => 'WebPage', '@id' => get_permalink() ],
    ];
}

// ── Breadcrumb Schema ─────────────────────────────────────────────────────────
function washpdx_schema_breadcrumb() {
    $items     = [];
    $position  = 1;

    $items[] = [
        '@type'    => 'ListItem',
        'position' => $position++,
        'name'     => 'Home',
        'item'     => home_url( '/' ),
    ];

    if ( is_singular( 'post' ) ) {
        $items[] = [
            '@type'    => 'ListItem',
            'position' => $position++,
            'name'     => 'Articles',
            'item'     => home_url( '/articles' ),
        ];
        $items[] = [
            '@type'    => 'ListItem',
            'position' => $position++,
            'name'     => get_the_title(),
            'item'     => get_permalink(),
        ];
    } elseif ( is_page() ) {
        $ancestors = get_post_ancestors( get_queried_object_id() );
        foreach ( array_reverse( $ancestors ) as $anc_id ) {
            $items[] = [
                '@type'    => 'ListItem',
                'position' => $position++,
                'name'     => get_the_title( $anc_id ),
                'item'     => get_permalink( $anc_id ),
            ];
        }
        $items[] = [
            '@type'    => 'ListItem',
            'position' => $position++,
            'name'     => get_the_title(),
            'item'     => get_permalink(),
        ];
    }

    if ( count( $items ) <= 1 ) return [];

    return [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => $items,
    ];
}

// ── Breadcrumb HTML ───────────────────────────────────────────────────────────
function washpdx_breadcrumb() {
    if ( is_front_page() ) return;
    $items = [];
    $items[] = '<a href="' . esc_url( home_url( '/' ) ) . '">Home</a>';

    if ( is_singular( 'post' ) ) {
        $items[] = '<a href="' . esc_url( home_url( '/articles' ) ) . '">Articles</a>';
        $items[] = '<span>' . esc_html( get_the_title() ) . '</span>';
    } elseif ( is_page() ) {
        $ancestors = get_post_ancestors( get_queried_object_id() );
        foreach ( array_reverse( $ancestors ) as $anc_id ) {
            $items[] = '<a href="' . esc_url( get_permalink( $anc_id ) ) . '">' . esc_html( get_the_title( $anc_id ) ) . '</a>';
        }
        $items[] = '<span>' . esc_html( get_the_title() ) . '</span>';
    } elseif ( is_archive() ) {
        $items[] = '<span>' . esc_html( get_the_archive_title() ) . '</span>';
    }

    echo '<nav class="breadcrumb" aria-label="Breadcrumb"><ol>' . implode( '<li class="sep" aria-hidden="true">›</li>', array_map( fn( $i ) => '<li>' . $i . '</li>', $items ) ) . '</ol></nav>';
}
