<?php
/**
 * WP-CLI Script: Scan WooCommerce products and optimize RankMath SEO tags.
 * Usage: php /tmp/wp-cli.phar eval-file scan_and_optimize_seo.php [--force]
 */

if (!defined('ABSPATH') && !defined('WP_CLI')) {
    // If not loaded via WP-CLI, exit
    die("This script must be run via WP-CLI.\n");
}

$args = isset($args) ? $args : [];
$force = getenv('FORCE_OPTIMIZE') === '1' || in_array('--force', $args) || (isset($_SERVER['argv']) && in_array('--force', $_SERVER['argv']));

echo "=========================================================\n";
echo "   WOOCOMMERCE RANKMATH SEO SCANNER & OPTIMIZER (WP-CLI)\n";
echo "   Site: cms.dellstorevn.vn\n";
echo "=========================================================\n\n";

$products = get_posts([
    'post_type'      => 'product',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
]);

$total_scanned = count($products);
$missing_count = 0;
$updated_count = 0;
$audit_report  = [];

function clean_text($text) {
    $text = strip_tags($text);
    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = preg_replace('/\s+/', ' ', $text);
    return trim($text);
}

function generate_seo_title($product_name, $content = '') {
    $clean_name = clean_text($product_name);
    
    // Extract key series/model if present
    // E.g., "Laptop Dell Pro 14 Essential PV14250..." -> "Laptop Dell Pro 14 Essential PV14250"
    if (preg_match('/^(Laptop Dell [^\(]+|\bMàn hình [^\(]+|\bMáy tính [^\(]+)/u', $clean_name, $matches)) {
        $base_name = trim($matches[1]);
    } else {
        $base_name = $clean_name;
    }
    
    // Ensure "Dell Store VN" branding suffix
    $brand_suffix = " | Dell Store VN";
    
    // If title fits nicely, combine base name + brand
    $title = $base_name . $brand_suffix;
    
    if (mb_strlen($title) > 65) {
        // Shorten base name if needed
        $max_base_len = 65 - mb_strlen($brand_suffix);
        $title = mb_substr($base_name, 0, $max_base_len) . $brand_suffix;
    }
    
    return $title;
}

function generate_seo_description($product_name, $content = '') {
    $clean_name = clean_text($product_name);
    $clean_desc = clean_text($content);
    
    if (strpos($clean_name, 'Màn hình') !== false) {
        $type = 'Màn hình máy tính Dell';
    } elseif (strpos($clean_name, 'Máy chủ') !== false || strpos($clean_name, 'PowerEdge') !== false) {
        $type = 'Máy chủ Server Dell';
    } elseif (strpos($clean_name, 'Bàn phím') !== false || strpos($clean_name, 'Chuột') !== false) {
        $type = 'Phụ kiện Dell chính hãng';
    } elseif (strpos($clean_name, 'Máy tính') !== false || strpos($clean_name, 'OptiPlex') !== false || strpos($clean_name, 'Precision') !== false) {
        $type = 'Máy tính để bàn đồng bộ Dell';
    } else {
        $type = 'Laptop Dell';
    }
    
    if (!empty($clean_desc) && strlen($clean_desc) > 30) {
        $snippet = mb_substr($clean_desc, 0, 100);
        $desc = "{$clean_name} chính hãng Dell: {$snippet}... Giá tốt nhất, bảo hành chính hãng. Mua ngay tại Dell Store VN!";
    } else {
        $desc = "{$clean_name} chính hãng Dell: Hiệu năng mạnh mẽ, độ bền vượt trội, thiết kế sang trọng. Bảo hành 12-24 tháng. Mua ngay tại Dell Store VN!";
    }
    
    if (mb_strlen($desc) > 160) {
        $desc = mb_substr($desc, 0, 157) . "...";
    }
    
    return $desc;
}

function generate_focus_keyword($product_name) {
    $clean_name = clean_text($product_name);
    // Remove extra tech specs in parentheses for clean focus keyword
    $clean_name = preg_replace('/\([^\)]+\)/', '', $clean_name);
    return trim($clean_name);
}

foreach ($products as $index => $product) {
    $id = $product->ID;
    $name = $product->post_title;
    $content = $product->post_content;
    $excerpt = $product->post_excerpt;
    
    $rm_title = get_post_meta($id, 'rank_math_title', true);
    $rm_desc  = get_post_meta($id, 'rank_math_description', true);
    $rm_focus = get_post_meta($id, 'rank_math_focus_keyword', true);
    
    $is_missing = empty(trim($rm_title)) || empty(trim($rm_desc));
    
    if ($is_missing || $force) {
        if ($is_missing) $missing_count++;
        
        $new_title = generate_seo_title($name, $content);
        $new_desc  = generate_seo_description($name, !empty($excerpt) ? $excerpt : $content);
        $new_focus = generate_focus_keyword($name);
        
        update_post_meta($id, 'rank_math_title', $new_title);
        update_post_meta($id, 'rank_math_description', $new_desc);
        update_post_meta($id, 'rank_math_focus_keyword', $new_focus);
        
        $updated_count++;
        
        $audit_report[] = [
            'id'          => $id,
            'name'        => $name,
            'status'      => $is_missing ? 'MỚI TẠO' : 'CẬP NHẬT',
            'seo_title'   => $new_title,
            'seo_desc'    => $new_desc,
            'focus_kw'    => $new_focus,
        ];
    } else {
        $audit_report[] = [
            'id'          => $id,
            'name'        => $name,
            'status'      => 'ĐÃ CÓ SEO',
            'seo_title'   => $rm_title,
            'seo_desc'    => $rm_desc,
            'focus_kw'    => $rm_focus,
        ];
    }
}

echo "=== KẾT QUẢ QUÉT VÀ CẬP NHẬT SEO ===\n";
echo "Tổng số sản phẩm scanned   : {$total_scanned}\n";
echo "Số sản phẩm thiếu SEO       : {$missing_count}\n";
echo "Số sản phẩm được cập nhật   : {$updated_count}\n";
echo "Số sản phẩm đã chuẩn SEO    : " . ($total_scanned - $missing_count) . "\n\n";

echo "=== MẪU DANH SÁCH THẺ SEO SẢN PHẨM ===\n";
$sample = array_slice($audit_report, 0, 10);
foreach ($sample as $item) {
    echo "[ID: {$item['id']}] - {$item['name']}\n";
    echo "  Status    : {$item['status']}\n";
    echo "  SEO Title : {$item['seo_title']}\n";
    echo "  SEO Desc  : {$item['seo_desc']}\n";
    echo "  Focus KW  : {$item['focus_kw']}\n";
    echo "---------------------------------------------------------\n";
}

echo "\nHoàn tất kiểm tra và tối ưu RankMath SEO trên cms.dellstorevn.vn!\n";
