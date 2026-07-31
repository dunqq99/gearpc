<?php
// Get all publish products
$args = array(
    'post_type' => 'product',
    'posts_per_page' => -1,
    'post_status' => 'publish',
);
$products = get_posts($args);
$missing = array();

foreach ($products as $product) {
    $id = $product->ID;
    $title = get_post_meta($id, 'rank_math_title', true);
    $desc = get_post_meta($id, 'rank_math_description', true);
    
    // Check if either is empty
    if (empty(trim($title)) || empty(trim($desc))) {
        // Fetch categories
        $terms = get_the_terms($id, 'product_cat');
        $categories = array();
        if ($terms && !is_wp_error($terms)) {
            foreach ($terms as $term) {
                $categories[] = $term->name;
            }
        }
        
        $missing[] = array(
            'id' => $id,
            'title' => $product->post_title,
            'content' => wp_strip_all_tags($product->post_content),
            'excerpt' => wp_strip_all_tags($product->post_excerpt),
            'categories' => $categories,
            'current_rm_title' => $title,
            'current_rm_desc' => $desc,
        );
    }
}

file_put_contents('missing_seo.json', json_encode($missing, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
echo "Successfully scanned " . count($products) . " products. Found " . count($missing) . " products missing SEO metadata. Saved to missing_seo.json.\n";
