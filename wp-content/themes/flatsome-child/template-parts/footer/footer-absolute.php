<?php
/**
 * Custom Absolute footer for Flatsome Child.
 *
 * @package flatsome-child
 */
?>
<div class="absolute-footer dark medium-text-center" style="background: #090d16; padding: 25px 0; font-size: 13px; color: #64748b; border-top: 1px solid rgba(255,255,255,0.03); font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;">
  <div class="container" style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 15px;">
    
    <div class="footer-copyright" style="text-align: left;">
      <span>Copyright © <?php echo date('Y'); ?> <strong>Cộng đồng Kiếm Tiền Online (MMO)</strong>. Bảo lưu mọi quyền.</span>
    </div>

    <!-- SEO Legal Links -->
    <div class="footer-legal-links" style="display: flex; gap: 20px; list-style: none; margin: 0; padding: 0;">
      <a href="<?php echo esc_url( home_url( '/chinh-sach-bao-mat/' ) ); ?>" title="Chính sách bảo mật của Cộng đồng MMO" style="color: #64748b; text-decoration: none; transition: color 0.2s ease;" class="footer-link-legal">Chính sách bảo mật</a>
      <a href="<?php echo esc_url( home_url( '/dieu-khoan-su-dung/' ) ); ?>" title="Điều khoản và quy định tham gia thảo luận" style="color: #64748b; text-decoration: none; transition: color 0.2s ease;" class="footer-link-legal">Điều khoản sử dụng</a>
      <a href="<?php echo esc_url( home_url( '/lien-he/' ) ); ?>" title="Liên hệ hỗ trợ và Quảng cáo" style="color: #64748b; text-decoration: none; transition: color 0.2s ease;" class="footer-link-legal">Liên hệ</a>
    </div>

  </div>
</div>
