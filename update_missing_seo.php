<?php
$json_file = 'missing_seo_optimized.json';
if (!file_exists($json_file)) {
    echo "Error: $json_file not found.\n";
    exit(1);
}

$data = json_decode(file_get_contents($json_file), true);
if (empty($data)) {
    echo "Error: Invalid or empty JSON data.\n";
    exit(1);
}

$count = 0;
foreach ($data as $item) {
    $id = $item['id'];
    $seo_title = $item['seo_title'];
    $seo_desc = $item['seo_desc'];
    
    // Update RankMath SEO meta fields
    update_post_meta($id, 'rank_math_title', $seo_title);
    update_post_meta($id, 'rank_math_description', $seo_desc);
    
    echo "Updated product ID {$id}:\n";
    echo "  - New Title: {$seo_title}\n";
    echo "  - New Desc: {$seo_desc}\n\n";
    $count++;
}

echo "Successfully updated SEO metadata for {$count} products.\n";
