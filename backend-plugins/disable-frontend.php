<?php
/**
 * Plugin Name: DellStore Disable Frontend
 * Description: Shows a popup to redirect users to the main site.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('template_redirect', function() {
    // Nếu là REST API, Admin, AJAX, Cron, hoặc wp-login thì cho phép đi tiếp
    if ( is_admin() || wp_is_json_request() || defined('REST_REQUEST') || defined('DOING_AJAX') || defined('DOING_CRON') || $GLOBALS['pagenow'] === 'wp-login.php' ) {
        return;
    }

    header('Content-Type: text/html; charset=utf-8');
    ?>
    <!DOCTYPE html>
    <html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>DellStore CMS</title>
        <style>
            body {
                margin: 0;
                padding: 0;
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
                background-image: url('https://images.unsplash.com/photo-1593642632823-8f785ba67e45?q=80&w=2000&auto=format&fit=crop');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                background-attachment: fixed;
                display: flex;
                align-items: center;
                justify-content: center;
                height: 100vh;
            }
            .overlay {
                position: absolute;
                top: 0; left: 0; right: 0; bottom: 0;
                background: rgba(0, 0, 0, 0.7);
                backdrop-filter: blur(5px);
                z-index: 1;
            }
            .popup {
                position: relative;
                z-index: 2;
                background: rgba(255, 255, 255, 0.98);
                padding: 40px 30px;
                border-radius: 16px;
                box-shadow: 0 20px 40px rgba(0,0,0,0.5);
                text-align: center;
                max-width: 420px;
                width: 90%;
            }
            .logo {
                width: 70px;
                height: auto;
                margin-bottom: 25px;
            }
            .popup h2 {
                color: #0076ce;
                margin: 0 0 12px 0;
                font-size: 24px;
                font-weight: 800;
                line-height: 1.4;
                letter-spacing: -0.5px;
            }
            .popup p {
                color: #555;
                font-size: 15px;
                margin: 0 0 30px 0;
                line-height: 1.6;
            }
            .btn {
                display: inline-block;
                background-color: #0076ce;
                color: white;
                text-decoration: none;
                padding: 14px 28px;
                border-radius: 50px;
                font-weight: bold;
                font-size: 16px;
                transition: all 0.3s ease;
                cursor: pointer;
                border: none;
                box-shadow: 0 4px 15px rgba(0, 118, 206, 0.3);
            }
            .btn:hover {
                background-color: #005a9e;
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(0, 118, 206, 0.5);
            }
            .btn-admin {
                display: block;
                margin-top: 25px;
                font-size: 13px;
                color: #999;
                text-decoration: none;
                transition: color 0.2s;
            }
            .btn-admin:hover {
                color: #333;
                text-decoration: underline;
            }
        </style>
    </head>
    <body>
        <div class="overlay"></div>
        <div class="popup">
            <img src="https://upload.wikimedia.org/wikipedia/commons/4/48/Dell_Logo.svg" alt="Dell Logo" class="logo">
            <h2>Bạn muốn mua<br>sản phẩm DELL?</h2>
            <p>Khám phá ngay các dòng laptop XPS, Inspiron cao cấp tại trang chủ chính thức của DellStore VN.</p>
            <button class="btn" onclick="const url = window.location.hostname === 'localhost' ? 'http://localhost:3000' : 'https://dellstorevn.vn'; window.location.href = url;">
                Click để đến trang chủ
            </button>
        </div>
    </body>
    </html>
    <?php
    exit;
});
