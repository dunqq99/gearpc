<?php
$args = array(
    'post_type' => 'product',
    'posts_per_page' => -1,
    'post_status' => 'any',
);
$products = get_posts($args);
$dump = array();

foreach ($products as $product) {
    $id = $product->ID;
    $title = get_post_meta($id, 'rank_math_title', true);
    $desc = get_post_meta($id, 'rank_math_description', true);
    
    $dump[] = array(
        'id' => $id,
        'title' => $product->post_title,
        'content' => wp_strip_all_tags($product->post_content),
        'excerpt' => wp_strip_all_tags($product->post_excerpt),
        'rank_math_title' => $title,
        'rank_math_description' => $desc,
    );
}

echo json_encode($dump, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
