<?php
/**
 * DS_News_Scraper — Cào bài viết công nghệ từ RSS các báo lớn
 *
 * Nguồn qua RSS (ổn định hơn HTML): GenK (3 chuyên mục), VnExpress Số hóa.
 * Mỗi bài: đọc RSS → fetch trang → trích nội dung theo selector từng site
 * → tạo WP post kèm featured image + category + ghi nguồn.
 */
defined( 'ABSPATH' ) || exit;

class DS_News_Scraper {

    /**
     * Cấu hình nguồn. Thêm nguồn mới = thêm 1 entry:
     * - rss:       URL feed
     * - selector:  class của khối nội dung bài
     * - category:  category WP sẽ gán
     * - source:    tên hiển thị khi ghi nguồn
     */
    const SOURCES = [
        'genk-thu-thuat' => [
            'rss'      => 'https://genk.vn/rss/thu-thuat.rss',
            'selector' => 'knc-content',
            'category' => 'Thủ thuật',
            'source'   => 'GenK',
        ],
        'genk-may-tinh' => [
            'rss'      => 'https://genk.vn/rss/may-tinh.rss',
            'selector' => 'knc-content',
            'category' => 'Máy tính',
            'source'   => 'GenK',
        ],
        'genk-mobile' => [
            'rss'      => 'https://genk.vn/rss/mobile.rss',
            'selector' => 'knc-content',
            'category' => 'Tin công nghệ',
            'source'   => 'GenK',
        ],
        'vnexpress-so-hoa' => [
            'rss'      => 'https://vnexpress.net/rss/so-hoa.rss',
            'selector' => 'fck_detail',
            'category' => 'Tin công nghệ',
            'source'   => 'VnExpress',
        ],
    ];

    // ═══════════════════════════════════════════════════
    // CRAWL 1 NGUỒN
    // ═══════════════════════════════════════════════════

    /**
     * @return array kết quả từng bài: [ ['status' => created|skip|error, 'title' => ...], ... ]
     */
    public static function crawl_source( string $source_key, int $limit = 10 ): array {
        $cfg = self::SOURCES[ $source_key ] ?? null;
        if ( ! $cfg ) return [ [ 'status' => 'error', 'title' => "Nguồn không tồn tại: $source_key" ] ];

        $xml_raw = DS_Scraper::fetch( $cfg['rss'], false, 'https://www.google.com/' );
        if ( ! $xml_raw ) return [ [ 'status' => 'error', 'title' => 'Không tải được RSS: ' . $cfg['rss'] ] ];

        libxml_use_internal_errors( true );
        $xml = simplexml_load_string( $xml_raw );
        libxml_clear_errors();
        if ( ! $xml || empty( $xml->channel->item ) ) {
            return [ [ 'status' => 'error', 'title' => 'RSS không hợp lệ: ' . $cfg['rss'] ] ];
        }

        $results = [];
        $count   = 0;

        foreach ( $xml->channel->item as $item ) {
            if ( $count >= $limit ) break;

            $link  = trim( (string) $item->link );
            $title = html_entity_decode( trim( (string) $item->title ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
            if ( ! $link || ! $title ) continue;

            $count++;

            // Bỏ qua nếu đã cào (theo source URL)
            if ( self::post_exists_by_source( $link ) ) {
                $results[] = [ 'status' => 'skip', 'title' => $title ];
                continue;
            }

            $pub_ts = strtotime( (string) $item->pubDate ) ?: time();
            $result = self::import_article( $link, $title, $cfg, $pub_ts );
            $results[] = $result;

            sleep( 1 ); // lịch sự với server nguồn
        }

        return $results;
    }

    // ═══════════════════════════════════════════════════
    // IMPORT 1 BÀI
    // ═══════════════════════════════════════════════════

    private static function import_article( string $url, string $title, array $cfg, int $pub_ts ): array {
        $html = DS_Scraper::fetch( $url, false, 'https://www.google.com/' );
        if ( ! $html ) return [ 'status' => 'error', 'title' => $title, 'msg' => 'fetch fail' ];

        // ── Trích nội dung theo selector ──
        $content = self::extract_content( $html, $cfg['selector'] );
        if ( ! $content || mb_strlen( wp_strip_all_tags( $content ) ) < 300 ) {
            return [ 'status' => 'error', 'title' => $title, 'msg' => 'nội dung rỗng/quá ngắn' ];
        }

        // ── Meta từ og tags ──
        $og_image = self::og_meta( $html, 'og:image' );
        $og_desc  = self::og_meta( $html, 'og:description' );
        $author   = self::extract_author( $html );

        // ── Ghi nguồn cuối bài ──
        $content .= sprintf(
            '<p class="ds-article-source"><em>Nguồn: <a href="%s" target="_blank" rel="nofollow noopener">%s</a></em></p>',
            esc_url( $url ),
            esc_html( $cfg['source'] )
        );

        // ── Tạo post ──
        $post_id = wp_insert_post( [
            'post_title'   => sanitize_text_field( $title ),
            'post_content' => $content, // đã sanitize trong extract_content
            'post_excerpt' => sanitize_text_field( $og_desc ?: '' ),
            'post_status'  => 'publish',
            'post_type'    => 'post',
            'post_date'    => date( 'Y-m-d H:i:s', $pub_ts ),
        ], true );

        if ( is_wp_error( $post_id ) ) {
            return [ 'status' => 'error', 'title' => $title, 'msg' => $post_id->get_error_message() ];
        }

        // Category (tạo nếu chưa có)
        $cat_id = self::ensure_category( $cfg['category'] );
        if ( $cat_id ) wp_set_post_categories( $post_id, [ $cat_id ] );

        // Meta nguồn + tác giả
        update_post_meta( $post_id, '_ds_source_url', esc_url_raw( $url ) );
        update_post_meta( $post_id, '_ds_source_name', sanitize_text_field( $cfg['source'] ) );
        if ( $author ) update_post_meta( $post_id, '_ds_author', sanitize_text_field( $author ) );

        // Featured image
        $img_ok = false;
        if ( $og_image ) {
            if ( ! function_exists( 'media_sideload_image' ) ) {
                require_once ABSPATH . 'wp-admin/includes/media.php';
                require_once ABSPATH . 'wp-admin/includes/file.php';
                require_once ABSPATH . 'wp-admin/includes/image.php';
            }
            $img_id = media_sideload_image( $og_image, $post_id, $title, 'id' );
            if ( ! is_wp_error( $img_id ) ) {
                set_post_thumbnail( $post_id, $img_id );
                $img_ok = true;
            }
        }

        return [ 'status' => 'created', 'id' => $post_id, 'title' => $title, 'img' => $img_ok ];
    }

    // ═══════════════════════════════════════════════════
    // HELPERS
    // ═══════════════════════════════════════════════════

    /** Trích innerHTML của khối có class chứa $selector, làm sạch */
    private static function extract_content( string $html, string $selector ): string {
        $dom = new DOMDocument();
        libxml_use_internal_errors( true );
        $dom->loadHTML( '<?xml encoding="utf-8"?>' . $html );
        libxml_clear_errors();
        $xp = new DOMXPath( $dom );

        $nodes = $xp->query( "//*[contains(concat(' ', normalize-space(@class), ' '), ' $selector ')]" );
        if ( ! $nodes || ! $nodes->length ) return '';
        $node = $nodes->item( 0 );

        // Xóa phần tử không mong muốn bên trong
        $remove_q = $xp->query(
            ".//script | .//style | .//iframe | .//ins"
            . " | .//*[contains(@class,'VCSortableInPreviewMode') and @type='RelatedNewsBox']"
            . " | .//*[contains(@class,'related')] | .//*[contains(@class,'banner')]"
            . " | .//*[contains(@class,'box-tinlienquan')] | .//*[contains(@class,'width_common') and contains(@class,'box-tinlienqua')]",
            $node
        );
        $to_remove = [];
        foreach ( $remove_q as $n ) $to_remove[] = $n;
        foreach ( $to_remove as $n ) $n->parentNode?->removeChild( $n );

        // Ảnh lazy-load: chuyển data-src → src, bỏ ảnh không nguồn
        foreach ( $xp->query( './/img', $node ) as $img ) {
            $src = $img->getAttribute( 'data-src' ) ?: $img->getAttribute( 'data-original' ) ?: $img->getAttribute( 'src' );
            if ( $src && strpos( $src, 'http' ) === 0 ) {
                $img->setAttribute( 'src', $src );
                $img->removeAttribute( 'data-src' );
                $img->removeAttribute( 'srcset' );
                $img->removeAttribute( 'loading' );
            } else {
                $img->parentNode?->removeChild( $img );
            }
        }

        // Bỏ thẻ <a> (giữ text) — tránh hàng trăm outbound link
        $anchors = [];
        foreach ( $xp->query( './/a', $node ) as $a ) $anchors[] = $a;
        foreach ( $anchors as $a ) {
            $frag = $dom->createDocumentFragment();
            while ( $a->firstChild ) $frag->appendChild( $a->firstChild );
            $a->parentNode?->replaceChild( $frag, $a );
        }

        $inner = '';
        foreach ( $node->childNodes as $child ) {
            $inner .= $dom->saveHTML( $child );
        }

        // Sanitize lần cuối bằng KSES (cho phép img, h2-h4, table...)
        $allowed = wp_kses_allowed_html( 'post' );
        return wp_kses( $inner, $allowed );
    }

    /** Trích tên tác giả thật từ trang bài (byline), không phải meta công ty */
    public static function extract_author( string $html ): string {
        // GenK/VCCorp: itemprop="author" ... <span itemprop="name">Tên</span>
        if ( preg_match( '#itemprop="author"[^>]*>.{0,200}?itemprop="name"[^>]*>([^<]{2,40})<#s', $html, $m ) ) {
            return trim( $m[1] );
        }
        // VnExpress: đoạn căn phải cuối bài "Thu Thảo" / "Thu Thảo tổng hợp"
        if ( preg_match_all( '#<p[^>]*style="text-align:\s*right;?"[^>]*>(.*?)</p>#si', $html, $m ) ) {
            $candidate = trim( wp_strip_all_tags( end( $m[1] ) ) );
            // Byline hợp lệ: ngắn, không phải câu văn
            if ( $candidate && mb_strlen( $candidate ) <= 40 && ! str_contains( $candidate, '.' ) ) {
                return preg_replace( '/\s*\((tổng hợp|theo [^)]+)\)\s*$/iu', '', $candidate );
            }
        }
        // Meta author nếu không phải tên công ty
        if ( preg_match( '#<meta[^>]+name="author"[^>]+content="([^"]{2,40})"#i', $html, $m ) ) {
            $name = trim( $m[1] );
            if ( ! preg_match( '/vccorp|vnexpress|genk|admin|corp/i', $name ) ) return $name;
        }
        return '';
    }

    private static function og_meta( string $html, string $property ): string {
        if ( preg_match(
            '#<meta[^>]+property=["\']' . preg_quote( $property, '#' ) . '["\'][^>]+content=["\']([^"\']+)["\']#i',
            $html, $m
        ) ) return html_entity_decode( $m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8' );
        // content trước property
        if ( preg_match(
            '#<meta[^>]+content=["\']([^"\']+)["\'][^>]+property=["\']' . preg_quote( $property, '#' ) . '["\']#i',
            $html, $m
        ) ) return html_entity_decode( $m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8' );
        return '';
    }

    private static function post_exists_by_source( string $url ): bool {
        $q = get_posts( [
            'post_type'      => 'post',
            'post_status'    => 'any',
            'posts_per_page' => 1,
            'fields'         => 'ids',
            'meta_query'     => [ [ 'key' => '_ds_source_url', 'value' => $url ] ],
        ] );
        return ! empty( $q );
    }

    private static function ensure_category( string $name ): int {
        $term = get_term_by( 'name', $name, 'category' );
        if ( $term ) return (int) $term->term_id;
        $res = wp_insert_term( $name, 'category' );
        return is_wp_error( $res ) ? 0 : (int) $res['term_id'];
    }
}
