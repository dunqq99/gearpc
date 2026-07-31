<?php
/**
 * Dellstore Setup Script — Chạy một lần để khởi tạo WooCommerce và tạo dữ liệu mẫu
 * Truy cập: http://localhost/Dellstore/ds-setup.php?key=dellstore_setup_2026
 * XÓA FILE NÀY SAU KHI CHẠY!
 */

if ( ! isset( $_GET['key'] ) || $_GET['key'] !== 'dellstore_setup_2026' ) {
    die( 'Unauthorized. Add ?key=dellstore_setup_2026' );
}

require_once( dirname( __FILE__ ) . '/wp-load.php' );

if ( ! class_exists( 'WooCommerce' ) ) {
    die( 'WooCommerce không được kích hoạt. Kiểm tra lại wp-admin > Plugins.' );
}

$results = array();

// ──────────────────────────────────────────────────────────────────
// 1. Buộc tạo WooCommerce tables (bỏ qua version check)
// ──────────────────────────────────────────────────────────────────
WC_Install::install();
$results[] = '✅ WooCommerce tables created/updated (v' . WC_VERSION . ')';

// ──────────────────────────────────────────────────────────────────
// 2. Tạo product categories
// ──────────────────────────────────────────────────────────────────
$categories = array(
    array( 'name' => 'Laptop Dell',       'slug' => 'laptop-dell',      'parent' => 0 ),
    array( 'name' => 'Inspiron',          'slug' => 'inspiron',         'parent' => 'laptop-dell' ),
    array( 'name' => 'XPS',               'slug' => 'xps',              'parent' => 'laptop-dell' ),
    array( 'name' => 'Vostro',            'slug' => 'vostro',           'parent' => 'laptop-dell' ),
    array( 'name' => 'Latitude',          'slug' => 'latitude',         'parent' => 'laptop-dell' ),
    array( 'name' => 'G-Series',          'slug' => 'g-series',         'parent' => 'laptop-dell' ),
    array( 'name' => 'Alienware',         'slug' => 'alienware',        'parent' => 'laptop-dell' ),
    array( 'name' => 'Precision',         'slug' => 'precision',        'parent' => 'laptop-dell' ),
    array( 'name' => 'PC Dell',           'slug' => 'pc-dell',          'parent' => 0 ),
    array( 'name' => 'OptiPlex',          'slug' => 'optiplex',         'parent' => 'pc-dell' ),
    array( 'name' => 'Vostro Desktop',    'slug' => 'vostro-desktop',   'parent' => 'pc-dell' ),
    array( 'name' => 'XPS Desktop',       'slug' => 'xps-desktop',      'parent' => 'pc-dell' ),
    array( 'name' => 'Alienware Desktop', 'slug' => 'alienware-desktop','parent' => 'pc-dell' ),
    array( 'name' => 'Màn hình Dell',     'slug' => 'man-hinh-dell',    'parent' => 0 ),
    array( 'name' => 'Gaming',            'slug' => 'gaming',           'parent' => 'man-hinh-dell' ),
    array( 'name' => 'Văn phòng',         'slug' => 'van-phong',        'parent' => 'man-hinh-dell' ),
    array( 'name' => 'Phụ kiện Dell',     'slug' => 'phu-kien-dell',    'parent' => 0 ),
    array( 'name' => 'Chuột Dell',        'slug' => 'chuot',            'parent' => 'phu-kien-dell' ),
    array( 'name' => 'Bàn phím Dell',     'slug' => 'ban-phim',         'parent' => 'phu-kien-dell' ),
    array( 'name' => 'Hub & Dock',        'slug' => 'hub-dock',         'parent' => 'phu-kien-dell' ),
    array( 'name' => 'Túi - Balo',        'slug' => 'tui-balo',         'parent' => 'phu-kien-dell' ),
);

$cat_ids = array();
foreach ( $categories as $cat ) {
    $parent_id = 0;
    if ( $cat['parent'] !== 0 ) {
        $parent_id = isset( $cat_ids[ $cat['parent'] ] ) ? $cat_ids[ $cat['parent'] ] : 0;
    }
    $existing = get_term_by( 'slug', $cat['slug'], 'product_cat' );
    if ( $existing ) {
        $cat_ids[ $cat['slug'] ] = $existing->term_id;
        $results[] = '⏭️  Category exists: ' . $cat['name'];
    } else {
        $term = wp_insert_term( $cat['name'], 'product_cat', array(
            'slug'   => $cat['slug'],
            'parent' => $parent_id,
        ) );
        if ( ! is_wp_error( $term ) ) {
            $cat_ids[ $cat['slug'] ] = $term['term_id'];
            $results[] = '✅ Created category: ' . $cat['name'];
        } else {
            $results[] = '❌ Category error: ' . $cat['name'] . ' — ' . $term->get_error_message();
        }
    }
}

// ──────────────────────────────────────────────────────────────────
// 3. Tạo product attributes & terms
//    Dùng wc_get_attribute_taxonomy_ids() thay vì hàm bị xóa
//    wc_get_attribute_taxonomy_ids() → array( 'cpu' => id, 'ram' => id, ... )
// ──────────────────────────────────────────────────────────────────
$attributes = array(
    array( 'name' => 'CPU',      'slug' => 'cpu',          'terms' => array( 'Intel Core i3', 'Intel Core i5', 'Intel Core i7', 'Intel Core i9', 'AMD Ryzen 5', 'AMD Ryzen 7', 'AMD Ryzen 9' ) ),
    array( 'name' => 'RAM',      'slug' => 'ram',          'terms' => array( '8GB', '16GB', '32GB', '64GB' ) ),
    array( 'name' => 'Ổ cứng',   'slug' => 'o-cung',       'terms' => array( '256GB SSD', '512GB SSD', '1TB SSD', '2TB SSD' ) ),
    array( 'name' => 'GPU',      'slug' => 'gpu',          'terms' => array( 'Intel Iris Xe', 'NVIDIA RTX 3050', 'NVIDIA RTX 4060', 'NVIDIA RTX 4070', 'NVIDIA RTX 4090' ) ),
    array( 'name' => 'Màn hình', 'slug' => 'man-hinh-size','terms' => array( '13.3 inch', '14 inch', '15.6 inch', '16 inch' ) ),
);

// Đọc danh sách attribute IDs hiện có từ WC (WC 10.x không có wc_get_attribute_taxonomy_id_by_name)
$existing_attr_ids = wc_get_attribute_taxonomy_ids(); // array( 'cpu' => 1, 'ram' => 2, ... )

foreach ( $attributes as $attr ) {
    if ( ! isset( $existing_attr_ids[ $attr['slug'] ] ) ) {
        $attr_id = wc_create_attribute( array(
            'name'         => $attr['name'],
            'slug'         => $attr['slug'],
            'type'         => 'select',
            'order_by'     => 'menu_order',
            'has_archives' => false,
        ) );
        if ( is_wp_error( $attr_id ) ) {
            $results[] = '❌ Attr error: ' . $attr['name'] . ' — ' . $attr_id->get_error_message();
        } else {
            $results[] = '✅ Created attribute: pa_' . $attr['slug'];
        }
    } else {
        $results[] = '⏭️  Attribute exists: pa_' . $attr['slug'];
    }

    // Đăng ký taxonomy trước khi insert terms (WC chỉ đăng ký sau init hook)
    $tax = 'pa_' . $attr['slug'];
    if ( ! taxonomy_exists( $tax ) ) {
        register_taxonomy( $tax, 'product' );
    }
    foreach ( $attr['terms'] as $term_name ) {
        if ( ! get_term_by( 'name', $term_name, $tax ) ) {
            $r = wp_insert_term( $term_name, $tax );
            if ( is_wp_error( $r ) ) {
                $results[] = '  ⚠️  Term error (' . $tax . '): ' . $term_name . ' — ' . $r->get_error_message();
            }
        }
    }
}

// Refresh attribute IDs sau khi tạo xong (flush cache)
wp_cache_flush();
$existing_attr_ids = wc_get_attribute_taxonomy_ids();

// ──────────────────────────────────────────────────────────────────
// 4. Tạo sản phẩm mẫu
// ──────────────────────────────────────────────────────────────────
$sample_products = array(
    array(
        'name'      => 'Dell XPS 15 9530 Core i7-13700H RTX 4060 15.6" OLED 3.5K',
        'category'  => array( 'laptop-dell', 'xps' ),
        'regular'   => 42990000,
        'sale'      => 39990000,
        'sku'       => 'XPS15-9530-I7',
        'desc'      => '<ul><li>CPU: Intel Core i7-13700H (14 cores, up to 5.0GHz)</li><li>RAM: 16GB DDR5 5200MHz</li><li>GPU: NVIDIA RTX 4060 8GB</li><li>Màn hình: 15.6" OLED 3.5K (3456×2160) 120Hz AMOLED</li><li>SSD: 512GB PCIe NVMe</li><li>Pin: 86Wh, sạc 130W</li><li>OS: Windows 11 Home</li></ul>',
        'short'     => 'Laptop cao cấp Dell XPS 15 với màn hình OLED 3.5K sắc nét, hiệu năng Core i7 + RTX 4060.',
        'cpu'       => 'Intel Core i7',
        'ram'       => '16GB',
        'storage'   => '512GB SSD',
    ),
    array(
        'name'      => 'Dell Inspiron 15 3530 Core i5-1335U 15.6" FHD',
        'category'  => array( 'laptop-dell', 'inspiron' ),
        'regular'   => 16990000,
        'sale'      => 14990000,
        'sku'       => 'INS15-3530-I5',
        'desc'      => '<ul><li>CPU: Intel Core i5-1335U (10 cores)</li><li>RAM: 8GB DDR4</li><li>Màn hình: 15.6" FHD IPS 120Hz</li><li>SSD: 512GB PCIe NVMe</li><li>GPU: Intel Iris Xe Graphics</li><li>OS: Windows 11 Home</li></ul>',
        'short'     => 'Laptop văn phòng Dell Inspiron 15 với Core i5 thế hệ 13, hiệu năng tốt, giá hợp lý.',
        'cpu'       => 'Intel Core i5',
        'ram'       => '8GB',
        'storage'   => '512GB SSD',
    ),
    array(
        'name'      => 'Dell G15 5530 Core i7-13650HX RTX 4060 165Hz Gaming',
        'category'  => array( 'laptop-dell', 'g-series' ),
        'regular'   => 30990000,
        'sale'      => 27990000,
        'sku'       => 'G15-5530-I7',
        'desc'      => '<ul><li>CPU: Intel Core i7-13650HX (14 cores)</li><li>RAM: 16GB DDR5</li><li>GPU: NVIDIA RTX 4060 8GB GDDR6</li><li>Màn hình: 15.6" FHD 165Hz</li><li>SSD: 512GB PCIe Gen4</li><li>Tản nhiệt: Dual Fan, Thermal Grizzly</li></ul>',
        'short'     => 'Laptop gaming Dell G15 với RTX 4060, màn hình 165Hz, tản nhiệt đỉnh cao.',
        'cpu'       => 'Intel Core i7',
        'ram'       => '16GB',
        'storage'   => '512GB SSD',
    ),
    array(
        'name'      => 'Dell Vostro 15 3530 Core i5-1335U 8GB 256GB SSD',
        'category'  => array( 'laptop-dell', 'vostro' ),
        'regular'   => 13990000,
        'sale'      => 0,
        'sku'       => 'VOS15-3530-I5',
        'desc'      => '<ul><li>CPU: Intel Core i5-1335U</li><li>RAM: 8GB DDR4</li><li>SSD: 256GB PCIe</li><li>Màn hình: 15.6" FHD</li><li>OS: Windows 11 Pro</li></ul>',
        'short'     => 'Laptop văn phòng doanh nghiệp Dell Vostro 15 bền bỉ, bảo mật cao.',
        'cpu'       => 'Intel Core i5',
        'ram'       => '8GB',
        'storage'   => '256GB SSD',
    ),
    array(
        'name'      => 'Dell XPS 13 9340 Core i7-1355U 13.4" OLED 2.8K',
        'category'  => array( 'laptop-dell', 'xps' ),
        'regular'   => 37990000,
        'sale'      => 34990000,
        'sku'       => 'XPS13-9340-I7',
        'desc'      => '<ul><li>CPU: Intel Core i7-1355U (10 cores)</li><li>RAM: 16GB LPDDR5</li><li>Màn hình: 13.4" OLED 2.8K (2880×1800) 120Hz</li><li>SSD: 512GB PCIe Gen4</li><li>GPU: Intel Iris Xe</li><li>Trọng lượng: 1.17kg</li></ul>',
        'short'     => 'Laptop siêu mỏng nhẹ Dell XPS 13 với màn hình OLED 2.8K, trọng lượng chỉ 1.17kg.',
        'cpu'       => 'Intel Core i7',
        'ram'       => '16GB',
        'storage'   => '512GB SSD',
    ),
    array(
        'name'      => 'Dell OptiPlex 7010 MFF Core i5-13500T 8GB 256GB SSD',
        'category'  => array( 'pc-dell', 'optiplex' ),
        'regular'   => 12990000,
        'sale'      => 11490000,
        'sku'       => 'OPT7010-I5-MFF',
        'desc'      => '<ul><li>CPU: Intel Core i5-13500T (14 cores)</li><li>RAM: 8GB DDR4</li><li>SSD: 256GB M.2 NVMe</li><li>Form factor: Micro Form Factor (MFF)</li><li>OS: Windows 11 Pro</li><li>Ports: 2×USB-C, 4×USB-A, HDMI, DP</li></ul>',
        'short'     => 'PC văn phòng nhỏ gọn Dell OptiPlex 7010 MFF với Core i5 thế hệ 13.',
        'cpu'       => 'Intel Core i5',
        'ram'       => '8GB',
        'storage'   => '256GB SSD',
    ),
    array(
        'name'      => 'Màn hình Dell S2722DGM 27" QHD 165Hz Curved Gaming',
        'category'  => array( 'man-hinh-dell', 'gaming' ),
        'regular'   => 8990000,
        'sale'      => 7490000,
        'sku'       => 'S2722DGM',
        'desc'      => '<ul><li>Kích thước: 27" Curved 1500R</li><li>Độ phân giải: 2560×1440 (QHD)</li><li>Tần số quét: 165Hz</li><li>Tấm nền: VA</li><li>Thời gian phản hồi: 1ms MPRT</li><li>Kết nối: 2×HDMI 2.0, 1×DisplayPort 1.2</li><li>FreeSync Premium Pro</li></ul>',
        'short'     => 'Màn hình gaming cong Dell S2722DGM 27" QHD 165Hz, màu sắc sống động.',
        'cpu' => '', 'ram' => '', 'storage' => '',
    ),
    array(
        'name'      => 'Màn hình Dell UltraSharp U2722D 27" 4K IPS USB-C',
        'category'  => array( 'man-hinh-dell', 'van-phong' ),
        'regular'   => 14990000,
        'sale'      => 12990000,
        'sku'       => 'U2722D',
        'desc'      => '<ul><li>Kích thước: 27"</li><li>Độ phân giải: 3840×2160 (4K UHD)</li><li>Tấm nền: IPS</li><li>Chuẩn màu: 100% sRGB, 95% DCI-P3</li><li>USB-C 90W charging</li><li>Kết nối: HDMI, DP, USB-C, USB Hub</li></ul>',
        'short'     => 'Màn hình chuyên nghiệp Dell UltraSharp 27" 4K với USB-C 90W cho designer.',
        'cpu' => '', 'ram' => '', 'storage' => '',
    ),
    array(
        'name'      => 'Chuột Dell MS5120W Wireless Premier',
        'category'  => array( 'phu-kien-dell', 'chuot' ),
        'regular'   => 1590000,
        'sale'      => 1290000,
        'sku'       => 'MS5120W',
        'desc'      => '<ul><li>Kết nối: Bluetooth + USB Nano Receiver</li><li>DPI: 1600</li><li>Pin: AA, dùng 36 tháng</li><li>Thiết kế thuận cả hai tay</li></ul>',
        'short'     => 'Chuột không dây cao cấp Dell MS5120W, thiết kế ergonomic, pin 36 tháng.',
        'cpu' => '', 'ram' => '', 'storage' => '',
    ),
    array(
        'name'      => 'Bàn phím Dell KB600 Multimedia Wireless',
        'category'  => array( 'phu-kien-dell', 'ban-phim' ),
        'regular'   => 1290000,
        'sale'      => 990000,
        'sku'       => 'KB600-BT',
        'desc'      => '<ul><li>Kết nối: Bluetooth 5.0</li><li>Phím số riêng</li><li>Nút multimedia tích hợp</li><li>Pin: AA 2 viên, dùng 24 tháng</li><li>Layout: Tiếng Việt</li></ul>',
        'short'     => 'Bàn phím không dây Dell KB600 Bluetooth, phím số đầy đủ, pin 24 tháng.',
        'cpu' => '', 'ram' => '', 'storage' => '',
    ),
    array(
        'name'      => 'Dell Inspiron 16 5630 Core i7-1355U 16" 2K+ FHD+',
        'category'  => array( 'laptop-dell', 'inspiron' ),
        'regular'   => 22990000,
        'sale'      => 19990000,
        'sku'       => 'INS16-5630-I7',
        'desc'      => '<ul><li>CPU: Intel Core i7-1355U</li><li>RAM: 16GB DDR4</li><li>SSD: 512GB</li><li>Màn hình: 16" 2K+ (2560×1600) IPS 120Hz</li><li>GPU: Intel Iris Xe</li></ul>',
        'short'     => 'Dell Inspiron 16 màn hình 2K lớn, Core i7 mạnh mẽ cho công việc đa nhiệm.',
        'cpu'       => 'Intel Core i7',
        'ram'       => '16GB',
        'storage'   => '512GB SSD',
    ),
    array(
        'name'      => 'Dell G16 7630 Core i9-13900HX RTX 4070 16" QHD 240Hz',
        'category'  => array( 'laptop-dell', 'g-series' ),
        'regular'   => 45990000,
        'sale'      => 41990000,
        'sku'       => 'G16-7630-I9',
        'desc'      => '<ul><li>CPU: Intel Core i9-13900HX</li><li>RAM: 32GB DDR5</li><li>GPU: NVIDIA RTX 4070 8GB</li><li>Màn hình: 16" QHD 240Hz</li><li>SSD: 1TB PCIe Gen4</li><li>Tản nhiệt: Alienware Cryo-tech</li></ul>',
        'short'     => 'Laptop gaming cao cấp Dell G16 với Core i9, RTX 4070, màn hình QHD 240Hz.',
        'cpu'       => 'Intel Core i9',
        'ram'       => '32GB',
        'storage'   => '1TB SSD',
    ),
);

foreach ( $sample_products as $pdata ) {
    $existing_id = wc_get_product_id_by_sku( $pdata['sku'] );
    if ( $existing_id ) {
        $results[] = '⏭️  Product exists: ' . $pdata['name'];
        continue;
    }

    $product = new WC_Product_Simple();
    $product->set_name( $pdata['name'] );
    $product->set_sku( $pdata['sku'] );
    $product->set_regular_price( $pdata['regular'] );
    if ( $pdata['sale'] > 0 ) {
        $product->set_sale_price( $pdata['sale'] );
    }
    $product->set_description( $pdata['desc'] );
    $product->set_short_description( $pdata['short'] );
    $product->set_status( 'publish' );
    $product->set_catalog_visibility( 'visible' );
    $product->set_stock_status( 'instock' );
    $product->set_manage_stock( true );
    $product->set_stock_quantity( rand( 5, 50 ) );

    // Categories
    $cat_term_ids = array();
    foreach ( $pdata['category'] as $slug ) {
        if ( isset( $cat_ids[ $slug ] ) ) {
            $cat_term_ids[] = (int) $cat_ids[ $slug ];
        }
    }
    $product->set_category_ids( $cat_term_ids );

    // Attributes — dùng wc_attribute_taxonomy_id_by_name() (tồn tại trong WC 10.x)
    $attrs = array();
    $attr_map = array(
        'cpu'     => array( 'pa' => 'pa_cpu',    'value' => $pdata['cpu'] ),
        'ram'     => array( 'pa' => 'pa_ram',    'value' => $pdata['ram'] ),
        'o-cung'  => array( 'pa' => 'pa_o-cung', 'value' => $pdata['storage'] ),
    );
    foreach ( $attr_map as $slug => $info ) {
        if ( empty( $info['value'] ) ) continue;
        $term = get_term_by( 'name', $info['value'], $info['pa'] );
        if ( ! $term ) continue;
        $attr_id = wc_attribute_taxonomy_id_by_name( $slug );
        if ( ! $attr_id ) continue;
        $attr = new WC_Product_Attribute();
        $attr->set_id( $attr_id );
        $attr->set_name( $info['pa'] );
        $attr->set_options( array( $term->term_id ) );
        $attr->set_visible( true );
        $attrs[] = $attr;
    }
    if ( ! empty( $attrs ) ) {
        $product->set_attributes( $attrs );
    }

    $product_id = $product->save();
    update_post_meta( $product_id, 'total_sales', rand( 10, 200 ) );
    $results[] = '✅ Created: ' . $pdata['name'] . ' — ' . number_format( $pdata['regular'], 0, ',', '.' ) . '₫';
}

// ──────────────────────────────────────────────────────────────────
// 5. Flush rewrite rules & clear cache
// ──────────────────────────────────────────────────────────────────
flush_rewrite_rules( true );
wp_cache_flush();
$results[] = '✅ Rewrite rules flushed & cache cleared';

?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Dellstore Setup</title>
<style>
body { font-family: -apple-system, sans-serif; max-width: 860px; margin: 40px auto; padding: 20px; background: #f5f5f5; }
h1 { color: #0d47a1; margin-bottom: 4px; }
p { color: #757575; margin-top: 0; }
.results { background: #fff; border-radius: 8px; padding: 16px; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
.result { padding: 6px 10px; margin: 2px 0; border-radius: 4px; font-size: 13px; font-family: monospace; }
.result:nth-child(odd) { background: #f9f9f9; }
.warning { background: #fff3e0; color: #e65100; padding: 16px; border-radius: 8px; margin-top: 20px; border: 1px solid #ffcc02; font-weight: 600; }
.btn { display: inline-block; background: #0d47a1; color: #fff; padding: 12px 24px; border-radius: 4px; text-decoration: none; font-weight: 700; margin: 16px 8px 0 0; }
.btn-red { background: #b71c1c; }
</style>
</head>
<body>
<h1>🛒 Dellstore Setup Complete</h1>
<p>Thời gian: <?php echo date('d/m/Y H:i:s'); ?> · WooCommerce <?php echo WC_VERSION; ?></p>
<div class="results">
<?php foreach ( $results as $r ) echo '<div class="result">' . esc_html( $r ) . '</div>'; ?>
</div>
<div class="warning">
    ⚠️ QUAN TRỌNG: Hãy xóa file <code>ds-setup.php</code> khỏi server sau khi setup xong!
</div>
<a href="<?php echo home_url('/'); ?>" class="btn">🏠 Về trang chủ</a>
<a href="<?php echo admin_url(); ?>" class="btn btn-red">⚙️ Admin Panel</a>
</body>
</html>
