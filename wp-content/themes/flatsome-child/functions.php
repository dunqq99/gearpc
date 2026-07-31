<?php
/**
 * Dellstore Child Theme — functions.php
 * E-commerce bán sản phẩm Dell, giao diện tham khảo GearVN.com
 */

// ============================================================
// 1. THEME SETUP
// ============================================================

function dellstore_setup() {
    load_child_theme_textdomain( 'flatsome-child', get_stylesheet_directory() . '/languages' );
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'dellstore_setup' );

// Register Custom Post Type for Forum Thread to fix map_meta_cap notice
function dellstore_register_post_types() {
    register_post_type( 'forum_thread', array(
        'labels' => array(
            'name'          => 'Thảo luận',
            'singular_name' => 'Thảo luận',
        ),
        'public'      => true,
        'has_archive' => true,
        'supports'    => array( 'title', 'editor', 'comments', 'author', 'custom-fields' ),
    ) );
}
add_action( 'init', 'dellstore_register_post_types' );

// ============================================================
// 2. NAVIGATION MENUS
// ============================================================

function dellstore_register_menus() {
    register_nav_menus( array(
        'primary'    => 'Menu chính (Mega Menu)',
        'top-bar'    => 'Menu Top Bar',
        'footer-col1' => 'Footer — Cột 1',
        'footer-col2' => 'Footer — Cột 2',
        'footer-col3' => 'Footer — Cột 3',
    ) );
}
add_action( 'after_setup_theme', 'dellstore_register_menus' );

// ============================================================
// 3. ENQUEUE SCRIPTS & STYLES
// ============================================================

function dellstore_enqueue_assets() {
    // Parent theme styles (Flatsome)
    wp_enqueue_style(
        'flatsome-parent',
        get_template_directory_uri() . '/style.css'
    );

    // Child theme style
    wp_enqueue_style(
        'dellstore-style',
        get_stylesheet_uri(),
        array( 'flatsome-parent' ),
        filemtime( get_stylesheet_directory() . '/style.css' )
    );

    // Google Fonts
    wp_enqueue_style(
        'dellstore-fonts',
        'https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    // Main JS
    wp_enqueue_script(
        'dellstore-main',
        get_stylesheet_directory_uri() . '/assets/js/dellstore.js',
        array( 'jquery' ),
        filemtime( get_stylesheet_directory() . '/assets/js/dellstore.js' ),
        true
    );

    // Pass AJAX URL + nonce to JS
    wp_localize_script( 'dellstore-main', 'DellstoreAjax', array(
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'dellstore_nonce' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'dellstore_enqueue_assets' );

// ============================================================
// 4. WOOCOMMERCE CONFIG
// ============================================================

// VND currency
add_filter( 'woocommerce_currency', function() { return 'VND'; } );
add_filter( 'woocommerce_currency_symbol', function( $symbol, $currency ) {
    return $currency === 'VND' ? '₫' : $symbol;
}, 10, 2 );

// Price format: 25.990.000 ₫ (no decimals)
add_filter( 'woocommerce_price_num_decimals', '__return_zero' );

// Disable WooCommerce default styles (Flatsome handles them)
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

// Remove breadcrumb WooCommerce default (ta custom lại)
add_action( 'init', function() {
    remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
} );

// ============================================================
// 5. FLATSOME INTEGRATION — Search & Header hooks
// ============================================================

// Đảm bảo search Flatsome tìm kiếm sản phẩm WooCommerce
add_filter( 'get_search_form', function( $form ) {
    if ( function_exists( 'wc_get_page_permalink' ) ) {
        $form = str_replace( '</form>', '<input type="hidden" name="post_type" value="product"></form>', $form );
    }
    return $form;
} );

// Tạo navigation menu Dellstore nếu chưa có (chạy 1 lần)
function dellstore_setup_nav_menu() {
    if ( get_option( 'dellstore_menu_created' ) ) return;

    $menu_name = 'Dellstore Menu';
    $menu_id   = wp_create_nav_menu( $menu_name );
    if ( is_wp_error( $menu_id ) ) return;

    $items = array(
        array( 'title' => 'Laptop Dell',  'url' => home_url('/product-category/laptop-dell/'),   'parent' => 0 ),
        array( 'title' => 'PC Dell',      'url' => home_url('/product-category/pc-dell/'),        'parent' => 0 ),
        array( 'title' => 'Màn hình',     'url' => home_url('/product-category/man-hinh-dell/'), 'parent' => 0 ),
        array( 'title' => 'Phụ kiện',    'url' => home_url('/product-category/phu-kien-dell/'), 'parent' => 0 ),
        array( 'title' => 'Khuyến mãi',  'url' => home_url('/khuyen-mai/'),                      'parent' => 0 ),
        array( 'title' => 'Tin tức',      'url' => home_url('/blog/'),                            'parent' => 0 ),
    );

    $created_ids = array();
    foreach ( $items as $item ) {
        $id = wp_update_nav_menu_item( $menu_id, 0, array(
            'menu-item-title'  => $item['title'],
            'menu-item-url'    => $item['url'],
            'menu-item-status' => 'publish',
        ) );
        $created_ids[] = $id;
    }

    // Gán menu vào vị trí 'primary' của Flatsome
    $locations = get_theme_mod( 'nav_menu_locations' );
    $locations['primary'] = $menu_id;
    set_theme_mod( 'nav_menu_locations', $locations );

    update_option( 'dellstore_menu_created', true );
}
add_action( 'after_setup_theme', 'dellstore_setup_nav_menu', 20 );

// ============================================================
// 7. AJAX: CẬP NHẬT GIỎ HÀNG HEADER
// ============================================================

function dellstore_update_cart_count() {
    wp_send_json_success( array(
        'count' => WC()->cart->get_cart_contents_count(),
    ) );
}
add_action( 'wp_ajax_dellstore_cart_count', 'dellstore_update_cart_count' );
add_action( 'wp_ajax_nopriv_dellstore_cart_count', 'dellstore_update_cart_count' );

// ============================================================
// 8. AJAX: LỌC SẢN PHẨM (Product Filter)
// ============================================================

function dellstore_filter_products() {
    check_ajax_referer( 'dellstore_nonce', 'nonce' );

    $category  = isset( $_POST['category'] ) ? sanitize_text_field( $_POST['category'] ) : '';
    $min_price = isset( $_POST['min_price'] ) ? absint( $_POST['min_price'] ) : 0;
    $max_price = isset( $_POST['max_price'] ) ? absint( $_POST['max_price'] ) : 999999999;
    $cpu       = isset( $_POST['cpu'] ) ? array_map( 'sanitize_text_field', (array) $_POST['cpu'] ) : array();
    $ram       = isset( $_POST['ram'] ) ? array_map( 'sanitize_text_field', (array) $_POST['ram'] ) : array();
    $storage   = isset( $_POST['storage'] ) ? array_map( 'sanitize_text_field', (array) $_POST['storage'] ) : array();
    $orderby   = isset( $_POST['orderby'] ) ? sanitize_text_field( $_POST['orderby'] ) : 'popularity';
    $paged     = isset( $_POST['paged'] ) ? absint( $_POST['paged'] ) : 1;

    $args = array(
        'status'         => 'publish',
        'limit'          => 12,
        'page'           => $paged,
        'category'       => $category ? array( $category ) : array(),
        'price_range'    => array( $min_price, $max_price ),
    );

    // Orderby
    switch ( $orderby ) {
        case 'price_asc':
            $args['orderby'] = 'price';
            $args['order']   = 'ASC';
            break;
        case 'price_desc':
            $args['orderby'] = 'price';
            $args['order']   = 'DESC';
            break;
        case 'latest':
            $args['orderby'] = 'date';
            $args['order']   = 'DESC';
            break;
        default:
            $args['orderby'] = 'popularity';
            $args['order']   = 'DESC';
    }

    // Tax query for attributes
    $tax_query = array( 'relation' => 'AND' );
    if ( ! empty( $cpu ) ) {
        $tax_query[] = array(
            'taxonomy' => 'pa_cpu',
            'field'    => 'slug',
            'terms'    => $cpu,
        );
    }
    if ( ! empty( $ram ) ) {
        $tax_query[] = array(
            'taxonomy' => 'pa_ram',
            'field'    => 'slug',
            'terms'    => $ram,
        );
    }
    if ( ! empty( $storage ) ) {
        $tax_query[] = array(
            'taxonomy' => 'pa_o-cung',
            'field'    => 'slug',
            'terms'    => $storage,
        );
    }

    // WP_Query approach for more control
    $meta_query = array(
        'relation' => 'AND',
        array(
            'key'     => '_price',
            'value'   => array( $min_price, $max_price ),
            'compare' => 'BETWEEN',
            'type'    => 'NUMERIC',
        ),
    );

    $query_args = array(
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => 12,
        'paged'          => $paged,
        'meta_query'     => $meta_query,
    );

    if ( ! empty( $category ) ) {
        $query_args['tax_query'][] = array(
            'taxonomy' => 'product_cat',
            'field'    => 'slug',
            'terms'    => $category,
            'operator' => 'IN',
        );
    }
    if ( count( $tax_query ) > 1 ) {
        $query_args['tax_query'] = array_merge(
            isset( $query_args['tax_query'] ) ? $query_args['tax_query'] : array( 'relation' => 'AND' ),
            $tax_query
        );
    }

    switch ( $orderby ) {
        case 'price_asc':
            $query_args['orderby']  = 'meta_value_num';
            $query_args['meta_key'] = '_price';
            $query_args['order']    = 'ASC';
            break;
        case 'price_desc':
            $query_args['orderby']  = 'meta_value_num';
            $query_args['meta_key'] = '_price';
            $query_args['order']    = 'DESC';
            break;
        case 'latest':
            $query_args['orderby'] = 'date';
            $query_args['order']   = 'DESC';
            break;
        default:
            $query_args['orderby']  = 'meta_value_num';
            $query_args['meta_key'] = 'total_sales';
            $query_args['order']    = 'DESC';
    }

    $query = new WP_Query( $query_args );

    ob_start();
    if ( $query->have_posts() ) {
        echo '<div class="ds-products-grid">';
        while ( $query->have_posts() ) {
            $query->the_post();
            global $product;
            $product = wc_get_product( get_the_ID() );
            get_template_part( 'woocommerce/content', 'product-card' );
        }
        echo '</div>';
    } else {
        echo '<div class="ds-no-products"><p>Không tìm thấy sản phẩm phù hợp với bộ lọc đã chọn.</p></div>';
    }
    wp_reset_postdata();

    $html = ob_get_clean();

    wp_send_json_success( array(
        'html'        => $html,
        'found_posts' => $query->found_posts,
        'max_pages'   => $query->max_num_pages,
    ) );
}
add_action( 'wp_ajax_dellstore_filter_products', 'dellstore_filter_products' );
add_action( 'wp_ajax_nopriv_dellstore_filter_products', 'dellstore_filter_products' );

// ============================================================
// 9. HELPER: LẤY SẢN PHẨM THEO DANH MỤC (dùng trong front-page)
// ============================================================

function dellstore_get_products( $category_slug, $limit = 10, $orderby = 'popularity' ) {
    $args = array(
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => $limit,
        'tax_query'      => array(
            array(
                'taxonomy' => 'product_cat',
                'field'    => 'slug',
                'terms'    => $category_slug,
            ),
        ),
    );

    if ( $orderby === 'popularity' ) {
        $args['orderby']  = 'meta_value_num';
        $args['meta_key'] = 'total_sales';
    } elseif ( $orderby === 'date' ) {
        $args['orderby'] = 'date';
        $args['order']   = 'DESC';
    } elseif ( $orderby === 'price_asc' ) {
        $args['orderby']  = 'meta_value_num';
        $args['meta_key'] = '_price';
        $args['order']    = 'ASC';
    }

    return new WP_Query( $args );
}

// ============================================================
// 10. HELPER: RENDER PRODUCT CARD (GearVN style — spec chips + rating)
// ============================================================

function dellstore_render_product_card( $product_id = null ) {
    global $product;
    if ( $product_id ) {
        $product = wc_get_product( $product_id );
    }
    if ( ! $product ) return;

    $id           = $product->get_id();
    $name         = $product->get_name();
    $permalink    = get_permalink( $id );
    $price        = $product->get_price();
    $regular      = $product->get_regular_price();
    $sale         = $product->get_sale_price();
    $img          = get_the_post_thumbnail_url( $id, 'woocommerce_thumbnail' );
    $img          = $img ?: wc_placeholder_img_src();
    $in_stock     = $product->is_in_stock();
    $discount_pct = ( $regular && $sale && (float) $regular > 0 )
        ? round( ( ( (float)$regular - (float)$sale ) / (float)$regular ) * 100 )
        : 0;

    // Spec chips từ WooCommerce attributes
    $spec_map = array(
        'pa_cpu'    => '⚙',
        'pa_gpu'    => '▣',
        'pa_ram'    => '▤',
        'pa_o-cung' => '▦',
    );
    $spec_chips = array();
    foreach ( $spec_map as $tax => $icon ) {
        $terms = wc_get_product_terms( $id, $tax, array( 'fields' => 'names' ) );
        if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
            $spec_chips[] = array( 'icon' => $icon, 'val' => $terms[0] );
        }
    }

    // Rating
    $avg_rating   = $product->get_average_rating();
    $rating_count = $product->get_rating_count();
    ?>
    <div class="ds-product-card" data-product-id="<?php echo esc_attr( $id ); ?>">
        <a href="<?php echo esc_url( $permalink ); ?>" class="ds-card-img-wrap">
            <?php if ( ! $in_stock ) : ?>
                <span class="ds-badge-soldout">Hết hàng</span>
            <?php endif; ?>
            <img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy" class="ds-card-img">
        </a>

        <div class="ds-card-body">
            <a href="<?php echo esc_url( $permalink ); ?>" class="ds-card-name"><?php echo esc_html( $name ); ?></a>

            <?php if ( ! empty( $spec_chips ) ) : ?>
            <div class="ds-spec-chips">
                <?php foreach ( $spec_chips as $chip ) : ?>
                    <span class="ds-spec-chip"><?php echo $chip['icon'] . ' ' . esc_html( $chip['val'] ); ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div class="ds-card-pricing">
                <?php if ( $discount_pct > 0 ) : ?>
                    <div class="ds-price-old"><?php echo number_format( (float)$regular, 0, ',', '.' ); ?>₫</div>
                    <div class="ds-price-row">
                        <span class="ds-price-new"><?php echo number_format( (float)$sale, 0, ',', '.' ); ?>₫</span>
                        <span class="ds-badge-disc">-<?php echo $discount_pct; ?>%</span>
                    </div>
                <?php else : ?>
                    <div class="ds-price-row">
                        <span class="ds-price-new"><?php echo number_format( (float)$price, 0, ',', '.' ); ?>₫</span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="ds-card-rating">
                <span class="ds-rating-val"><?php echo number_format( (float)$avg_rating, 1 ); ?></span>
                <span class="ds-rating-star">★</span>
                <span class="ds-rating-count">(<?php echo $rating_count; ?> đánh giá)</span>
            </div>
        </div>
    </div>
    <?php
}

// ============================================================
// 10b. HELPER: RENDER SECTION HEADER với tabs (GearVN style)
// ============================================================

function dellstore_section_header( $title, $badge = '', $tabs = array(), $see_all_url = '' ) {
    ?>
    <div class="ds-section-head">
        <div class="ds-section-head-left">
            <h2 class="ds-section-title"><?php echo esc_html( $title ); ?></h2>
            <?php if ( $badge ) : ?>
                <span class="ds-section-badge"><?php echo $badge; ?></span>
            <?php endif; ?>
        </div>
        <?php if ( ! empty( $tabs ) || $see_all_url ) : ?>
        <nav class="ds-section-tabs" aria-label="Lọc <?php echo esc_attr($title); ?>">
            <?php foreach ( $tabs as $tab ) : ?>
                <a href="<?php echo esc_url( $tab['url'] ); ?>" class="ds-sec-tab"><?php echo esc_html( $tab['label'] ); ?></a>
            <?php endforeach; ?>
            <?php if ( $see_all_url ) : ?>
                <a href="<?php echo esc_url( $see_all_url ); ?>" class="ds-sec-see-all">Xem tất cả</a>
            <?php endif; ?>
        </nav>
        <?php endif; ?>
    </div>
    <?php
}

// ============================================================
// 11. DISABLE ADMIN BAR for non-admins
// ============================================================

function dellstore_admin_bar() {
    if ( ! current_user_can( 'manage_options' ) ) {
        show_admin_bar( false );
    }
}
add_action( 'after_setup_theme', 'dellstore_admin_bar' );

// ============================================================
// 12. WOOCOMMERCE: TẠO TRANG CẦN THIẾT SAU KHI ACTIVATE
// ============================================================

function dellstore_create_wc_pages() {
    if ( ! function_exists( 'wc_get_page_id' ) ) return;

    $pages = array(
        'shop'      => array( 'title' => 'Cửa hàng', 'slug' => 'cua-hang' ),
        'cart'      => array( 'title' => 'Giỏ hàng', 'slug' => 'gio-hang' ),
        'checkout'  => array( 'title' => 'Thanh toán', 'slug' => 'thanh-toan' ),
        'myaccount' => array( 'title' => 'Tài khoản', 'slug' => 'tai-khoan' ),
    );

    foreach ( $pages as $key => $page ) {
        if ( wc_get_page_id( $key ) <= 0 ) {
            $page_id = wp_insert_post( array(
                'post_title'   => $page['title'],
                'post_name'    => $page['slug'],
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => '',
            ) );
            if ( $page_id && ! is_wp_error( $page_id ) ) {
                update_option( 'woocommerce_' . $key . '_page_id', $page_id );
            }
        }
    }
}
add_action( 'init', 'dellstore_create_wc_pages' );

// ============================================================
// 13. WOOCOMMERCE: SINGLE PRODUCT CUSTOMIZATIONS
// ============================================================

// Thêm bảng thông số kỹ thuật sau phần mô tả sản phẩm
function dellstore_product_specs_tab( $tabs ) {
    $tabs['specs'] = array(
        'title'    => 'Thông số kỹ thuật',
        'priority' => 20,
        'callback' => 'dellstore_product_specs_content',
    );
    return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'dellstore_product_specs_tab' );

function dellstore_product_specs_content() {
    global $product;
    $attributes = $product->get_attributes();
    if ( empty( $attributes ) ) {
        echo '<p>Chưa có thông tin thông số kỹ thuật.</p>';
        return;
    }
    echo '<table class="ds-specs-table">';
    echo '<tbody>';
    foreach ( $attributes as $attribute ) {
        $name = wc_attribute_label( $attribute->get_name() );
        $values = array();
        if ( $attribute->is_taxonomy() ) {
            $terms = get_the_terms( $product->get_id(), $attribute->get_name() );
            if ( $terms ) {
                $values = wp_list_pluck( $terms, 'name' );
            }
        } else {
            $values = $attribute->get_options();
        }
        echo '<tr>';
        echo '<th>' . esc_html( $name ) . '</th>';
        echo '<td>' . esc_html( implode( ', ', $values ) ) . '</td>';
        echo '</tr>';
    }
    echo '</tbody></table>';
}

// Chính sách dưới nút thêm giỏ hàng
function dellstore_product_policies() {
    echo '<div class="ds-product-policies">
        <div class="ds-policy-item">
            <span class="ds-policy-icon">🛡️</span>
            <div><strong>Bảo hành chính hãng</strong><br><small>12 – 24 tháng Dell</small></div>
        </div>
        <div class="ds-policy-item">
            <span class="ds-policy-icon">🚚</span>
            <div><strong>Giao hàng toàn quốc</strong><br><small>Nhanh 2H nội thành HCM</small></div>
        </div>
        <div class="ds-policy-item">
            <span class="ds-policy-icon">↩️</span>
            <div><strong>Đổi trả 30 ngày</strong><br><small>Lỗi 1 đổi 1 trong 12T</small></div>
        </div>
        <div class="ds-policy-item">
            <span class="ds-policy-icon">💳</span>
            <div><strong>Trả góp 0%</strong><br><small>Visa, MasterCard, các NH</small></div>
        </div>
    </div>';
}
add_action( 'woocommerce_after_add_to_cart_button', 'dellstore_product_policies' );

// ============================================================
// 14. WOOCOMMERCE: FLASH SALE QUERY
// ============================================================

function dellstore_get_flash_sale_products( $limit = 8 ) {
    return new WP_Query( array(
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => $limit,
        'meta_query'     => array(
            'relation' => 'AND',
            array(
                'key'     => '_sale_price',
                'value'   => '',
                'compare' => '!=',
            ),
            array(
                'key'     => '_sale_price',
                'compare' => 'EXISTS',
            ),
        ),
        'orderby'  => 'meta_value_num',
        'meta_key' => 'total_sales',
        'order'    => 'DESC',
    ) );
}

// ============================================================
// 15. FLATSOME FOOTER — thêm nội dung vào footer Flatsome
// ============================================================

// Thêm thông tin nhanh vào cuối footer Flatsome (trước closing tag)
function dellstore_footer_info() {
    echo '<div class="ds-footer-bar">'
        . '<span>📍 123 Nguyễn Văn Linh, Q.7, TP.HCM</span>'
        . '<span>📞 <a href="tel:1800599941" style="color:inherit">1800 599 941</a> (Miễn phí)</span>'
        . '<span>🕐 T2–T7: 8:00–21:00 | CN: 9:00–18:00</span>'
        . '</div>';
}
add_action( 'flatsome_after_footer', 'dellstore_footer_info' );

// ============================================================
// 16. BREADCRUMB HELPER
// ============================================================

function dellstore_breadcrumb() {
    echo '<nav class="ds-breadcrumb" aria-label="Breadcrumb"><ol>';
    echo '<li><a href="' . home_url() . '">Trang chủ</a></li>';
    if ( is_shop() ) {
        echo '<li>Cửa hàng</li>';
    } elseif ( is_product_category() ) {
        $cat = get_queried_object();
        if ( $cat->parent ) {
            $parent = get_term( $cat->parent, 'product_cat' );
            echo '<li><a href="' . get_term_link( $parent ) . '">' . esc_html( $parent->name ) . '</a></li>';
        }
        echo '<li>' . esc_html( $cat->name ) . '</li>';
    } elseif ( is_product() ) {
        $cats = get_the_terms( get_the_ID(), 'product_cat' );
        if ( $cats ) {
            $cat = $cats[0];
            echo '<li><a href="' . get_term_link( $cat ) . '">' . esc_html( $cat->name ) . '</a></li>';
        }
        echo '<li>' . get_the_title() . '</li>';
    } elseif ( is_search() ) {
        echo '<li>Tìm kiếm: ' . esc_html( get_search_query() ) . '</li>';
    }
    echo '</ol></nav>';
}

// ============================================================
// 17. SCRAPER ADMIN TOOL
// ============================================================

require_once get_stylesheet_directory() . '/inc/class-ds-scraper.php';
require_once get_stylesheet_directory() . '/inc/class-ds-news-scraper.php';

add_action( 'admin_menu', 'dellstore_register_scraper_menu' );
function dellstore_register_scraper_menu() {
    add_menu_page(
        'Cào Sản Phẩm — Dellstore',
        '🕸️ Cào Sản Phẩm',
        'manage_options',
        'ds-scraper',
        'dellstore_scraper_page',
        'dashicons-cloud-download',
        57
    );
}
function dellstore_scraper_page() {
    require_once get_stylesheet_directory() . '/admin/page-ds-scraper.php';
}

// ── AJAX: Khởi tạo queue ─────────────────────────────────
add_action( 'wp_ajax_ds_scrape_init', 'dellstore_ajax_scrape_init' );
function dellstore_ajax_scrape_init() {
    check_ajax_referer( 'ds_scraper', 'nonce' );
    if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( 'Unauthorized' );

    $source     = sanitize_key( $_POST['source'] ?? 'gearvn' );
    $type       = sanitize_key( $_POST['type'] ?? 'auto' );
    $url        = esc_url_raw( $_POST['url'] ?? '' );
    $max_pages  = min( 20, max( 1, (int) ( $_POST['max_pages'] ?? 3 ) ) );
    $start_page = max( 1, (int) ( $_POST['start_page'] ?? 1 ) );
    $cat_ids    = array_filter( array_map( 'intval', (array) ( $_POST['category_ids'] ?? [] ) ) );
    $overwrite  = ! empty( $_POST['overwrite'] );
    $skip_imgs  = ! empty( $_POST['skip_images'] );
    $set_attrs  = ! empty( $_POST['set_attrs'] );
    $stock_qty  = max( 0, (int) ( $_POST['stock_qty'] ?? 10 ) );

    $options = [
        'source'         => $source,
        'category_ids'   => $cat_ids,
        'overwrite'      => $overwrite,
        'skip_images'    => $skip_imgs,
        'set_attributes' => $set_attrs,
        'stock_qty'      => $stock_qty,
    ];

    $items = [];

    if ( $type === 'manual' ) {
        // Mỗi dòng 1 URL — process_next sẽ detect site và fetch
        $raw_urls = array_filter( array_map( 'esc_url_raw', (array) ( $_POST['urls'] ?? [] ) ) );
        $items    = array_values( $raw_urls );

    } elseif ( $source === 'gearvn' ) {
        $page_type = $type === 'auto' ? DS_Scraper::detect_page_type( $url ) : $type;

        if ( $page_type === 'product' ) {
            // Sản phẩm đơn: đưa thẳng URL vào queue (fetch .js khi process)
            $items = [ $url ];

        } else {
            // Danh mục: dùng products.json API → lấy đủ data luôn, không cần fetch thêm
            DS_Scraper::log( 'Đang quét danh mục GearVN: ' . $url . ' (tối đa ' . $max_pages . ' trang)' );

            // Nếu user chỉ định start_page, thêm vào URL
            if ( $start_page > 1 ) {
                $url = rtrim( $url, '/' );
            }

            $items = DS_Scraper::gearvn_get_collection( $url, $max_pages );

            if ( empty( $items ) ) {
                wp_send_json_error( 'Không lấy được sản phẩm từ danh mục GearVN. Kiểm tra URL collection.' );
            }
        }
    } elseif ( $source === 'anphat' ) {
        $page_type = $type === 'auto' ? DS_Scraper::anphat_detect_page_type( $url ) : $type;

        if ( $page_type === 'product' ) {
            // Sản phẩm đơn: đưa URL vào queue, process_next sẽ gọi anphat_fetch_single
            $items = [ $url ];
        } else {
            // Danh mục: fetch danh sách qua API
            DS_Scraper::log( 'Đang quét danh mục AnPhat: ' . $url . ' (tối đa ' . $max_pages . ' trang)' );
            $items = DS_Scraper::anphat_get_collection( $url, $max_pages );

            if ( empty( $items ) ) {
                wp_send_json_error( 'Không lấy được sản phẩm từ danh mục AnPhat. Kiểm tra URL (định dạng: {slug}_dm{id}.html).' );
            }
        }
    } else {
        // Generic (CellphoneS, Phong Vũ…)
        $page_type = $type === 'auto' ? DS_Scraper::detect_page_type( $url ) : $type;

        if ( $page_type === 'product' ) {
            $items = [ $url ];
        } else {
            $html = DS_Scraper::fetch( $url );
            if ( $html ) {
                preg_match_all( '#href="(https?://[^"]+\.html)"#i', $html, $m );
                $items = array_values( array_unique( array_slice( $m[1] ?? [], 0, 200 ) ) );
            }
        }
    }

    if ( empty( $items ) ) {
        wp_send_json_error( 'Không tìm thấy sản phẩm nào. Kiểm tra lại URL hoặc dùng "Kiểm tra URL".' );
    }

    $count = DS_Scraper::init_queue( $items, $options );

    // Trả về tên mẫu để hiển thị (items có thể là array data hoặc strings)
    $sample = [];
    foreach ( array_slice( $items, 0, 3 ) as $it ) {
        $sample[] = is_array( $it ) ? ( $it['name'] ?? '?' ) : $it;
    }

    wp_send_json_success( [
        'count'  => $count,
        'items'  => $sample,
        'source' => $source,
    ] );
}

// ── AJAX: Xử lý 1 sản phẩm ──────────────────────────────
add_action( 'wp_ajax_ds_scrape_next', 'dellstore_ajax_scrape_next' );
function dellstore_ajax_scrape_next() {
    check_ajax_referer( 'ds_scraper', 'nonce' );
    if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( 'Unauthorized' );

    // Extend PHP timeout for image sideloading
    @set_time_limit( 120 );

    $result = DS_Scraper::process_next();
    wp_send_json_success( $result );
}

// ── AJAX: Hủy queue ─────────────────────────────────────
add_action( 'wp_ajax_ds_scrape_cancel', 'dellstore_ajax_scrape_cancel' );
function dellstore_ajax_scrape_cancel() {
    check_ajax_referer( 'ds_scraper', 'nonce' );
    if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( 'Unauthorized' );
    DS_Scraper::cancel_queue();
    wp_send_json_success( 'Queue đã hủy.' );
}

// ── AJAX: Xóa log ───────────────────────────────────────
add_action( 'wp_ajax_ds_scrape_clear_log', 'dellstore_ajax_scrape_clear_log' );
function dellstore_ajax_scrape_clear_log() {
    check_ajax_referer( 'ds_scraper', 'nonce' );
    if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( 'Unauthorized' );
    DS_Scraper::clear_log();
    wp_send_json_success( 'Đã xóa.' );
}

// ── AJAX: Kiểm tra URL trước khi cào ────────────────────
add_action( 'wp_ajax_ds_scrape_test_url', 'dellstore_ajax_scrape_test_url' );
function dellstore_ajax_scrape_test_url() {
    check_ajax_referer( 'ds_scraper', 'nonce' );
    if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( 'Unauthorized' );

    $url    = esc_url_raw( $_POST['url'] ?? '' );
    $source = sanitize_key( $_POST['source'] ?? 'gearvn' );
    if ( ! $url ) wp_send_json_error( 'Thiếu URL' );

    $site = DS_Scraper::detect_site( $url );

    if ( $site === 'gearvn' ) {
        $page_type = DS_Scraper::detect_page_type( $url );
        if ( $page_type === 'product' ) {
            $data = DS_Scraper::gearvn_fetch_single( $url );
            if ( ! $data ) wp_send_json_error( 'Không fetch được dữ liệu từ GearVN. Kiểm tra lại URL.' );
            wp_send_json_success( [
                'type'          => 'Sản phẩm đơn — GearVN Haravan JSON',
                'site'          => $site,
                'sample_name'   => $data['name'],
                'sample_price'  => $data['price'],
                'sample_images' => count( $data['images'] ) . ' ảnh',
                'specs_count'   => count( $data['specs'] ) . ' thông số (từ filter_/spec_ tags)',
            ] );
        } else {
            $products = DS_Scraper::gearvn_get_collection( $url, 1 );
            if ( empty( $products ) ) wp_send_json_error( 'Không lấy được sản phẩm từ collection này.' );
            $first = $products[0];
            wp_send_json_success( [
                'type'          => 'Danh mục — GearVN Haravan products.json API',
                'site'          => $site,
                'product_count' => count( $products ) . ' SP/trang',
                'sample_name'   => $first['name'],
                'sample_price'  => $first['price'],
                'sample_images' => count( $first['images'] ) . ' ảnh',
            ] );
        }
    } elseif ( $site === 'anphat' ) {
        $page_type = DS_Scraper::anphat_detect_page_type( $url );
        if ( $page_type === 'product' ) {
            $data = DS_Scraper::anphat_fetch_single( $url );
            if ( ! $data || ! $data['name'] ) wp_send_json_error( 'Không fetch được dữ liệu từ AnPhat. Kiểm tra lại URL.' );
            wp_send_json_success( [
                'type'          => 'Sản phẩm đơn — AnPhat HTML',
                'site'          => $site,
                'sample_name'   => $data['name'],
                'sample_price'  => $data['price'],
                'sample_images' => count( $data['images'] ) . ' ảnh',
                'specs_count'   => count( $data['specs'] ) . ' thông số (từ bảng HTML)',
            ] );
        } else {
            $products = DS_Scraper::anphat_get_collection( $url, 1 );
            if ( empty( $products ) ) wp_send_json_error( 'Không lấy được sản phẩm từ danh mục AnPhat. Định dạng URL cần: {slug}_dm{id}.html' );
            $first = $products[0];
            wp_send_json_success( [
                'type'          => 'Danh mục — AnPhat JSON API',
                'site'          => $site,
                'product_count' => count( $products ) . ' SP/trang (mỗi trang 20 SP)',
                'sample_name'   => $first['name'],
                'sample_price'  => $first['price'],
                'sample_images' => '1 ảnh chính + gallery từ trang SP',
                'specs_count'   => count( $first['specs'] ) . ' thông số cơ bản + bảng đầy đủ từ trang SP',
            ] );
        }
    } else {
        // Generic test
        $html = DS_Scraper::fetch( $url );
        if ( ! $html ) wp_send_json_error( 'Không kết nối được tới ' . $url );
        $data = DS_Scraper::generic_parse_product( $url );
        wp_send_json_success( [
            'type'          => 'Generic HTML (' . $site . ')',
            'site'          => $site,
            'sample_name'   => $data['name'] ?: '(không detect được tên)',
            'sample_price'  => $data['price'] ?: 0,
            'sample_images' => count( $data['images'] ) . ' ảnh tìm thấy',
        ] );
    }
}

/* ============================================================
 * 18. TRA CỨU ĐƠN HÀNG — REST endpoint cho frontend headless
 *     GET /wp-json/ds/v1/track?order_id=307&contact=email-hoặc-sđt
 * ============================================================ */
add_action( 'rest_api_init', function () {
    register_rest_route( 'ds/v1', '/track', [
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'args'                => [
            'order_id' => [ 'required' => true, 'sanitize_callback' => 'absint' ],
            'contact'  => [ 'required' => true, 'sanitize_callback' => 'sanitize_text_field' ],
        ],
        'callback'            => 'dellstore_rest_track_order',
    ] );
} );

function dellstore_rest_track_order( WP_REST_Request $req ) {
    $order = wc_get_order( $req['order_id'] );
    if ( ! $order ) {
        return new WP_Error( 'not_found', 'Không tìm thấy đơn hàng với mã này.', [ 'status' => 404 ] );
    }

    // Xác thực: contact phải khớp email HOẶC số điện thoại của đơn
    $contact       = strtolower( trim( $req['contact'] ) );
    $contact_phone = preg_replace( '/\D+/', '', $contact );
    $email         = strtolower( $order->get_billing_email() );
    $phone         = preg_replace( '/\D+/', '', $order->get_billing_phone() );

    $match = ( $contact && $contact === $email )
        || ( $contact_phone && $phone && $contact_phone === $phone );

    if ( ! $match ) {
        return new WP_Error( 'mismatch', 'Email hoặc số điện thoại không khớp với đơn hàng.', [ 'status' => 403 ] );
    }

    $items = [];
    foreach ( $order->get_items() as $item ) {
        $items[] = [ 'name' => $item->get_name(), 'quantity' => $item->get_quantity() ];
    }

    return [
        'order_id'     => $order->get_id(),
        'status'       => $order->get_status(),
        'status_label' => wc_get_order_status_name( $order->get_status() ),
        'date_created' => $order->get_date_created() ? $order->get_date_created()->date_i18n( 'd/m/Y H:i' ) : '',
        'total'        => (float) $order->get_total(),
        'payment'      => $order->get_payment_method_title(),
        'customer'     => $order->get_billing_last_name() . ' ' . $order->get_billing_first_name(),
        'city'         => $order->get_billing_city(),
        'items'        => $items,
    ];
}

/* ============================================================
 * 19. TỰ ĐỘNG CÀO BÀI VIẾT MỚI MỖI NGÀY (WP-Cron)
 * ============================================================ */
add_action( 'init', function () {
    if ( ! wp_next_scheduled( 'ds_daily_news_crawl' ) ) {
        wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'ds_daily_news_crawl' );
    }
} );

add_action( 'ds_daily_news_crawl', function () {
    if ( ! class_exists( 'DS_News_Scraper' ) ) return;
    foreach ( array_keys( DS_News_Scraper::SOURCES ) as $key ) {
        DS_News_Scraper::crawl_source( $key, 5 ); // 5 bài mới nhất mỗi nguồn, tự bỏ qua bài đã có
    }
} );

/* ============================================================
 * 20. REST: expose tác giả + nguồn bài viết cho frontend headless
 * ============================================================ */
add_action( 'rest_api_init', function () {
    register_rest_field( 'post', 'ds_author', [
        'get_callback' => fn( $post ) => get_post_meta( $post['id'], '_ds_author', true ) ?: '',
        'schema'       => [ 'type' => 'string' ],
    ] );
    register_rest_field( 'post', 'ds_source', [
        'get_callback' => fn( $post ) => get_post_meta( $post['id'], '_ds_source_name', true ) ?: '',
        'schema'       => [ 'type' => 'string' ],
    ] );
} );

/* ============================================================
 * 21. TRANG CÁ NHÂN — REST endpoint lấy đơn hàng của user
 *     GET /wp-json/ds/v1/my-orders?email=...&user_id=...
 * ============================================================ */
add_action( 'rest_api_init', function () {
    register_rest_route( 'ds/v1', '/my-orders', [
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'callback'            => 'dellstore_rest_my_orders',
    ] );
} );

function dellstore_rest_my_orders( WP_REST_Request $req ) {
    $email   = sanitize_email( $req->get_param( 'email' ) );
    $user_id = absint( $req->get_param( 'user_id' ) );
    if ( ! $email && ! $user_id ) {
        return new WP_Error( 'missing_param', 'Thiếu thông tin user.', [ 'status' => 400 ] );
    }
    
    $args = [
        'limit'   => 20,
        'orderby' => 'date',
        'order'   => 'DESC',
    ];
    if ( $user_id ) {
        $args['customer_id'] = $user_id;
    } else {
        $args['billing_email'] = $email;
    }
    
    $orders = wc_get_orders( $args );
    $result = [];
    foreach ( $orders as $order ) {
        $items = [];
        foreach ( $order->get_items() as $item ) {
            $items[] = [ 'name' => $item->get_name(), 'quantity' => $item->get_quantity() ];
        }
        $result[] = [
            'order_id'     => $order->get_id(),
            'status'       => $order->get_status(),
            'status_label' => wc_get_order_status_name( $order->get_status() ),
            'date_created' => $order->get_date_created() ? $order->get_date_created()->date_i18n( 'd/m/Y H:i' ) : '',
            'total'        => (float) $order->get_total(),
            'payment'      => $order->get_payment_method_title(),
            'items'        => $items,
        ];
    }
    return $result;
}

/* ============================================================
 * 22. HỆ THỐNG THÔNG BÁO PHẢN HỒI BÌNH LUẬN
 * ============================================================ */
add_action( 'wp_insert_comment', function ( $comment_id, $comment ) {
    if ( $comment->comment_parent ) {
        $parent = get_comment( $comment->comment_parent );
        if ( $parent && $parent->user_id && $parent->user_id != $comment->user_id ) {
            $parent_user_id = $parent->user_id;
            
            $post = get_post( $comment->comment_post_ID );
            $post_title = $post ? $post->post_title : 'bài viết';
            
            $notif = [
                'id'         => uniqid(),
                'type'       => 'reply',
                'from_name'  => $comment->comment_author,
                'post_id'    => $comment->comment_post_ID,
                'post_slug'  => $post ? $post->post_name : '',
                'comment_id' => $comment_id,
                'post_title' => $post_title,
                'date'       => current_time( 'mysql' ),
                'read'       => false,
            ];
            
            $notifs = get_user_meta( $parent_user_id, '_ds_notifications', true ) ?: [];
            if ( ! is_array( $notifs ) ) {
                $notifs = [];
            }
            
            array_unshift( $notifs, $notif );
            $notifs = array_slice( $notifs, 0, 50 );
            update_user_meta( $parent_user_id, '_ds_notifications', $notifs );
        }
    }
}, 10, 2 );

add_action( 'rest_api_init', function () {
    register_rest_route( 'ds/v1', '/notifications', [
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'callback'            => 'dellstore_rest_get_notifications',
    ] );
    
    register_rest_route( 'ds/v1', '/notifications/read', [
        'methods'             => 'POST',
        'permission_callback' => '__return_true',
        'callback'            => 'dellstore_rest_read_notifications',
    ] );
} );

function dellstore_rest_get_notifications( WP_REST_Request $req ) {
    $user_id = absint( $req->get_param( 'user_id' ) );
    if ( ! $user_id ) {
        return new WP_Error( 'missing_user', 'Thiếu user_id.', [ 'status' => 400 ] );
    }
    return get_user_meta( $user_id, '_ds_notifications', true ) ?: [];
}

function dellstore_rest_read_notifications( WP_REST_Request $req ) {
    $user_id  = absint( $req->get_param( 'user_id' ) );
    $notif_id = sanitize_text_field( $req->get_param( 'notification_id' ) );
    if ( ! $user_id ) {
        return new WP_Error( 'missing_user', 'Thiếu user_id.', [ 'status' => 400 ] );
    }
    
    $notifs = get_user_meta( $user_id, '_ds_notifications', true ) ?: [];
    if ( ! is_array( $notifs ) ) {
        $notifs = [];
    }
    
    foreach ( $notifs as &$n ) {
        if ( ! $notif_id || $n['id'] === $notif_id ) {
            $n['read'] = true;
        }
    }
    
    update_user_meta( $user_id, '_ds_notifications', $notifs );
    return [ 'success' => true, 'notifications' => $notifs ];
}

/* ============================================================
 * 23. CẬP NHẬT THÔNG TIN CÁ NHÂN & AVATAR
 *     POST /wp-json/ds/v1/update-profile
 * ============================================================ */
add_action( 'rest_api_init', function () {
    register_rest_route( 'ds/v1', '/update-profile', [
        'methods'             => 'POST',
        'permission_callback' => '__return_true',
        'callback'            => 'dellstore_rest_update_profile',
    ] );
    
    register_rest_field( 'user', 'ds_avatar', [
        'get_callback' => function( $user ) {
            return get_user_meta( $user['id'], '_ds_avatar', true ) ?: '';
        },
        'schema'       => [ 'type' => 'string' ],
    ] );

    register_rest_field( 'comment', 'ds_avatar', [
        'get_callback' => function( $comment ) {
            $author_id = (int) $comment['author'];
            if ( $author_id > 0 ) {
                return get_user_meta( $author_id, '_ds_avatar', true ) ?: '';
            }
            return '';
        },
        'schema'       => [ 'type' => 'string' ],
    ] );
} );

function dellstore_rest_update_profile( WP_REST_Request $req ) {
    $auth_header = $req->get_header( 'Authorization' );
    
    // WordPress handles token auth automatically if JWT is active.
    // If not authenticated, try finding it based on user_id in the body.
    $current_user_id = get_current_user_id();
    if ( ! $current_user_id ) {
        $current_user_id = absint( $req->get_param( 'user_id' ) );
    }
    
    if ( ! $current_user_id ) {
        return new WP_Error( 'unauthorized', 'Yêu cầu không hợp lệ hoặc hết hạn đăng nhập.', [ 'status' => 401 ] );
    }
    
    $display_name = sanitize_text_field( $req->get_param( 'display_name' ) );
    $avatar_type  = sanitize_text_field( $req->get_param( 'avatar_type' ) ); // 'preset', 'url', 'upload'
    $avatar_val   = sanitize_text_field( $req->get_param( 'avatar_val' ) ); // preset URL or custom URL
    $file_base64  = $req->get_param( 'file_base64' ); // base64 payload
    $file_name    = sanitize_text_field( $req->get_param( 'file_name' ) );
    
    if ( $display_name ) {
        wp_update_user( [
            'ID'           => $current_user_id,
            'display_name' => $display_name,
        ] );
    }
    
    $avatar_url = '';
    if ( $avatar_type === 'preset' || $avatar_type === 'url' ) {
        $avatar_url = $avatar_val;
    } elseif ( $avatar_type === 'upload' && $file_base64 ) {
        $file_data = base64_decode( preg_replace( '#^data:image/\w+;base64,#i', '', $file_base64 ) );
        if ( $file_data ) {
            if ( ! $file_name ) {
                $file_name = 'avatar_' . $current_user_id . '_' . time() . '.png';
            }
            // Ensure unique filename
            $file_name = wp_unique_filename( wp_upload_dir()['path'], $file_name );
            $upload = wp_upload_bits( $file_name, null, $file_data );
            if ( empty( $upload['error'] ) ) {
                $avatar_url = $upload['url'];
            } else {
                return new WP_Error( 'upload_error', $upload['error'], [ 'status' => 500 ] );
            }
        }
    }
    
    if ( $avatar_url ) {
        update_user_meta( $current_user_id, '_ds_avatar', $avatar_url );
    } else {
        $avatar_url = get_user_meta( $current_user_id, '_ds_avatar', true );
    }
    
    $user = get_userdata( $current_user_id );
    return [
        'success'      => true,
        'user_id'      => $current_user_id,
        'display_name' => $user->display_name,
        'avatar_url'   => $avatar_url,
    ];
}


