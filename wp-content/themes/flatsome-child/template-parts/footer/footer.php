<?php
/**
 * Custom SEO Footer for Flatsome Child.
 *
 * @package flatsome-child
 */

do_action('flatsome_before_footer'); 
?>

<div class="mmo-footer-top" style="background: #0f172a; color: #94a3b8; padding: 70px 0 40px; border-bottom: 1px solid rgba(255,255,255,0.06); position: relative; overflow: hidden;" itemscope itemtype="https://schema.org/WPFooter">
    <!-- Decorative background elements -->
    <div style="position: absolute; bottom: -50px; right: -50px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(185,37,106,0.05) 0%, transparent 70%); pointer-events: none; z-index: 1;"></div>
    <div style="position: absolute; top: -50px; left: -50px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(59,130,246,0.03) 0%, transparent 70%); pointer-events: none; z-index: 1;"></div>

    <div class="container" style="position: relative; z-index: 2;">
        <div class="row" style="display: flex; flex-wrap: wrap; margin: 0 -15px;">
            <!-- Column 1: Brand Info -->
            <div class="col large-4 medium-6 small-12" style="padding: 0 15px; margin-bottom: 35px;">
                <div class="mmo-footer-brand" itemscope itemtype="https://schema.org/Organization">
                    <h3 itemprop="name" style="color: #ffffff; font-weight: 800; font-size: 25px; margin-top: 0; margin-bottom: 18px; letter-spacing: -0.5px; display: flex; align-items: center; gap: 8px;">
                        KIẾM TIỀN <span style="color: #b9256a;">ONLINE</span>
                    </h3>
                    <p itemprop="description" style="font-size: 14px; line-height: 1.7; color: #94a3b8; margin-bottom: 22px;">
                        Cộng đồng chia sẻ kiến thức kiếm tiền online (MMO), Tiếp thị liên kết (Affiliate), Săn Airdrop & Crypto, Dropshipping và Kinh doanh trực tuyến hàng đầu Việt Nam. Nơi học hỏi các mẹo, thủ thuật thực chiến giúp bạn gia tăng thu nhập thụ động an toàn và bền vững.
                    </p>
                    
                    <!-- Social Buttons with Micro-animations -->
                    <div class="mmo-footer-social" style="display: flex; gap: 12px;">
                        <a href="https://facebook.com" target="_blank" rel="noopener nofollow" title="Theo dõi Cộng đồng Kiếm Tiền Online trên Facebook" class="social-icon-btn fb" style="width: 38px; height: 38px; border-radius: 50%; background: rgba(255,255,255,0.04); display: flex; align-items: center; justify-content: center; color: #94a3b8; text-decoration: none;">
                            <i class="icon-facebook" style="font-size: 16px;"></i>
                        </a>
                        <a href="https://twitter.com" target="_blank" rel="noopener nofollow" title="Theo dõi chúng tôi trên Twitter" class="social-icon-btn tw" style="width: 38px; height: 38px; border-radius: 50%; background: rgba(255,255,255,0.04); display: flex; align-items: center; justify-content: center; color: #94a3b8; text-decoration: none;">
                            <i class="icon-twitter" style="font-size: 16px;"></i>
                        </a>
                        <a href="mailto:support@kiemtienonline.com" title="Gửi email cho Ban Quản Trị" class="social-icon-btn email" style="width: 38px; height: 38px; border-radius: 50%; background: rgba(255,255,255,0.04); display: flex; align-items: center; justify-content: center; color: #94a3b8; text-decoration: none;">
                            <i class="icon-envelop" style="font-size: 16px;"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Column 2: Forum Categories -->
            <div class="col large-2 medium-6 small-12" style="padding: 0 15px; margin-bottom: 35px;">
                <h4 style="color: #ffffff; font-weight: 700; font-size: 15px; margin-top: 0; margin-bottom: 22px; text-transform: uppercase; letter-spacing: 0.8px; border-left: 3px solid #b9256a; padding-left: 10px; line-height: 1.2;">Chuyên mục chính</h4>
                <ul style="list-style: none; padding: 0; margin: 0; font-size: 14px;">
                    <?php
                    $categories = get_terms( array(
                        'taxonomy'   => 'forum_category',
                        'hide_empty' => false,
                        'number'     => 5
                    ) );
                    if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) :
                        foreach ( $categories as $cat ) :
                            ?>
                            <li style="margin-bottom: 12px;">
                                <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" title="<?php echo esc_attr( $cat->description ); ?>" style="text-decoration: none;" class="footer-link">
                                    <?php echo esc_html( $cat->name ); ?>
                                </a>
                            </li>
                            <?php
                        endforeach;
                    else :
                        ?>
                        <li style="margin-bottom: 12px;"><a href="<?php echo esc_url( home_url( '/forum-category/tiep-thi-lien-ket/' ) ); ?>" class="footer-link" title="Kiếm tiền Tiếp thị liên kết">Tiếp thị liên kết</a></li>
                        <li style="margin-bottom: 12px;"><a href="<?php echo esc_url( home_url( '/forum-category/san-airdrop-crypto/' ) ); ?>" class="footer-link" title="Kiếm tiền Airdrop & Coin">Săn Airdrop & Crypto</a></li>
                        <li style="margin-bottom: 12px;"><a href="<?php echo esc_url( home_url( '/forum-category/meo-thu-thuat-mmo/' ) ); ?>" class="footer-link" title="Mẹo, tricks, tool kiếm tiền">Mẹo & Thủ thuật MMO</a></li>
                        <li style="margin-bottom: 12px;"><a href="<?php echo esc_url( home_url( '/forum-category/kinh-doanh-online-dropshipping/' ) ); ?>" class="footer-link" title="Bán hàng online & Dropship">Kinh doanh & Dropship</a></li>
                        <li style="margin-bottom: 12px;"><a href="<?php echo esc_url( home_url( '/forum-category/freelancer-dich-vu-mmo/' ) ); ?>" class="footer-link" title="Dịch vụ MMO và Freelancer">Freelancer & Dịch vụ</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Column 3: Useful Resources -->
            <div class="col large-2 medium-6 small-12" style="padding: 0 15px; margin-bottom: 35px;">
                <h4 style="color: #ffffff; font-weight: 700; font-size: 15px; margin-top: 0; margin-bottom: 22px; text-transform: uppercase; letter-spacing: 0.8px; border-left: 3px solid #b9256a; padding-left: 10px; line-height: 1.2;">Học MMO & SEO</h4>
                <ul style="list-style: none; padding: 0; margin: 0; font-size: 14px;">
                    <li style="margin-bottom: 12px;"><a href="<?php echo esc_url( home_url( '/category/huong-dan-mmo/' ) ); ?>" title="Hướng dẫn Kiếm tiền Online chi tiết nhất" style="text-decoration: none;" class="footer-link">Hướng dẫn MMO</a></li>
                    <li style="margin-bottom: 12px;"><a href="<?php echo esc_url( home_url( '/category/meo-tricks/' ) ); ?>" title="Mẹo và Thủ thuật làm MMO thực chiến" style="text-decoration: none;" class="footer-link">Mẹo & Tricks MMO</a></li>
                    <li style="margin-bottom: 12px;"><a href="<?php echo esc_url( home_url( '/forum/' ) ); ?>" title="Xem danh sách bài thảo luận sôi nổi" style="text-decoration: none;" class="footer-link">Diễn đàn thảo luận</a></li>
                    <li style="margin-bottom: 12px;"><a href="<?php echo esc_url( home_url( '/forum#mmo-post-box' ) ); ?>" title="Đăng câu hỏi, bài viết mới lên diễn đàn" style="text-decoration: none;" class="footer-link">Đăng bài thảo luận mới</a></li>
                    <li style="margin-bottom: 12px;"><a href="<?php echo esc_url( home_url( '/sitemap/' ) ); ?>" title="Sơ đồ trang web diễn đàn & portal" style="text-decoration: none;" class="footer-link">Sitemap Diễn đàn</a></li>
                </ul>
            </div>

            <!-- Column 4: Newsletter Subscription -->
            <div class="col large-4 medium-6 small-12" style="padding: 0 15px; margin-bottom: 35px;">
                <h4 style="color: #ffffff; font-weight: 700; font-size: 15px; margin-top: 0; margin-bottom: 22px; text-transform: uppercase; letter-spacing: 0.8px; border-left: 3px solid #b9256a; padding-left: 10px; line-height: 1.2;">Bản tin MMO độc quyền</h4>
                <p style="font-size: 13px; line-height: 1.6; color: #94a3b8; margin-bottom: 18px;">
                    Đăng ký nhận thông báo về các kèo airdrop chất lượng, thủ thuật hack traffic, tăng sales và các bài hướng dẫn MMO chất lượng cao hoàn toàn miễn phí.
                </p>
                
                <!-- Elegant Subscription Form -->
                <form id="mmo-newsletter-form" class="mmo-newsletter-form" onsubmit="event.preventDefault(); alert('Cảm ơn bạn đã đăng ký nhận bản tin MMO!');" style="display: flex; gap: 8px; margin-bottom: 22px;">
                    <input type="email" placeholder="Địa chỉ email của bạn..." required style="flex: 1; padding: 10px 15px; font-size: 13px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); border-radius: 6px; color: #ffffff; outline: none; transition: all 0.3s ease; box-shadow: inset 0 1px 2px rgba(0,0,0,0.2);" />
                    <button type="submit" style="background: #b9256a; color: #ffffff; border: none; border-radius: 6px; padding: 10px 20px; font-weight: 700; font-size: 13px; cursor: pointer; transition: all 0.3s ease; white-space: nowrap; display: flex; align-items: center; justify-content: center;">Đăng ký</button>
                </form>
                
                <div class="contact-info" style="font-size: 13px; color: #94a3b8; line-height: 1.7;">
                    <p style="margin: 0 0 8px 0;"><span style="color: #ffffff; font-weight: 600;">📧 Email:</span> admin@kiemtienonline.com</p>
                    <p style="margin: 0;"><span style="color: #ffffff; font-weight: 600;">📍 Trụ sở:</span> Toà nhà Keangnam, Mễ Trì, Nam Từ Liêm, Hà Nội</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
do_action('flatsome_after_footer'); 
get_template_part('template-parts/footer/footer-absolute'); 
?>
