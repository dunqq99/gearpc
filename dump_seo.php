<?php
$args = array(
    'post_type' => 'product',
    'posts_per_page' => 10,
    'post_status' => 'publish',
);
$products = get_posts($args);
$dump = array();

foreach ($products as $product) {
    $id = $product->ID;
    $title = get_post_meta($id, 'rank_math_title', true);
    $desc = get_post_meta($id, 'rank_math_description', true);
    $all_meta = get_post_meta($id);
    
    $dump[] = array(
        'id' => $id,
        'title' => $product->post_title,
        'rank_math_title' => $title,
        'rank_math_description' => $desc,
        'meta_keys' => array_keys($all_meta)
    );
}

echo json_encode($dump, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
