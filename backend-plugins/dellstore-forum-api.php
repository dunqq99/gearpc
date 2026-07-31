<?php
/**
 * Plugin Name: DellStore Forum API
 * Description: Khởi tạo chức năng diễn đàn (Forum CPT, REST API Đăng ký, Cấp quyền)
 * Version: 1.0
 */

if (!defined('ABSPATH')) {
    exit;
}

// 1. Tạo Custom Post Type 'forum' và Taxonomy 'forum_category'
add_action('init', 'dellstore_register_forum_cpt');
function dellstore_register_forum_cpt() {
    $labels = [
        'name'               => 'Diễn đàn',
        'singular_name'      => 'Chủ đề',
        'menu_name'          => 'Diễn đàn',
        'name_admin_bar'     => 'Chủ đề Diễn đàn',
        'add_new'            => 'Thêm chủ đề mới',
        'add_new_item'       => 'Thêm chủ đề diễn đàn mới',
        'new_item'           => 'Chủ đề mới',
        'edit_item'          => 'Sửa chủ đề',
        'view_item'          => 'Xem chủ đề',
        'all_items'          => 'Tất cả chủ đề',
        'search_items'       => 'Tìm kiếm chủ đề',
        'not_found'          => 'Không tìm thấy chủ đề nào.',
    ];

    $args = [
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => ['slug' => 'forum'],
        'capability_type'    => ['forum_topic', 'forum_topics'],
        'map_meta_cap'       => true,
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => null,
        'menu_icon'          => 'dashicons-format-chat',
        'supports'           => ['title', 'editor', 'author', 'comments'],
        'show_in_rest'       => true, // Kích hoạt REST API (Gutenberg/Headless)
        'rest_base'          => 'forums',
    ];

    register_post_type('forum', $args);

    // Register Taxonomy
    $tax_labels = [
        'name'              => 'Chuyên mục Diễn đàn',
        'singular_name'     => 'Chuyên mục',
        'search_items'      => 'Tìm chuyên mục',
        'all_items'         => 'Tất cả chuyên mục',
        'edit_item'         => 'Sửa chuyên mục',
        'update_item'       => 'Cập nhật chuyên mục',
        'add_new_item'      => 'Thêm chuyên mục mới',
        'new_item_name'     => 'Tên chuyên mục mới',
        'menu_name'         => 'Chuyên mục',
    ];

    $tax_args = [
        'hierarchical'      => true,
        'labels'            => $tax_labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => ['slug' => 'forum-category'],
        'show_in_rest'      => true,
        'rest_base'         => 'forum-categories',
    ];

    register_taxonomy('forum_category', ['forum'], $tax_args);
}

// 2. Cấp quyền cho Subscriber đăng bài vào Forum
add_action('admin_init', 'dellstore_add_forum_caps_to_subscriber');
function dellstore_add_forum_caps_to_subscriber() {
    $role = get_role('subscriber');
    if ($role) {
        $role->add_cap('read');
        $role->add_cap('edit_forum_topics');
        $role->add_cap('publish_forum_topics');
        $role->add_cap('upload_files');
    }
}

// 3. API Đăng ký Tài khoản (/wp-json/dellstore/v1/register)
add_action('rest_api_init', function () {
    register_rest_route('dellstore/v1', '/register', [
        'methods'  => 'POST',
        'callback' => 'dellstore_register_user_api',
        'permission_callback' => '__return_true', // Public endpoint
    ]);
});

function dellstore_register_user_api($request) {
    $params = $request->get_json_params();
    if (empty($params)) {
        $params = $request->get_body_params();
    }

    $username = sanitize_user($params['username'] ?? '');
    $email    = sanitize_email($params['email'] ?? '');
    $password = $params['password'] ?? '';

    if (empty($username) || empty($email) || empty($password)) {
        return new WP_Error('missing_fields', 'Vui lòng nhập đủ thông tin', ['status' => 400]);
    }

    if (username_exists($username)) {
        return new WP_Error('username_exists', 'Tên đăng nhập đã tồn tại', ['status' => 400]);
    }

    if (email_exists($email)) {
        return new WP_Error('email_exists', 'Email đã được sử dụng', ['status' => 400]);
    }

    $user_id = wp_create_user($username, $password, $email);

    if (is_wp_error($user_id)) {
        return $user_id;
    }

    // Gán role
    $user = new WP_User($user_id);
    $user->set_role('subscriber');

    return rest_ensure_response([
        'code'    => 'success',
        'message' => 'Đăng ký thành công',
        'data'    => ['user_id' => $user_id]
    ]);
}
