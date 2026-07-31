<?php
/**
 * The template for displaying standard blog category archives.
 *
 * @package flatsome-child
 */

get_header();

$current_cat = get_queried_object();
?>

<div id="mmo-cat-archive-root" class="mmo-cat-archive-wrapper" style="background-color: #f7fafc; padding-top: 50px; padding-bottom: 70px; font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;">
    <div class="container" style="max-width: 1000px; margin: 0 auto; padding: 0 20px;">
        
        <!-- Category Header -->
        <header class="archive-header" style="margin-bottom: 40px; border-bottom: 2px solid #edf2f7; padding-bottom: 20px;">
            <span style="font-size: 11px; font-weight: 800; color: #b9256a; text-transform: uppercase; letter-spacing: 2px; display: block; margin-bottom: 8px;">Chuyên mục bài viết</span>
            <h1 class="archive-title" style="font-size: 32px; font-weight: 800; color: #1d243e; margin: 0;"><?php echo esc_html( $current_cat->name ); ?></h1>
            <?php if ( $current_cat->description ) : ?>
                <p class="archive-description" style="font-size: 15px; color: #6c738d; margin-top: 8px; margin-bottom: 0;"><?php echo esc_html( $current_cat->description ); ?></p>
            <?php endif; ?>
        </header>

        <!-- Main Content Area -->
        <div class="row">
            <div class="col large-12">
                
                <div class="mmo-archive-articles-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px;">
                    <?php
                    if ( have_posts() ) :
                        while ( have_posts() ) : the_post();
                            ?>
                            <article id="post-<?php the_ID(); ?>" <?php post_class('mmo-archive-card'); ?> style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); display: flex; flex-direction: column; transition: transform 0.2s, box-shadow 0.2s;">
                                
                                <!-- Thumbnail -->
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <div class="card-thumb" style="height: 180px; overflow: hidden; width: 100%;">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail('medium_large', array('style' => 'width: 100%; height: 100%; object-fit: cover; display: block;')); ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Body Content -->
                                <div class="card-body" style="padding: 20px; display: flex; flex-direction: column; flex: 1; justify-content: space-between;">
                                    <div>
                                        <!-- Category Tag (Pink) -->
                                        <span class="card-cat" style="font-size: 11px; font-weight: 700; color: #b9256a; text-transform: uppercase; margin-bottom: 8px; letter-spacing: 0.5px; display: block;">
                                            <?php echo esc_html( $current_cat->name ); ?>
                                        </span>
                                        
                                        <!-- Title -->
                                        <h3 style="font-size: 18px; font-weight: 700; line-height: 1.4; margin: 0 0 10px 0;">
                                            <a href="<?php the_permalink(); ?>" class="card-title-link" style="color: #1d243e; text-decoration: none; transition: color 0.2s;"><?php the_title(); ?></a>
                                        </h3>
                                        
                                        <!-- Excerpt -->
                                        <div class="card-excerpt" style="font-size: 14px; line-height: 1.5; color: #475569; margin-bottom: 15px;">
                                            <?php echo wp_trim_words( get_the_excerpt(), 18, '...' ); ?>
                                        </div>
                                    </div>
                                    
                                    <!-- Meta Footer -->
                                    <div class="card-meta-footer" style="border-top: 1px solid #edf2f7; padding-top: 12px; font-size: 12px; color: #6c738d; display: flex; justify-content: space-between; align-items: center;">
                                        <span>Đăng bởi <strong><?php the_author(); ?></strong></span>
                                        <span><?php echo get_the_date('d/m/Y'); ?></span>
                                    </div>
                                </div>

                            </article>
                            <?php
                        endwhile;
                        
                        // Pagination
                        echo '<div class="mmo-archive-pagination" style="grid-column: 1 / -1; text-align: center; margin-top: 30px;">';
                        echo paginate_links( array(
                            'prev_text' => '« Trước',
                            'next_text' => 'Sau »',
                        ) );
                        echo '</div>';
                        
                    else :
                        echo '<p style="grid-column: 1 / -1; text-align: center; color: #6c738d; padding: 40px; background: #fff; border: 1px dashed #cbd5e0; border-radius: 12px;">Chưa có bài viết nào trong chuyên mục này.</p>';
                    endif;
                    ?>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // Hover effect for archive cards
    $('.mmo-archive-card').hover(
        function() { 
            $(this).css({
                'transform': 'translateY(-4px)',
                'box-shadow': '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)'
            });
            $(this).find('.card-title-link').css('color', '#b9256a'); 
        },
        function() { 
            $(this).css({
                'transform': 'translateY(0)',
                'box-shadow': '0 4px 6px -1px rgba(0, 0, 0, 0.05)'
            });
            $(this).find('.card-title-link').css('color', '#1d243e'); 
        }
    );
});
</script>

<?php
get_footer();
