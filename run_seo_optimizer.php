<?php
/**
 * Script WP-CLI quét và cập nhật thẻ RankMath SEO chuẩn 100% cho WooCommerce
 * Website: cms.dellstorevn.vn
 */

if (!defined('ABSPATH') && !defined('WP_CLI')) {
    require_once __DIR__ . '/wp-load.php';
}

function clean_str($text) {
    $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
    $text = wp_strip_all_tags($text);
    return trim(preg_replace('/\s+/', ' ', $text));
}

function parse_product_specs($title, $excerpt, $content) {
    $full = clean_str($title . "\n" . $excerpt . "\n" . $content);
    
    $specs = array(
        'cpu' => '',
        'ram' => '',
        'storage' => '',
        'gpu' => '',
        'display' => '',
        'category' => 'General'
    );
    
    // Categorization
    if (preg_match('/laptop/i', $title)) {
        $specs['category'] = 'Laptop';
    } elseif (preg_match('/màn hình/i', $title)) {
        $specs['category'] = 'Monitor';
    } elseif (preg_match('/máy chủ|server|poweredge/i', $title)) {
        $specs['category'] = 'Server';
    } elseif (preg_match('/đồng bộ|máy tính để bàn|pc/i', $title)) {
        $specs['category'] = 'Desktop';
    } elseif (preg_match('/bàn phím|chuột|tai nghe|sạc|cáp|adapter|dock|balo|túi/i', $title)) {
        $specs['category'] = 'Accessory';
    }
    
    // CPU
    if (preg_match('/(Core\s*Ultra\s*[579][\w\-]*|Core\s*i[3579][\-\w\d]*|i[3579][\-\s]\d{4,5}[\w]*|Xeon\s*[E\w\d\-]+|Silver\s*\d+|Gold\s*\d+|Ryzen\s*[3579][\w\-]*)/i', $full, $m)) {
        $specs['cpu'] = trim($m[1]);
    }
    
    // RAM
    if (preg_match('/RAM:\s*([^\n\r,]+)/i', $excerpt, $m)) {
        $r_raw = trim($m[1]);
        if (preg_match('/(\d+\s*GB)/i', $r_raw, $mr)) {
            $specs['ram'] = strtoupper(str_replace(' ', '', $mr[1]));
        }
    }
    if (empty($specs['ram']) && preg_match('/(\d+\s*GB)\s*(?:RAM|DDR|UDIMM|RDIMM)/i', $full, $m)) {
        $specs['ram'] = strtoupper(str_replace(' ', '', $m[1]));
    }
    if (empty($specs['ram']) && preg_match('/(\d+\s*GB)/i', $title, $m)) {
        $specs['ram'] = strtoupper(str_replace(' ', '', $m[1]));
    }
    
    // Storage
    if (preg_match('/Ổ cứng:\s*([^\n\r,]+)/i', $excerpt, $m)) {
        $s_raw = trim($m[1]);
        if (preg_match('/(\d+\s*(?:TB|GB))\s*(SSD|HDD|NVMe|SATA|NLSAS)?/i', $s_raw, $ms)) {
            $cap = strtoupper(str_replace(' ', '', $ms[1]));
            $type = !empty($ms[2]) ? strtoupper($ms[2]) : '';
            if (in_array($type, ['SATA', 'NLSAS', 'HDD'])) {
                $specs['storage'] = "$cap HDD";
            } elseif (in_array($type, ['SSD', 'NVME'])) {
                $specs['storage'] = "$cap SSD";
            } else {
                $specs['storage'] = $cap;
            }
        }
    }
    if (empty($specs['storage'])) {
        if (preg_match('/(\d+\s*(?:TB|GB)\s*(?:SSD|HDD|NVMe|SATA))/i', $full, $m)) {
            $specs['storage'] = strtoupper(trim($m[1]));
        } elseif (preg_match('/(128GB|256GB|512GB|1TB|2TB|4TB)/i', $title, $m)) {
            $cap = strtoupper($m[1]);
            if ($cap !== $specs['ram']) {
                $specs['storage'] = $cap;
            }
        }
    }
    
    // Display
    if (preg_match('/(\d{2}(?:\.\d)?)\s*(?:inch|")|(\d{2}\.\d)\s*inches/i', $full, $m)) {
        $specs['display'] = (!empty($m[1]) ? $m[1] : $m[2]) . '"';
    }
    
    return $specs;
}

function clean_product_title($raw_title) {
    $t = clean_str($raw_title);
    
    // Remove junk codes & numbers at the end
    $t = preg_replace('/\s*1111\b/', '', $t);
    $t = preg_replace('/\s*Hàng NK\b/i', '', $t);
    $t = preg_replace('/_\s*[A-Za-z0-9\-]{6,}$/', '', $t);
    
    // Standardize category phrasing
    $t = str_replace('Máy tính để bàn đồng bộ', 'Máy tính đồng bộ', $t);
    $t = str_replace('Máy chủ Sever', 'Máy chủ', $t);
    $t = str_replace('Máy tính chủ', 'Máy chủ', $t);
    $t = str_replace('chuyên đồ họa', '', $t);
    
    // Remove complex parens for base title if base is long enough
    if (preg_match('/^([^\(]+)\(/u', $t, $m)) {
        $base = trim($m[1]);
        if (mb_strlen($base) >= 15) {
            $t = $base;
        }
    }
    
    return trim(preg_replace('/\s+/', ' ', $t));
}

function generate_rankmath_title($product) {
    $clean_title = clean_product_title($product->post_title);
    $brand = " | Dell Store VN";
    
    $full = $clean_title . $brand;
    
    if (mb_strlen($full) <= 65) {
        return $full;
    }
    
    $max_len = 65 - mb_strlen($brand);
    $sub = mb_substr($clean_title, 0, $max_len);
    $last_space = mb_strrpos($sub, ' ');
    if ($last_space !== false && $last_space > 15) {
        $sub = mb_substr($sub, 0, $last_space);
    }
    
    return $sub . $brand;
}

function generate_rankmath_description($product, $specs) {
    $title = clean_product_title($product->post_title);
    $cat = $specs['category'];
    
    $spec_items = array_values(array_filter([$specs['cpu'], $specs['ram'], $specs['storage']]));
    if (count($spec_items) >= 2 && $spec_items[0] === $spec_items[1]) {
        unset($spec_items[1]);
        $spec_items = array_values($spec_items);
    }
    $spec_text = !empty($spec_items) ? " (" . implode('/', $spec_items) . ")" : "";
    
    if ($cat === 'Laptop') {
        $prefix = preg_match('/^Laptop/i', $title) ? "" : "Laptop ";
        $p1 = "Mua {$prefix}{$title}{$spec_text} chính hãng Dell.";
        $p2 = "Cấu hình mạnh mẽ, màn hình sắc nét, đáp ứng mượt mà công việc và giải trí.";
        $p3 = "Bảo hành uy tín, giao nhanh. Mua ngay tại Dell Store!";
    } elseif ($cat === 'Monitor') {
        $prefix = preg_match('/^Màn hình/i', $title) ? "" : "Màn hình ";
        $p1 = "Sở hữu {$prefix}{$title} hiển thị sắc nét, chuẩn màu đồ họa.";
        $p2 = "Thiết kế hiện đại, tần số quét cao, bảo vệ mắt tối ưu.";
        $p3 = "Hàng chính hãng Dell, giá tốt nhất. Mua ngay tại Dell Store!";
    } elseif ($cat === 'Server') {
        $prefix = preg_match('/^Máy chủ/i', $title) ? "" : "Máy chủ ";
        $p1 = "{$prefix}{$title}{$spec_text} chính hãng Dell.";
        $p2 = "Hiệu năng vượt trội, vận hành 24/7 bền bỉ, tối ưu hóa hạ tầng doanh nghiệp.";
        $p3 = "Bảo hành chính hãng. Đặt mua ngay tại Dell Store!";
    } elseif ($cat === 'Desktop') {
        $prefix = preg_match('/^Máy tính đồng bộ|^PC/i', $title) ? "" : "Máy tính đồng bộ ";
        $p1 = "{$prefix}{$title}{$spec_text} chính hãng Dell.";
        $p2 = "Xử lý đa nhiệm mượt mà, độ bền cao, hoạt động ổn định và tiết kiệm điện năng.";
        $p3 = "Mua ngay tại Dell Store!";
    } elseif ($cat === 'Accessory') {
        $p1 = "{$title} chính hãng Dell.";
        $p2 = "Thiết kế cao cấp, độ bền vượt trội, tương thích tốt với thiết bị Dell.";
        $p3 = "Hàng sẵn kho, giá tốt. Đặt mua ngay tại Dell Store!";
    } else {
        $p1 = "{$title} chính hãng Dell.";
        $p2 = "Chất lượng cao, độ bền vượt trội, đáp ứng tốt nhu cầu sử dụng.";
        $p3 = "Giao hàng nhanh, bảo hành uy tín. Đặt mua ngay tại Dell Store!";
    }
    
    $desc = clean_str("{$p1} {$p2} {$p3}");
    $len = mb_strlen($desc);
    
    if ($len > 158) {
        $p2_short = "Hiệu năng mượt mà, độ bền vượt trội.";
        $desc = clean_str("{$p1} {$p2_short} {$p3}");
        $len = mb_strlen($desc);
    }
    
    if ($len > 158) {
        $desc = clean_str("{$p1} {$p3}");
        $len = mb_strlen($desc);
    }
    
    if ($len < 130) {
        $desc = clean_str("{$p1} {$p2} Cam kết chính hãng 100%, bảo hành tận nơi. Mua ngay tại Dell Store!");
        $len = mb_strlen($desc);
    }
    
    if ($len > 158) {
        $sub = mb_substr($desc, 0, 130);
        $last_space = mb_strrpos($sub, ' ');
        if ($last_space !== false) {
            $sub = mb_substr($sub, 0, $last_space);
        }
        $desc = clean_str($sub . ". Mua ngay tại Dell Store!");
    }
    
    return clean_str($desc);
}

// Fetch all products
$args = array(
    'post_type'      => 'product',
    'posts_per_page' => -1,
    'post_status'    => 'any',
);

$products = get_posts($args);
$total = count($products);

$missing_seo_count = 0;
$updated_count = 0;
$log_results = array();

echo "=========================================================================\n";
echo "  WP-CLI: SCANNED {$total} PRODUCTS ON WOOCOMMERCE (cms.dellstorevn.vn)\n";
echo "=========================================================================\n\n";

foreach ($products as $p) {
    $id = $p->ID;
    $curr_title = get_post_meta($id, 'rank_math_title', true);
    $curr_desc = get_post_meta($id, 'rank_math_description', true);
    
    $has_missing = empty(trim($curr_title)) || empty(trim($curr_desc));
    if ($has_missing) {
        $missing_seo_count++;
    }
    
    $specs = parse_product_specs($p->post_title, $p->post_excerpt, $p->post_content);
    $new_title = generate_rankmath_title($p);
    $new_desc = generate_rankmath_description($p, $specs);
    
    // Update WordPress post meta for RankMath SEO
    update_post_meta($id, 'rank_math_title', $new_title);
    update_post_meta($id, 'rank_math_description', $new_desc);
    $updated_count++;
    
    $log_results[] = array(
        'id' => $id,
        'original_title' => $p->post_title,
        'was_missing_seo' => $has_missing,
        'new_rank_math_title' => $new_title,
        'title_len' => mb_strlen($new_title),
        'new_rank_math_description' => $new_desc,
        'desc_len' => mb_strlen($new_desc),
        'category' => $specs['category']
    );
    
    echo sprintf("[%3d] ID: %-5d | Was Missing: %-3s | Title (%2d ch): %s\n", 
        $updated_count, 
        $id, 
        $has_missing ? 'YES' : 'NO', 
        mb_strlen($new_title), 
        $new_title
    );
    echo sprintf("      Desc (%3d ch): %s\n\n", mb_strlen($new_desc), $new_desc);
}

echo "=========================================================================\n";
echo "  RANKMATH SEO SCAN & UPDATE SUMMARY REPORT\n";
echo "  - Total WooCommerce Products Scanned : {$total}\n";
echo "  - Products Missing RankMath Meta     : {$missing_seo_count}\n";
echo "  - Total Products Updated / Optimized : {$updated_count}\n";
echo "=========================================================================\n";

// Save JSON Report
file_put_contents(__DIR__ . '/rankmath_seo_scan_report.json', json_encode(array(
    'site_url' => 'cms.dellstorevn.vn',
    'scanned_at' => date('Y-m-d H:i:s'),
    'total_products' => $total,
    'missing_seo_count' => $missing_seo_count,
    'updated_count' => $updated_count,
    'products' => $log_results
), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
