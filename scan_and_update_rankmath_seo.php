<?php
/**
 * WP-CLI Script: Quét toàn bộ sản phẩm WooCommerce tại cms.dellstorevn.vn,
 * phát hiện các sản phẩm chưa có thẻ RankMath SEO (hoặc buộc tối ưu lại với --force),
 * tự động phân tích tên & cấu hình để tạo thẻ Title (50-65 ký tự) và Description (130-160 ký tự) chuẩn SEO hấp dẫn,
 * sau đó cập nhật trực tiếp vào WordPress Metadata và xuất báo cáo JSON.
 */

if (!defined('ABSPATH') && !defined('WP_CLI')) {
    require_once __DIR__ . '/wp-load.php';
}

$args = isset($args) ? $args : [];
$force = getenv('FORCE_OPTIMIZE') === '1' || in_array('--force', $args) || (isset($_SERVER['argv']) && in_array('--force', $_SERVER['argv']));

function clean_product_name($raw_title) {
    $t = trim($raw_title);
    
    // Loại bỏ mã rác và từ ngữ thừa
    $t = preg_replace('/_\s*[A-Za-z0-9\-]{6,}$/', '', $t);
    $t = preg_replace('/\b1111\b/', '', $t);
    $t = preg_replace('/Hàng NK$/i', '', $t);
    $t = preg_replace('/Máy chủ Sever/i', 'Máy chủ Server', $t);
    $t = preg_replace('/Máy tính chủ/i', 'Máy chủ', $t);
    $t = preg_replace('/Máy tính để bàn đồng bộ/i', 'Máy tính đồng bộ', $t);
    $t = preg_replace('/Máy tính để bàn/i', 'Máy tính đồng bộ', $t);

    return trim(preg_replace('/\s+/', ' ', $t));
}

function get_short_base_name($raw_title) {
    $clean = clean_product_name($raw_title);
    // Loại bỏ ngoặc đơn và thông số cắt ngang bởi /
    $base = preg_replace('/\s*[\(\/].*$/u', '', $clean);
    return trim($base);
}

function generate_seo_title($raw_title) {
    $t = clean_product_name($raw_title);
    $suffix = " | Dell Store VN";
    
    $full = $t . $suffix;
    if (mb_strlen($full) <= 65) {
        return $full;
    }

    // Nếu tiêu đề quá dài, sử dụng short base name
    $base = get_short_base_name($raw_title);
    $full_base = $base . $suffix;
    if (mb_strlen($full_base) <= 65) {
        return $full_base;
    }
    
    // Nếu vẫn quá 65 ký tự, cắt ngắn theo ranh giới từ
    $max_len = 65 - mb_strlen($suffix);
    $truncated = mb_substr($base, 0, $max_len);
    $last_space = mb_strrpos($truncated, ' ');
    if ($last_space !== false && $last_space > 20) {
        $truncated = mb_substr($truncated, 0, $last_space);
    }
    
    return trim($truncated) . $suffix;
}

function generate_seo_description($raw_title, $content = '') {
    $clean = clean_product_name($raw_title);
    $short_name = get_short_base_name($raw_title);
    
    $cta = " Mua ngay tại Dell Store VN!";
    $max_desc_len = 160;

    if (stripos($clean, 'Laptop') !== false) {
        $prefix = "{$short_name} chính hãng Dell: Hiệu năng mạnh mẽ, thiết kế sang trọng, bảo hành 12-24 tháng.";
    } elseif (stripos($clean, 'Màn hình') !== false) {
        $prefix = "Màn hình {$short_name} chính hãng Dell: Hiển thị sắc nét, màu sắc đồ họa chuẩn, bảo hành chính hãng.";
    } elseif (stripos($clean, 'Máy chủ') !== false || stripos($clean, 'Server') !== false) {
        $prefix = "{$short_name} chính hãng Dell: Vận hành 24/7 bền bỉ, cấu hình mạnh mẽ, bảo hành tận nơi.";
    } elseif (stripos($clean, 'Bàn phím') !== false || stripos($clean, 'Chuột') !== false) {
        $prefix = "{$short_name} chính hãng Dell: Thiết kế công thái học, phím êm, độ bền cao, bảo hành 1 đổi 1.";
    } else {
        $prefix = "{$short_name} chính hãng Dell: Cấu hình ổn định, đáp ứng tốt công việc, bảo hành 12-24 tháng.";
    }

    $full_desc = $prefix . $cta;
    
    if (mb_strlen($full_desc) <= $max_desc_len) {
        return $full_desc;
    }

    // Nếu vượt quá 160 ký tự, rút gọn prefix tại ranh giới câu hoặc dấu phẩy gần nhất
    $max_prefix_len = $max_desc_len - mb_strlen($cta);
    $truncated_prefix = mb_substr($prefix, 0, $max_prefix_len);
    
    // Tìm vị trí dấu phẩy hoặc dấu chấm cuối cùng
    $last_punct = max(mb_strrpos($truncated_prefix, ','), mb_strrpos($truncated_prefix, '.'));
    if ($last_punct !== false && $last_punct > 30) {
        $truncated_prefix = mb_substr($truncated_prefix, 0, $last_punct);
    } else {
        $last_space = mb_strrpos($truncated_prefix, ' ');
        if ($last_space !== false && $last_space > 30) {
            $truncated_prefix = mb_substr($truncated_prefix, 0, $last_space);
        }
    }
    
    $truncated_prefix = rtrim($truncated_prefix, ' ,.-:;');
    if (!preg_match('/[\.\!\?]$/u', $truncated_prefix)) {
        $truncated_prefix .= '.';
    }

    return $truncated_prefix . $cta;
}

function generate_focus_keyword($raw_title) {
    return get_short_base_name($raw_title);
}

// 1. Quét toàn bộ sản phẩm WooCommerce trên hệ thống
$args = array(
    'post_type'      => 'product',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
);

$products = get_posts($args);
$total_scanned = count($products);
$missing_products = array();
$updated_products = array();
$audit_list = array();

// 2. Kiểm tra & Tối ưu các thẻ RankMath SEO
foreach ($products as $p) {
    $id = $p->ID;
    $rank_title = get_post_meta($id, 'rank_math_title', true);
    $rank_desc = get_post_meta($id, 'rank_math_description', true);
    $rank_kw = get_post_meta($id, 'rank_math_focus_keyword', true);

    $is_missing = empty(trim($rank_title)) || empty(trim($rank_desc));

    if ($is_missing || $force) {
        if ($is_missing) {
            $missing_products[] = array(
                'id' => $id,
                'title' => $p->post_title
            );
        }

        // 3. Phân tích tên & tạo thẻ SEO chuẩn
        $new_title = generate_seo_title($p->post_title);
        $new_desc = generate_seo_description($p->post_title, $p->post_content);
        $new_kw = generate_focus_keyword($p->post_title);

        // 4. Cập nhật vào WordPress Metadata
        update_post_meta($id, 'rank_math_title', $new_title);
        update_post_meta($id, 'rank_math_description', $new_desc);
        update_post_meta($id, 'rank_math_focus_keyword', $new_kw);

        $updated_products[] = array(
            'id' => $id,
            'product_name' => $p->post_title,
            'rank_math_title' => $new_title,
            'title_length' => mb_strlen($new_title),
            'rank_math_description' => $new_desc,
            'desc_length' => mb_strlen($new_desc),
            'rank_math_focus_keyword' => $new_kw,
            'status' => $is_missing ? 'MỚI TẠO' : 'CẬP NHẬT'
        );
    }

    $audit_list[] = array(
        'id' => $id,
        'name' => $p->post_title,
        'seo_title' => !empty($rank_title) ? $rank_title : generate_seo_title($p->post_title),
        'title_len' => mb_strlen(!empty($rank_title) ? $rank_title : generate_seo_title($p->post_title)),
        'seo_desc' => !empty($rank_desc) ? $rank_desc : generate_seo_description($p->post_title),
        'desc_len' => mb_strlen(!empty($rank_desc) ? $rank_desc : generate_seo_description($p->post_title)),
        'focus_kw' => !empty($rank_kw) ? $rank_kw : generate_focus_keyword($p->post_title),
        'has_seo' => !$is_missing
    );
}

// 5. Báo cáo kết quả
echo "========================================================================\n";
echo "           BÁO CÁO WP-CLI QUÉT VÀ TỐI ƯU RANKMATH SEO SẢN PHẨM          \n";
echo "========================================================================\n";
echo "Hệ thống: cms.dellstorevn.vn\n";
echo "Thời gian thực thi            : " . date('Y-m-d H:i:s') . "\n";
echo "Tổng số sản phẩm đã quét       : {$total_scanned}\n";
echo "Số sản phẩm thiếu thẻ SEO     : " . count($missing_products) . "\n";
echo "Số sản phẩm đã được xử lý     : " . count($updated_products) . "\n";
echo "Số sản phẩm đạt chuẩn SEO     : " . ($total_scanned - count($missing_products)) . "\n";
echo "========================================================================\n\n";

if (!empty($updated_products)) {
    echo "--- CHI TIẾT SẢN PHẨM ĐÃ CẬP NHẬT THẺ SEO ---\n\n";
    foreach (array_slice($updated_products, 0, 10) as $idx => $item) {
        $no = $idx + 1;
        echo "[#{$no}] ID: {$item['id']} - {$item['product_name']}\n";
        echo "   + Trạng thái    : {$item['status']}\n";
        echo "   + Title SEO     ({$item['title_length']} chars): {$item['rank_math_title']}\n";
        echo "   + Desc SEO      ({$item['desc_length']} chars): {$item['rank_math_description']}\n";
        echo "   + Focus Keyword : {$item['rank_math_focus_keyword']}\n\n";
    }
} else {
    echo "Tất cả {$total_scanned} sản phẩm trên hệ thống đã có thẻ RankMath SEO đầy đủ và đạt chuẩn SEO 2026!\n\n";
    echo "--- MẪU 5 SẢN PHẨM TRÊN HỆ THỐNG ĐÃ CÓ RANKMATH SEO ---\n\n";
    foreach (array_slice($audit_list, 0, 5) as $idx => $item) {
        $no = $idx + 1;
        echo "[#{$no}] ID: {$item['id']} - {$item['name']}\n";
        echo "   + RankMath Title ({$item['title_len']} chars): {$item['seo_title']}\n";
        echo "   + RankMath Desc  ({$item['desc_len']} chars): {$item['seo_desc']}\n";
        echo "   + Focus Keyword  : {$item['focus_kw']}\n\n";
    }
}

// Export JSON report
$report = array(
    'scanned_at' => date('Y-m-d H:i:s'),
    'domain' => 'cms.dellstorevn.vn',
    'total_scanned' => $total_scanned,
    'total_missing' => count($missing_products),
    'total_updated' => count($updated_products),
    'audit_sample' => array_slice($audit_list, 0, 20),
    'updated_details' => $updated_products
);

file_put_contents(__DIR__ . '/rankmath_seo_scan_report.json', json_encode($report, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
