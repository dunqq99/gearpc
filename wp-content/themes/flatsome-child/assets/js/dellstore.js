/**
 * Dellstore — Main JavaScript
 * Slider, Countdown Timer, AJAX Filter, Cart
 */
(function ($) {
    'use strict';

    // ─── HERO SLIDER ────────────────────────────────────────────────────
    function initSlider() {
        var $slider = $('.ds-slider-track');
        if (!$slider.length) return;

        var total = $slider.find('.ds-slide').length;
        var current = 0;
        var autoTimer;

        function goTo(idx) {
            $slider.find('.ds-slide').removeClass('active');
            $slider.find('.ds-dot').removeClass('active');
            current = (idx + total) % total;
            $slider.find('.ds-slide').eq(current).addClass('active');
            $('.ds-dot').eq(current).addClass('active');
        }

        function startAuto() {
            clearInterval(autoTimer);
            autoTimer = setInterval(function () { goTo(current + 1); }, 5000);
        }

        // First slide active
        goTo(0);
        startAuto();

        // Prev / Next
        $(document).on('click', '.ds-slider-prev', function () { goTo(current - 1); startAuto(); });
        $(document).on('click', '.ds-slider-next', function () { goTo(current + 1); startAuto(); });
        $(document).on('click', '.ds-dot', function () { goTo($(this).index()); startAuto(); });

        // Touch/Swipe
        var touchStartX = 0;
        $slider[0].addEventListener('touchstart', function (e) { touchStartX = e.touches[0].clientX; }, { passive: true });
        $slider[0].addEventListener('touchend', function (e) {
            var diff = touchStartX - e.changedTouches[0].clientX;
            if (Math.abs(diff) > 50) { goTo(diff > 0 ? current + 1 : current - 1); startAuto(); }
        });
    }

    // ─── FLASH SALE COUNTDOWN ───────────────────────────────────────────
    function initCountdown() {
        var $countdowns = $('.ds-countdown[data-end]');
        if (!$countdowns.length) return;

        $countdowns.each(function () {
            var $el = $(this);
            var endTime = parseInt($el.data('end'), 10) * 1000; // Unix timestamp ms

            function tick() {
                var diff = endTime - Date.now();
                if (diff <= 0) {
                    $el.find('.ds-cd-hours').text('00');
                    $el.find('.ds-cd-mins').text('00');
                    $el.find('.ds-cd-secs').text('00');
                    return;
                }
                var h = Math.floor(diff / 3600000);
                var m = Math.floor((diff % 3600000) / 60000);
                var s = Math.floor((diff % 60000) / 1000);
                $el.find('.ds-cd-hours').text(String(h).padStart(2, '0'));
                $el.find('.ds-cd-mins').text(String(m).padStart(2, '0'));
                $el.find('.ds-cd-secs').text(String(s).padStart(2, '0'));
            }
            tick();
            setInterval(tick, 1000);
        });
    }

    // ─── FLASH SALE TABS ────────────────────────────────────────────────
    function initFlashTabs() {
        $(document).on('click', '.ds-flash-tab', function () {
            var $tab = $(this);
            var target = $tab.data('target');
            $tab.siblings('.ds-flash-tab').removeClass('active');
            $tab.addClass('active');
            $('.ds-flash-panel').removeClass('active');
            $('#' + target).addClass('active');
        });
    }

    // ─── PRODUCT SCROLL (horizontal scroll with arrows) ─────────────────
    function initProductScroll() {
        $(document).on('click', '.ds-scroll-prev', function () {
            $(this).closest('.ds-collection-wrap').find('.ds-products-row').animate({ scrollLeft: '-=400' }, 300);
        });
        $(document).on('click', '.ds-scroll-next', function () {
            $(this).closest('.ds-collection-wrap').find('.ds-products-row').animate({ scrollLeft: '+=400' }, 300);
        });
    }

    // ─── MEGA MENU (hover) ──────────────────────────────────────────────
    function initMegaMenu() {
        var $items = $('.ds-has-mega');
        $items.on('mouseenter', function () {
            $(this).find('.ds-mega-menu').stop(true, true).fadeIn(180);
        });
        $items.on('mouseleave', function () {
            $(this).find('.ds-mega-menu').stop(true, true).fadeOut(150);
        });
    }

    // ─── MOBILE MENU TOGGLE ─────────────────────────────────────────────
    function initMobileMenu() {
        $('#ds-mobile-toggle').on('click', function () {
            $('#ds-mobile-menu').toggleClass('open');
            $('body').toggleClass('ds-menu-open');
        });

        // Close on outside click
        $(document).on('click', function (e) {
            if (!$(e.target).closest('#ds-nav, #ds-mobile-toggle').length) {
                $('#ds-mobile-menu').removeClass('open');
                $('body').removeClass('ds-menu-open');
            }
        });

        // Mobile: tap to expand submenu
        $(document).on('click', '.ds-has-mega .ds-nav-link .ds-arrow', function (e) {
            if (window.innerWidth < 1024) {
                e.preventDefault();
                $(this).closest('.ds-nav-item').find('.ds-mega-menu').slideToggle(200);
            }
        });
    }

    // ─── HEADER STICKY ──────────────────────────────────────────────────
    function initStickyHeader() {
        var $header = $('#ds-header');
        var threshold = 80;
        $(window).on('scroll', function () {
            if ($(window).scrollTop() > threshold) {
                $header.addClass('ds-sticky');
            } else {
                $header.removeClass('ds-sticky');
            }
        });
    }

    // ─── AJAX: THÊM VÀO GIỎ HÀNG ───────────────────────────────────────
    function initAddToCart() {
        $(document).on('click', '.ds-btn-cart', function (e) {
            e.preventDefault();
            var $btn = $(this);
            var productId = $btn.data('product-id');
            if (!productId) return;

            $btn.addClass('loading').prop('disabled', true);

            $.post(DellstoreAjax.ajaxurl, {
                action: 'woocommerce_ajax_add_to_cart',
                product_id: productId,
                quantity: 1,
                nonce: DellstoreAjax.nonce,
            }, function (res) {
                $btn.removeClass('loading').prop('disabled', false);
                if (res.error) {
                    alert(res.product_url ? 'Sản phẩm có biến thể, vui lòng chọn trên trang sản phẩm.' : 'Lỗi thêm giỏ hàng.');
                } else {
                    $btn.addClass('added');
                    dellstoreUpdateCartCount();
                    dellstoreShowCartNotice();
                    setTimeout(function () { $btn.removeClass('added'); }, 2000);
                }
            });
        });
    }

    // Cập nhật số lượng trong giỏ ở header
    function dellstoreUpdateCartCount() {
        $.get(DellstoreAjax.ajaxurl, { action: 'dellstore_cart_count' }, function (res) {
            if (res.success) {
                var count = res.data.count;
                var $counter = $('.ds-cart-count');
                $counter.text(count);
                if (count > 0) $counter.addClass('visible');
                else $counter.removeClass('visible');
            }
        });
    }

    // Thông báo thêm giỏ thành công
    function dellstoreShowCartNotice() {
        var $notice = $('#ds-cart-notice');
        if (!$notice.length) {
            $notice = $('<div id="ds-cart-notice" class="ds-cart-notice">✓ Đã thêm vào giỏ hàng!</div>');
            $('body').append($notice);
        }
        $notice.addClass('show');
        setTimeout(function () { $notice.removeClass('show'); }, 2500);
    }

    // ─── AJAX PRODUCT FILTER ─────────────────────────────────────────────
    function initProductFilter() {
        var $filterForm = $('#ds-filter-form');
        if (!$filterForm.length) return;

        function applyFilter(paged) {
            var data = {
                action: 'dellstore_filter_products',
                nonce: DellstoreAjax.nonce,
                paged: paged || 1,
                category: $filterForm.data('category') || '',
                orderby: $filterForm.find('.ds-sort-select').val() || 'popularity',
                min_price: $filterForm.find('#ds-price-min').val() || 0,
                max_price: $filterForm.find('#ds-price-max').val() || 999999999,
            };

            // Collect checked attrs
            $filterForm.find('.ds-filter-check:checked').each(function () {
                var type = $(this).data('type');
                if (!data[type]) data[type] = [];
                data[type].push($(this).val());
            });

            var $results = $('#ds-products-container');
            $results.addClass('loading');

            $.post(DellstoreAjax.ajaxurl, data, function (res) {
                $results.removeClass('loading');
                if (res.success) {
                    $results.html(res.data.html);
                    // Update product count
                    $('#ds-product-count').text(res.data.found_posts + ' sản phẩm');
                    // Render pagination
                    renderPagination(res.data.max_pages, data.paged);
                    $('html, body').animate({ scrollTop: $results.offset().top - 120 }, 400);
                }
            });
        }

        function renderPagination(maxPages, current) {
            var $pagi = $('#ds-pagination');
            if (!$pagi.length || maxPages <= 1) { $pagi.empty(); return; }
            var html = '';
            if (current > 1) html += '<button class="ds-page-btn" data-page="' + (current - 1) + '">‹ Trước</button>';
            for (var i = 1; i <= maxPages; i++) {
                html += '<button class="ds-page-btn' + (i === current ? ' active' : '') + '" data-page="' + i + '">' + i + '</button>';
            }
            if (current < maxPages) html += '<button class="ds-page-btn" data-page="' + (current + 1) + '">Sau ›</button>';
            $pagi.html(html);
        }

        // Events
        $filterForm.on('change', '.ds-filter-check, .ds-sort-select', function () { applyFilter(1); });
        $(document).on('click', '.ds-page-btn', function () { applyFilter(parseInt($(this).data('page'), 10)); });
        $(document).on('input', '#ds-price-min, #ds-price-max', debounce(function () { applyFilter(1); }, 600));

        // Reset filter
        $(document).on('click', '#ds-filter-reset', function () {
            $filterForm.find('.ds-filter-check').prop('checked', false);
            $filterForm.find('#ds-price-min').val('');
            $filterForm.find('#ds-price-max').val('');
            $filterForm.find('.ds-sort-select').val('popularity');
            applyFilter(1);
        });
    }

    // ─── PRICE RANGE SLIDER (visual) ────────────────────────────────────
    function initPriceRange() {
        var $min = $('#ds-price-min');
        var $max = $('#ds-price-max');
        if (!$min.length) return;
        // Format on blur
        $min.on('blur', function () { formatPriceInput($(this)); });
        $max.on('blur', function () { formatPriceInput($(this)); });
    }
    function formatPriceInput($input) {
        var val = parseInt($input.val().replace(/\D/g, ''), 10) || 0;
        $input.val(val);
    }

    // ─── PRODUCT IMAGE GALLERY (single product) ──────────────────────────
    function initProductGallery() {
        $(document).on('click', '.ds-thumb', function () {
            var imgSrc = $(this).data('large') || $(this).find('img').attr('src');
            $(this).closest('.ds-gallery').find('.ds-main-img').attr('src', imgSrc);
            $(this).siblings('.ds-thumb').removeClass('active');
            $(this).addClass('active');
        });
    }

    // ─── BACK TO TOP ────────────────────────────────────────────────────
    function initBackToTop() {
        var $btn = $('<button class="ds-back-top" title="Lên đầu trang" aria-label="Lên đầu trang">↑</button>');
        $('body').append($btn);
        $(window).on('scroll', function () {
            if ($(this).scrollTop() > 400) $btn.addClass('visible');
            else $btn.removeClass('visible');
        });
        $btn.on('click', function () { $('html, body').animate({ scrollTop: 0 }, 400); });
    }

    // ─── UTILITY: DEBOUNCE ──────────────────────────────────────────────
    function debounce(fn, delay) {
        var timer;
        return function () {
            var context = this, args = arguments;
            clearTimeout(timer);
            timer = setTimeout(function () { fn.apply(context, args); }, delay);
        };
    }

    // ─── INIT ALL ────────────────────────────────────────────────────────
    $(function () {
        initSlider();
        initCountdown();
        initFlashTabs();
        initProductScroll();
        initMegaMenu();
        initMobileMenu();
        initStickyHeader();
        initAddToCart();
        initProductFilter();
        initPriceRange();
        initProductGallery();
        initBackToTop();
    });

}(jQuery));
