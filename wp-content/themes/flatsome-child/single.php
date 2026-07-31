<?php
/**
 * The template for displaying all single blog posts (MMO Guides & Tips).
 *
 * @package flatsome-child
 */

get_header();
?>

<div id="mmo-guide-root" class="mmo-guide-single-wrapper" style="padding-top: 40px; padding-bottom: 70px; font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        
        <div class="mmo-guide-row">
            
            <!-- Main Content Column (8/12) -->
            <div class="mmo-guide-main-col">
                
                <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                    
                    <!-- Main Post Content Card -->
                    <div class="mmo-guide-card">
                        <!-- Category & Breadcrumbs -->
                        <div class="mmo-guide-breadcrumbs" style="font-size: 13px; color: #b9256a; font-weight: 700; text-transform: uppercase; margin-bottom: 15px; letter-spacing: 0.5px;">
                            <?php
                            $categories = get_the_category();
                            if ( ! empty( $categories ) ) {
                                echo '<a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '" style="color: #b9256a;">' . esc_html( $categories[0]->name ) . '</a>';
                            } else {
                                echo 'Hướng dẫn MMO';
                            }
                            ?>
                        </div>

                        <!-- Title -->
                        <h1 class="mmo-guide-title" style="font-size: 32px; font-weight: 800; color: #1d243e; line-height: 1.3; margin-top: 0; margin-bottom: 20px; letter-spacing: -0.5px;">
                            <?php the_title(); ?>
                        </h1>

                        <!-- Meta info (Date, Author) -->
                        <div class="mmo-guide-meta" style="font-size: 14px; color: #6c738d; margin-bottom: 30px; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid #edf2f7; padding-bottom: 20px;">
                            <span class="meta-date">Ngày <?php echo get_the_date('d/m/Y'); ?></span>
                            <span style="color: #cbd5e0;">|</span>
                            <span class="meta-author">Bởi <strong><?php the_author(); ?></strong></span>
                        </div>

                        <!-- Content + Floating Share Layout -->
                        <div class="mmo-guide-layout" style="position: relative; display: flex; gap: 40px; margin-top: 30px;">
                            
                            <!-- Left Content -->
                            <div class="mmo-guide-content-col" style="flex: 1; min-width: 0;">
                                <!-- Featured Image -->
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <div class="mmo-guide-featured-image" style="margin-bottom: 35px; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                                        <?php the_post_thumbnail('large', array('style' => 'width: 100%; height: auto; display: block;')); ?>
                                    </div>
                                <?php endif; ?>

                                <!-- Article Body Content -->
                                <div class="mmo-guide-body-content" style="font-size: 16px; line-height: 1.8; color: #334155;">
                                    <?php the_content(); ?>
                                </div>

                                <!-- Tags -->
                                <?php
                                $tags = get_the_tags();
                                if ( $tags ) :
                                    ?>
                                    <div class="mmo-guide-tags" style="margin-top: 40px; border-top: 1px solid #edf2f7; padding-top: 20px;">
                                        <span style="font-weight: 700; color: #1d243e; font-size: 14px; margin-right: 10px;">Tags:</span>
                                        <?php foreach ( $tags as $tag ) : ?>
                                            <a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" style="display: inline-block; background: #f1f5f9; color: #475569; padding: 4px 12px; border-radius: 20px; font-size: 13px; margin-right: 8px; font-weight: 500;"><?php echo esc_html( $tag->name ); ?></a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Floating Share Sidebar -->
                            <div class="mmo-guide-share-sidebar" style="flex: 0 0 50px; display: flex; flex-direction: column; align-items: center; gap: 15px;">
                                <div class="mmo-share-sticky" style="position: sticky; top: 120px; display: flex; flex-direction: column; gap: 15px; align-items: center;">
                                    <span style="font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; writing-mode: vertical-rl; transform: rotate(180deg); margin-bottom: 10px; letter-spacing: 1px;">Chia sẻ</span>
                                    
                                    <!-- Facebook Share -->
                                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" target="_blank" class="mmo-share-btn fb" title="Chia sẻ Facebook" style="width: 40px; height: 40px; border-radius: 50%; background: #1877f2; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 18px; box-shadow: 0 4px 10px rgba(24, 119, 242, 0.3); transition: transform 0.2s;">
                                        <span style="font-weight: bold; font-family: sans-serif;">f</span>
                                    </a>
                                    
                                    <!-- Messenger Share -->
                                    <a href="fb-messenger://share/?link=<?php echo urlencode(get_permalink()); ?>" target="_blank" class="mmo-share-btn messenger" title="Chia sẻ qua Messenger" style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #006aff 0%, #00e4ff 100%); display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 18px; box-shadow: 0 4px 10px rgba(0, 106, 255, 0.25); transition: transform 0.2s;">
                                        <span style="font-size: 16px;">💬</span>
                                    </a>

                                    <!-- Zalo Share -->
                                    <a href="https://sp.zalo.me/share_to_zalo?url=<?php echo urlencode(get_permalink()); ?>" target="_blank" class="mmo-share-btn zalo" title="Chia sẻ qua Zalo" style="width: 40px; height: 40px; border-radius: 50%; background: #0068ff; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 11px; font-weight: 800; box-shadow: 0 4px 10px rgba(0, 104, 255, 0.25); transition: transform 0.2s; text-decoration: none;">
                                        Zalo
                                    </a>
                                </div>
                            </div>
                            
                        </div>
                    </div>

                    <!-- Related Posts Section (Horizontal, 3 Columns Grid) -->
                    <?php
                    $categories = get_the_category();
                    $related_args = array(
                        'post__not_in'   => array( get_the_ID() ),
                        'posts_per_page' => 3,
                        'post_status'    => 'publish',
                    );
                    if ( ! empty( $categories ) ) {
                        $related_args['category__in'] = array( $categories[0]->term_id );
                    }
                    $related_posts = new WP_Query( $related_args );

                    // Fallback if not enough related posts
                    if ( $related_posts->post_count < 3 ) {
                        $exclude_ids = array( get_the_ID() );
                        foreach ( $related_posts->posts as $rp ) {
                            $exclude_ids[] = $rp->ID;
                        }
                        $needed = 3 - $related_posts->post_count;
                        $fallback_posts = get_posts( array(
                            'post__not_in'   => $exclude_ids,
                            'posts_per_page' => $needed,
                            'post_status'    => 'publish',
                        ) );
                        $related_posts->posts = array_merge( $related_posts->posts, $fallback_posts );
                        $related_posts->post_count = count( $related_posts->posts );
                    }

                    if ( ! empty( $related_posts->posts ) ) :
                        ?>
                        <div class="mmo-related-posts-section">
                            <h3 class="mmo-related-title">📚 Bài viết liên quan</h3>
                            <div class="mmo-related-grid">
                                <?php
                                global $post;
                                foreach ( $related_posts->posts as $post ) :
                                    setup_postdata( $post );
                                    ?>
                                    <div class="mmo-related-card">
                                        <div class="mmo-related-thumb" style="position: relative;">
                                            <a href="<?php the_permalink(); ?>" style="display: block; position: absolute; top: 0; left: 0; width: 100%; height: 100%;">
                                                <?php if ( has_post_thumbnail() ) : ?>
                                                    <?php the_post_thumbnail('medium', array('style' => 'width: 100%; height: 100%; object-fit: cover;')); ?>
                                                <?php else : ?>
                                                    <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); display: flex; align-items: center; justify-content: center;">
                                                        <span style="font-size: 24px;">✏️</span>
                                                    </div>
                                                <?php endif; ?>
                                            </a>
                                        </div>
                                        <div class="mmo-related-info">
                                            <h4 class="mmo-related-post-title">
                                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                            </h4>
                                            <span class="mmo-related-post-date"><?php echo get_the_date('d/m/Y'); ?></span>
                                        </div>
                                    </div>
                                    <?php
                                endforeach;
                                wp_reset_postdata();
                                ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Comments Section (Inside a separate white card) -->
                    <div class="mmo-guide-card" style="margin-top: 30px;">
                        <h3 class="mmo-related-title" style="margin-bottom: 25px;">💬 Thảo luận & Phản hồi</h3>
                        <div class="mmo-guide-comments-wrapper">
                            <?php
                            if ( comments_open() || get_comments_number() ) {
                                comments_template();
                            }
                            ?>
                        </div>
                    </div>

                <?php endwhile; endif; ?>
                
            </div>
            
            <!-- Sidebar Column (4/12) -->
            <div class="mmo-guide-sidebar-col">
                
                <!-- Category Topics List Widget -->
                <div class="mmo-sidebar-widget">
                    <h3 class="mmo-widget-title">📁 Chuyên mục bài viết</h3>
                    <ul class="mmo-sidebar-cats">
                        <?php
                        $blog_cats = get_categories( array(
                            'hide_empty' => false,
                        ) );
                        if ( ! empty( $blog_cats ) ) {
                            foreach ( $blog_cats as $cat ) {
                                echo '<li>';
                                echo '<a href="' . esc_url( get_category_link( $cat->term_id ) ) . '">';
                                echo '<span>' . esc_html( $cat->name ) . '</span>';
                                echo '<span class="mmo-cat-count-badge">' . esc_html( $cat->count ) . '</span>';
                                echo '</a>';
                                echo '</li>';
                            }
                        }
                        ?>
                    </ul>
                </div>
                
                <!-- Recent Articles Widget -->
                <?php
                $recent_posts = new WP_Query( array(
                    'post__not_in'   => array( get_the_ID() ),
                    'posts_per_page' => 5,
                    'post_status'    => 'publish',
                ) );
                if ( $recent_posts->have_posts() ) :
                    ?>
                    <div class="mmo-sidebar-widget">
                        <h3 class="mmo-widget-title">🔥 Bài viết mới nhất</h3>
                        <ul class="mmo-sidebar-recent-posts">
                            <?php while ( $recent_posts->have_posts() ) : $recent_posts->the_post(); ?>
                                <li>
                                    <div class="mmo-recent-post-thumb" style="position: relative;">
                                        <a href="<?php the_permalink(); ?>" style="display: block; width: 100%; height: 100%;">
                                            <?php if ( has_post_thumbnail() ) : ?>
                                                <?php the_post_thumbnail('thumbnail', array('style' => 'width: 100%; height: 100%; object-fit: cover;')); ?>
                                            <?php else : ?>
                                                <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); display: flex; align-items: center; justify-content: center;">
                                                    <span style="font-size: 14px;">✏️</span>
                                                </div>
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                    <div class="mmo-recent-post-info">
                                        <h5>
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h5>
                                        <span class="mmo-recent-post-date"><?php echo get_the_date('d/m/Y'); ?></span>
                                    </div>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    </div>
                    <?php
                    wp_reset_postdata();
                endif;
                ?>
                
            </div>
            
        </div>

    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // Hover animation for share buttons
    $('.mmo-share-btn').hover(
        function() { $(this).css('transform', 'scale(1.1) translateY(-2px)'); },
        function() { $(this).css('transform', 'scale(1) translateY(0)'); }
    );
});
</script>

<?php
get_footer();
