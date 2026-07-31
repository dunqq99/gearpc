<?php
/**
 * Homepage — Dellstore (tham khảo layout GearVN)
 * Dùng get_header()/get_footer() của Flatsome để Customizer + UX Builder hoạt động.
 */
defined( 'ABSPATH' ) || exit;

$flash_end = strtotime( 'today 20:00:00' );
if ( $flash_end < time() ) {
    $flash_end = strtotime( 'tomorrow 20:00:00' );
}

get_header(); // Flatsome xuất toàn bộ <html><head><body> + header + nav
?>

<div class="dellstore-homepage">

    <!-- ══════════════════════════════════════════════════
         1. HERO SLIDER
         ══════════════════════════════════════════════════ -->
    <section class="ds-slider" aria-label="Banner chính">
        <div class="ds-slider-track">
            <div class="ds-slide active">
                <img src="https://via.placeholder.com/1280x460/0d47a1/ffffff?text=Dell+XPS+15+2024+—+OLED+3.5K+RTX+4060" alt="Dell XPS 15" loading="eager">
                <div class="ds-slide-content">
                    <h2>Dell XPS 15 2024</h2>
                    <p>Hiệu năng đỉnh cao — Intel Core i7, RTX 4060, OLED 3.5K</p>
                    <a href="<?php echo home_url('/product-category/laptop-dell/xps/'); ?>" class="ds-slide-cta">Mua ngay từ 35.990.000₫</a>
                </div>
            </div>
            <div class="ds-slide">
                <img src="https://via.placeholder.com/1280x460/b71c1c/ffffff?text=Dell+G15+Gaming+—+RTX+4070+165Hz" alt="Dell G15 Gaming" loading="lazy">
                <div class="ds-slide-content">
                    <h2>Dell G15 Gaming</h2>
                    <p>RTX 4070 | 165Hz | Tản nhiệt đỉnh cho game thủ</p>
                    <a href="<?php echo home_url('/product-category/laptop-dell/g-series/'); ?>" class="ds-slide-cta">Khám phá ngay</a>
                </div>
            </div>
            <div class="ds-slide">
                <img src="https://via.placeholder.com/1280x460/1b5e20/ffffff?text=Màn+hình+Dell+UltraSharp+27+4K+USB-C" alt="Dell UltraSharp" loading="lazy">
                <div class="ds-slide-content">
                    <h2>Dell UltraSharp 27"</h2>
                    <p>4K IPS | USB-C 90W | Chuẩn màu Pantone — Dành cho designer</p>
                    <a href="<?php echo home_url('/product-category/man-hinh-dell/'); ?>" class="ds-slide-cta">Xem màn hình</a>
                </div>
            </div>
        </div>
        <button class="ds-slider-btn ds-slider-prev" aria-label="Trước">&#8249;</button>
        <button class="ds-slider-btn ds-slider-next" aria-label="Sau">&#8250;</button>
        <div class="ds-slider-dots">
            <button class="ds-dot active"></button>
            <button class="ds-dot"></button>
            <button class="ds-dot"></button>
        </div>
    </section>

    <div class="ds-container">

        <!-- ══════════════════════════════════════════════════
             2. DANH MỤC SẢN PHẨM
             ══════════════════════════════════════════════════ -->
        <section class="ds-section ds-categories">
            <div class="ds-section-head" style="border-bottom:none;margin-bottom:16px">
                <h2 class="ds-section-title">Danh mục sản phẩm</h2>
            </div>
            <div class="ds-cat-grid">
                <a href="<?php echo home_url('/product-category/laptop-dell/'); ?>" class="ds-cat-item">
                    <span class="ds-cat-icon">💻</span><span class="ds-cat-name">Laptop Dell</span>
                </a>
                <a href="<?php echo home_url('/product-category/laptop-dell/g-series/'); ?>" class="ds-cat-item">
                    <span class="ds-cat-icon">🎮</span><span class="ds-cat-name">Gaming</span>
                </a>
                <a href="<?php echo home_url('/product-category/laptop-dell/xps/'); ?>" class="ds-cat-item">
                    <span class="ds-cat-icon">✨</span><span class="ds-cat-name">XPS</span>
                </a>
                <a href="<?php echo home_url('/product-category/laptop-dell/inspiron/'); ?>" class="ds-cat-item">
                    <span class="ds-cat-icon">📘</span><span class="ds-cat-name">Inspiron</span>
                </a>
                <a href="<?php echo home_url('/product-category/pc-dell/'); ?>" class="ds-cat-item">
                    <span class="ds-cat-icon">🖥️</span><span class="ds-cat-name">PC Dell</span>
                </a>
                <a href="<?php echo home_url('/product-category/man-hinh-dell/'); ?>" class="ds-cat-item">
                    <span class="ds-cat-icon">🖵</span><span class="ds-cat-name">Màn hình</span>
                </a>
                <a href="<?php echo home_url('/product-category/phu-kien-dell/chuot/'); ?>" class="ds-cat-item">
                    <span class="ds-cat-icon">🖱️</span><span class="ds-cat-name">Chuột Dell</span>
                </a>
                <a href="<?php echo home_url('/product-category/phu-kien-dell/ban-phim/'); ?>" class="ds-cat-item">
                    <span class="ds-cat-icon">⌨️</span><span class="ds-cat-name">Bàn phím</span>
                </a>
                <a href="<?php echo home_url('/product-category/laptop-dell/vostro/'); ?>" class="ds-cat-item">
                    <span class="ds-cat-icon">💼</span><span class="ds-cat-name">Vostro</span>
                </a>
                <a href="<?php echo home_url('/product-category/phu-kien-dell/hub-dock/'); ?>" class="ds-cat-item">
                    <span class="ds-cat-icon">🔌</span><span class="ds-cat-name">Hub & Dock</span>
                </a>
            </div>
        </section>

    </div><!-- /.ds-container -->

    <!-- ══════════════════════════════════════════════════
         3. FLASH SALE
         ══════════════════════════════════════════════════ -->
    <section class="ds-flashsale">
        <div class="ds-container">
            <div class="ds-flash-header">
                <div class="ds-flash-title">
                    <span class="ds-flash-icon">⚡</span>
                    <h2>Flash Sale</h2>
                </div>
                <div class="ds-countdown" data-end="<?php echo esc_attr( $flash_end ); ?>">
                    <div class="ds-cd-unit"><span class="ds-cd-num ds-cd-hours">00</span><span class="ds-cd-label">Giờ</span></div>
                    <span class="ds-cd-sep">:</span>
                    <div class="ds-cd-unit"><span class="ds-cd-num ds-cd-mins">00</span><span class="ds-cd-label">Phút</span></div>
                    <span class="ds-cd-sep">:</span>
                    <div class="ds-cd-unit"><span class="ds-cd-num ds-cd-secs">00</span><span class="ds-cd-label">Giây</span></div>
                </div>
                <div class="ds-flash-tabs">
                    <button class="ds-flash-tab active" data-target="flash-laptop">Laptop</button>
                    <button class="ds-flash-tab" data-target="flash-pc">PC</button>
                    <button class="ds-flash-tab" data-target="flash-manhinh">Màn hình</button>
                    <button class="ds-flash-tab" data-target="flash-phukien">Phụ kiện</button>
                </div>
            </div>

            <?php
            $flash_tabs = array(
                'flash-laptop'  => 'laptop-dell',
                'flash-pc'      => 'pc-dell',
                'flash-manhinh' => 'man-hinh-dell',
                'flash-phukien' => 'phu-kien-dell',
            );
            $first = true;
            foreach ( $flash_tabs as $panel_id => $cat_slug ) :
                $flash_q = new WP_Query( array(
                    'post_type'      => 'product',
                    'post_status'    => 'publish',
                    'posts_per_page' => 4,
                    'tax_query'      => array( array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => $cat_slug ) ),
                    'meta_query'     => array( array( 'key' => '_sale_price', 'value' => '', 'compare' => '!=' ) ),
                    'orderby'  => 'meta_value_num',
                    'meta_key' => 'total_sales',
                    'order'    => 'DESC',
                ) );
            ?>
            <div class="ds-flash-panel <?php echo $first ? 'active' : ''; ?>" id="<?php echo esc_attr( $panel_id ); ?>">
                <?php if ( $flash_q->have_posts() ) : ?>
                <div class="ds-flash-products">
                    <?php while ( $flash_q->have_posts() ) : $flash_q->the_post();
                        $fp       = wc_get_product( get_the_ID() );
                        if ( ! $fp ) continue;
                        $freg     = $fp->get_regular_price();
                        $fsale    = $fp->get_sale_price();
                        $fpct     = ( $freg && $fsale ) ? round( ( $freg - $fsale ) / $freg * 100 ) : 0;
                        $fsold    = (int) get_post_meta( get_the_ID(), 'total_sales', true );
                    ?>
                    <a href="<?php the_permalink(); ?>" class="ds-flash-card">
                        <img src="<?php echo get_the_post_thumbnail_url( get_the_ID(), 'thumbnail' ) ?: wc_placeholder_img_src(); ?>" alt="<?php the_title_attribute(); ?>" class="ds-flash-card-img" loading="lazy">
                        <div class="ds-flash-card-body">
                            <div class="ds-flash-card-name"><?php the_title(); ?></div>
                            <div class="ds-flash-price"><?php echo number_format( $fsale ?: $fp->get_price(), 0, ',', '.' ); ?>₫</div>
                            <?php if ( $fpct > 0 ) : ?><div class="ds-flash-old-price"><?php echo number_format( $freg, 0, ',', '.' ); ?>₫</div><?php endif; ?>
                            <div class="ds-flash-progress"><div class="ds-flash-progress-bar" style="width:<?php echo min( 85, $fsold * 2 ); ?>%"></div></div>
                            <div class="ds-flash-sold">Đã bán <?php echo $fsold ?: rand(5,50); ?></div>
                        </div>
                    </a>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
                <?php else : ?>
                <p style="color:rgba(255,255,255,.7);text-align:center;padding:30px">Chưa có sản phẩm Flash Sale trong danh mục này.</p>
                <?php endif; ?>
            </div>
            <?php $first = false; endforeach; ?>
        </div>
    </section>

    <div class="ds-container">

        <!-- ══════════════════════════════════════════════════
             4. SUB-BANNERS
             ══════════════════════════════════════════════════ -->
        <section class="ds-section ds-subbanners">
            <div class="ds-sub-grid">
                <a href="<?php echo home_url('/product-category/laptop-dell/'); ?>" class="ds-sub-banner">
                    <img src="https://via.placeholder.com/320x120/1565c0/ffffff?text=Laptop+Dell+Giảm+Đến+20%25" alt="Laptop Dell" loading="lazy">
                </a>
                <a href="<?php echo home_url('/product-category/man-hinh-dell/gaming/'); ?>" class="ds-sub-banner">
                    <img src="https://via.placeholder.com/320x120/0d47a1/ffffff?text=Màn+Hình+Gaming+Dell" alt="Màn hình Gaming" loading="lazy">
                </a>
                <a href="<?php echo home_url('/product-category/pc-dell/'); ?>" class="ds-sub-banner">
                    <img src="https://via.placeholder.com/320x120/b71c1c/ffffff?text=PC+Dell+OptiPlex+Văn+Phòng" alt="PC Dell" loading="lazy">
                </a>
                <a href="<?php echo home_url('/product-category/phu-kien-dell/'); ?>" class="ds-sub-banner">
                    <img src="https://via.placeholder.com/320x120/2e7d32/ffffff?text=Phụ+Kiện+Dell+Chính+Hãng" alt="Phụ kiện Dell" loading="lazy">
                </a>
            </div>
        </section>

        <!-- ══════════════════════════════════════════════════
             5. LAPTOP DELL BÁN CHẠY
             ══════════════════════════════════════════════════ -->
        <section class="ds-section ds-collection">
            <?php dellstore_section_header(
                'Laptop Dell bán chạy',
                '🚚 Miễn phí giao hàng',
                array(
                    array( 'label' => 'Inspiron',  'url' => home_url('/product-category/laptop-dell/inspiron/') ),
                    array( 'label' => 'XPS',       'url' => home_url('/product-category/laptop-dell/xps/') ),
                    array( 'label' => 'G-Series',  'url' => home_url('/product-category/laptop-dell/g-series/') ),
                    array( 'label' => 'Vostro',    'url' => home_url('/product-category/laptop-dell/vostro/') ),
                    array( 'label' => 'Alienware', 'url' => home_url('/product-category/laptop-dell/alienware/') ),
                ),
                home_url('/product-category/laptop-dell/')
            ); ?>
            <div class="ds-collection-wrap">
                <button class="ds-scroll-btn ds-scroll-prev" aria-label="Trước">&#8249;</button>
                <div class="ds-products-row">
                    <?php
                    $q = dellstore_get_products( 'laptop-dell', 10 );
                    if ( $q->have_posts() ) {
                        while ( $q->have_posts() ) { $q->the_post(); dellstore_render_product_card(); }
                        wp_reset_postdata();
                    } else {
                        echo '<p style="padding:20px;color:#757575">Chưa có sản phẩm laptop.</p>';
                    }
                    ?>
                </div>
                <button class="ds-scroll-btn ds-scroll-next" aria-label="Sau">&#8250;</button>
            </div>
        </section>

        <!-- ══════════════════════════════════════════════════
             6. PC DELL BÁN CHẠY
             ══════════════════════════════════════════════════ -->
        <section class="ds-section ds-collection">
            <?php dellstore_section_header(
                'PC Dell bán chạy',
                '💳 Trả góp 0%',
                array(
                    array( 'label' => 'OptiPlex',       'url' => home_url('/product-category/pc-dell/optiplex/') ),
                    array( 'label' => 'Vostro Desktop', 'url' => home_url('/product-category/pc-dell/vostro-desktop/') ),
                    array( 'label' => 'XPS Desktop',    'url' => home_url('/product-category/pc-dell/xps-desktop/') ),
                    array( 'label' => 'Alienware',      'url' => home_url('/product-category/pc-dell/alienware-desktop/') ),
                ),
                home_url('/product-category/pc-dell/')
            ); ?>
            <div class="ds-collection-wrap">
                <button class="ds-scroll-btn ds-scroll-prev" aria-label="Trước">&#8249;</button>
                <div class="ds-products-row">
                    <?php
                    $q = dellstore_get_products( 'pc-dell', 10 );
                    if ( $q->have_posts() ) {
                        while ( $q->have_posts() ) { $q->the_post(); dellstore_render_product_card(); }
                        wp_reset_postdata();
                    } else {
                        echo '<p style="padding:20px;color:#757575">Chưa có sản phẩm PC.</p>';
                    }
                    ?>
                </div>
                <button class="ds-scroll-btn ds-scroll-next" aria-label="Sau">&#8250;</button>
            </div>
        </section>

        <!-- ══════════════════════════════════════════════════
             7. PROMOTIONAL BANNERS
             ══════════════════════════════════════════════════ -->
        <section class="ds-section ds-banners">
            <div class="ds-banners-grid">
                <a href="<?php echo home_url('/product-category/laptop-dell/xps/'); ?>" class="ds-banner-link">
                    <img src="https://via.placeholder.com/620x160/0d47a1/ffffff?text=Dell+XPS+—+Mỏng+nhẹ+cao+cấp+|+Giảm+đến+5+triệu" alt="Dell XPS" loading="lazy">
                </a>
                <a href="<?php echo home_url('/product-category/laptop-dell/g-series/'); ?>" class="ds-banner-link">
                    <img src="https://via.placeholder.com/620x160/b71c1c/ffffff?text=Dell+G-Series+Gaming+|+RTX+4070+từ+28+triệu" alt="Dell Gaming" loading="lazy">
                </a>
            </div>
        </section>

        <!-- ══════════════════════════════════════════════════
             8. MÀN HÌNH DELL
             ══════════════════════════════════════════════════ -->
        <section class="ds-section ds-collection">
            <?php dellstore_section_header(
                'Màn hình Dell chính hãng',
                '🖥️ Giao hàng toàn quốc',
                array(
                    array( 'label' => 'Gaming',    'url' => home_url('/product-category/man-hinh-dell/gaming/') ),
                    array( 'label' => 'Văn phòng', 'url' => home_url('/product-category/man-hinh-dell/van-phong/') ),
                ),
                home_url('/product-category/man-hinh-dell/')
            ); ?>
            <div class="ds-collection-wrap">
                <button class="ds-scroll-btn ds-scroll-prev" aria-label="Trước">&#8249;</button>
                <div class="ds-products-row">
                    <?php
                    $q = dellstore_get_products( 'man-hinh-dell', 8 );
                    if ( $q->have_posts() ) {
                        while ( $q->have_posts() ) { $q->the_post(); dellstore_render_product_card(); }
                        wp_reset_postdata();
                    } else {
                        echo '<p style="padding:20px;color:#757575">Chưa có sản phẩm màn hình.</p>';
                    }
                    ?>
                </div>
                <button class="ds-scroll-btn ds-scroll-next" aria-label="Sau">&#8250;</button>
            </div>
        </section>

        <!-- ══════════════════════════════════════════════════
             9. PHỤ KIỆN DELL
             ══════════════════════════════════════════════════ -->
        <section class="ds-section ds-collection">
            <?php dellstore_section_header(
                'Phụ kiện Dell bán chạy',
                '🎁 Quà tặng kèm',
                array(
                    array( 'label' => 'Chuột',     'url' => home_url('/product-category/phu-kien-dell/chuot/') ),
                    array( 'label' => 'Bàn phím',  'url' => home_url('/product-category/phu-kien-dell/ban-phim/') ),
                    array( 'label' => 'Hub & Dock', 'url' => home_url('/product-category/phu-kien-dell/hub-dock/') ),
                ),
                home_url('/product-category/phu-kien-dell/')
            ); ?>
            <div class="ds-collection-wrap">
                <button class="ds-scroll-btn ds-scroll-prev" aria-label="Trước">&#8249;</button>
                <div class="ds-products-row">
                    <?php
                    $q = dellstore_get_products( 'phu-kien-dell', 8 );
                    if ( $q->have_posts() ) {
                        while ( $q->have_posts() ) { $q->the_post(); dellstore_render_product_card(); }
                        wp_reset_postdata();
                    } else {
                        echo '<p style="padding:20px;color:#757575">Chưa có sản phẩm phụ kiện.</p>';
                    }
                    ?>
                </div>
                <button class="ds-scroll-btn ds-scroll-next" aria-label="Sau">&#8250;</button>
            </div>
        </section>

        <!-- ══════════════════════════════════════════════════
             10. CHUYÊN TRANG KHUYẾN MÃI
             ══════════════════════════════════════════════════ -->
        <section class="ds-section ds-promo-pages">
            <div class="ds-section-head" style="border-bottom:none;margin-bottom:16px">
                <h2 class="ds-section-title">Chuyên trang khuyến mãi</h2>
                <a href="<?php echo home_url('/khuyen-mai/'); ?>" class="ds-sec-see-all">Xem tất cả</a>
            </div>
            <div class="ds-promo-grid">
                <a href="<?php echo home_url('/khuyen-mai/'); ?>" class="ds-promo-card">
                    <img src="https://via.placeholder.com/280x100/f57c00/ffffff?text=Deals+Hàng+Ngày" alt="" loading="lazy">
                </a>
                <a href="<?php echo home_url('/product-category/laptop-dell/g-series/'); ?>" class="ds-promo-card">
                    <img src="https://via.placeholder.com/280x100/b71c1c/ffffff?text=Gaming+Zone" alt="" loading="lazy">
                </a>
                <a href="<?php echo home_url('/product-category/laptop-dell/vostro/'); ?>" class="ds-promo-card">
                    <img src="https://via.placeholder.com/280x100/0d47a1/ffffff?text=Văn+Phòng+Pro" alt="" loading="lazy">
                </a>
                <a href="<?php echo home_url('/product-category/phu-kien-dell/'); ?>" class="ds-promo-card">
                    <img src="https://via.placeholder.com/280x100/2e7d32/ffffff?text=Phụ+Kiện+Chính+Hãng" alt="" loading="lazy">
                </a>
            </div>
        </section>

        <!-- ══════════════════════════════════════════════════
             11. TIN TỨC & ĐÁNH GIÁ
             ══════════════════════════════════════════════════ -->
        <section class="ds-section ds-blog">
            <div class="ds-section-head" style="border-bottom:none;margin-bottom:16px">
                <h2 class="ds-section-title">Tin tức công nghệ</h2>
                <a href="<?php echo home_url('/blog/'); ?>" class="ds-sec-see-all">Xem tất cả</a>
            </div>
            <?php
            $blog_q = new WP_Query( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 4, 'orderby' => 'date', 'order' => 'DESC' ) );
            $blog_placeholders = array(
                'Đánh giá Dell XPS 15 2024 — Màn hình OLED 3.5K, hiệu năng Core i7',
                'Dell Inspiron 15 3530 — Laptop văn phòng đáng mua nhất tầm 15 triệu',
                'Dell G15 Gaming RTX 4060 — Hiệu năng gaming vượt trội 2024',
                'Màn hình Dell UltraSharp 27" 4K — Review cho dân đồ họa',
            );
            ?>
            <div class="ds-blog-grid">
                <?php if ( $blog_q->have_posts() ) :
                    while ( $blog_q->have_posts() ) : $blog_q->the_post(); ?>
                    <a href="<?php the_permalink(); ?>" class="ds-blog-card">
                        <?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium', array( 'class' => 'ds-blog-card-img', 'loading' => 'lazy' ) );
                        else : ?><img src="https://via.placeholder.com/320x150/e8f0fe/0d47a1?text=Tin+tức" alt="" class="ds-blog-card-img" loading="lazy"><?php endif; ?>
                        <div class="ds-blog-card-body">
                            <div class="ds-blog-card-date"><?php echo get_the_date('d/m/Y'); ?></div>
                            <div class="ds-blog-card-title"><?php the_title(); ?></div>
                        </div>
                    </a>
                    <?php endwhile; wp_reset_postdata();
                else :
                    foreach ( $blog_placeholders as $idx => $ptitle ) : ?>
                    <div class="ds-blog-card">
                        <img src="https://via.placeholder.com/320x150/e8f0fe/0d47a1?text=Blog+<?php echo ($idx+1); ?>" alt="" class="ds-blog-card-img" loading="lazy">
                        <div class="ds-blog-card-body">
                            <div class="ds-blog-card-date">01/07/2026</div>
                            <div class="ds-blog-card-title"><?php echo esc_html( $ptitle ); ?></div>
                        </div>
                    </div>
                    <?php endforeach;
                endif; ?>
            </div>
        </section>

    </div><!-- /.ds-container -->

</div><!-- /.dellstore-homepage -->

<?php get_footer(); // Flatsome xuất footer + wp_footer() + </body></html> ?>
