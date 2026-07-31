<?php
/**
 * The template for displaying search results pages.
 *
 * @package flatsome-child
 */

get_header();

global $wp_query;
$search_query = get_search_query();
$found_posts = $wp_query->found_posts;
?>

<div id="mmo-search-root" class="mmo-search-wrapper" style="background-color: #f7fafc; padding-bottom: 60px; font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;">
    
    <!-- Hero Banner Section -->
    <div class="mmo-search-hero" style="position: relative; background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); padding: 60px 0; text-align: center; color: #ffffff; overflow: hidden; margin-bottom: 40px;">
        <div class="mmo-search-hero-overlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at 80% 20%, rgba(185, 37, 106, 0.15) 0%, transparent 50%), radial-gradient(circle at 10% 80%, rgba(59, 130, 246, 0.1) 0%, transparent 40%); z-index: 1;"></div>
        <div class="container" style="position: relative; z-index: 2; max-width: 800px; margin: 0 auto; padding: 0 20px;">
            <span style="font-size: 11px; font-weight: 800; color: #b9256a; text-transform: uppercase; letter-spacing: 2px; display: block; margin-bottom: 8px;">Kết Quả Tìm Kiếm</span>
            <h1 style="font-size: 32px; font-weight: 800; color: #ffffff; margin-top: 0; margin-bottom: 12px; letter-spacing: -0.5px;">
                <?php printf( esc_html__( 'Tìm kiếm cho: "%s"', 'flatsome-child' ), esc_html( $search_query ) ); ?>
            </h1>
            <p style="font-size: 15px; color: #94a3b8; margin-top: 0; margin-bottom: 0; font-weight: 400;">
                <?php 
                if ( $found_posts > 0 ) {
                    printf( esc_html( _n( 'Tìm thấy %d kết quả phù hợp', 'Tìm thấy %d kết quả phù hợp', $found_posts, 'flatsome-child' ) ), $found_posts );
                } else {
                    esc_html_e( 'Không tìm thấy kết quả nào phù hợp', 'flatsome-child' );
                }
                ?>
            </p>
        </div>
    </div>

    <!-- Search Main Content -->
    <div class="mmo-search-main container">
        <div class="row">
            
            <!-- Left Column: Search Results List -->
            <div class="col large-8 col-md-12">
                
                <div class="mmo-search-section" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 30px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                    <div class="mmo-section-header" style="border-bottom: 2px solid #edf2f7; padding-bottom: 12px; margin-bottom: 25px;">
                        <h2 style="font-size: 20px; font-weight: 700; color: #1e293b; margin: 0; display: flex; align-items: center; gap: 8px;">
                            <span class="icon">🔍</span> Danh sách kết quả
                        </h2>
                    </div>

                    <?php
                    // Top Search Ad Banner via Flatsome UX Block
                    $top_ad = do_shortcode('[block id="search-ad-top"]');
                    if ( ! empty( $top_ad ) && $top_ad !== '[block id="search-ad-top"]' ) {
                        echo '<div class="mmo-search-ad-top" style="margin-bottom: 25px; overflow: hidden; border-radius: 12px;">' . $top_ad . '</div>';
                    } elseif ( is_user_logged_in() && current_user_can( 'manage_options' ) ) {
                        // Display placeholder block only for admins so they know where to add it
                        echo '<div class="mmo-search-ad-top placeholder-ad" style="background: #eff6ff; border: 2px dashed #3b82f6; border-radius: 12px; padding: 20px; text-align: center; margin-bottom: 25px; color: #1e3a8a;">';
                        echo '<p style="margin: 0; font-size: 14px; font-weight: 600;">📢 Khu vực quảng cáo đầu trang (Top Search Ad Banner)</p>';
                        echo '<p style="margin: 5px 0 0 0; font-size: 12px; color: #3b82f6;">Admin hãy tạo một UX Block với slug là <code>search-ad-top</code> để chèn banner quảng cáo tại đây.</p>';
                        echo '</div>';
                    }
                    ?>

                    <div class="mmo-search-results-list">
                        <?php
                        if ( have_posts() ) :
                            while ( have_posts() ) : the_post();
                                $post_type = get_post_type();
                                
                                if ( 'forum_thread' === $post_type ) :
                                    // Render forum thread result
                                    $author_id = get_the_author_meta( 'ID' );
                                    $views = function_exists('get_post_views') ? get_post_views( get_the_ID() ) : 0;
                                    $replies = get_comments_number();
                                    $cats = get_the_terms( get_the_ID(), 'forum_category' );
                                    $first_cat = ( ! empty( $cats ) && ! is_wp_error( $cats ) ) ? $cats[0] : null;
                                    ?>
                                    <div class="mmo-search-item mmo-search-forum-item">
                                        <div class="mmo-search-avatar">
                                            <?php echo get_avatar( $author_id, 48 ); ?>
                                        </div>
                                        <div class="mmo-search-body">
                                            <div class="mmo-search-title-row">
                                                <?php if ( $first_cat ) : ?>
                                                    <a href="<?php echo esc_url( get_term_link( $first_cat ) ); ?>" class="mmo-search-badge-cat">
                                                        <?php echo esc_html( $first_cat->name ); ?>
                                                    </a>
                                                <?php else : ?>
                                                    <span class="mmo-search-badge-cat plain-badge">Thảo luận</span>
                                                <?php endif; ?>
                                                <h3 class="mmo-search-title">
                                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                                </h3>
                                            </div>
                                            <div class="mmo-search-excerpt">
                                                <?php echo wp_trim_words( get_the_excerpt(), 22, '...' ); ?>
                                            </div>
                                            <div class="mmo-search-meta">
                                                <span class="meta-item">đăng bởi <strong><?php the_author(); ?></strong></span>
                                                <span class="meta-item">🕒 <?php echo human_time_diff( get_the_time('U'), current_time('timestamp') ) . ' trước'; ?></span>
                                                <span class="meta-item">👁️ <?php echo esc_html( $views ); ?> lượt xem</span>
                                                <span class="meta-item">💬 <?php echo esc_html( $replies ); ?> phản hồi</span>
                                            </div>
                                        </div>
                                    </div>
                                <?php else : 
                                    // Render blog post or page result
                                    $cats = get_the_category();
                                    $first_cat = ( ! empty( $cats ) && ! is_wp_error( $cats ) ) ? $cats[0] : null;
                                    $category_name = $first_cat ? $first_cat->name : 'Hướng dẫn MMO';
                                    ?>
                                    <div class="mmo-search-item mmo-search-blog-item">
                                        <?php if ( has_post_thumbnail() ) : ?>
                                            <div class="mmo-search-thumb">
                                                <a href="<?php the_permalink(); ?>">
                                                    <?php the_post_thumbnail( 'thumbnail' ); ?>
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                        <div class="mmo-search-body">
                                            <div class="mmo-search-title-row">
                                                <span class="mmo-search-badge-blog">
                                                    <?php echo esc_html( $category_name ); ?>
                                                </span>
                                                <h3 class="mmo-search-title">
                                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                                </h3>
                                            </div>
                                            <div class="mmo-search-excerpt">
                                                <?php echo wp_trim_words( get_the_excerpt(), 22, '...' ); ?>
                                            </div>
                                            <div class="mmo-search-meta">
                                                <span class="meta-item">Tác giả: <strong><?php the_author(); ?></strong></span>
                                                <span class="meta-item">🕒 <?php echo get_the_date('d/m/Y'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif;
                            endwhile;

                            // Pagination
                            echo '<div class="mmo-search-pagination">';
                            echo paginate_links( array(
                                'prev_text' => '« Trước',
                                'next_text' => 'Sau »',
                            ) );
                            echo '</div>';

                        else : ?>
                            <!-- Empty State: Nothing Found -->
                            <div class="mmo-search-no-results">
                                <div class="no-results-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.602 10.602Z" />
                                    </svg>
                                </div>
                                <h2>Không tìm thấy kết quả nào</h2>
                                <p>Rất tiếc, chúng tôi không tìm thấy bài viết nào phù hợp với từ khóa "<strong><?php echo esc_html( $search_query ); ?></strong>". Hãy thử tìm kiếm lại bằng một từ khóa khác dưới đây.</p>
                                
                                <form role="search" method="get" class="mmo-search-retry-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                                    <div class="retry-search-box">
                                        <input type="search" class="search-field" placeholder="Nhập từ khóa tìm kiếm mới..." value="<?php echo esc_attr( $search_query ); ?>" name="s" required />
                                        <button type="submit" class="search-submit">Tìm kiếm</button>
                                    </div>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

            <!-- Right Column: Sidebar Column -->
            <div class="col large-4 col-md-12">
                <div class="mmo-forum-sidebar">
                    
                    <!-- Stats Widget -->
                    <div class="mmo-sidebar-widget" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 25px; margin-bottom: 30px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);">
                        <h3 style="font-size: 16px; font-weight: 700; color: #1e293b; border-bottom: 2px solid #edf2f7; padding-bottom: 10px; margin-top: 0; margin-bottom: 20px;">📊 Thống kê diễn đàn</h3>
                        <div class="mmo-stats-widget-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; text-align: center;">
                            <div class="mmo-stat-widget-item">
                                <span class="num" style="display: block; font-size: 18px; font-weight: 800; color: #b9256a;"><?php echo wp_count_posts('forum_thread')->publish; ?></span>
                                <span class="label" style="font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 600; display: block; margin-top: 4px;">Chủ đề</span>
                            </div>
                            <div class="mmo-stat-widget-item">
                                <span class="num" style="display: block; font-size: 18px; font-weight: 800; color: #b9256a;"><?php 
                                    global $wpdb;
                                    $replies_count = $wpdb->get_var("SELECT COUNT(*) FROM $wpdb->comments c INNER JOIN $wpdb->posts p ON c.comment_post_ID = p.ID WHERE p.post_type = 'forum_thread' AND c.comment_approved = '1'");
                                    echo $replies_count ? $replies_count : 0;
                                ?></span>
                                <span class="label" style="font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 600; display: block; margin-top: 4px;">Phản hồi</span>
                            </div>
                            <div class="mmo-stat-widget-item">
                                <span class="num" style="display: block; font-size: 18px; font-weight: 800; color: #b9256a;"><?php echo count_users()['total_users']; ?></span>
                                <span class="label" style="font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 600; display: block; margin-top: 4px;">Thành viên</span>
                            </div>
                        </div>
                    </div>

                    <!-- Financial & Ticker Widgets (Grouped to reduce spacing gaps) -->
                    <div class="mmo-sidebar-widget mmo-finance-grouped-widget">
                        <h3>📈 Tỷ giá & Thị trường</h3>
                        <div class="mmo-finance-tickers-vertical-list" style="display: flex; flex-direction: column; gap: 12px;">
                            <?php echo do_shortcode('[mmo_ticker_card id="btc" layout="card"]'); ?>
                            <?php echo do_shortcode('[mmo_ticker_card id="ton" layout="card"]'); ?>
                            <?php echo do_shortcode('[mmo_ticker_card id="usdt" layout="card"]'); ?>
                            <?php echo do_shortcode('[mmo_ticker_card id="gold" layout="card"]'); ?>
                        </div>
                    </div>

                    <?php
                    // Sidebar Search Ad Banner via Flatsome UX Block
                    $sidebar_ad = do_shortcode('[block id="search-ad-sidebar"]');
                    if ( ! empty( $sidebar_ad ) && $sidebar_ad !== '[block id="search-ad-sidebar"]' ) {
                        echo '<div class="mmo-sidebar-widget mmo-sidebar-ad" style="background: transparent; border: none; padding: 0; margin-bottom: 30px; box-shadow: none; overflow: hidden; border-radius: 12px;">' . $sidebar_ad . '</div>';
                    } elseif ( is_user_logged_in() && current_user_can( 'manage_options' ) ) {
                        echo '<div class="mmo-sidebar-widget placeholder-ad" style="background: #eff6ff; border: 2px dashed #3b82f6; border-radius: 12px; padding: 20px; text-align: center; margin-bottom: 30px; color: #1e3a8a;">';
                        echo '<p style="margin: 0; font-size: 14px; font-weight: 600;">📢 Quảng cáo Sidebar (Sidebar Search Ad)</p>';
                        echo '<p style="margin: 5px 0 0 0; font-size: 12px; color: #3b82f6;">Admin hãy tạo một UX Block với slug là <code>search-ad-sidebar</code> để chèn banner quảng cáo tại đây.</p>';
                        echo '</div>';
                    }
                    ?>

                    <!-- Forum Categories Widget -->
                    <div class="mmo-sidebar-widget" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 25px; margin-bottom: 30px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);">
                        <h3 style="font-size: 16px; font-weight: 700; color: #1e293b; border-bottom: 2px solid #edf2f7; padding-bottom: 10px; margin-top: 0; margin-bottom: 15px;">📁 Chuyên mục diễn đàn</h3>
                        <div class="mmo-sidebar-categories-list" style="display: flex; flex-direction: column; gap: 8px;">
                            <?php
                            $categories = get_terms( array(
                                'taxonomy'   => 'forum_category',
                                'hide_empty' => false,
                            ) );
                            if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) :
                                foreach ( $categories as $cat ) :
                                    $cat_link = get_term_link( $cat );
                                    $emoji = '💼';
                                    if ( strpos( $cat->slug, 'airdrop' ) !== false || strpos( $cat->slug, 'crypto' ) !== false ) {
                                        $emoji = '🪙';
                                    } elseif ( strpos( $cat->slug, 'trick' ) !== false || strpos( $cat->slug, 'tips' ) !== false ) {
                                        $emoji = '💡';
                                    } elseif ( strpos( $cat->slug, 'dropship' ) !== false || strpos( $cat->slug, 'business' ) !== false ) {
                                        $emoji = '🛒';
                                    } elseif ( strpos( $cat->slug, 'freelancer' ) !== false ) {
                                        $emoji = '🛠️';
                                    }
                                    ?>
                                    <a href="<?php echo esc_url( $cat_link ); ?>" style="display: flex; justify-content: space-between; align-items: center; padding: 8px 12px; background: #f8fafc; border-radius: 8px; text-decoration: none; color: #334155; font-size: 14px; font-weight: 600; transition: all 0.2s;" onmouseover="this.style.background='#eff6ff'; this.style.color='#3b82f6';" onmouseout="this.style.background='#f8fafc'; this.style.color='#334155';">
                                        <span><?php echo esc_html( $emoji . ' ' . $cat->name ); ?></span>
                                        <span style="font-size: 11px; background: #e2e8f0; color: #475569; padding: 2px 6px; border-radius: 10px; font-weight: 700;"><?php echo esc_html( $cat->count ); ?></span>
                                    </a>
                                <?php 
                                endforeach;
                            else :
                                echo '<p style="color:#718096; font-size: 14px;">Chưa có chuyên mục nào.</p>';
                            endif;
                            ?>
                        </div>
                    </div>

                    <!-- Hot Threads Widget -->
                    <div class="mmo-sidebar-widget" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 25px; margin-bottom: 30px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);">
                        <h3 style="font-size: 16px; font-weight: 700; color: #1e293b; border-bottom: 2px solid #edf2f7; padding-bottom: 10px; margin-top: 0; margin-bottom: 15px;">🔥 Thảo luận sôi nổi</h3>
                        <div class="mmo-hot-threads-list" style="display: flex; flex-direction: column; gap: 12px;">
                            <?php
                            $hot_args = array(
                                'post_type'      => 'forum_thread',
                                'posts_per_page' => 5,
                                'meta_key'       => 'post_views_count',
                                'orderby'        => 'meta_value_num',
                                'order'          => 'DESC'
                            );
                            $hot_query = new WP_Query( $hot_args );
                            if ( $hot_query->have_posts() ) :
                                while ( $hot_query->have_posts() ) : $hot_query->the_post();
                                    ?>
                                    <div class="mmo-hot-thread-item" style="border-bottom: 1px dashed #f1f5f9; padding-bottom: 10px;">
                                        <a href="<?php the_permalink(); ?>" style="font-size: 14px; font-weight: 600; color: #334155; text-decoration: none; display: block; line-height: 1.4; transition: color 0.2s;" onmouseover="this.style.color='#b9256a';" onmouseout="this.style.color='#334155';"><?php the_title(); ?></a>
                                        <div class="meta" style="font-size: 12px; color: #718096; margin-top: 4px; display: flex; gap: 10px;">
                                            <span>👁️ <?php echo esc_html( function_exists('get_post_views') ? get_post_views(get_the_ID()) : 0 ); ?> xem</span>
                                            <span>💬 <?php echo get_comments_number(); ?> trả lời</span>
                                        </div>
                                    </div>
                                    <?php
                                endwhile;
                                wp_reset_postdata();
                            else :
                                echo '<p style="color:#718096; font-size: 14px;">Chưa có thảo luận nào nổi bật.</p>';
                            endif;
                            ?>
                        </div>
                    </div>

                    <!-- Latest Guides & Tips Widget -->
                    <div class="mmo-sidebar-widget" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);">
                        <h3 style="font-size: 16px; font-weight: 700; color: #1e293b; border-bottom: 2px solid #edf2f7; padding-bottom: 10px; margin-top: 0; margin-bottom: 15px;">📚 Mẹo & Thủ thuật MMO</h3>
                        <div class="mmo-hot-threads-list" style="display: flex; flex-direction: column; gap: 12px;">
                            <?php
                            $guide_args = array(
                                'post_type'      => 'post',
                                'posts_per_page' => 5,
                                'orderby'        => 'date',
                                'order'          => 'DESC'
                            );
                            $guide_query = new WP_Query( $guide_args );
                            if ( $guide_query->have_posts() ) :
                                while ( $guide_query->have_posts() ) : $guide_query->the_post();
                                    ?>
                                    <div class="mmo-hot-thread-item" style="border-bottom: 1px dashed #f1f5f9; padding-bottom: 10px;">
                                        <a href="<?php the_permalink(); ?>" style="font-size: 14px; font-weight: 600; color: #334155; text-decoration: none; display: block; line-height: 1.4; transition: color 0.2s;" onmouseover="this.style.color='#b9256a';" onmouseout="this.style.color='#334155';"><?php the_title(); ?></a>
                                        <div class="meta" style="font-size: 12px; color: #718096; margin-top: 4px;">
                                            <span>Đăng vào: <?php echo get_the_date('d/m/Y'); ?></span>
                                        </div>
                                    </div>
                                    <?php
                                endwhile;
                                wp_reset_postdata();
                            else :
                                echo '<p style="color:#718096; font-size: 14px;">Chưa có bài hướng dẫn nào mới.</p>';
                            endif;
                            ?>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<?php
get_footer();
