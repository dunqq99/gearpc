<?php
/**
 * Single Product Page — Dellstore
 */
defined( 'ABSPATH' ) || exit;

get_header(); // Flatsome xuất toàn bộ HTML + scripts + header đã cấu hình

while ( have_posts() ) : the_post();
    global $product;
    $product = wc_get_product( get_the_ID() );
    if ( ! $product ) continue;

    $id           = $product->get_id();
    $name         = $product->get_name();
    $price        = $product->get_price();
    $regular      = $product->get_regular_price();
    $sale         = $product->get_sale_price();
    $description  = $product->get_description();
    $short_desc   = $product->get_short_description();
    $sku          = $product->get_sku();
    $in_stock     = $product->is_in_stock();
    $stock_qty    = $product->get_stock_quantity();
    $discount_pct = ( $regular && $sale && $regular > 0 ) ? round( ( $regular - $sale ) / $regular * 100 ) : 0;

    // Gallery images
    $gallery_ids  = $product->get_gallery_image_ids();
    $main_img_id  = $product->get_image_id();
    $main_img_url = $main_img_id ? wp_get_attachment_image_url( $main_img_id, 'woocommerce_single' ) : wc_placeholder_img_src( 'woocommerce_single' );
    $main_img_lg  = $main_img_id ? wp_get_attachment_image_url( $main_img_id, 'full' ) : $main_img_url;
?>

<div class="ds-container ds-single-product">
    <?php dellstore_breadcrumb(); ?>

    <div class="ds-product-layout">

        <!-- ════════════════
             LEFT: GALLERY
             ════════════════ -->
        <div class="ds-gallery">
            <div class="ds-main-img-wrap">
                <img src="<?php echo esc_url( $main_img_url ); ?>"
                     alt="<?php echo esc_attr( $name ); ?>"
                     class="ds-main-img"
                     id="ds-main-product-img"
                     data-large="<?php echo esc_url( $main_img_lg ); ?>">
            </div>
            <?php if ( $main_img_id || ! empty( $gallery_ids ) ) : ?>
            <div class="ds-thumbs">
                <?php if ( $main_img_id ) : ?>
                <div class="ds-thumb active" data-large="<?php echo esc_url( $main_img_lg ); ?>"
                     onclick="document.getElementById('ds-main-product-img').src=this.dataset.large;document.querySelectorAll('.ds-thumb').forEach(t=>t.classList.remove('active'));this.classList.add('active')">
                    <img src="<?php echo esc_url( wp_get_attachment_image_url( $main_img_id, 'thumbnail' ) ); ?>" alt="">
                </div>
                <?php endif; ?>
                <?php foreach ( $gallery_ids as $gid ) : ?>
                <div class="ds-thumb" data-large="<?php echo esc_url( wp_get_attachment_image_url( $gid, 'full' ) ); ?>"
                     onclick="document.getElementById('ds-main-product-img').src=this.dataset.large;document.querySelectorAll('.ds-thumb').forEach(t=>t.classList.remove('active'));this.classList.add('active')">
                    <img src="<?php echo esc_url( wp_get_attachment_image_url( $gid, 'thumbnail' ) ); ?>" alt="">
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- ════════════════
             RIGHT: INFO
             ════════════════ -->
        <div class="ds-product-info">
            <h1 class="ds-product-name"><?php echo esc_html( $name ); ?></h1>

            <div class="ds-product-meta">
                <?php if ( $sku ) : ?>
                <span>SKU: <strong><?php echo esc_html( $sku ); ?></strong></span>
                <?php endif; ?>
                <?php if ( $in_stock ) : ?>
                <span class="ds-in-stock">✓ Còn hàng<?php echo $stock_qty ? ' (' . $stock_qty . ')' : ''; ?></span>
                <?php else : ?>
                <span class="ds-out-stock">✗ Hết hàng</span>
                <?php endif; ?>
                <span>Thương hiệu: <strong>Dell</strong></span>
            </div>

            <!-- Giá -->
            <div class="ds-price-block">
                <?php if ( $discount_pct > 0 ) : ?>
                <div>
                    <span class="ds-price-main"><?php echo number_format( $sale, 0, ',', '.' ); ?>₫</span>
                    <span class="ds-price-old"><?php echo number_format( $regular, 0, ',', '.' ); ?>₫</span>
                </div>
                <span class="ds-price-save">🎉 Tiết kiệm <?php echo number_format( $regular - $sale, 0, ',', '.' ); ?>₫ (<?php echo $discount_pct; ?>%)</span>
                <?php else : ?>
                <span class="ds-price-main"><?php echo number_format( $price, 0, ',', '.' ); ?>₫</span>
                <?php endif; ?>
            </div>

            <!-- Mô tả ngắn -->
            <?php if ( $short_desc ) : ?>
            <div style="font-size:14px;color:#424242;margin-bottom:16px;line-height:1.7;border-left:3px solid var(--ds-blue);padding-left:12px">
                <?php echo wp_kses_post( $short_desc ); ?>
            </div>
            <?php endif; ?>

            <!-- Chọn cấu hình (nếu variable product) -->
            <?php if ( $product->is_type( 'variable' ) ) : ?>
            <div style="margin-bottom:16px">
                <?php woocommerce_variable_add_to_cart(); ?>
            </div>
            <?php endif; ?>

            <!-- Số lượng -->
            <?php if ( $in_stock && ! $product->is_type( 'variable' ) ) : ?>
            <div class="ds-qty-wrap">
                <span class="ds-qty-label">Số lượng:</span>
                <div class="ds-qty-input">
                    <button class="ds-qty-btn" type="button" onclick="var el=document.getElementById('ds-qty');if(el.value>1)el.value--;el.dispatchEvent(new Event('change'))">−</button>
                    <input type="number" id="ds-qty" class="ds-qty-num" value="1" min="1" max="<?php echo $stock_qty ?: 99; ?>">
                    <button class="ds-qty-btn" type="button" onclick="var el=document.getElementById('ds-qty');el.value++;el.dispatchEvent(new Event('change'))">+</button>
                </div>
            </div>

            <!-- Nút CTA -->
            <div class="ds-add-to-cart-wrap">
                <button class="ds-btn-add-cart" id="ds-add-to-cart-btn"
                    onclick="jQuery('.ds-btn-cart[data-product-id=<?php echo $id; ?>]').trigger('click')"
                    data-product-id="<?php echo esc_attr( $id ); ?>">
                    🛒 Thêm vào giỏ
                </button>
                <a href="<?php echo esc_url( wc_get_checkout_url() . '?add-to-cart=' . $id ); ?>" class="ds-btn-buy-now">
                    ⚡ Mua ngay
                </a>
            </div>
            <!-- Hidden cart trigger -->
            <button class="ds-btn-cart" data-product-id="<?php echo esc_attr( $id ); ?>" style="display:none"></button>
            <?php elseif ( ! $in_stock ) : ?>
            <div style="background:#f5f5f5;padding:14px;border-radius:8px;color:#757575;margin-bottom:16px">
                Sản phẩm hiện đang hết hàng. <a href="<?php echo home_url('/lien-he/'); ?>" style="color:var(--ds-blue)">Liên hệ tư vấn</a>
            </div>
            <?php endif; ?>

            <!-- Chính sách -->
            <?php dellstore_product_policies(); ?>

        </div><!-- /.ds-product-info -->
    </div><!-- /.ds-product-layout -->

    <!-- ════════════════════════════════════════
         TABS: Mô tả | Thông số | Đánh giá
         ════════════════════════════════════════ -->
    <div style="background:#fff;border-radius:8px;padding:24px;margin-bottom:24px">
        <div style="display:flex;gap:0;border-bottom:2px solid var(--ds-blue);margin-bottom:20px">
            <button class="ds-tab-btn active" data-tab="tab-desc"
                style="background:#fff;border:1px solid #e0e0e0;border-bottom:none;padding:10px 20px;font-size:14px;font-weight:600;cursor:pointer;border-radius:4px 4px 0 0;color:#212121"
                onclick="dellstoreSwitchTab('tab-desc',this)">Mô tả</button>
            <button class="ds-tab-btn" data-tab="tab-specs"
                style="background:#f5f5f5;border:1px solid #e0e0e0;border-bottom:none;padding:10px 20px;font-size:14px;font-weight:600;cursor:pointer;border-radius:4px 4px 0 0;color:#757575;margin-left:4px"
                onclick="dellstoreSwitchTab('tab-specs',this)">Thông số kỹ thuật</button>
            <button class="ds-tab-btn" data-tab="tab-reviews"
                style="background:#f5f5f5;border:1px solid #e0e0e0;border-bottom:none;padding:10px 20px;font-size:14px;font-weight:600;cursor:pointer;border-radius:4px 4px 0 0;color:#757575;margin-left:4px"
                onclick="dellstoreSwitchTab('tab-reviews',this)">Đánh giá (<?php echo $product->get_review_count(); ?>)</button>
        </div>

        <div id="tab-desc" class="ds-tab-panel" style="display:block">
            <?php if ( $description ) :
                echo wp_kses_post( $description );
            else : ?>
                <p style="color:#757575">Chưa có mô tả chi tiết cho sản phẩm này.</p>
            <?php endif; ?>
        </div>

        <div id="tab-specs" class="ds-tab-panel" style="display:none">
            <?php dellstore_product_specs_content(); ?>
        </div>

        <div id="tab-reviews" class="ds-tab-panel" style="display:none">
            <?php comments_template(); ?>
        </div>
    </div>

    <!-- ════════════════════════════════════════
         SẢN PHẨM LIÊN QUAN
         ════════════════════════════════════════ -->
    <?php
    $related = wc_get_related_products( $id, 8 );
    if ( ! empty( $related ) ) : ?>
    <div style="background:#fff;border-radius:8px;padding:20px;margin-bottom:24px">
        <div class="ds-section-head" style="border-bottom:none;margin-bottom:16px">
            <h2 class="ds-section-title">Sản phẩm liên quan</h2>
        </div>
        <div class="ds-products-grid">
            <?php foreach ( $related as $related_id ) :
                $r_product = wc_get_product( $related_id );
                if ( $r_product ) dellstore_render_product_card( $related_id );
            endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

</div><!-- /.ds-container -->

<script>
function dellstoreSwitchTab(targetId, btn) {
    document.querySelectorAll('.ds-tab-panel').forEach(function(p) { p.style.display = 'none'; });
    document.getElementById(targetId).style.display = 'block';
    document.querySelectorAll('.ds-tab-btn').forEach(function(b) {
        b.style.background = '#f5f5f5';
        b.style.color = '#757575';
    });
    btn.style.background = '#fff';
    btn.style.color = '#212121';
}
</script>

<?php
endwhile;

get_footer(); // Flatsome xuất footer + wp_footer() + </body></html>
?>
