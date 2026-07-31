<?php
/**
 * Script tối ưu hóa RankMath SEO cho WooCommerce bằng WP-CLI / PHP
 * Dell Store VN - cms.dellstorevn.vn
 */

function clean_product_name($raw_title) {
    $t = trim($raw_title);
    
    // Loại bỏ mã rác cuối chuỗi
    $t = preg_replace('/_\s*[A-Za-z0-9\-]{6,}$/', '', $t);
    $t = preg_replace('/\b1111\b/', '', $t);
    $t = preg_replace('/Hàng NK$/i', '', $t);
    
    // Xử lý nội dung ngoặc đơn
    if (preg_match('/^([^\(]+)\((.+)\)/u', $t, $m)) {
        $base = trim($m[1]);
        $specs_part = trim($m[2]);
        
        $extracted = array();
        if (preg_match('/(Core\s*(?:Ultra\s*)?[i\d]+[\w\-]*|Ryzen\s*\d+|Xeon\s*[\w\-]+)/i', $specs_part, $m_cpu)) {
            $extracted[] = trim($m_cpu[1]);
        }
        if (preg_match('/(\d+\s*GB)/i', $specs_part, $m_ram)) {
            $extracted[] = trim($m_ram[1]);
        }

        $specs_join = implode(' ', $extracted);
        if (!empty($specs_join)) {
            $t = "{$base} {$specs_join}";
        } else {
            $t = $base;
        }
    }

    // Rút gọn bớt từ rập khuôn
    $t = str_replace('Máy tính để bàn đồng bộ', 'Máy tính đồng bộ', $t);
    $t = str_replace('Máy chủ Sever', 'Máy chủ Server', $t);
    $t = str_replace('chuyên đồ họa', '', $t);
    
    return trim(preg_replace('/\s+/', ' ', $t));
}

function generate_perfect_title($raw_title) {
    $clean_name = clean_product_name($raw_title);
    $suffix = " | Dell Store VN";
    
    $full = $clean_name . $suffix;
    
    if (mb_strlen($full) <= 65) {
        return $full;
    }
    
    // Cắt bớt theo ranh giới từ
    $max_clean_len = 65 - mb_strlen($suffix);
    $truncated = mb_substr($clean_name, 0, $max_clean_len);
    
    $last_space = mb_strrpos($truncated, ' ');
    if ($last_space !== false && $last_space > 20) {
        $truncated = mb_substr($truncated, 0, $last_space);
    }
    
    return $truncated . $suffix;
}

function generate_perfect_description($raw_title) {
    $clean_name = clean_product_name($raw_title);
    $subject = $clean_name;

    if (stripos($raw_title, 'Laptop') !== false) {
        $sentences = array(
            "Mua {$subject} chính hãng Dell.",
            "Hiệu năng cao, bảo hành 2 năm, trả góp 0%.",
            "Giao hàng nhanh toàn quốc. Mua ngay tại Dell Store!"
        );
    } elseif (stripos($raw_title, 'Màn hình') !== false) {
        $sentences = array(
            "{$subject} hiển thị sắc nét, màu sắc sống động.",
            "Bảo hành chính hãng tận nơi, tối ưu đồ họa và giải trí.",
            "Đặt mua ngay tại Dell Store!"
        );
    } elseif (stripos($raw_title, 'Máy chủ') !== false || stripos($raw_title, 'Server') !== false) {
        $sentences = array(
            "{$subject} chính hãng Dell.",
            "Cấu hình mạnh mẽ, vận hành 24/7 bền bỉ cho doanh nghiệp.",
            "Bảo hành uy tín. Đặt mua ngay tại Dell Store!"
        );
    } elseif (stripos($raw_title, 'Chuột') !== false || stripos($raw_title, 'Bàn phím') !== false) {
        $sentences = array(
            "{$subject} chính hãng Dell.",
            "Thiết kế công thái học, độ bền cao, phím bấm êm tay.",
            "Bảo hành 1 đổi 1, giá tốt. Đặt mua ngay tại Dell Store!"
        );
    } else {
        $sentences = array(
            "{$subject} chính hãng Dell.",
            "Hiệu năng ổn định, độ bền vượt trội, đáp ứng mọi nhu cầu.",
            "Giao nhanh, bảo hành uy tín. Mua ngay tại Dell Store!"
        );
    }

    $full_desc = implode(' ', $sentences);

    if (mb_strlen($full_desc) <= 160 && mb_strlen($full_desc) >= 130) {
        return $full_desc;
    }

    if (mb_strlen($full_desc) > 160) {
        // Phương án kết hợp câu 1 & 3
        $opt = $sentences[0] . ' ' . $sentences[2];
        if (mb_strlen($opt) <= 160 && mb_strlen($opt) >= 125) {
            return $opt;
        }
    }

    // Rút gọn ngắn gọn
    $short_name = mb_substr($clean_name, 0, 40);
    $last_space = mb_strrpos($short_name, ' ');
    if ($last_space !== false && $last_space > 15) {
        $short_name = mb_substr($short_name, 0, $last_space);
    }

    $final_desc = "{$short_name} chính hãng Dell: Hiệu năng vượt trội, độ bền cao. Giá ưu đãi tốt nhất, bảo hành uy tín. Đặt mua ngay tại Dell Store!";
    
    if (mb_strlen($final_desc) > 160) {
        $final_desc = mb_substr($final_desc, 0, 125) . ". Mua ngay tại Dell Store!";
    }

    return preg_replace('/\s+/', ' ', $final_desc);
}

// Chạy quét toàn bộ sản phẩm WooCommerce
$args = array(
    'post_type'      => 'product',
    'posts_per_page' => -1,
    'post_status'    => array('publish', 'draft'),
);

$products = get_posts($args);

$total_scanned = count($products);
$updated_count = 0;
$results_log = array();

echo "===================================================\n";
echo "  WP-CLI: CẬP NHẬT RANKMATH SEO ĐẠT CHUẨN 100%\n";
echo "  Tổng sản phẩm quét: {$total_scanned}\n";
echo "===================================================\n\n";

foreach ($products as $p) {
    $id = $p->ID;
    
    $new_seo_title = generate_perfect_title($p->post_title);
    $new_seo_desc = generate_perfect_description($p->post_title);
    
    // Cập nhật WordPress Metadata
    update_post_meta($id, 'rank_math_title', $new_seo_title);
    update_post_meta($id, 'rank_math_description', $new_seo_desc);
    
    $updated_count++;
    
    $results_log[] = array(
        'id' => $id,
        'post_title' => $p->post_title,
        'new_rank_math_title' => $new_seo_title,
        'title_length' => mb_strlen($new_seo_title),
        'new_rank_math_description' => $new_seo_desc,
        'desc_length' => mb_strlen($new_seo_desc)
    );

    echo "[ID {$id}] {$p->post_title}\n";
    echo "   -> Title mới ({$results_log[count($results_log)-1]['title_length']} char): {$new_seo_title}\n";
    echo "   -> Desc mới  ({$results_log[count($results_log)-1]['desc_length']} char): {$new_seo_desc}\n\n";
}

echo "===================================================\n";
echo "  KẾT QUẢ CẬP NHẬT TỔNG THỂ RANKMATH SEO\n";
echo "  - Tổng số sản phẩm đã quét       : {$total_scanned}\n";
echo "  - Tổng sản phẩm đã được tối ưu   : {$updated_count}\n";
echo "===================================================\n";

// Xuất file báo cáo JSON
file_put_contents(__DIR__ . '/seo_update_report.json', json_encode(array(
    'total_scanned' => $total_scanned,
    'updated_count' => $updated_count,
    'updated_items' => $results_log
), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
