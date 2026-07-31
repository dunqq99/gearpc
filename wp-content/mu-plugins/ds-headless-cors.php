<?php
/**
 * Plugin Name: DS Headless CORS
 * Description: Cho phép Next.js frontend (localhost:3000) gọi WooCommerce Store API cross-origin.
 * Author: Dellstore
 */
defined( 'ABSPATH' ) || exit;

// Các origin được phép gọi Store API cross-origin
function ds_headless_allowed_origins() {
    return [
        'http://localhost:3000',
        'http://127.0.0.1:3000',
        'https://m.dellstores.vn',
        'https://www.dellstores.vn',
        'https://dellstores.vn',
    ];
}

add_action( 'rest_api_init', function () {
    // Gỡ handler CORS mặc định của WP để tự kiểm soát
    remove_filter( 'rest_pre_serve_request', 'rest_send_cors_headers' );

    add_filter( 'rest_pre_serve_request', function ( $value ) {
        $origin = get_http_origin();
        if ( $origin && in_array( $origin, ds_headless_allowed_origins(), true ) ) {
            header( 'Access-Control-Allow-Origin: ' . $origin );
            header( 'Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS' );
            header( 'Access-Control-Allow-Credentials: true' );
            header( 'Access-Control-Allow-Headers: Content-Type, Cart-Token, Nonce, X-WP-Nonce' );
            // Cart-Token: Store API trả token này để duy trì session giỏ hàng headless
            header( 'Access-Control-Expose-Headers: Cart-Token, Nonce, X-WC-Store-API-Nonce, X-WP-Total, X-WP-TotalPages' );
            header( 'Vary: Origin' );
        }
        return $value;
    } );
}, 15 );

// Preflight OPTIONS: trả 200 ngay, không chạy REST route
add_action( 'init', function () {
    if ( ( $_SERVER['REQUEST_METHOD'] ?? '' ) === 'OPTIONS'
        && strpos( $_SERVER['REQUEST_URI'] ?? '', '/wp-json/' ) !== false ) {
        $origin = get_http_origin();
        if ( $origin && in_array( $origin, ds_headless_allowed_origins(), true ) ) {
            header( 'Access-Control-Allow-Origin: ' . $origin );
            header( 'Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS' );
            header( 'Access-Control-Allow-Credentials: true' );
            header( 'Access-Control-Allow-Headers: Content-Type, Cart-Token, Nonce, X-WP-Nonce' );
            header( 'Access-Control-Max-Age: 86400' );
        }
        status_header( 200 );
        exit;
    }
} );
