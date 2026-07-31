<?php
/**
 * Script tối ưu hóa RankMath SEO cho WooCommerce Products
 * Chạy qua WP-CLI: php wp-cli.phar eval-file seo_optimizer.php
 */

if (!defined('ABSPATH') && !defined('WP_CLI')) {
    die('Direct access not permitted.');
}

$products = get_posts([
    'post_type'      => 'product',
    'posts_per_page' => -1,
    'post_status'    => 'publish'
]);

echo "=========================================================\n";
echo "BẮT ĐẦU CHẠY CẬP NHẬT RANKMATH SEO TỰ ĐỘNG CHO 116 SẢN PHẨM\n";
echo "=========================================================\n\n";

$updated_count = 0;
$scanned_count = 0;
$report_summary = [];

foreach ($products as $p) {
    $scanned_count++;
    $post_id   = $p->ID;
    $raw_title = html_entity_decode($p->post_title, ENT_QUOTES, 'UTF-8');
    $raw_desc  = html_entity_decode(strip_tags($p->post_content ?: $p->post_excerpt), ENT_QUOTES, 'UTF-8');
    
    // Clean raw title
    $clean_raw_title = preg_replace('/\s+/', ' ', $raw_title);
    
    // -------------------------------------------------------------
    // EXTRACTION CHÍNH XÁC CÁC THÔNG SỐ KỸ THUẬT
    // -------------------------------------------------------------
    
    // 1. Extraction CPU
    $cpu = '';
    if (preg_match('/(Ultra\s*[579](?:\s*2\d\d\w*)?|Core\s*Ultra\s*[579]|Core\s*[iI]?[3579]-?\d+\w*|Core\s*[357]\s*1\d\d[UW]|Xeon\s*W?\d?-?\d+\w*|Ryzen\s*(?:AI\s*)?[579]\s*\d+\w*)/i', $clean_raw_title, $m)) {
        $cpu = trim($m[1]);
    }
    
    // 2. Extraction Storage (SSD/HDD)
    $storage = '';
    if (preg_match('/\b(2TB|1TB|512GB|256GB|1TSSD|512G|256G)\b/i', $clean_raw_title, $m)) {
        $storage = trim($m[1]);
        if (strtoupper($storage) === '1TSSD') $storage = '1TB SSD';
        elseif (strtoupper($storage) === '1TB' || strtoupper($storage) === '2TB') $storage .= ' SSD';
        elseif (strtoupper($storage) === '512GB' || strtoupper($storage) === '256GB') $storage .= ' SSD';
    }
    
    // 3. Extraction RAM (Không bị nhầm với Storage)
    $ram = '';
    if (preg_match_all('/\b(4GB|8GB|16GB|32GB|64GB|16GD5|8GD5)\b/i', $clean_raw_title, $matches)) {
        foreach ($matches[1] as $r) {
            if (strtoupper($r) !== strtoupper(str_replace(' SSD', '', $storage))) {
                $ram = trim($r);
                if (strtoupper($ram) === '16GD5') $ram = '16GB RAM';
                break;
            }
        }
    }
    
    // 4. Extraction Màn hình / Display
    $screen = '';
    if (preg_match('/(\d+(?:\.\d+)?\s*(?:inch|")|\b14\.0-inch\b|\b15\.6-inch\b|\b16-inch\b)/i', $clean_raw_title, $m)) {
        $screen = trim($m[1]);
    }
    
    $resolution = '';
    if (preg_match('/\b(4K|2K|QHD\+|\bFHD\+\b|\bFHD\b|WUXGA|2\.5K)\b/i', $clean_raw_title, $m)) {
        $resolution = trim($m[1]);
    }
    
    // -------------------------------------------------------------
    // RÚT GỌN TÊN CHÍNH (PRODUCT NAME) CHO CHUẨN SEO
    // -------------------------------------------------------------
    
    // Lấy phần tên trước dấu mở ngoặc hoặc các mã SKU dư thừa
    $name_base = $clean_raw_title;
    if (preg_match('/^([^(]+)/', $clean_raw_title, $m)) {
        $name_base = trim($m[1]);
    }
    
    // Loại bỏ mã SKU / Model trùng lặp phức tạp
    $name_base = preg_replace('/[A-Z0-9_]{5,}\s+[A-Z0-9_]{5,}/i', '', $name_base);
    $name_base = preg_replace('/\s+/', ' ', $name_base);
    
    // Xác định phân loại sản phẩm (Laptop, PC, Server, Monitor, Accessory)
    $is_monitor = (mb_stripos($clean_raw_title, 'Màn hình') !== false);
    $is_server  = (mb_stripos($clean_raw_title, 'Máy chủ') !== false || mb_stripos($clean_raw_title, 'Server') !== false || mb_stripos($clean_raw_title, 'PowerEdge') !== false);
    $is_pc      = (mb_stripos($clean_raw_title, 'Máy tính đồng bộ') !== false || mb_stripos($clean_raw_title, 'Máy tính để bàn') !== false || mb_stripos($clean_raw_title, 'OptiPlex') !== false || mb_stripos($clean_raw_title, 'Precision') !== false);
    $is_acc     = (mb_stripos($clean_raw_title, 'Bàn phím') !== false || mb_stripos($clean_raw_title, 'Chuột') !== false);
    
    // Focus Keyword (Từ khóa chính SEO)
    $focus_keyword = $name_base;
    $focus_keyword = preg_replace('/-(?:PV|PC|PB|DC|DT|S7020|42IN|42OT|42SVR|42PT|CPH|7109|7108)\w+/', '', $focus_keyword);
    $focus_keyword = trim(preg_replace('/\s+/', ' ', $focus_keyword));
    $words = explode(' ', $focus_keyword);
    if (count($words) > 5) {
        $focus_keyword = implode(' ', array_slice($words, 0, 5));
    }
    
    // -------------------------------------------------------------
    // TẠO RANKMATH TITLE CHUẨN SEO (50 - 65 KÝ TỰ)
    // -------------------------------------------------------------
    $seo_title = "";
    if ($is_monitor) {
        $short_mon = str_replace('Màn hình cong Dell', 'Màn hình Dell', $name_base);
        $short_mon = str_replace('Màn hình Dell', 'Màn hình Dell', $short_mon);
        $seo_title = "{$short_mon} | Dell Store VN";
    } elseif ($is_acc) {
        $seo_title = "{$name_base} Chính Hãng | Dell Store VN";
    } else {
        // Laptop / PC / Server
        $short_name = $focus_keyword;
        $specs_tag = "";
        if (!empty($cpu)) {
            $specs_tag = " ({$cpu}";
            if (!empty($ram)) $specs_tag .= "/{$ram}";
            $specs_tag .= ")";
        }
        
        $seo_title = "{$short_name}{$specs_tag} | Dell Store VN";
    }
    
    // Tối ưu độ dài SEO Title <= 65 ký tự
    if (mb_strlen($seo_title) > 65) {
        $seo_title = "{$focus_keyword} | Dell Store VN";
    }
    if (mb_strlen($seo_title) > 65) {
        $seo_title = mb_substr($seo_title, 0, 62) . '...';
    }
    
    // -------------------------------------------------------------
    // TẠO RANKMATH META DESCRIPTION CHUẨN SEO (140 - 160 KÝ TỰ)
    // -------------------------------------------------------------
    $specs_list = [];
    if (!empty($cpu)) $specs_list[] = "Intel/AMD {$cpu}";
    if (!empty($ram)) $specs_list[] = "RAM {$ram}";
    if (!empty($storage)) $specs_list[] = $storage;
    if (!empty($screen)) $specs_list[] = "Màn {$screen}" . ($resolution ? " {$resolution}" : "");
    
    $spec_summary = !empty($specs_list) ? implode(', ', $specs_list) : 'cấu hình chính hãng mạnh mẽ';
    
    if ($is_monitor) {
        $seo_desc = "Mua ngay {$name_base} chính hãng Dell. Hiển thị sắc nét, chuẩn màu chuyên nghiệp. Bảo hành 36 tháng tận nơi, giao hàng toàn quốc. Đặt mua tại Dell Store!";
    } elseif ($is_server) {
        $seo_desc = "Máy chủ {$name_base} chính hãng: {$spec_summary}. Vận hành bền bỉ 24/7, bảo mật tối ưu doanh nghiệp. Giá tốt nhất, bảo hành chính hãng. Mua ngay!";
    } elseif ($is_acc) {
        $seo_desc = "Sở hữu {$name_base} chính hãng Dell. Thiết kế bền đẹp, độ nhạy cao, kết nối ổn định. Hàng có sẵn, bảo hành uy tín, giao hàng nhanh. Mua ngay tại Dell Store!";
    } else {
        $seo_desc = "Mua {$name_base} chính hãng Dell: {$spec_summary}. Hiệu năng cao, thiết kế hiện đại, mượt mà mọi tác vụ. Trả góp 0%, bảo hành uy tín. Đặt mua ngay!";
    }
    
    // Tối ưu độ dài Description (140 - 160 ký tự)
    if (mb_strlen($seo_desc) > 160) {
        $seo_desc = mb_substr($seo_desc, 0, 157) . '...';
    }
    
    // Cập nhật RankMath Post Meta vào WordPress Database
    update_post_meta($post_id, 'rank_math_title', $seo_title);
    update_post_meta($post_id, 'rank_math_description', $seo_desc);
    update_post_meta($post_id, 'rank_math_focus_keyword', $focus_keyword);
    update_post_meta($post_id, 'rank_math_robots', ['index', 'follow']);
    
    $updated_count++;
    
    if ($scanned_count <= 15 || $scanned_count >= 105) {
        echo "✔ [ID {$post_id}] {$focus_keyword}\n";
        echo "   ➜ Title ({mb_strlen($seo_title)} char): {$seo_title}\n";
        echo "   ➜ Desc  ({mb_strlen($seo_desc)} char): {$seo_desc}\n";
        echo "---------------------------------------------------------\n";
    }
}

echo "\n=========================================================\n";
echo "HOÀN THÀNH TỐI ƯU SEO RANKMATH TOÀN BỘ SẢN PHẨM\n";
echo "=========================================================\n";
echo "Tổng sản phẩm đã quét và cập nhật thành công: {$updated_count} / {$scanned_count}\n";
echo "=========================================================\n";
