<?php
// Get all products
$args = array(
    'post_type' => 'product',
    'posts_per_page' => -1,
    'post_status' => 'publish', // only active products
);
$products = get_posts($args);
$missing = array();

foreach ($products as $product) {
    $id = $product->ID;
    $title = get_post_meta($id, 'rank_math_title', true);
    $desc = get_post_meta($id, 'rank_math_description', true);
    
    if (empty($title) || empty($desc)) {
        $missing[] = array(
            'id' => $id,
            'title' => $product->post_title,
            'content' => wp_strip_all_tags($product->post_content),
            'excerpt' => wp_strip_all_tags($product->post_excerpt),
            'current_rank_math_title' => $title,
            'current_rank_math_description' => $desc,
        );
    }
}

echo json_encode($missing, JSON_UNESCAPED_UNICODE);
