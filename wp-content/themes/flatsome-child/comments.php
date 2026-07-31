<?php
/**
 * The template for displaying comments (replies).
 *
 * @package flatsome-child
 */

if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="comments-area" style="margin-top: 25px;">

    <?php if ( have_comments() ) : ?>
        <ol class="comment-list mmo-comments-list" style="list-style: none; margin: 0; padding: 0;">
            <?php
            if ( is_singular( 'forum_thread' ) || is_singular( 'post' ) ) {
                // Use our custom callback for forum thread and blog post replies
                wp_list_comments( array(
                    'callback'      => 'mmo_forum_comment_callback',
                    'style'         => 'ol',
                    'short_ping'    => true,
                    'avatar_size'   => 60,
                ) );
            } else {
                // Fall back to Flatsome's default comment callback
                wp_list_comments( array(
                    'callback' => function_exists( 'flatsome_comment' ) ? 'flatsome_comment' : null,
                ) );
            }
            ?>
        </ol>

        <?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : ?>
            <nav id="comment-nav-below" class="navigation comment-navigation" role="navigation" style="margin: 20px 0;">
                <div class="nav-links" style="display: flex; justify-content: space-between;">
                    <div class="nav-previous"><?php previous_comments_link( esc_html__( '« Trả lời cũ hơn', 'flatsome-child' ) ); ?></div>
                    <div class="nav-next"><?php next_comments_link( esc_html__( 'Trả lời mới hơn »', 'flatsome-child' ) ); ?></div>
                </div>
            </nav>
        <?php endif; ?>

    <?php endif; ?>

    <?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
        <p class="no-comments" style="text-align: center; color: #718096; padding: 15px; background: #edf2f7; border-radius: 6px;"><?php esc_html_e( 'Thảo luận này đã bị đóng.', 'flatsome-child' ); ?></p>
    <?php endif; ?>

    <?php 
    if ( is_singular( 'forum_thread' ) || is_singular( 'post' ) ) {
        if ( ! is_user_logged_in() ) {
            ?>
            <div class="forum-login-prompt" style="text-align: center; padding: 45px 30px; background: #f8fafc; border: 1px dashed #cbd5e0; border-radius: 12px; margin-top: 30px;">
                <h4 style="margin-bottom: 10px; font-weight: 700; color: #2d3748;">Bạn cần đăng nhập để tham gia thảo luận</h4>
                <p style="color: #718096; margin-bottom: 20px; font-size: 14px;">Vui lòng đăng nhập hoặc tạo tài khoản để có thể phản hồi thảo luận này.</p>
                <a href="<?php echo esc_url( home_url( '/tai-khoan/?redirect_to=' . urlencode( get_permalink() ) ) ); ?>" class="button primary" style="border-radius: 6px; background-color: #b9256a;">Đăng nhập / Đăng ký</a>
            </div>
            <?php
        } else {
            $current_user = wp_get_current_user();
            ?>
            <div id="respond" class="comment-respond mmo-custom-reply-form-container" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); margin-top: 30px;">
                <form action="<?php echo esc_url( site_url( '/wp-comments-post.php' ) ); ?>" method="post" id="commentform" style="margin: 0;">
                    <!-- Form Header Info -->
                    <div class="reply-user-meta" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; font-size: 14px; color: #718096; border-bottom: 1px solid #edf2f7; padding-bottom: 12px;">
                        <span>✍️ Bạn đang phản hồi dưới tên: <strong id="reply-author-display-name" style="color: #2d3748;"><?php echo esc_html( $current_user->display_name ); ?></strong><?php cancel_comment_reply_link( ' (Hủy trả lời)' ); ?></span>
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: #718096; font-weight: 600; margin: 0; user-select: none;">
                            <input type="checkbox" name="mmo_anonymous" value="1" id="mmo-anonymous-toggle" style="margin: 0; width: 16px; height: 16px; accent-color: #b9256a; cursor: pointer;" onchange="toggleAnonymousReply(this)" />
                            <span>🕵️ Đăng ẩn danh</span>
                        </label>
                    </div>
                    
                    <div class="reply-input-flex" style="display: flex; gap: 20px; align-items: flex-start;">
                        <!-- Left Avatar -->
                        <div class="reply-user-avatar show-for-medium" style="flex: 0 0 50px; text-align: center;">
                            <div style="border-radius: 50%; overflow: hidden; border: 2px solid #edf2f7; width: 50px; height: 50px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                                <?php echo get_avatar( $current_user->ID, 50 ); ?>
                            </div>
                        </div>
                        
                        <!-- Right Textarea & Submit -->
                        <div class="reply-input-box" style="flex: 1; min-width: 0;">
                            <div class="mmo-custom-editor">
                                <div class="mmo-editor-toolbar">
                                    <button type="button" class="mmo-toolbar-btn" onclick="wrapReplySelection('<strong>', '</strong>')" title="In đậm"><strong>B</strong></button>
                                    <button type="button" class="mmo-toolbar-btn" onclick="wrapReplySelection('<em>', '</em>')" title="In nghiêng" style="font-style: italic;">I</button>
                                    <button type="button" class="mmo-toolbar-btn" onclick="wrapReplySelection('<blockquote>', '</blockquote>')" title="Trích dẫn">❝ Trích dẫn</button>
                                    <button type="button" class="mmo-toolbar-btn" onclick="insertReplyLink()" title="Chèn liên kết">🔗 Liên kết</button>
                                </div>
                                <textarea id="comment" name="comment" required placeholder="Viết câu trả lời của bạn ở đây... Hỗ trợ dán trực tiếp hình ảnh (Ctrl+V) vào ô nhập liệu." class="mmo-textarea" style="min-height: 150px;"></textarea>
                            </div>
                            
                            <!-- Reply Drag & Drop Zone -->
                            <div class="mmo-drag-drop-area" id="mmo-reply-drag-drop-zone" style="padding: 15px; border-width: 1px; margin-top: 10px;">
                                <div class="mmo-upload-icon" style="font-size: 20px; margin-bottom: 4px;">📷</div>
                                <div class="mmo-upload-text" style="font-size: 13px;">
                                    Kéo thả hình ảnh vào đây hoặc <span class="mmo-upload-highlight">click để chèn ảnh</span>
                                </div>
                                <input type="file" id="mmo-reply-file-input" accept="image/*" style="display: none;" />
                            </div>
                            
                            <div id="mmo-reply-upload-status" style="margin-top: 10px; font-size: 12px; font-weight: 500; text-align: center;"></div>
                            
                            <!-- Reply uploaded gallery -->
                            <div class="mmo-uploaded-gallery" id="mmo-reply-uploaded-gallery" style="display: none; margin-top: 12px; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); padding: 8px;"></div>
                            
                            <div style="display: flex; justify-content: flex-end; margin-top: 15px;">
                                <input type="hidden" name="comment_post_ID" value="<?php echo esc_attr( get_the_ID() ); ?>" id="comment_post_ID" />
                                <input type="hidden" name="comment_parent" id="comment_parent" value="0" />
                                <button type="submit" name="submit" id="submit" class="mmo-submit-button" style="padding: 10px 24px !important; font-size: 15px !important;">
                                    Gửi trả lời ↩️
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <script>
            // Anonymous toggle helper variables and function
            const originalDisplayName = <?php echo json_encode( $current_user->display_name ); ?>;
            const originalAvatarUrl = <?php echo json_encode( get_avatar_url( $current_user->ID, array( 'size' => 50 ) ) ); ?>;
            const anonAvatarUrl = <?php 
                $upload_dir = wp_get_upload_dir(); 
                echo json_encode( $upload_dir['baseurl'] . '/2026/06/anonymous.png' ); 
            ?>;

            function toggleAnonymousReply(checkbox) {
                const authorSpan = document.getElementById('reply-author-display-name');
                const avatarImg = document.querySelector('.reply-user-avatar img');
                
                if (checkbox.checked) {
                    authorSpan.textContent = 'Ẩn danh';
                    if (avatarImg) {
                        avatarImg.src = anonAvatarUrl;
                    }
                } else {
                    authorSpan.textContent = originalDisplayName;
                    if (avatarImg) {
                        avatarImg.src = originalAvatarUrl;
                    }
                }
            }

            // JS selection formatting helpers for reply form
            function wrapReplySelection(open, close) {
                const textarea = document.getElementById('comment');
                const start = textarea.selectionStart;
                const end = textarea.selectionEnd;
                const text = textarea.value;
                const selected = text.substring(start, end);
                const replacement = open + selected + close;
                textarea.value = text.substring(0, start) + replacement + text.substring(end);
                textarea.focus();
                textarea.setSelectionRange(start + open.length, start + open.length + selected.length);
            }

            function insertReplyLink() {
                const url = prompt('Nhập đường dẫn liên kết (URL):', 'https://');
                if (url) {
                    wrapReplySelection('<a href="' + url + '" target="_blank">', '</a>');
                }
            }

            function insertReplyImageAtCursor(url) {
                const textarea = document.getElementById('comment');
                const start = textarea.selectionStart;
                const end = textarea.selectionEnd;
                const text = textarea.value;
                const imgHtml = '\n<img src="' + url + '" alt="Hình ảnh thảo luận" />\n';
                textarea.value = text.substring(0, start) + imgHtml + text.substring(end);
                textarea.focus();
                textarea.setSelectionRange(start + imgHtml.length, start + imgHtml.length);
            }

            function removeReplyGalleryItem(btn) {
                const item = btn.closest('.mmo-gallery-item');
                item.remove();
                
                const gallery = document.getElementById('mmo-reply-uploaded-gallery');
                if (gallery.children.length === 0) {
                    gallery.style.display = 'none';
                }
            }

            jQuery(document).ready(function($) {
                const $zone = $('#mmo-reply-drag-drop-zone');
                const $input = $('#mmo-reply-file-input');
                const $status = $('#mmo-reply-upload-status');
                const $gallery = $('#mmo-reply-uploaded-gallery');
                
                // Trigger click
                $zone.on('click', function(e) {
                    if (e.target.tagName !== 'INPUT') {
                        $input.click();
                    }
                });
                
                // Drag over effects
                $zone.on('dragover dragenter', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    $zone.addClass('dragover');
                });
                
                $zone.on('dragleave drop', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    $zone.removeClass('dragover');
                });
                
                // Handle drop file
                $zone.on('drop', function(e) {
                    var files = e.originalEvent.dataTransfer.files;
                    if (files.length) {
                        uploadReplyImageFile(files[0]);
                    }
                });
                
                // Handle file input select
                $input.on('change', function() {
                    var files = this.files;
                    if (files.length) {
                        uploadReplyImageFile(files[0]);
                    }
                });
                
                // Handle paste events on comment textarea
                const commentArea = document.getElementById('comment');
                if (commentArea) {
                    commentArea.addEventListener('paste', function(e) {
                        const items = (e.clipboardData || e.originalEvent.clipboardData).items;
                        for (let index in items) {
                            const item = items[index];
                            if (item.kind === 'file' && item.type.indexOf('image/') !== -1) {
                                const blob = item.getAsFile();
                                uploadReplyImageFile(blob);
                                e.preventDefault();
                            }
                        }
                    });
                }
                
                function uploadReplyImageFile(file) {
                    if (!file.type.match('image.*')) {
                        $status.html('<span style="color:#e53e3e;">❌ File không phải là ảnh.</span>');
                        return;
                    }
                    
                    var form_data = new FormData();
                    form_data.append('action', 'mmo_frontend_upload_image');
                    form_data.append('mmo_image', file);
                    form_data.append('nonce', '<?php echo wp_create_nonce("mmo_upload_action"); ?>');
                    
                    $status.html('<span style="color:#3182ce;">⏳ Đang tải ảnh...</span>');
                    
                    $.ajax({
                        url: '<?php echo admin_url("admin-ajax.php"); ?>',
                        dataType: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: form_data,
                        type: 'post',
                        success: function(res) {
                            if (res.success) {
                                $status.html('<span style="color:#38a169;">✅ Tải lên thành công!</span>');
                                
                                // Show gallery
                                $gallery.show();
                                
                                // Append to gallery
                                const itemHtml = `
                                    <div class="mmo-gallery-item" style="box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                                        <img src="${res.data.url}" class="mmo-gallery-img" />
                                        <div class="mmo-gallery-actions">
                                            <button type="button" class="mmo-gallery-btn insert-btn" onclick="insertReplyImageAtCursor('${res.data.url}')">Chèn</button>
                                            <button type="button" class="mmo-gallery-btn delete-btn" onclick="removeReplyGalleryItem(this)">Xóa</button>
                                        </div>
                                    </div>
                                `;
                                $gallery.append(itemHtml);
                                
                                // Auto-insert image to textarea at cursor
                                insertReplyImageAtCursor(res.data.url);
                                
                                setTimeout(function() { $status.html(''); }, 2000);
                            } else {
                                $status.html('<span style="color:#e53e3e;">❌ Lỗi: ' + res.data + '</span>');
                            }
                            $input.val('');
                        },
                        error: function() {
                            $status.html('<span style="color:#e53e3e;">❌ Lỗi kết nối.</span>');
                            $input.val('');
                        }
                    });
                }
            });
            </script>
            <?php
        }
    } else {
        // Fall back to standard comment form for blog posts
        $current_user = wp_get_current_user();
        $logged_in_as_text = '';
        if ( $current_user->ID ) {
            $logged_in_as_text = '<p class="logged-in-as" style="font-size: 14px; color: #718096; margin-bottom: 15px;">Đăng nhập dưới tên: <strong style="color: #2d3748;">' . esc_html( $current_user->display_name ) . '</strong>. <a href="' . wp_logout_url( apply_filters( 'the_permalink', get_permalink() ) ) . '" title="Đăng xuất" style="color: #e53e3e; font-weight: 600;">Đăng xuất?</a></p>';
        }

        $args = array(
            'title_reply'       => 'Gửi câu trả lời của bạn',
            'title_reply_to'    => 'Trả lời cho %s',
            'label_submit'      => 'Gửi trả lời',
            'class_submit'      => 'button primary',
            'id_form'           => 'mmo-commentform',
            'comment_field'     => '<div class="comment-form-comment" style="margin-bottom: 20px;">
                                        <textarea id="comment" name="comment" cols="45" rows="5" required placeholder="Viết câu trả lời của bạn ở đây..." style="width: 100%; border: 1px solid #cbd5e0; border-radius: 8px; padding: 12px; font-size: 15px; box-shadow: inset 0 1px 2px rgba(0,0,0,0.05);"></textarea>
                                    </div>',
            'logged_in_as'      => $logged_in_as_text,
            'submit_button'     => '<input name="%1$s" type="submit" id="%2$s" class="%3$s" value="%4$s" style="border-radius: 6px; font-weight: 600; padding: 10px 24px; font-size: 15px;" />',
            'submit_field'      => '<p class="form-submit" style="margin-bottom: 0;">%1$s %2$s</p>'
        );
        
        echo '<div class="mmo-comment-form-container" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); margin-top: 30px;">';
        comment_form( $args ); 
        echo '</div>';
    }
    ?>

</div>
