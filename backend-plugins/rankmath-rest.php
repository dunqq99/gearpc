<?php
/**
 * Plugin Name: DellStore RankMath REST API
 * Description: Exposes RankMath SEO fields to WP REST API.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('rest_api_init', function () {
    $post_types = ['post', 'product'];
    foreach ($post_types as $post_type) {
        register_rest_field($post_type, 'rank_math_title', [
            'get_callback' => function ($post_arr) {
                $title = get_post_meta($post_arr['id'], 'rank_math_title', true);
                if (!$title && class_exists('RankMath\Post')) {
                    $title = RankMath\Post::get_meta('title', $post_arr['id']);
                }
                return $title ? $title : '';
            }
        ]);
        
        register_rest_field($post_type, 'rank_math_description', [
            'get_callback' => function ($post_arr) {
                $desc = get_post_meta($post_arr['id'], 'rank_math_description', true);
                if (!$desc && class_exists('RankMath\Post')) {
                    $desc = RankMath\Post::get_meta('description', $post_arr['id']);
                }
                return $desc ? $desc : '';
            }
        ]);
    }
});

add_filter('rest_request_after_callbacks', function ($response, $handler, $request) {
    $path = $request->get_route();
    if (strpos($path, '/wc/store/v1/products') !== false && $response instanceof WP_REST_Response) {
        $data = $response->get_data();
        if (is_array($data)) {
            if (isset($data['id'])) {
                $product_id = $data['id'];
                $data['rank_math_title'] = get_post_meta($product_id, 'rank_math_title', true) ?: '';
                $data['rank_math_description'] = get_post_meta($product_id, 'rank_math_description', true) ?: '';
            } else {
                foreach ($data as $key => $item) {
                    if (is_array($item) && isset($item['id'])) {
                        $product_id = $item['id'];
                        $data[$key]['rank_math_title'] = get_post_meta($product_id, 'rank_math_title', true) ?: '';
                        $data[$key]['rank_math_description'] = get_post_meta($product_id, 'rank_math_description', true) ?: '';
                    }
                }
            }
            $response->set_data($data);
        }
    }
    return $response;
}, 10, 3);
