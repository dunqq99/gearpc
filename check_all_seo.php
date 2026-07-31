<?php
$args = array(
    'post_type' => 'product',
    'posts_per_page' => -1,
    'post_status' => 'any',
);
$products = get_posts($args);
echo "Total products queried: " . count($products) . "\n";

$no_title = 0;
$no_desc = 0;
$missing_any = 0;

foreach ($products as $product) {
    $id = $product->ID;
    $title = get_post_meta($id, 'rank_math_title', true);
    $desc = get_post_meta($id, 'rank_math_description', true);
    
    $has_title = !empty(trim($title));
    $has_desc = !empty(trim($desc));
    
    if (!$has_title) {
        $no_title++;
    }
    if (!$has_desc) {
        $no_desc++;
    }
    if (!$has_title || !$has_desc) {
        $missing_any++;
        echo "ID: {$id} | Title: {$product->post_title}\n";
        echo "  - Has rank_math_title: " . ($has_title ? 'Yes' : 'No') . " ('$title')\n";
        echo "  - Has rank_math_description: " . ($has_desc ? 'Yes' : 'No') . " ('$desc')\n";
    }
}

echo "Total missing either: $missing_any\n";
echo "Total missing title: $no_title\n";
echo "Total missing desc: $no_desc\n";
