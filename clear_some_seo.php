<?php
$sample_ids = array(886, 883, 878, 874, 870);

foreach ($sample_ids as $id) {
    // Delete existing RankMath meta keys
    delete_post_meta($id, 'rank_math_title');
    delete_post_meta($id, 'rank_math_description');
    echo "Cleared RankMath SEO metadata for product ID: {$id}\n";
}
echo "Done clearing SEO metadata for sample products.\n";
