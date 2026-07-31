<?php
/**
 * Admin UI — Công cụ Cào Sản Phẩm
 * Truy cập: WP Admin → Cào Sản Phẩm
 */
defined( 'ABSPATH' ) || exit;
if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Không có quyền truy cập.' );

$nonce        = wp_create_nonce( 'ds_scraper' );
$all_cats     = get_terms( [ 'taxonomy' => 'product_cat', 'hide_empty' => false, 'orderby' => 'name', 'order' => 'ASC' ] );
$queue_status = DS_Scraper::get_queue_status();
$history      = DS_Scraper::get_history();
$log_entries  = DS_Scraper::get_log();
?>
<style>
.ds-scraper-wrap { max-width: 1280px; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
.ds-scraper-wrap h1 { display:flex; align-items:center; gap:10px; font-size:22px; margin-bottom:20px; }
.ds-two-col { display:grid; grid-template-columns: 420px 1fr; gap:24px; align-items:start; }
.ds-card { background:#fff; border:1px solid #ddd; border-radius:8px; padding:20px; }
.ds-card h2 { font-size:15px; font-weight:700; margin:0 0 14px; padding-bottom:10px; border-bottom:1px solid #eee; color:#1d2327; }
.ds-field { margin-bottom:14px; }
.ds-field label { display:block; font-size:13px; font-weight:600; color:#3c434a; margin-bottom:5px; }
.ds-field input[type=url], .ds-field input[type=text], .ds-field select, .ds-field input[type=number] {
    width:100%; padding:8px 10px; border:1px solid #c5c5c5; border-radius:4px; font-size:13px; box-sizing:border-box; }
.ds-field small { display:block; color:#757575; font-size:11px; margin-top:4px; }
.ds-row { display:flex; gap:12px; }
.ds-row .ds-field { flex:1; }
.ds-check-row { display:flex; align-items:center; gap:8px; margin-bottom:10px; font-size:13px; }
.ds-btn { padding:9px 18px; border:none; border-radius:4px; cursor:pointer; font-size:13px; font-weight:600; transition:.15s; }
.ds-btn-primary { background:#0073aa; color:#fff; }
.ds-btn-primary:hover { background:#005a87; }
.ds-btn-danger { background:#d63638; color:#fff; }
.ds-btn-danger:hover { background:#b02a2c; }
.ds-btn-secondary { background:#f0f0f0; color:#3c434a; border:1px solid #c5c5c5; }
.ds-btn-secondary:hover { background:#e0e0e0; }
.ds-btn:disabled { opacity:.5; cursor:not-allowed; }
/* Progress */
#ds-progress-area { display:none; }
.ds-progress-bar-wrap { background:#f0f0f0; border-radius:20px; height:18px; overflow:hidden; margin:12px 0; }
.ds-progress-bar { height:100%; background:linear-gradient(90deg,#0073aa,#00a0d2); border-radius:20px; transition:width .3s; width:0%; }
.ds-progress-text { font-size:13px; color:#3c434a; text-align:center; margin-bottom:8px; }
/* Results table */
#ds-results-table { width:100%; border-collapse:collapse; font-size:12px; margin-top:12px; }
#ds-results-table th { background:#f6f7f7; padding:7px 10px; text-align:left; font-weight:600; border:1px solid #e0e0e0; }
#ds-results-table td { padding:6px 10px; border:1px solid #e9e9e9; vertical-align:top; }
#ds-results-table tr:nth-child(even) td { background:#fafafa; }
.ds-status-created { color:#0a8a00; font-weight:700; }
.ds-status-skip    { color:#c07a00; }
.ds-status-error   { color:#d63638; }
/* Log */
#ds-log-area { background:#1d2327; border-radius:6px; padding:12px; max-height:220px; overflow-y:auto; font-family:monospace; font-size:11px; color:#a7e7a7; }
#ds-log-area .log-error { color:#f6a8a8; }
/* History */
.ds-history-table { width:100%; border-collapse:collapse; font-size:12px; }
.ds-history-table th, .ds-history-table td { padding:6px 10px; border:1px solid #e9e9e9; }
.ds-history-table th { background:#f6f7f7; font-weight:600; }
/* Status badge */
.ds-badge { display:inline-block; padding:2px 8px; border-radius:10px; font-size:11px; font-weight:700; }
.ds-badge-running { background:#fff8e1; color:#c07a00; }
.ds-badge-done    { background:#e8f5e9; color:#1a7f37; }
.ds-badge-idle    { background:#f5f5f5; color:#616161; }
/* Tabs */
.ds-tabs { display:flex; gap:0; border-bottom:2px solid #0073aa; margin-bottom:16px; }
.ds-tab { background:none; border:1px solid #ddd; border-bottom:none; padding:8px 16px; cursor:pointer; font-size:13px; font-weight:600; color:#646970; border-radius:4px 4px 0 0; margin-right:3px; }
.ds-tab.active { background:#fff; color:#0073aa; border-bottom:2px solid #fff; margin-bottom:-2px; }
.ds-tab-panel { display:none; }
.ds-tab-panel.active { display:block; }
</style>

<div class="ds-scraper-wrap wrap">
    <h1>
        <span style="font-size:24px">🕸️</span>
        Công cụ Cào Sản Phẩm
        <span id="ds-queue-badge" class="ds-badge <?php echo $queue_status && !($queue_status['done']??true) ? 'ds-badge-running' : 'ds-badge-idle'; ?>">
            <?php echo $queue_status && !($queue_status['done']??true) ? '▶ Đang chạy' : '● Rảnh'; ?>
        </span>
    </h1>

    <div class="ds-two-col">

        <!-- ══ LEFT: FORM ══ -->
        <div class="ds-card">
            <h2>⚙️ Cấu hình cào</h2>

            <!-- TABS: GearVN | AnPhat | URL thủ công -->
            <div class="ds-tabs">
                <button class="ds-tab active" onclick="dsSwitchTab('tab-gearvn',this)">GearVN</button>
                <button class="ds-tab" onclick="dsSwitchTab('tab-anphat',this)">An Phát</button>
                <button class="ds-tab" onclick="dsSwitchTab('tab-manual',this)">URL thủ công</button>
            </div>

            <!-- Tab: GearVN -->
            <div class="ds-tab-panel active" id="tab-gearvn">
                <div class="ds-field">
                    <label>URL danh mục hoặc sản phẩm GearVN</label>
                    <input type="url" id="gvn-url" placeholder="https://gearvn.com/collections/laptop-dell"
                           value="https://gearvn.com/collections/laptop-dell">
                    <small>Dán URL danh mục (collections) hoặc sản phẩm đơn (products) của GearVN</small>
                </div>
                <div class="ds-row">
                    <div class="ds-field">
                        <label>Số trang tối đa</label>
                        <input type="number" id="gvn-max-pages" value="3" min="1" max="20">
                        <small>~24 SP/trang</small>
                    </div>
                    <div class="ds-field">
                        <label>Bắt đầu từ trang</label>
                        <input type="number" id="gvn-start-page" value="1" min="1">
                    </div>
                </div>
                <input type="hidden" id="gvn-source" value="gearvn">
            </div>

            <!-- Tab: An Phát -->
            <div class="ds-tab-panel" id="tab-anphat">
                <div class="ds-field">
                    <label>URL danh mục hoặc sản phẩm An Phát</label>
                    <input type="url" id="aph-url"
                           placeholder="https://www.anphatpc.com.vn/laptop-dell_dm1012.html">
                    <small>
                        <strong>Danh mục</strong> (URL dạng <code>{slug}_dm{id}.html</code>): cào tất cả SP qua API<br>
                        <strong>Sản phẩm đơn</strong> (URL dạng <code>{slug}.html</code>): cào 1 SP<br>
                        Dell laptop: <code>…/laptop-dell_dm1012.html</code> &nbsp;|&nbsp;
                        Dell màn hình: <code>…/man-hinh-dell_dm1317.html</code>
                    </small>
                </div>
                <div class="ds-row">
                    <div class="ds-field">
                        <label>Số trang tối đa</label>
                        <input type="number" id="aph-max-pages" value="5" min="1" max="20">
                        <small>20 SP/trang</small>
                    </div>
                    <div class="ds-field">
                        <label>Loại trang</label>
                        <select id="aph-type">
                            <option value="auto">Tự động phát hiện</option>
                            <option value="collection">Danh mục (…_dm{id}.html)</option>
                            <option value="product">Sản phẩm đơn (.html)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Tab: URL thủ công (nhiều URL) -->
            <div class="ds-tab-panel" id="tab-manual">
                <div class="ds-field">
                    <label>Dán URL sản phẩm (mỗi dòng một URL)</label>
                    <textarea id="manual-urls" rows="6"
                        style="width:100%;padding:8px;border:1px solid #c5c5c5;border-radius:4px;font-size:12px;box-sizing:border-box;font-family:monospace"
                        placeholder="https://gearvn.com/products/laptop-dell-inspiron-15&#10;https://gearvn.com/products/laptop-dell-xps-15&#10;..."></textarea>
                    <small>Auto-detect site từ URL. GearVN dùng JSON API; các site khác dùng HTML parser.</small>
                </div>
            </div>

            <hr style="margin:16px 0;border:none;border-top:1px solid #eee">

            <!-- Danh mục WooCommerce -->
            <div class="ds-field">
                <label>Gán vào danh mục WooCommerce</label>
                <select id="ds-category-select" multiple style="height:120px">
                    <?php
                    if ( ! is_wp_error( $all_cats ) ) {
                        foreach ( $all_cats as $cat ) {
                            $prefix = $cat->parent ? '— ' : '';
                            echo '<option value="' . esc_attr( $cat->term_id ) . '">' . esc_html( $prefix . $cat->name ) . ' (' . $cat->count . ')</option>';
                        }
                    }
                    ?>
                </select>
                <small>Giữ Ctrl (Mac: ⌘) để chọn nhiều. Nếu không chọn, tự động gán theo tên SP.</small>
            </div>

            <!-- Tùy chọn -->
            <div class="ds-check-row">
                <input type="checkbox" id="ds-overwrite" value="1">
                <label for="ds-overwrite">Ghi đè sản phẩm đã tồn tại (cùng tên / SKU)</label>
            </div>
            <div class="ds-check-row">
                <input type="checkbox" id="ds-skip-images" value="1">
                <label for="ds-skip-images">Bỏ qua hình ảnh (nhanh hơn, nhập hình sau)</label>
            </div>
            <div class="ds-check-row">
                <input type="checkbox" id="ds-auto-attrs" value="1" checked>
                <label for="ds-auto-attrs">Tự động tạo thuộc tính (CPU, RAM, GPU…) từ thông số</label>
            </div>
            <div class="ds-row" style="margin-top:4px">
                <div class="ds-field">
                    <label>Tốc độ cào</label>
                    <select id="ds-delay">
                        <option value="0">Nhanh nhất (0s delay)</option>
                        <option value="1" selected>Bình thường (1s/SP)</option>
                        <option value="2">Chậm / an toàn (2s/SP)</option>
                        <option value="3">Rất chậm (3s/SP)</option>
                    </select>
                </div>
                <div class="ds-field">
                    <label>Tồn kho mặc định</label>
                    <input type="number" id="ds-stock-qty" value="10" min="0">
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:6px">
                <button class="ds-btn ds-btn-primary" id="ds-start-btn" onclick="dsStartScrape()">
                    🚀 Bắt đầu cào
                </button>
                <button class="ds-btn ds-btn-danger" id="ds-cancel-btn" onclick="dsCancelScrape()" style="display:none">
                    ⏹ Dừng
                </button>
                <button class="ds-btn ds-btn-secondary" onclick="dsTestUrl()">
                    🔍 Kiểm tra URL
                </button>
            </div>

            <div id="ds-test-result" style="margin-top:10px;font-size:12px;display:none"></div>
        </div>

        <!-- ══ RIGHT: PROGRESS + RESULTS ══ -->
        <div style="display:flex;flex-direction:column;gap:16px">

            <!-- Progress card -->
            <div class="ds-card" id="ds-progress-area">
                <h2>📊 Tiến trình</h2>
                <div class="ds-progress-text" id="ds-progress-text">Đang khởi động...</div>
                <div class="ds-progress-bar-wrap"><div class="ds-progress-bar" id="ds-progress-bar"></div></div>
                <div style="font-size:12px;color:#757575" id="ds-last-item"></div>

                <table id="ds-results-table" style="margin-top:12px">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Sản phẩm</th>
                            <th>Trạng thái</th>
                            <th>Ảnh</th>
                            <th>Link</th>
                        </tr>
                    </thead>
                    <tbody id="ds-results-body"></tbody>
                </table>
            </div>

            <!-- Summary (shown when done) -->
            <div class="ds-card" id="ds-done-card" style="display:none">
                <h2>✅ Kết quả nhập hàng</h2>
                <div id="ds-done-summary" style="font-size:14px;line-height:2"></div>
            </div>

            <!-- Log card -->
            <div class="ds-card">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
                    <h2 style="margin:0">📋 Nhật ký hoạt động</h2>
                    <button class="ds-btn ds-btn-secondary" onclick="dsClearLog()" style="padding:4px 10px;font-size:12px">Xóa log</button>
                </div>
                <div id="ds-log-area">
                    <?php
                    if ( empty( $log_entries ) ) {
                        echo '<span style="color:#666">Chưa có hoạt động nào.</span>';
                    } else {
                        foreach ( array_slice( $log_entries, 0, 50 ) as $entry ) {
                            $cls = strpos( $entry['msg'], 'lỗi' ) !== false || strpos( $entry['msg'], 'Lỗi' ) !== false ? ' class="log-error"' : '';
                            echo '<div' . $cls . '>[' . esc_html( $entry['time'] ) . '] ' . esc_html( $entry['msg'] ) . '</div>';
                        }
                    }
                    ?>
                </div>
            </div>

            <!-- History -->
            <?php if ( ! empty( $history ) ) : ?>
            <div class="ds-card">
                <h2>🕐 Lịch sử nhập hàng</h2>
                <table class="ds-history-table">
                    <thead><tr><th>Thời gian</th><th>Tổng</th><th>Tạo mới</th><th>Bỏ qua</th><th>Lỗi</th></tr></thead>
                    <tbody>
                        <?php foreach ( $history as $h ) : ?>
                        <tr>
                            <td><?php echo esc_html( $h['time'] ); ?></td>
                            <td><?php echo (int) $h['count']; ?></td>
                            <td style="color:#0a8a00;font-weight:700"><?php echo (int) $h['created']; ?></td>
                            <td style="color:#c07a00"><?php echo (int) $h['skipped']; ?></td>
                            <td style="color:#d63638"><?php echo (int) $h['errors']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<script>
(function() {
    var ajaxUrl   = '<?php echo admin_url("admin-ajax.php"); ?>';
    var nonce     = '<?php echo esc_js( $nonce ); ?>';
    var isRunning = false;
    var delay     = 1000; // ms between AJAX calls
    var rowCount  = 0;
    var statsCreated = 0, statsSkip = 0, statsError = 0;

    // ── Tab switching ──
    window.dsSwitchTab = function(tabId, btn) {
        document.querySelectorAll('.ds-tab-panel').forEach(function(p) { p.classList.remove('active'); });
        document.querySelectorAll('.ds-tab').forEach(function(b) { b.classList.remove('active'); });
        document.getElementById(tabId).classList.add('active');
        btn.classList.add('active');
    };

    // ── Collect form data ──
    function getFormData() {
        var activeTab = document.querySelector('.ds-tab-panel.active');
        var tabId     = activeTab ? activeTab.id : 'tab-gearvn';
        var catSel    = document.getElementById('ds-category-select');
        var catIds    = Array.from(catSel.selectedOptions).map(function(o) { return o.value; });

        var opts = {
            overwrite:   document.getElementById('ds-overwrite').checked ? '1' : '0',
            skip_images: document.getElementById('ds-skip-images').checked ? '1' : '0',
            set_attrs:   document.getElementById('ds-auto-attrs').checked ? '1' : '0',
            stock_qty:   document.getElementById('ds-stock-qty').value,
            category_ids: catIds,
        };
        delay = parseInt(document.getElementById('ds-delay').value) * 1000;

        if (tabId === 'tab-gearvn') {
            return Object.assign(opts, {
                url: document.getElementById('gvn-url').value.trim(),
                source: 'gearvn',
                max_pages: document.getElementById('gvn-max-pages').value,
                start_page: document.getElementById('gvn-start-page').value,
                type: 'auto',
            });
        } else if (tabId === 'tab-anphat') {
            return Object.assign(opts, {
                url: document.getElementById('aph-url').value.trim(),
                source: 'anphat',
                type: document.getElementById('aph-type').value,
                max_pages: document.getElementById('aph-max-pages').value,
            });
        } else {
            // Manual
            var lines = document.getElementById('manual-urls').value.trim().split('\n').filter(Boolean);
            return Object.assign(opts, {
                urls: lines,
                source: 'auto',
                type: 'manual',
            });
        }
    }

    // ── Start ──
    window.dsStartScrape = function() {
        if (isRunning) return;
        var fd = getFormData();

        if (!fd.url && (!fd.urls || !fd.urls.length)) {
            alert('Vui lòng nhập URL để cào.');
            return;
        }

        isRunning = true;
        rowCount = statsCreated = statsSkip = statsError = 0;
        document.getElementById('ds-start-btn').disabled = true;
        document.getElementById('ds-cancel-btn').style.display = '';
        document.getElementById('ds-progress-area').style.display = '';
        document.getElementById('ds-done-card').style.display = 'none';
        document.getElementById('ds-results-body').innerHTML = '';
        document.getElementById('ds-progress-text').textContent = '⏳ Đang quét danh sách sản phẩm...';
        document.getElementById('ds-progress-bar').style.width = '0%';
        document.getElementById('ds-queue-badge').textContent = '▶ Đang chạy';
        document.getElementById('ds-queue-badge').className = 'ds-badge ds-badge-running';

        // Build POST params
        var params = new URLSearchParams();
        params.append('action', 'ds_scrape_init');
        params.append('nonce', nonce);
        Object.keys(fd).forEach(function(k) {
            if (Array.isArray(fd[k])) {
                fd[k].forEach(function(v) { params.append(k + '[]', v); });
            } else {
                params.append(k, fd[k]);
            }
        });

        fetch(ajaxUrl, { method: 'POST', body: params })
            .then(function(r) { return r.json(); })
            .then(function(resp) {
                if (!resp.success) {
                    alert('Lỗi: ' + (resp.data || 'Không xác định'));
                    dsResetUI(); return;
                }
                var cnt = resp.data.count;
                addLog('✅ Tìm thấy ' + cnt + ' sản phẩm. Bắt đầu nhập...');
                document.getElementById('ds-progress-text').textContent = '0 / ' + cnt + ' — Đang nhập sản phẩm đầu tiên...';
                setTimeout(dsProcessNext, 500);
            })
            .catch(function(e) {
                alert('Fetch lỗi: ' + e.message);
                dsResetUI();
            });
    };

    // ── Process next (called recursively) ──
    function dsProcessNext() {
        if (!isRunning) return;

        var params = new URLSearchParams();
        params.append('action', 'ds_scrape_next');
        params.append('nonce', nonce);

        fetch(ajaxUrl, { method: 'POST', body: params })
            .then(function(r) { return r.json(); })
            .then(function(resp) {
                if (!resp.success) {
                    addLog('❌ Lỗi AJAX: ' + (resp.data || '?'));
                    dsResetUI(); return;
                }
                var d = resp.data;

                if (d.status === 'done') {
                    dsShowDone(d);
                    return;
                }

                if (d.status === 'no_queue') {
                    dsResetUI(); return;
                }

                // Update progress
                var pct = d.percent || Math.round(d.current / d.total * 100);
                document.getElementById('ds-progress-bar').style.width = pct + '%';
                document.getElementById('ds-progress-text').textContent =
                    d.current + ' / ' + d.total + ' — ' + pct + '% hoàn thành';

                // Add row
                if (d.last) {
                    addResultRow(d.last);
                    document.getElementById('ds-last-item').textContent = '⏳ Vừa xử lý: ' + (d.last.name || d.last.item || '?');
                }

                // Continue
                setTimeout(dsProcessNext, delay || 1000);
            })
            .catch(function(e) {
                addLog('❌ Network error: ' + e.message + ' — thử lại sau 3s');
                setTimeout(dsProcessNext, 3000);
            });
    }

    // ── Cancel ──
    window.dsCancelScrape = function() {
        if (!confirm('Dừng cào sản phẩm?')) return;
        isRunning = false;

        var params = new URLSearchParams();
        params.append('action', 'ds_scrape_cancel');
        params.append('nonce', nonce);
        fetch(ajaxUrl, { method: 'POST', body: params });

        addLog('⏹ Người dùng đã dừng queue.');
        dsResetUI();
    };

    // ── Done ──
    function dsShowDone(d) {
        dsResetUI();
        document.getElementById('ds-progress-bar').style.width = '100%';
        document.getElementById('ds-progress-text').textContent = '✅ Hoàn tất!';
        document.getElementById('ds-done-card').style.display = '';
        document.getElementById('ds-done-summary').innerHTML =
            '✅ <strong>Tạo mới:</strong> ' + statsCreated + ' sản phẩm<br>' +
            '⏭️ <strong>Bỏ qua:</strong> ' + statsSkip + ' (đã tồn tại)<br>' +
            '❌ <strong>Lỗi:</strong> ' + statsError + '<br>' +
            '🕐 <strong>Tổng:</strong> ' + (d.total || statsCreated + statsSkip + statsError) + ' sản phẩm';
        addLog('🎉 Hoàn tất! Tạo ' + statsCreated + ' | Bỏ qua ' + statsSkip + ' | Lỗi ' + statsError);
        document.getElementById('ds-queue-badge').textContent = '● Rảnh';
        document.getElementById('ds-queue-badge').className = 'ds-badge ds-badge-idle';
    }

    function dsResetUI() {
        isRunning = false;
        document.getElementById('ds-start-btn').disabled = false;
        document.getElementById('ds-cancel-btn').style.display = 'none';
    }

    // ── Add result row ──
    function addResultRow(r) {
        rowCount++;
        var statusLabel = r.status === 'created' ? '<span class="ds-status-created">✅ Tạo mới</span>'
                        : r.status === 'skip'    ? '<span class="ds-status-skip">⏭️ Bỏ qua</span>'
                        : '<span class="ds-status-error">❌ Lỗi</span>';
        if (r.status === 'created') statsCreated++;
        else if (r.status === 'skip') statsSkip++;
        else statsError++;

        var name = (r.name || r.item || '—').substring(0, 60);
        var link = r.url ? '<a href="' + r.url + '" target="_blank">Xem</a>' : '';
        var imgs = r.images !== undefined ? r.images + ' ảnh' : '—';
        var msg  = r.msg ? ' <em style="color:#888;font-size:11px">(' + r.msg + ')</em>' : '';

        var tbody = document.getElementById('ds-results-body');
        var tr = document.createElement('tr');
        tr.innerHTML = '<td>' + rowCount + '</td>' +
                       '<td>' + name + msg + '</td>' +
                       '<td>' + statusLabel + '</td>' +
                       '<td>' + imgs + '</td>' +
                       '<td>' + link + '</td>';
        tbody.insertBefore(tr, tbody.firstChild); // newest first
    }

    // ── Log ──
    function addLog(msg) {
        var area = document.getElementById('ds-log-area');
        var d    = document.createElement('div');
        var now  = new Date();
        var time = now.getHours().toString().padStart(2,'0') + ':' +
                   now.getMinutes().toString().padStart(2,'0') + ':' +
                   now.getSeconds().toString().padStart(2,'0');
        d.textContent = '[' + time + '] ' + msg;
        if (msg.indexOf('❌') !== -1 || msg.indexOf('Lỗi') !== -1) d.className = 'log-error';
        area.insertBefore(d, area.firstChild);
    }

    // ── Clear log ──
    window.dsClearLog = function() {
        var params = new URLSearchParams();
        params.append('action', 'ds_scrape_clear_log');
        params.append('nonce', nonce);
        fetch(ajaxUrl, { method: 'POST', body: params })
            .then(function() {
                document.getElementById('ds-log-area').innerHTML = '<span style="color:#666">Log đã xóa.</span>';
            });
    };

    // ── Test URL ──
    window.dsTestUrl = function() {
        var fd  = getFormData();
        var url = fd.url || '';
        if (!url) { alert('Nhập URL trước.'); return; }

        var res = document.getElementById('ds-test-result');
        res.style.display = '';
        res.innerHTML = '⏳ Đang kiểm tra <strong>' + url + '</strong>...';

        var params = new URLSearchParams();
        params.append('action', 'ds_scrape_test_url');
        params.append('nonce', nonce);
        params.append('url', url);
        params.append('source', fd.source);

        fetch(ajaxUrl, { method: 'POST', body: params })
            .then(function(r) { return r.json(); })
            .then(function(resp) {
                if (resp.success) {
                    var d = resp.data;
                    res.innerHTML = '✅ <strong>OK!</strong><br>' +
                        '• Loại: ' + (d.type || '?') + '<br>' +
                        '• Site: ' + (d.site || '?') + '<br>' +
                        (d.product_count ? '• Sản phẩm tìm thấy: ~' + d.product_count + '<br>' : '') +
                        (d.sample_name ? '• Tên mẫu: ' + d.sample_name + '<br>' : '') +
                        (d.sample_price ? '• Giá mẫu: ' + parseInt(d.sample_price).toLocaleString('vi-VN') + '₫<br>' : '') +
                        (d.sample_images ? '• Ảnh: ' + d.sample_images + '<br>' : '');
                } else {
                    res.innerHTML = '❌ ' + (resp.data || 'Không kết nối được');
                }
            })
            .catch(function(e) { res.innerHTML = '❌ Network error: ' + e.message; });
    };

    // Resume if queue is running
    <?php if ( $queue_status && ! ( $queue_status['done'] ?? true ) ) : ?>
    isRunning = true;
    document.getElementById('ds-progress-area').style.display = '';
    document.getElementById('ds-start-btn').disabled = true;
    document.getElementById('ds-cancel-btn').style.display = '';
    document.getElementById('ds-progress-text').textContent =
        '<?php echo esc_js( $queue_status['current'] . ' / ' . $queue_status['total'] ); ?> — Tiếp tục từ lần trước...';
    setTimeout(dsProcessNext, 1000);
    <?php endif; ?>
})();
</script>
