<?php
/**
 * DS_Scraper — Cào sản phẩm từ GearVN (Haravan) và các site khác
 *
 * GearVN là Haravan (giống Shopify nhưng khác), có 2 API:
 *  - /collections/{slug}/products.json?limit=48&page=N  → giá VND trực tiếp, batch
 *  - /products/{slug}.js                                → giá VND×100, cần ÷100
 *
 * Chiến lược: dùng products.json cho collection, .js cho sản phẩm đơn
 * Specs: lấy từ tags[] với prefix "filter_" và "hl_" (không có bảng HTML)
 */
defined( 'ABSPATH' ) || exit;

class DS_Scraper {

    const QUEUE_KEY   = 'ds_scraper_queue';
    const LOG_KEY     = 'ds_scraper_log';
    const HISTORY_KEY = 'ds_scraper_history';

    private static $ua = 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36';

    // ═══════════════════════════════════════════════════
    // HTTP FETCH
    // ═══════════════════════════════════════════════════

    public static function fetch( $url, $as_json = false, $referer = 'https://gearvn.com/' ) {
        $headers = [
            'Accept: text/html,application/json,*/*;q=0.8',
            'Accept-Language: vi-VN,vi;q=0.9,en;q=0.8',
            'Accept-Encoding: gzip, deflate, br',
            'Referer: ' . $referer,
        ];

        if ( function_exists( 'curl_init' ) ) {
            $ch = curl_init();
            curl_setopt_array( $ch, [
                CURLOPT_URL            => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_MAXREDIRS      => 5,
                CURLOPT_USERAGENT      => self::$ua,
                CURLOPT_HTTPHEADER     => $headers,
                CURLOPT_TIMEOUT        => 30,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_ENCODING       => '',
            ] );
            $body = curl_exec( $ch );
            $code = curl_getinfo( $ch, CURLINFO_HTTP_CODE );
            curl_close( $ch );
            if ( $code !== 200 || ! $body ) return false;
        } else {
            $resp = wp_remote_get( $url, [
                'timeout'    => 30,
                'user-agent' => self::$ua,
                'headers'    => [ 'Accept-Language' => 'vi-VN,vi;q=0.9' ],
                'sslverify'  => false,
            ] );
            if ( is_wp_error( $resp ) || wp_remote_retrieve_response_code( $resp ) !== 200 ) return false;
            $body = wp_remote_retrieve_body( $resp );
        }

        if ( $as_json ) {
            $d = json_decode( $body, true );
            return ( json_last_error() === JSON_ERROR_NONE ) ? $d : false;
        }
        return $body;
    }

    // ═══════════════════════════════════════════════════
    // SITE & PAGE TYPE DETECTION
    // ═══════════════════════════════════════════════════

    public static function detect_site( $url ) {
        $host = strtolower( parse_url( $url, PHP_URL_HOST ) ?? '' );
        if ( strpos( $host, 'gearvn' ) !== false )    return 'gearvn';
        if ( strpos( $host, 'anphatpc' ) !== false )   return 'anphat';
        if ( strpos( $host, 'cellphones' ) !== false ) return 'cellphones';
        if ( strpos( $host, 'phongvu' ) !== false )    return 'phongvu';
        if ( strpos( $host, 'dell.com' ) !== false )   return 'dell';
        return 'generic';
    }

    public static function detect_page_type( $url ) {
        $path = parse_url( $url, PHP_URL_PATH ) ?? '';
        if ( preg_match( '#/collections/#', $path ) ) return 'collection';
        if ( preg_match( '#/products/[^/]+$#', $path ) ) return 'product';
        return 'unknown';
    }

    // ═══════════════════════════════════════════════════
    // GearVN — COLLECTION  (products.json API)
    // Trả về array các product-data array (đã parse đủ)
    // ═══════════════════════════════════════════════════

    public static function gearvn_collection_fetch( $collection_url, $max_pages = 5 ) {
        // Lấy collection slug
        preg_match( '#gearvn\.com/collections/([^/?]+)#', $collection_url, $m );
        $slug = $m[1] ?? '';
        if ( ! $slug ) return [];

        $all = [];
        for ( $page = 1; $page <= $max_pages; $page++ ) {
            $api_url = 'https://gearvn.com/collections/' . rawurlencode( $slug )
                . '/products.json?limit=48&page=' . $page;

            $json = self::fetch( $api_url, true );
            if ( ! $json || empty( $json['products'] ) ) break;

            foreach ( $json['products'] as $raw ) {
                $parsed = self::gearvn_parse_api_product( $raw, 'collection' );
                if ( $parsed ) $all[] = $parsed;
            }

            if ( count( $json['products'] ) < 48 ) break; // trang cuối

            sleep( 1 ); // polite delay
        }
        return $all;
    }

    // ═══════════════════════════════════════════════════
    // GearVN — SINGLE PRODUCT từ .js endpoint
    // (Dùng khi user dán URL sản phẩm đơn)
    // ═══════════════════════════════════════════════════

    public static function gearvn_fetch_single( $product_url ) {
        // Lấy slug từ URL
        preg_match( '#/products/([^/?]+)#', $product_url, $m );
        $slug = $m[1] ?? $product_url;

        $json_url = 'https://gearvn.com/products/' . rawurlencode( $slug ) . '.js';
        $raw      = self::fetch( $json_url, true );
        if ( ! $raw || empty( $raw['title'] ) ) return false;

        // .js endpoint: giá ×100 → chia 100
        return self::gearvn_parse_api_product( $raw, 'js' );
    }

    // ═══════════════════════════════════════════════════
    // PARSE SẢN PHẨM TỪ GearVN API (dùng chung)
    // source: 'collection' (products.json) | 'js' (.js endpoint)
    // ═══════════════════════════════════════════════════

    private static function gearvn_parse_api_product( array $raw, $source = 'collection' ) {
        if ( empty( $raw['title'] ) ) return false;

        // ── Giá ──────────────────────────────────────────────
        // products.json: price KHÔNG có ở root — chỉ có trong variants[0].price (VND trực tiếp)
        // .js endpoint:  price có ở root nhưng ×100 → cần ÷100
        if ( $source === 'js' ) {
            $price_raw   = (float) ( $raw['price'] ?? 0 );
            $compare_raw = (float) ( $raw['compare_at_price'] ?? 0 );
            $price   = $price_raw / 100;
            $compare = $compare_raw / 100;
        } else {
            // products.json: luôn lấy từ variants (root price = null/missing)
            $v0          = $raw['variants'][0] ?? [];
            $price_raw   = (float) ( $raw['price'] ?? $v0['price'] ?? 0 );
            $compare_raw = (float) ( $raw['compare_at_price'] ?? $v0['compare_at_price'] ?? 0 );
            // Nếu root price vẫn = 0 nhưng variants có giá → dùng variants
            if ( ! $price_raw && ! empty( $v0['price'] ) ) {
                $price_raw   = (float) $v0['price'];
                $compare_raw = (float) ( $v0['compare_at_price'] ?? 0 );
            }
            $price   = $price_raw;
            $compare = $compare_raw;
        }

        // ── SKU ──────────────────────────────────────────────
        $sku = '';
        foreach ( $raw['variants'] ?? [] as $v ) {
            if ( ! empty( $v['sku'] ) ) { $sku = $v['sku']; break; }
        }
        // Fallback: barcode
        if ( ! $sku && ! empty( $raw['variants'][0]['barcode'] ) ) {
            $sku = $raw['variants'][0]['barcode'];
        }
        // Fallback cuối: hash handle
        if ( ! $sku ) {
            $sku = 'GVN-' . strtoupper( substr( md5( $raw['handle'] ?? $raw['title'] ), 0, 8 ) );
        }

        // ── Ảnh ──────────────────────────────────────────────
        // products.json: images = array of objects {src, alt, ...}
        // .js:           images = array of strings (direct URLs)
        $images = [];
        $imgs   = $raw['images'] ?? [];
        if ( ! empty( $raw['featured_image'] ) ) {
            // featured_image có thể là string hoặc object
            $fi = is_array( $raw['featured_image'] ) ? ( $raw['featured_image']['src'] ?? '' ) : $raw['featured_image'];
            if ( $fi && filter_var( $fi, FILTER_VALIDATE_URL ) ) $images[] = $fi;
        }
        foreach ( $imgs as $img ) {
            $src = is_array( $img ) ? ( $img['src'] ?? '' ) : $img;
            // Xử lý //cdn.hstatic.net (không có protocol)
            if ( $src && strpos( $src, '//' ) === 0 ) $src = 'https:' . $src;
            if ( $src && filter_var( $src, FILTER_VALIDATE_URL ) ) {
                $images[] = $src;
            }
        }
        // Nếu chưa có ảnh, thử từ media array
        if ( empty( $images ) ) {
            foreach ( $raw['media'] ?? [] as $med ) {
                $src = $med['src'] ?? ( $med['preview_image']['src'] ?? '' );
                if ( $src && strpos( $src, '//' ) === 0 ) $src = 'https:' . $src;
                if ( $src && filter_var( $src, FILTER_VALIDATE_URL ) ) $images[] = $src;
            }
        }
        $images = array_values( array_unique( array_slice( $images, 0, 10 ) ) );

        // ── Tags → Specs + thông tin thêm ────────────────────
        // products.json: tags là string CSV; .js: tags là array
        $raw_tags = $raw['tags'] ?? [];
        $tags     = is_array( $raw_tags )
            ? $raw_tags
            : array_map( 'trim', explode( ',', (string) $raw_tags ) );
        $tags     = array_filter( $tags );

        $specs    = self::gearvn_tags_to_specs( $tags );
        $hl_specs = self::gearvn_tags_to_highlights( $tags );
        $warranty = self::gearvn_tag_value( $tags, 'warranty_product' );

        // ── Mô tả ─────────────────────────────────────────────
        $body_html = $raw['body_html'] ?? $raw['description'] ?? '';
        // Xóa placeholder "##" của GearVN (dùng ~ làm delimiter vì pattern chứa #)
        $body_html = preg_replace( '~<(?:strong|b|p|div)[^>]*>\s*##?\s*</(?:strong|b|p|div)>~i', '', $body_html );
        $body_html = preg_replace( '~<p[^>]*>\s*<strong[^>]*>##?</strong>\s*</p>~i', '', $body_html );
        $body_html = trim( $body_html );

        // ── Mô tả ngắn từ highlight specs ────────────────────
        $short_parts = [];
        foreach ( $hl_specs as $k => $v ) $short_parts[] = "$k: $v";
        if ( $warranty ) $short_parts[] = "Bảo hành: $warranty tháng";
        $short_desc = implode(' | ', $short_parts);
        if ( ! $short_desc ) $short_desc = self::extract_first_text( $body_html );

        // ── Danh mục gợi ý ───────────────────────────────────
        $type_str     = $raw['type'] ?? $raw['product_type'] ?? '';
        $suggested_cat = self::suggest_category( $raw['title'], $type_str, $tags );

        // ── Tồn kho ──────────────────────────────────────────
        $in_stock = ! empty( $raw['available'] );
        if ( ! isset( $raw['available'] ) && ! empty( $raw['variants'][0]['available'] ) ) {
            $in_stock = (bool) $raw['variants'][0]['available'];
        }

        return [
            'source'        => 'gearvn',
            'source_url'    => 'https://gearvn.com/products/' . ( $raw['handle'] ?? '' ),
            'name'          => wp_strip_all_tags( $raw['title'] ),
            'sku'           => sanitize_text_field( $sku ),
            'price'         => round( $price ),
            'compare_price' => round( $compare ),
            'description'   => $body_html,
            'short_desc'    => $short_desc,
            'images'        => $images,
            'specs'         => $specs,
            'hl_specs'      => $hl_specs,
            'tags'          => array_filter( $tags, fn($t) => strpos($t, ':') === false ), // chỉ lấy tag đơn
            'in_stock'      => $in_stock,
            'warranty'      => $warranty,
            'suggested_cat' => $suggested_cat,
        ];
    }

    // ─── Trích specs từ filter_* và spec_* tags ──────────────
    private static function gearvn_tags_to_specs( array $tags ) {
        $specs = [];
        foreach ( $tags as $tag ) {
            // Hỗ trợ cả "filter_" và "spec_" prefix
            $prefix = '';
            if ( strpos( $tag, 'filter_' ) === 0 )      $prefix = 'filter_';
            elseif ( strpos( $tag, 'spec_' ) === 0 )    $prefix = 'spec_';
            else continue;

            $tag_content = substr( $tag, strlen( $prefix ) );
            $pos = strpos( $tag_content, ':' );
            if ( $pos === false ) continue;
            $k = trim( substr( $tag_content, 0, $pos ) );
            $v = trim( substr( $tag_content, $pos + 1 ) );
            if ( $k && $v ) $specs[ $k ] = $v; // spec_ ghi đè filter_ nếu trùng key
        }
        return $specs;
    }

    // ─── Trích highlight specs từ hl_* tags ──────────────────
    private static function gearvn_tags_to_highlights( array $tags ) {
        $hl_map = [
            'lcd'   => 'Màn hình',
            'hz'    => 'Tần số quét',
            'res'   => 'Độ phân giải',
            'panel' => 'Tấm nền',
            'ram'   => 'RAM',
            'cpu'   => 'CPU',
            'gpu'   => 'GPU/VGA',
            'ssd'   => 'Ổ cứng',
            'os'    => 'Hệ điều hành',
            'pin'   => 'Pin',
            'weight'=> 'Trọng lượng',
        ];
        $hl = [];
        foreach ( $tags as $tag ) {
            if ( strpos( $tag, 'hl_' ) !== 0 ) continue;
            $content = substr( $tag, 3 );
            $pos     = strpos( $content, ':' );
            if ( $pos === false ) continue;
            $key = substr( $content, 0, $pos );
            $val = trim( substr( $content, $pos + 1 ) );
            if ( isset( $hl_map[ $key ] ) && $val && strpos( $val, 'null' ) === false ) {
                $hl[ $hl_map[ $key ] ] = $val;
            }
        }
        return $hl;
    }

    // ─── Lấy giá trị 1 tag cụ thể ───────────────────────────
    private static function gearvn_tag_value( array $tags, string $prefix ) {
        foreach ( $tags as $tag ) {
            if ( strpos( $tag, $prefix . ':' ) === 0 ) {
                return trim( substr( $tag, strlen( $prefix ) + 1 ) );
            }
        }
        return '';
    }

    // ─── Lấy đoạn văn đầu tiên làm short desc ───────────────
    private static function extract_first_text( $html ) {
        preg_match( '#<p[^>]*>((?:(?!</p>).){10,})</p>#si', $html, $m );
        return mb_substr( wp_strip_all_tags( $m[1] ?? '' ), 0, 300 );
    }

    // ─── Gợi ý danh mục WooCommerce ──────────────────────────
    private static function suggest_category( $title, $type = '', $tags = [] ) {
        $text = mb_strtolower( $title . ' ' . $type . ' ' . implode( ' ', $tags ) );
        $map  = [
            'laptop-dell/alienware' => ['alienware'],
            'laptop-dell/xps'       => ['xps'],
            'laptop-dell/g-series'  => ['dell g15', 'dell g14', 'dell g16', 'dell g-series', 'gaming'],
            'laptop-dell/vostro'    => ['vostro'],
            'laptop-dell/inspiron'  => ['inspiron'],
            'laptop-dell/latitude'  => ['latitude'],
            'laptop-dell/precision' => ['precision'],
            'laptop-dell'           => ['laptop dell', 'laptop', 'notebook'],
            'pc-dell'               => ['optiplex', 'xps desktop', 'pc dell', 'desktop'],
            'man-hinh-dell'         => ['màn hình', 'monitor', 'ultrasharp', 'dell s', 'dell p', 'dell u', 'man hinh'],
            'phu-kien-dell/chuot'   => ['chuột', 'mouse'],
            'phu-kien-dell/ban-phim'=> ['bàn phím', 'keyboard'],
            'phu-kien-dell/hub-dock'=> ['hub', 'dock', 'docking', 'adapter'],
            'phu-kien-dell'         => ['phụ kiện', 'accessory'],
        ];
        foreach ( $map as $slug => $keywords ) {
            foreach ( $keywords as $kw ) {
                if ( mb_strpos( $text, $kw ) !== false ) return $slug;
            }
        }
        return 'laptop-dell';
    }

    // ═══════════════════════════════════════════════════
    // AnPhat (anphatpc.com.vn) — COLLECTION + SINGLE
    //
    // API list:   /ajax/get_json.php?action=product&action_type=product-list
    //             &type=&category={catId}&collection=&show=20&page=N
    // Images:     anphat.com.vn/media/product/{id}_{slug}.jpg        (main)
    //             anphat.com.vn/media/product/{id}_{slug}_{N}.jpg    (gallery)
    // Category URL: {slug}_dm{catId}.html
    // Product URL:  {product-slug}.html
    // ═══════════════════════════════════════════════════

    public static function anphat_detect_page_type( $url ) {
        $path = parse_url( $url, PHP_URL_PATH ) ?? '';
        if ( preg_match( '#_dm\d+\.html$#i', $path ) ) return 'collection';
        if ( preg_match( '#\.html$#i', $path ) )        return 'product';
        return 'unknown';
    }

    private static function anphat_extract_catid( $url ) {
        preg_match( '#_dm(\d+)\.html#i', $url, $m );
        return $m[1] ?? '';
    }

    // Fetch all products from a category (returns array of partial data + _needs_detail flag)
    public static function anphat_collection_fetch( $collection_url, $max_pages = 5 ) {
        $cat_id = self::anphat_extract_catid( $collection_url );
        if ( ! $cat_id ) {
            self::log( 'AnPhat: không tìm thấy catId trong URL: ' . $collection_url );
            return [];
        }

        $all = [];
        for ( $page = 1; $page <= $max_pages; $page++ ) {
            $api = 'https://www.anphatpc.com.vn/ajax/get_json.php'
                 . '?action=product&action_type=product-list&type=&category=' . $cat_id
                 . '&collection=&show=20&page=' . $page;

            $json = self::fetch( $api, true, 'https://www.anphatpc.com.vn/' );
            if ( ! $json || empty( $json['list'] ) ) break;

            foreach ( $json['list'] as $item ) {
                $parsed = self::anphat_parse_list_item( $item );
                if ( $parsed ) $all[] = $parsed;
            }

            if ( count( $json['list'] ) < 20 ) break; // last page

            sleep( 1 );
        }
        return $all;
    }

    // Parse a product from the AnPhat list API (partial — no gallery, no spec table)
    private static function anphat_parse_list_item( array $item ) {
        if ( empty( $item['productName'] ) ) return false;

        // Convert thumbnail to full-size URL: remove size prefix (e.g. "250_")
        $thumb   = $item['productImage']['large'] ?? '';
        $main_img = preg_replace( '#(/media/product/)\d+_#', '$1', $thumb );

        // productSummary lines → specs (CPU: ..., RAM: ..., etc.)
        $specs = [];
        $short_desc = trim( $item['productSummary'] ?? '' );
        foreach ( explode( "\n", $short_desc ) as $line ) {
            $line = trim( $line );
            $pos  = strpos( $line, ':' );
            if ( $pos > 0 ) {
                $k = trim( substr( $line, 0, $pos ) );
                $v = trim( substr( $line, $pos + 1 ) );
                if ( $k && $v ) $specs[ $k ] = $v;
            }
        }

        $price   = (float) ( $item['price']       ?? 0 );
        $compare = (float) ( $item['marketPrice']  ?? 0 );
        if ( $compare <= $price ) $compare = 0;

        return [
            'source'        => 'anphat',
            'source_url'    => 'https://www.anphatpc.com.vn' . ( $item['productUrl'] ?? '' ),
            'name'          => wp_strip_all_tags( $item['productName'] ),
            'sku'           => sanitize_text_field( $item['productSKU'] ?? '' ),
            'price'         => round( $price ),
            'compare_price' => round( $compare ),
            'description'   => '',
            'short_desc'    => $short_desc,
            'images'        => $main_img ? [ $main_img ] : [],
            'specs'         => $specs,
            'hl_specs'      => [],
            'tags'          => [],
            'in_stock'      => (int) ( $item['quantity'] ?? 0 ) > 0,
            'warranty'      => sanitize_text_field( $item['warranty'] ?? '' ),
            'suggested_cat' => self::suggest_category( $item['productName'] ),
            '_anphat_id'    => (int) ( $item['id'] ?? 0 ),
            '_needs_detail' => true,  // fetch product page for gallery + full spec table
        ];
    }

    // Enrich partial AnPhat data with gallery images + spec table from product page
    public static function anphat_enrich_from_page( array $data ) {
        $url = $data['source_url'] ?? '';
        if ( ! $url ) return $data;

        $html = self::fetch( $url, false, 'https://www.anphatpc.com.vn/' );
        if ( ! $html ) return $data;

        $html_dec = html_entity_decode( $html, ENT_QUOTES | ENT_HTML5, 'UTF-8' );

        // ── Gallery images ────────────────────────────────────
        $pid = (string) ( $data['_anphat_id'] ?? '' );
        if ( $pid ) {
            $images = [];
            // Match URLs like: anphat.com.vn/media/product/56101_dell_16.jpg
            //                  anphat.com.vn/media/product/56101_dell_16_1.jpg
            preg_match_all(
                '#https://anphat\.com\.vn/media/product/' . preg_quote( $pid, '#' ) . '_[^"\'>\s]+\.(?:jpg|png|webp)#i',
                $html,
                $mi
            );
            $imgs_raw = array_unique( $mi[0] ?? [] );

            // Ensure only filenames starting with "{pid}_" (no thumbnail prefixes)
            foreach ( $imgs_raw as $img ) {
                $fname = basename( parse_url( $img, PHP_URL_PATH ) );
                if ( strpos( $fname, $pid . '_' ) === 0 ) {
                    $images[] = $img;
                }
            }

            // Sort: main image (no trailing _N) first
            usort( $images, function ( $a, $b ) {
                $a_is_gallery = (int) (bool) preg_match( '#_\d+\.(?:jpg|png|webp)$#i', basename( $a ) );
                $b_is_gallery = (int) (bool) preg_match( '#_\d+\.(?:jpg|png|webp)$#i', basename( $b ) );
                if ( $a_is_gallery !== $b_is_gallery ) return $a_is_gallery - $b_is_gallery;
                return strcmp( $a, $b );
            } );

            if ( ! empty( $images ) ) {
                $data['images'] = array_values( array_slice( $images, 0, 8 ) );
            }
        }

        // ── Full spec table ───────────────────────────────────
        // AnPhat renders the spec table 3× (desktop/mobile/tab); find the right one
        // by looking for the table that contains "Hãng sản xuất" (large spec table ~11KB)
        $spec_table_html = self::anphat_find_spec_table( $html_dec );
        if ( $spec_table_html ) {
            $specs = self::anphat_parse_spec_table( $spec_table_html );
            if ( ! empty( $specs ) ) {
                // summary specs (from productSummary) override table specs for attr matching
                $data['specs'] = array_merge( $specs, $data['specs'] );
            }
        }

        unset( $data['_needs_detail'], $data['_anphat_id'] );
        return $data;
    }

    // Scrape a single AnPhat product URL directly
    public static function anphat_fetch_single( $url ) {
        $html = self::fetch( $url, false, 'https://www.anphatpc.com.vn/' );
        if ( ! $html ) return false;

        $html_dec = html_entity_decode( $html, ENT_QUOTES | ENT_HTML5, 'UTF-8' );

        // Product ID
        preg_match( '#product_id["\s]*[:=]["\s]*(\d+)#i', $html, $mid );
        $pid = $mid[1] ?? '';

        // Title
        $name = '';
        if ( preg_match( '#<h1[^>]*class="[^"]*product[^"]*"[^>]*>(.*?)</h1>#si', $html_dec, $mn ) )
            $name = trim( strip_tags( $mn[1] ) );
        if ( ! $name && preg_match( '#<h1[^>]*>(.*?)</h1>#si', $html_dec, $mn ) )
            $name = trim( strip_tags( $mn[1] ) );

        // Price from inline JSON (giá có thể nằm trong dấu nháy: "price": "109000")
        $price = $compare = 0;
        if ( preg_match( '#"price"\s*:\s*"?(\d+)#', $html, $mp ) )   $price   = (float) $mp[1];
        if ( preg_match( '#"marketPrice"\s*:\s*"?(\d+)#', $html, $mcp ) ) $compare = (float) $mcp[1];
        if ( $compare <= $price ) $compare = 0;

        // Gallery images
        $images = [];
        if ( $pid ) {
            preg_match_all(
                '#https://anphat\.com\.vn/media/product/' . preg_quote( $pid, '#' ) . '_[^"\'>\s]+\.(?:jpg|png|webp)#i',
                $html, $mi
            );
            foreach ( array_unique( $mi[0] ?? [] ) as $img ) {
                $fname = basename( parse_url( $img, PHP_URL_PATH ) );
                if ( strpos( $fname, $pid . '_' ) === 0 ) $images[] = $img;
            }
            usort( $images, function ( $a, $b ) {
                $ag = (int) (bool) preg_match( '#_\d+\.#', basename($a) );
                $bg = (int) (bool) preg_match( '#_\d+\.#', basename($b) );
                return $ag !== $bg ? $ag - $bg : strcmp($a, $b);
            } );
        }

        // Spec table
        $spec_table_html = self::anphat_find_spec_table( $html_dec );
        $specs = $spec_table_html ? self::anphat_parse_spec_table( $spec_table_html ) : [];

        return [
            'source'        => 'anphat',
            'source_url'    => $url,
            'name'          => $name,
            'sku'           => '',
            'price'         => round( $price ),
            'compare_price' => round( $compare ),
            'description'   => '',
            'short_desc'    => '',
            'images'        => array_values( array_unique( array_slice($images, 0, 8) ) ),
            'specs'         => $specs,
            'hl_specs'      => [],
            'tags'          => [],
            'in_stock'      => true,
            'suggested_cat' => self::suggest_category( $name ),
        ];
    }

    // Find the spec table in AnPhat HTML (the page has 3 copies + other tables)
    private static function anphat_find_spec_table( $html_dec ) {
        // Laptop/màn hình: bảng bắt đầu bằng "Hãng sản xuất" (~11K chars)
        // PC/đồng bộ: bảng bắt đầu bằng "Mã sản phẩm" + "Chíp xử lý" (~3K chars)
        // Không dùng ngưỡng độ dài cứng vì mỗi dòng sản phẩm có độ dài bảng khác nhau
        $hints = [ 'Hãng sản xuất', 'Chíp xử lý', 'Chip xử lý', 'Bộ vi xử lý', 'Mã sản phẩm' ];

        preg_match_all( '#<table[^>]*>(.*?)</table>#si', $html_dec, $tables );
        foreach ( $tables[1] as $content ) {
            if ( strlen( $content ) < 500 ) continue; // bỏ bảng nhỏ (form liên hệ, giá, đánh giá)
            foreach ( $hints as $hint ) {
                if ( strpos( $content, $hint ) !== false ) {
                    return $content;
                }
            }
        }
        return '';
    }

    // Parse the spec table content into a key→value array
    private static function anphat_parse_spec_table( $table_content ) {
        $specs = [];
        preg_match_all( '#<tr[^>]*>(.*?)</tr>#si', $table_content, $rows );
        foreach ( $rows[1] as $row ) {
            preg_match_all( '#<t[dh][^>]*>(.*?)</t[dh]>#si', $row, $cells );
            $vals = array_values( array_filter(
                array_map( fn($c) => trim( strip_tags($c) ), $cells[1] ),
                fn($v) => $v !== ''
            ) );
            if ( count( $vals ) >= 2 ) {
                $k = $vals[0];
                $v = implode( ' / ', array_slice( $vals, 1 ) );
                if ( mb_strlen( $k ) < 80 && mb_strlen( $v ) < 400 ) {
                    $specs[ $k ] = $v;
                }
            }
        }
        return $specs;
    }

    // Public wrapper for collection
    public static function anphat_get_collection( $url, $max_pages = 5 ) {
        return self::anphat_collection_fetch( $url, $max_pages );
    }

    // ═══════════════════════════════════════════════════
    // GENERIC HTML PARSER (Anphat, CellphoneS, v.v.)
    // ═══════════════════════════════════════════════════

    public static function generic_parse_product( $url ) {
        $html = self::fetch( $url );
        if ( ! $html ) return false;

        $dom = new DOMDocument();
        libxml_use_internal_errors( true );
        $dom->loadHTML( mb_convert_encoding( $html, 'HTML-ENTITIES', 'UTF-8' ) );
        libxml_clear_errors();
        $xp = new DOMXPath( $dom );

        // Title
        $name = '';
        foreach ( [ '//h1[@itemprop="name"]', '//h1[contains(@class,"product")]', '//h1' ] as $sel ) {
            $n = $xp->query( $sel );
            if ( $n && $n->length ) { $name = trim( $n->item(0)->textContent ); break; }
        }

        // Price: tìm pattern số VND
        $price = $compare = 0;
        preg_match_all( '#([\d\.]{4,})\s*[₫đ]#u', $html, $pm );
        $prices = array_filter(
            array_map( fn($p) => (int) str_replace( '.', '', $p ), $pm[1] ?? [] ),
            fn($p) => $p > 1000000
        );
        sort( $prices );
        if ( $prices ) { $price = $prices[0]; $compare = end( $prices ) ?: 0; }
        if ( $compare <= $price ) $compare = 0;

        // Images
        $images = [];
        foreach ( $xp->query( '//img[@itemprop="image"]|//*[contains(@class,"product")]//*[self::img]' ) ?? [] as $img ) {
            foreach ( [ 'data-zoom-image', 'data-src', 'src' ] as $a ) {
                $src = trim( $img->getAttribute( $a ) );
                if ( $src && strlen( $src ) > 10 && strpos( $src, 'placeholder' ) === false ) {
                    if ( strpos( $src, '//' ) === 0 ) $src = 'https:' . $src;
                    if ( filter_var( $src, FILTER_VALIDATE_URL ) ) { $images[] = $src; break; }
                }
            }
        }

        // Description / Specs
        $body_html = '';
        foreach ( [ '//*[@itemprop="description"]', '//*[contains(@class,"description")]' ] as $sel ) {
            $n = $xp->query( $sel );
            if ( $n && $n->length ) { $body_html = self::inner_html( $n->item(0), $dom ); break; }
        }
        $specs = self::parse_specs_table( $body_html ?: $html );

        return [
            'source'        => 'generic',
            'source_url'    => $url,
            'name'          => $name,
            'sku'           => '',
            'price'         => $price,
            'compare_price' => $compare,
            'description'   => $body_html,
            'short_desc'    => self::extract_first_text( $body_html ),
            'images'        => array_values( array_unique( array_slice( $images, 0, 10 ) ) ),
            'specs'         => $specs,
            'hl_specs'      => [],
            'tags'          => [],
            'in_stock'      => true,
            'suggested_cat' => self::suggest_category( $name ),
        ];
    }

    // ─── InnerHTML của node DOM ───────────────────────────────
    private static function inner_html( DOMNode $node, DOMDocument $dom ) {
        $html = '';
        foreach ( $node->childNodes as $c ) $html .= $dom->saveHTML( $c );
        return $html;
    }

    // ─── Parse bảng specs từ HTML (Anphat, CellphoneS…) ─────
    private static function parse_specs_table( $html ) {
        if ( ! $html ) return [];
        $dom = new DOMDocument();
        libxml_use_internal_errors( true );
        $dom->loadHTML( mb_convert_encoding( $html, 'HTML-ENTITIES', 'UTF-8' ) );
        libxml_clear_errors();
        $xp = new DOMXPath( $dom );
        $specs = [];
        foreach ( $xp->query( '//tr' ) ?? [] as $row ) {
            $cells = $xp->query( 'td|th', $row );
            if ( $cells->length >= 2 ) {
                $k = trim( $cells->item(0)->textContent );
                $v = trim( $cells->item(1)->textContent );
                if ( $k && $v && mb_strlen( $k ) < 80 ) $specs[ $k ] = $v;
            }
        }
        return $specs;
    }

    // ═══════════════════════════════════════════════════
    // WOOCOMMERCE — TẠO SẢN PHẨM
    // ═══════════════════════════════════════════════════

    public static function create_product( array $data, array $options = [] ) {
        if ( ! class_exists( 'WC_Product_Simple' ) ) {
            return [ 'status' => 'error', 'name' => $data['name'] ?? '', 'msg' => 'WooCommerce chưa hoạt động' ];
        }

        $overwrite   = ! empty( $options['overwrite'] );
        $cat_ids     = array_filter( array_map( 'intval', (array) ( $options['category_ids'] ?? [] ) ) );
        $set_attrs   = $options['set_attributes'] ?? true;
        $skip_images = ! empty( $options['skip_images'] );
        $stock_qty   = (int) ( $options['stock_qty'] ?? 10 );

        // ── Kiểm tra trùng ───────────────────────────────────
        if ( ! empty( $data['sku'] ) ) {
            $eid = wc_get_product_id_by_sku( $data['sku'] );
            if ( $eid && ! $overwrite ) {
                return [ 'status' => 'skip', 'id' => $eid, 'name' => $data['name'], 'msg' => 'SKU đã tồn tại' ];
            }
        }
        if ( ! empty( $data['name'] ) ) {
            $existing = get_page_by_title( $data['name'], OBJECT, 'product' );
            if ( $existing && ! $overwrite ) {
                return [ 'status' => 'skip', 'id' => $existing->ID, 'name' => $data['name'], 'msg' => 'Tên SP đã tồn tại' ];
            }
        }

        // ── Tạo sản phẩm ─────────────────────────────────────
        $product = new WC_Product_Simple();
        $product->set_name( sanitize_text_field( $data['name'] ) );

        $price   = (float) ( $data['price'] ?? 0 );
        $compare = (float) ( $data['compare_price'] ?? 0 );
        if ( $compare > $price && $price > 0 ) {
            $product->set_regular_price( (string) $compare );
            $product->set_sale_price( (string) $price );
        } else {
            $product->set_regular_price( $price ? (string) $price : '' );
        }

        $product->set_description( wp_kses_post( $data['description'] ?? '' ) );
        $product->set_short_description( sanitize_text_field( $data['short_desc'] ?? '' ) );
        if ( ! empty( $data['sku'] ) ) $product->set_sku( sanitize_text_field( $data['sku'] ) );
        $product->set_status( 'publish' );
        $product->set_catalog_visibility( 'visible' );
        $product->set_manage_stock( true );
        $product->set_stock_quantity( $stock_qty );
        $product->set_stock_status( ( $data['in_stock'] ?? true ) ? 'instock' : 'outofstock' );

        // Meta: source, warranty
        $product->update_meta_data( '_ds_source_url', esc_url_raw( $data['source_url'] ?? '' ) );
        $product->update_meta_data( '_ds_source',     sanitize_text_field( $data['source'] ?? '' ) );
        $product->update_meta_data( '_ds_import_time', current_time( 'mysql' ) );
        if ( ! empty( $data['warranty'] ) ) {
            $product->update_meta_data( '_warranty_months', sanitize_text_field( $data['warranty'] ) );
        }

        $product_id = $product->save();
        if ( ! $product_id ) {
            return [ 'status' => 'error', 'name' => $data['name'], 'msg' => 'Không lưu được sản phẩm WooCommerce' ];
        }

        // ── Danh mục ─────────────────────────────────────────
        if ( empty( $cat_ids ) && ! empty( $data['suggested_cat'] ) ) {
            $term = get_term_by( 'slug', basename( $data['suggested_cat'] ), 'product_cat' );
            if ( ! $term ) {
                // Thử tìm theo full slug path
                $parts = explode( '/', $data['suggested_cat'] );
                $term  = get_term_by( 'slug', end( $parts ), 'product_cat' );
            }
            if ( $term ) $cat_ids = [ $term->term_id ];
        }
        if ( ! empty( $cat_ids ) ) {
            wp_set_object_terms( $product_id, $cat_ids, 'product_cat', false );
        }

        // ── Tags ─────────────────────────────────────────────
        if ( ! empty( $data['tags'] ) ) {
            wp_set_object_terms( $product_id, array_map( 'sanitize_text_field', $data['tags'] ), 'product_tag', false );
        }

        // ── Attributes từ filter_* tags (specs GearVN) ───────
        if ( $set_attrs ) {
            // Kết hợp specs từ filter_ tags + hl_ specs
            $all_specs = array_merge( $data['specs'] ?? [], $data['hl_specs'] ?? [] );
            if ( ! empty( $all_specs ) ) {
                self::set_product_attributes( $product_id, $all_specs );
            }
        }

        // ── Ảnh ──────────────────────────────────────────────
        $image_count = 0;
        if ( ! $skip_images && ! empty( $data['images'] ) ) {
            $image_count = self::sideload_images( $product_id, $data['images'] );
        }

        return [
            'status' => 'created',
            'id'     => $product_id,
            'name'   => $data['name'],
            'images' => $image_count,
            'url'    => get_permalink( $product_id ),
        ];
    }

    // ─── Set attributes & terms từ specs map ─────────────────
    private static function set_product_attributes( $product_id, $specs ) {
        // Map spec key → WooCommerce taxonomy
        $attr_map = [
            'CPU'              => 'pa_cpu',
            'Bộ xử lý'         => 'pa_cpu',
            'Bộ vi xử lý'      => 'pa_cpu',
            'Chíp xử lý'       => 'pa_cpu',
            'Chip xử lý'       => 'pa_cpu',
            'Công nghệ CPU'    => 'pa_cpu',
            'Processor'        => 'pa_cpu',
            'Vi xử lý'         => 'pa_cpu',
            'RAM'              => 'pa_ram',
            'Bộ nhớ RAM'       => 'pa_ram',
            'Bộ nhớ Ram'       => 'pa_ram',
            'Bộ nhớ trong (RAM)' => 'pa_ram',
            'Memory'           => 'pa_ram',
            'Ổ đĩa cứng'       => 'pa_o-cung',
            'Ổ cứng'           => 'pa_o-cung',
            'Dung lượng'       => 'pa_o-cung',
            'Lưu trữ'          => 'pa_o-cung',
            'Storage'          => 'pa_o-cung',
            'SSD'              => 'pa_o-cung',
            'Card đồ họa'      => 'pa_gpu',
            'Đồ họa'           => 'pa_gpu',
            'Đồ Họa (VGA)'     => 'pa_gpu',
            'Card màn hình'    => 'pa_gpu',
            'GPU/VGA'          => 'pa_gpu',
            'VGA'              => 'pa_gpu',
            'GPU'              => 'pa_gpu',
            'Graphics'         => 'pa_gpu',
            'Màn hình'         => 'pa_man-hinh',
            'Kích thước'       => 'pa_man-hinh',
            'Độ phân giải'     => 'pa_man-hinh',
            'Tấm nền'          => 'pa_man-hinh',
            'Tần số quét'      => 'pa_man-hinh',
            'Display'          => 'pa_man-hinh',
            'Screen'           => 'pa_man-hinh',
        ];

        $attributes = get_post_meta( $product_id, '_product_attributes', true ) ?: [];

        foreach ( $specs as $key => $val ) {
            // Chuẩn hóa: giá trị nhiều dòng chỉ lấy dòng đầu (dòng đầu thường là bản tóm tắt),
            // gọn khoảng trắng, cắt dưới 200 ký tự (giới hạn cột name của wp_terms)
            $val = trim( $val );
            if ( strpos( $val, "\n" ) !== false ) {
                $val = trim( strtok( $val, "\n" ) );
            }
            $val = preg_replace( '/\s+/u', ' ', $val );
            $val = mb_substr( $val, 0, 190 );
            if ( ! $val ) continue;

            $taxonomy = null;
            foreach ( $attr_map as $pattern => $tax ) {
                if ( mb_stripos( $key, $pattern ) !== false ) { $taxonomy = $tax; break; }
            }
            if ( ! $taxonomy || ! taxonomy_exists( $taxonomy ) ) continue;

            $term_res = wp_insert_term( $val, $taxonomy );
            $term_id  = is_wp_error( $term_res )
                ? (int) ( $term_res->error_data['term_exists'] ?? 0 )
                : (int) $term_res['term_id'];

            if ( $term_id ) {
                wp_set_object_terms( $product_id, [ $term_id ], $taxonomy, true );
                $attributes[ $taxonomy ] = [
                    'name'         => $taxonomy,
                    'value'        => '',
                    'position'     => count( $attributes ),
                    'is_visible'   => 1,
                    'is_variation' => 0,
                    'is_taxonomy'  => 1,
                ];
            }
        }

        if ( $attributes ) update_post_meta( $product_id, '_product_attributes', $attributes );
    }

    // ─── Sideload ảnh vào Media Library ─────────────────────
    public static function sideload_images( $product_id, array $image_urls ) {
        if ( ! function_exists( 'media_sideload_image' ) ) {
            require_once ABSPATH . 'wp-admin/includes/media.php';
            require_once ABSPATH . 'wp-admin/includes/file.php';
            require_once ABSPATH . 'wp-admin/includes/image.php';
        }

        $gallery_ids = [];
        $is_first    = true;
        $count       = 0;

        foreach ( array_slice( $image_urls, 0, 8 ) as $raw_url ) {
            $url = esc_url_raw( $raw_url );
            if ( ! $url || ! filter_var( $url, FILTER_VALIDATE_URL ) ) continue;

            $img_id = media_sideload_image( $url, $product_id, null, 'id' );
            if ( is_wp_error( $img_id ) ) {
                self::log( 'Ảnh lỗi: ' . basename( $url ) . ' — ' . $img_id->get_error_message() );
                continue;
            }
            $count++;
            if ( $is_first ) {
                set_post_thumbnail( $product_id, $img_id );
                $is_first = false;
            } else {
                $gallery_ids[] = $img_id;
            }
        }

        if ( ! empty( $gallery_ids ) ) {
            update_post_meta( $product_id, '_product_image_gallery', implode( ',', $gallery_ids ) );
        }

        return $count;
    }

    // ═══════════════════════════════════════════════════
    // QUEUE — xử lý từng sản phẩm qua AJAX (không timeout)
    // ═══════════════════════════════════════════════════

    /**
     * Khởi tạo queue
     * $items: mảng product-data (đã parse) hoặc mảng URL string
     */
    public static function init_queue( array $items, array $options = [] ) {
        $job = [
            'items'   => array_values( $items ),
            'index'   => 0,
            'total'   => count( $items ),
            'options' => $options,
            'results' => [],
            'started' => time(),
            'done'    => false,
        ];
        set_transient( self::QUEUE_KEY, $job, HOUR_IN_SECONDS );
        self::log( sprintf( 'Queue khởi tạo: %d sản phẩm | Nguồn: %s', count($items), $options['source'] ?? '?' ) );
        return count( $items );
    }

    public static function process_next() {
        $job = get_transient( self::QUEUE_KEY );
        if ( ! $job ) return [ 'status' => 'no_queue', 'msg' => 'Không có queue nào đang chạy' ];

        if ( $job['index'] >= $job['total'] ) {
            $job['done'] = true;
            set_transient( self::QUEUE_KEY, $job, HOUR_IN_SECONDS );
            self::save_history( $job['results'] );
            return [ 'status' => 'done', 'total' => $job['total'], 'results' => $job['results'] ];
        }

        $item    = $job['items'][ $job['index'] ];
        $options = $job['options'];

        // $item có thể là:
        // 1. Array (product data đã fetch từ collection API)
        // 2. String URL (từ manual input)
        if ( is_array( $item ) ) {
            // AnPhat collection items cần fetch thêm trang để lấy gallery + spec table
            if ( ! empty( $item['_needs_detail'] ) && ( $item['source'] ?? '' ) === 'anphat' ) {
                $item = self::anphat_enrich_from_page( $item );
            }
            $result = self::create_product( $item, $options );
        } else {
            // URL string → cần fetch
            $url    = (string) $item;
            $site   = self::detect_site( $url );
            $data   = false;

            if ( $site === 'gearvn' ) {
                $data = self::gearvn_fetch_single( $url );
            } elseif ( $site === 'anphat' ) {
                $data = self::anphat_fetch_single( $url );
            } else {
                $data = self::generic_parse_product( $url );
            }

            $result = $data
                ? self::create_product( $data, $options )
                : [ 'status' => 'error', 'name' => $url, 'msg' => 'Không fetch được dữ liệu' ];
        }

        $result['item']  = is_array( $item ) ? ( $item['name'] ?? '' ) : $item;
        $result['index'] = $job['index'];

        $job['results'][] = $result;
        $job['index']++;
        set_transient( self::QUEUE_KEY, $job, HOUR_IN_SECONDS );

        self::log( sprintf( '[%d/%d] %s → %s%s',
            $job['index'], $job['total'],
            mb_substr( $result['name'] ?? $result['item'] ?? '?', 0, 60 ),
            $result['status'],
            isset( $result['msg'] ) ? ' (' . $result['msg'] . ')' : ''
        ) );

        return [
            'status'  => 'processing',
            'current' => $job['index'],
            'total'   => $job['total'],
            'percent' => round( $job['index'] / $job['total'] * 100 ),
            'last'    => $result,
        ];
    }

    public static function get_queue_status() {
        $job = get_transient( self::QUEUE_KEY );
        if ( ! $job ) return null;
        return [
            'current' => $job['index'],
            'total'   => $job['total'],
            'done'    => $job['done'] ?? false,
            'results' => $job['results'],
        ];
    }

    public static function cancel_queue() {
        delete_transient( self::QUEUE_KEY );
        self::log( 'Queue đã bị hủy bởi người dùng.' );
    }

    // ═══════════════════════════════════════════════════
    // PUBLIC: Fetch collection (gọi từ AJAX init)
    // ═══════════════════════════════════════════════════

    /**
     * Trả về array product-data (đã parse đủ) từ collection GearVN
     * Không cần thêm request nào khi process_next
     */
    public static function gearvn_get_collection( $url, $max_pages = 5 ) {
        return self::gearvn_collection_fetch( $url, $max_pages );
    }

    // ═══════════════════════════════════════════════════
    // LOGGING & HISTORY
    // ═══════════════════════════════════════════════════

    public static function log( $msg ) {
        $logs   = get_option( self::LOG_KEY, [] );
        $logs[] = [ 'time' => current_time( 'H:i:s' ), 'msg' => $msg ];
        if ( count( $logs ) > 300 ) $logs = array_slice( $logs, -300 );
        update_option( self::LOG_KEY, $logs, false );
    }

    public static function get_log() {
        return array_reverse( get_option( self::LOG_KEY, [] ) );
    }

    public static function clear_log() {
        delete_option( self::LOG_KEY );
    }

    private static function save_history( array $results ) {
        $hist   = get_option( self::HISTORY_KEY, [] );
        $hist[] = [
            'time'    => current_time( 'mysql' ),
            'count'   => count( $results ),
            'created' => count( array_filter( $results, fn($r) => $r['status'] === 'created' ) ),
            'skipped' => count( array_filter( $results, fn($r) => $r['status'] === 'skip' ) ),
            'errors'  => count( array_filter( $results, fn($r) => $r['status'] === 'error' ) ),
        ];
        if ( count( $hist ) > 30 ) $hist = array_slice( $hist, -30 );
        update_option( self::HISTORY_KEY, $hist, false );
    }

    public static function get_history() {
        return array_reverse( get_option( self::HISTORY_KEY, [] ) );
    }
}
