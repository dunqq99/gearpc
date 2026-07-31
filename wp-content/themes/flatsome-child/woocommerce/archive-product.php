<?php
/**
 * Product Archive / Category Page — Dellstore
 * Layout: Sidebar filter (trái) + Product grid (phải), giống GearVN
 */
defined( 'ABSPATH' ) || exit;

get_header(); // Flatsome xuất toàn bộ HTML + scripts + header đã cấu hình
?>

<div class="ds-container">
    <?php dellstore_breadcrumb(); ?>

    <div class="ds-archive-header" style="margin-bottom:16px">
        <?php if ( is_product_category() ) : ?>
            <h1 style="font-size:22px;font-weight:700;margin:0 0 4px"><?php single_term_title(); ?></h1>
            <?php
            $desc = term_description();
            if ( $desc ) echo '<div style="font-size:13px;color:#616161;margin-bottom:8px">' . wp_trim_words( strip_tags( $desc ), 30 ) . '</div>';
            ?>
        <?php elseif ( is_shop() ) : ?>
            <h1 style="font-size:22px;font-weight:700;margin:0 0 4px">Tất cả sản phẩm Dell</h1>
        <?php elseif ( is_search() ) : ?>
            <h1 style="font-size:22px;font-weight:700;margin:0 0 4px">Kết quả tìm kiếm: "<?php echo esc_html( get_search_query() ); ?>"</h1>
        <?php endif; ?>
    </div>

    <div class="ds-archive-wrap">

        <!-- ════════════════════════════════════════
             SIDEBAR: BỘ LỌC SẢN PHẨM
             ════════════════════════════════════════ -->
        <aside class="ds-filter-sidebar">
            <form id="ds-filter-form"
                  data-category="<?php echo is_product_category() ? get_queried_object()->slug : ''; ?>">

                <div class="ds-filter-title">
                    🔽 Bộ lọc
                    <button type="button" id="ds-filter-reset">Xóa lọc</button>
                </div>

                <!-- Sắp xếp -->
                <div class="ds-filter-group">
                    <div class="ds-filter-group-title">Sắp xếp theo</div>
                    <select class="ds-sort-select" style="width:100%;border:1px solid #e0e0e0;border-radius:4px;padding:8px;font-size:13px;font-family:inherit">
                        <option value="popularity">Nổi bật</option>
                        <option value="price_asc">Giá tăng dần</option>
                        <option value="price_desc">Giá giảm dần</option>
                        <option value="latest">Mới nhất</option>
                    </select>
                </div>

                <!-- Giá -->
                <div class="ds-filter-group">
                    <div class="ds-filter-group-title">Khoảng giá (₫)</div>
                    <div class="ds-price-inputs">
                        <input type="number" id="ds-price-min" class="ds-price-input" placeholder="Từ" min="0" step="1000000">
                        <span style="color:#9e9e9e">—</span>
                        <input type="number" id="ds-price-max" class="ds-price-input" placeholder="Đến" min="0" step="1000000">
                    </div>
                    <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:8px">
                        <?php
                        $price_ranges = array(
                            array('Dưới 15tr', 0, 15000000),
                            array('15–25tr', 15000000, 25000000),
                            array('25–40tr', 25000000, 40000000),
                            array('Trên 40tr', 40000000, 999999999),
                        );
                        foreach ( $price_ranges as $pr ) : ?>
                        <button type="button" class="ds-price-tag"
                            onclick="document.getElementById('ds-price-min').value='<?php echo $pr[1]; ?>';document.getElementById('ds-price-max').value='<?php echo $pr[2]; ?>';jQuery('#ds-filter-form').trigger('pricerange')"
                            style="background:#f5f5f5;border:1px solid #e0e0e0;border-radius:12px;padding:4px 10px;font-size:12px;cursor:pointer">
                            <?php echo esc_html( $pr[0] ); ?>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- CPU -->
                <?php
                $cpu_terms = get_terms( array( 'taxonomy' => 'pa_cpu', 'hide_empty' => true ) );
                if ( ! is_wp_error( $cpu_terms ) && ! empty( $cpu_terms ) ) : ?>
                <div class="ds-filter-group">
                    <div class="ds-filter-group-title">CPU</div>
                    <?php foreach ( $cpu_terms as $term ) : ?>
                    <div class="ds-filter-check-wrap">
                        <input type="checkbox" class="ds-filter-check" id="cpu-<?php echo esc_attr( $term->slug ); ?>"
                               value="<?php echo esc_attr( $term->slug ); ?>" data-type="cpu">
                        <label for="cpu-<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?> (<?php echo $term->count; ?>)</label>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- RAM -->
                <?php
                $ram_terms = get_terms( array( 'taxonomy' => 'pa_ram', 'hide_empty' => true ) );
                if ( ! is_wp_error( $ram_terms ) && ! empty( $ram_terms ) ) : ?>
                <div class="ds-filter-group">
                    <div class="ds-filter-group-title">RAM</div>
                    <?php foreach ( $ram_terms as $term ) : ?>
                    <div class="ds-filter-check-wrap">
                        <input type="checkbox" class="ds-filter-check" id="ram-<?php echo esc_attr( $term->slug ); ?>"
                               value="<?php echo esc_attr( $term->slug ); ?>" data-type="ram">
                        <label for="ram-<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></label>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Ổ cứng -->
                <?php
                $storage_terms = get_terms( array( 'taxonomy' => 'pa_o-cung', 'hide_empty' => true ) );
                if ( ! is_wp_error( $storage_terms ) && ! empty( $storage_terms ) ) : ?>
                <div class="ds-filter-group">
                    <div class="ds-filter-group-title">Ổ cứng</div>
                    <?php foreach ( $storage_terms as $term ) : ?>
                    <div class="ds-filter-check-wrap">
                        <input type="checkbox" class="ds-filter-check" id="storage-<?php echo esc_attr( $term->slug ); ?>"
                               value="<?php echo esc_attr( $term->slug ); ?>" data-type="storage">
                        <label for="storage-<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></label>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

            </form>
        </aside>

        <!-- ════════════════════════════════════════
             MAIN: PRODUCT GRID
             ════════════════════════════════════════ -->
        <div class="ds-archive-main">
            <div class="ds-archive-toolbar">
                <span class="ds-product-count-text" id="ds-product-count">
                    <?php echo wc_get_loop_prop( 'total' ) ?: $GLOBALS['wp_query']->found_posts; ?> sản phẩm
                </span>
                <div style="display:flex;gap:8px;align-items:center">
                    <button class="ds-mobile-filter-btn" onclick="document.querySelector('.ds-filter-sidebar').classList.toggle('open')"
                        style="display:none;background:var(--ds-blue);color:#fff;border:none;padding:8px 14px;border-radius:4px;cursor:pointer;font-size:13px">
                        🔽 Bộ lọc
                    </button>
                </div>
            </div>

            <div class="ds-products-container" id="ds-products-container">
                <?php if ( have_posts() ) : ?>
                <div class="ds-products-grid">
                    <?php while ( have_posts() ) : the_post(); dellstore_render_product_card(); endwhile; ?>
                </div>
                <?php else : ?>
                <div class="ds-no-products">
                    <p>Không tìm thấy sản phẩm nào.</p>
                    <a href="<?php echo home_url('/cua-hang/'); ?>" class="ds-btn-buy" style="display:inline-block;margin-top:12px">Xem tất cả sản phẩm</a>
                </div>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <div id="ds-pagination">
                <?php
                global $wp_query;
                $total_pages = $wp_query->max_num_pages;
                $current     = max( 1, get_query_var( 'paged' ) );
                if ( $total_pages > 1 ) :
                    if ( $current > 1 ) echo '<button class="ds-page-btn" data-page="' . ( $current - 1 ) . '">‹ Trước</button>';
                    for ( $i = 1; $i <= $total_pages; $i++ ) :
                        echo '<button class="ds-page-btn' . ( $i === $current ? ' active' : '' ) . '" data-page="' . $i . '">' . $i . '</button>';
                    endfor;
                    if ( $current < $total_pages ) echo '<button class="ds-page-btn" data-page="' . ( $current + 1 ) . '">Sau ›</button>';
                endif;
                ?>
            </div>

        </div><!-- /.ds-archive-main -->
    </div><!-- /.ds-archive-wrap -->

    <!-- SEO Description (nếu có) -->
    <?php if ( is_product_category() ) :
        $full_desc = term_description();
        if ( $full_desc ) : ?>
    <div style="background:#fff;border-radius:8px;padding:20px;margin-top:24px;font-size:14px;color:#424242;line-height:1.7">
        <?php echo wp_kses_post( $full_desc ); ?>
    </div>
    <?php endif; endif; ?>

</div><!-- /.ds-container -->

<?php get_footer(); // Flatsome xuất footer + wp_footer() + </body></html> ?>
