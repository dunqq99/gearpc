<?php
/**
 * Plugin Name: DellStore Auto Sideload External Images
 * Description: Tự động tải hình ảnh từ link ngoài về thư viện Media khi lưu bài viết hoặc cào bài.
 * Version: 1.0
 * Author: Admin
 */

if (!defined('ABSPATH')) {
    exit;
}

add_filter('wp_insert_post_data', 'dellstore_auto_sideload_images', 10, 2);

function dellstore_auto_sideload_images($data, $postarr) {
    // Chỉ chạy với bài viết hoặc sản phẩm
    if (!in_array($data['post_type'], ['post', 'product'])) {
        return $data;
    }

    $content = $data['post_content'];
    
    // Tìm tất cả các thẻ img
    if (preg_match_all('/<img[^>]+src=[\'"]([^\'"]+)[\'"][^>]*>/i', $content, $matches)) {
        
        $site_url = get_site_url();
        
        // Thêm thư viện cần thiết của WP để tải ảnh
        require_once(ABSPATH . 'wp-admin/includes/media.php');
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        require_once(ABSPATH . 'wp-admin/includes/image.php');
        
        foreach ($matches[1] as $img_url) {
            // Bỏ qua nếu ảnh đã nằm trên server của mình (chứa domain cms.dellstorevn.vn)
            if (strpos($img_url, $site_url) !== false) {
                continue;
            }
            
            // Bỏ qua ảnh base64
            if (strpos($img_url, 'data:image') === 0) {
                continue;
            }
            
            // Bỏ qua nếu url không hợp lệ
            if (!filter_var($img_url, FILTER_VALIDATE_URL)) {
                continue;
            }

            // Tải ảnh về Media Library và lấy url mới
            $post_id = isset($postarr['ID']) ? $postarr['ID'] : 0;
            $new_img_url = media_sideload_image($img_url, $post_id, null, 'src');

            // Nếu tải thành công và không bị lỗi
            if (!is_wp_error($new_img_url)) {
                // Thay thế url ảnh cũ bằng url ảnh mới trong nội dung bài viết
                $content = str_replace($img_url, $new_img_url, $content);
            }
        }
        
        $data['post_content'] = $content;
    }

    return $data;
}
