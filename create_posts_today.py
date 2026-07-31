import subprocess
import json
import os

WP_PHP = "/Applications/XAMPP/xamppfiles/bin/php"
WP_CLI_PHAR = "/Applications/XAMPP/xamppfiles/htdocs/Dellstore/wp-cli.phar"
WP_PATH = "/Applications/XAMPP/xamppfiles/htdocs/Dellstore"
BASE_URL = "https://cms.dellstorevn.vn"

article_1 = {
    "title": "Dell Trình Làng Dải Laptop Dell Pro Series 2026: Kiến Trúc Module Đột Phá, Tích Hợp Chip AI Intel Core Ultra Series 3 & AMD Ryzen AI 400",
    "slug": "dell-trinh-lang-laptop-dell-pro-series-2026-chip-ai",
    "category": 545,  # Tin công nghệ
    "rank_title": "Dell Pro Series 2026: Thiết Kế Module, Chip AI Core Ultra 3 | Dell Store",
    "rank_desc": "Dell chính thức ra mắt dải laptop thương mại Dell Pro Series 2026 đột phá với kiến trúc module, chip AI Intel Core Ultra Series 3, AMD Ryzen AI 400 và pin Silicon Carbon.",
    "rank_keyword": "dell pro series 2026",
    "content": """<p>Năm 2026 chứng kiến bước ngoặt quan trọng của tập đoàn công nghệ Dell khi chính thức trình làng dải máy tính doanh nghiệp hoàn toàn mới mang tên <strong>Dell Pro Series</strong>. Với triết lý thiết kế tối giản, tập trung vào trải nghiệm thực tế cùng khả năng xử lý AI tại chỗ (On-device AI) vượt trội, dải sản phẩm mới hứa hẹn tái định nghĩa chuẩn mực laptop làm việc cho cá nhân và doanh nghiệp hiện đại.</p>

<h2>1. Tổng Quan Về Dải Laptop Thương Mại Dell Pro Series 2026</h2>
<p>Tháng 3/2026, Dell chính thức hợp nhất và tái cấu trúc các dòng máy tính doanh nghiệp truyền thống (như Latitude và Vostro) thành hệ sinh thái <strong>Dell Pro Series</strong> thống nhất. Thiết kế mới nâng tầm phong cách chuyên nghiệp với tiêu chí <em>"mỏng hơn, nhẹ hơn, bền bỉ hơn"</em>.</p>

<h3>Triết lý thiết kế "Mỏng hơn - Nhẹ hơn - Tinh tế hơn"</h3>
<p>Dải sản phẩm mới được cắt giảm độ dày lên đến 18% so với thế hệ tiền nhiệm. Khung máy được chế tác từ hợp kim Magie - Nhôm tái chế cao cấp, giúp giảm thiểu trọng lượng tối đa mà vẫn đạt chứng nhận độ bền tiêu chuẩn quân đội MIL-STD-810H.</p>

<h3>Phân cấp dòng sản phẩm đa dạng cho từng nhu cầu</h3>
<ul>
  <li><strong>Dell Pro Premium:</strong> Dòng laptop cao cấp nhất dành cho nhà quản lý và doanh nhân. Máy sở hữu vỏ hợp kim magie siêu nhẹ, màn hình Tandem OLED rực rỡ và webcam 8MP HDR sắc nét.</li>
  <li><strong>Dell Pro 7:</strong> Dòng laptop tiệm cận cao cấp cân bằng giữa hiệu năng khủng và độ mỏng nhẹ linh hoạt, hỗ trợ tùy chọn bản lề xoay gập 360 độ (2-in-1).</li>
  <li><strong>Dell Pro 5 & Pro 3:</strong> Dòng laptop chuẩn mực cho nhân viên văn phòng và các dự án doanh nghiệp với trọng lượng khởi điểm chỉ từ 1,3 kg, tối ưu chi phí vận hành.</li>
  <li><strong>Dell Pro 5 Micro:</strong> Mẫu máy tính để bàn siêu nhỏ gọn chuẩn Copilot+ PC trang bị NPU xử lý AI mạnh mẽ lên tới 50 TOPS.</li>
</ul>

<h2>2. Kiến Trúc Bo Mạch Module Đột Phá & Công Nghệ Pin Silicon Carbon</h2>
<p>Không chỉ cải tiến diện mạo bên ngoài, Dell còn tái cấu trúc toàn bộ phần cứng bên trong nhằm nâng cao tính linh hoạt và khả năng bảo trì lâu dài.</p>

<h3>Bo mạch chủ dạng module tối ưu khả năng nâng cấp và tản nhiệt</h3>
<p>Điểm đột phá kỹ thuật nổi bật nhất trên Dell Pro Series 2026 chính là thiết kế bo mạch chủ thu gọn dạng <strong>Module</strong>. Cấu trúc này giải phóng không gian bên trong khung máy, giúp luồng khí tản nhiệt lưu thông hiệu quả hơn 25%, đồng thời cho phép đội ngũ IT doanh nghiệp dễ dàng thay thế, nâng cấp linh kiện khi cần thiết.</p>

<h3>Pin Silicon Carbon kéo dài thời gian sử dụng vượt trội</h3>
<p>Dell tích hợp công nghệ pin <strong>Silicon Carbon</strong> thế hệ mới với mật độ năng lượng cao hơn hẳn so với pin Lithium-Ion truyền thống. Nhờ đó, laptop Dell Pro Series 2026 đạt thời lượng sử dụng liên tục lên đến 16 - 18 tiếng chỉ sau một lần sạc đầy.</p>

<h2>3. Vi Xử Lý AI Thế Hệ Mới: Intel Core Ultra Series 3 & AMD Ryzen AI 400</h2>
<p>Sức mạnh cốt lõi của Dell Pro Series 2026 đến từ các dòng vi xử lý mới nhất của hai gã khổng lồ bán dẫn Intel và AMD, kết hợp bộ xử lý thần kinh NPU chuyên dụng.</p>

<h3>NPU xử lý AI tại chỗ (On-device AI) hiệu suất cao</h3>
<p>Máy được trang bị vi xử lý <strong>Intel Core Ultra Series 3 (Panther Lake)</strong> hoặc <strong>AMD Ryzen AI 400 Series</strong>. Tích hợp NPU công suất cao giúp xử lý trực tiếp các tác vụ trí tuệ nhân tạo như: tự động lọc tiếng ồn chuẩn Studio, làm mờ nền camera thông minh, dịch thuật thời gian thực và tổng hợp tài liệu mà không tốn dung lượng băng thông đám mây.</p>

<h3>Nâng cấp trải nghiệm hiển thị với màn hình Tandem OLED 400 nits</h3>
<p>Dell loại bỏ hoàn toàn các tùy chọn màn hình độ sáng thấp trước đây, nâng tiêu chuẩn hiển thị tối thiểu lên <strong>400 nits</strong>. Tùy chọn màn hình cao cấp <strong>Tandem OLED</strong> mang lại độ tương phản tuyệt hảo, phủ 100% dải màu DCI-P3 cùng tần số quét biến thiên 120Hz mượt mà.</p>

<h2>4. Thay Đổi Trong Chiến Lược AI Của Dell: Tập Trung Vào Giá Trị Thực Tế</h2>
<p>Một điểm đáng ghi nhận trong năm 2026 là Dell không còn dùng từ "AI" như một chiêu trò quảng cáo rầm rộ. Thay vào đó, hãng tập trung mang đến trải nghiệm người dùng thực tế: thời lượng pin dài hơn, máy vận hành mát mẻ hơn, bàn phím gõ êm hơn và độ bền cao hơn. AI đóng vai trò như một "trợ lý thầm lặng" nâng cao hiệu suất công việc mỗi ngày.</p>

<h2>5. Tổng Kết</h2>
<p>Sự ra mắt của dải sản phẩm <strong>Dell Pro Series 2026</strong> là bước đi chiến lược giúp Dell tiếp tục khẳng định vị thế dẫn đầu trong phân khúc máy tính doanh nghiệp. Với sự hòa quyện giữa thiết kế mỏng nhẹ, kiến trúc module thông minh cùng sức mạnh từ vi xử lý AI thế hệ mới, Dell Pro Series 2026 chính là sự lựa chọn nâng cấp đáng giá nhất hiện nay.</p>"""
}

article_2 = {
    "title": "Hướng Dẫn Tối Ưu Thời Lượng & Tăng Tuổi Thọ Pin Laptop Windows 11 Toàn Diện Nhất 2026",
    "slug": "huong-dan-toi-uu-pin-tang-tuoi-tho-laptop-windows-11",
    "category": 543,  # Thủ thuật
    "rank_title": "Hướng Dẫn Tối Ưu Pin & Tăng Tuổi Thọ Laptop Windows 11 | Dell Store",
    "rank_desc": "Tổng hợp các thủ thuật tối ưu thời lượng pin và tăng tuổi thọ pin cho laptop Windows 11 mới nhất 2026: Tinh chỉnh hệ thống, tắt app ngầm, cài giới hạn sạc và kiểm tra sức khỏe pin.",
    "rank_keyword": "tối ưu pin laptop windows 11",
    "content": """<p>Thời lượng pin và tuổi thọ pin luôn là mối quan tâm hàng đầu của người dùng laptop. Sau một thời gian sử dụng, hệ điều hành Windows 11 có thể ngốn pin nhanh hơn do các ứng dụng chạy ngầm hoặc thiết lập chưa tối ưu. Bài viết này sẽ hướng dẫn bạn <strong>các thủ thuật chuẩn xác và hiệu quả nhất 2026</strong> giúp kéo dài thời gian dùng pin và bảo vệ viên pin laptop lâu chai hơn.</p>

<h2>1. Tối Ưu Cài Đặt Hệ Thống Để Tiết Kiệm Năng Lượng</h2>
<p>Thay đổi một vài thiết lập mặc định trong Windows 11 có thể mang lại mức cải thiện thời lượng pin từ 20% đến 35% ngay lập tức.</p>

<h3>Kích hoạt Battery Saver & chuyển Power Mode sang "Best Power Efficiency"</h3>
<p>Windows 11 cung cấp bộ quản lý năng lượng thông minh giúp tối ưu mức tiêu thụ điện của CPU:</p>
<ul>
  <li>Mở <code>Settings</code> (nhấn <code>Windows + I</code>) &gt; chọn <strong>System</strong> &gt; <strong>Power & battery</strong>.</li>
  <li>Tại mục <strong>Power mode</strong>, chuyển sang chế độ <code>Best power efficiency</code> (Tối ưu năng lượng tốt nhất).</li>
  <li>Mở mục <strong>Battery saver</strong> và thiết lập tự động bật khi dung lượng pin xuống dưới 20% hoặc 30%.</li>
</ul>

<h3>Sử dụng giao diện tối (Dark Mode) cho màn hình OLED / AMOLED</h3>
<p>Nếu laptop của bạn trang bị màn hình OLED hoặc AMOLED, các điểm ảnh hiển thị màu đen sẽ được tắt hoàn toàn, không tiêu tốn điện năng:</p>
<ul>
  <li>Truy cập <code>Settings &gt; Personalization &gt; Colors</code>.</li>
  <li>Tại mục <strong>Choose your mode</strong>, chọn <code>Dark</code>.</li>
</ul>

<h3>Tinh chỉnh độ sáng màn hình & thời gian tắt màn hình tự động</h3>
<p>Màn hình là linh kiện ngốn pin nhất trên laptop. Bạn nên duy trì độ sáng ở mức 40 - 50% khi làm việc trong nhà. Đồng thời, vào <code>Settings &gt; System &gt; Power & battery &gt; Screen and sleep</code> và chỉnh thời gian tắt màn hình khi dùng pin xuống <strong>2 - 3 phút</strong>.</p>

<h2>2. Quản Lý Ứng Dụng Chạy Ngầm & Thiết Bị Ngoại Vi</h2>
<p>Nhiều phần mềm tự động khởi động và chạy ẩn dưới hệ thống gây lãng phí dung lượng RAM và bắt CPU hoạt động liên tục.</p>

<h3>Tắt ứng dụng khởi động cùng Windows (Startup Apps)</h3>
<ul>
  <li>Nhấn tổ hợp phím <code>Ctrl + Shift + Esc</code> để mở <strong>Task Manager</strong>.</li>
  <li>Chọn tab <strong>Startup apps</strong> (biểu tượng đồng hồ).</li>
  <li>Nhấp chuột phải vào các ứng dụng không cần thiết (như OneDrive, Spotify, Teams, Skype...) và chọn <code>Disable</code>.</li>
</ul>

<h3>Ngắt kết nối không dây & thiết bị ngoại vi khi không sử dụng</h3>
<p>Các thiết bị cắm ngoài như chuột USB, bàn phím cơ, ổ cứng di động và kết nối Bluetooth/Wi-Fi đều rút pin âm thầm từ laptop. Hãy tắt Bluetooth hoặc bật chế độ Máy bay (Airplane mode) khi bạn chỉ đọc tài liệu hoặc soạn thảo văn bản offline.</p>

<h2>3. Thiết Lập Giới Hạn Mức Sạc Pin Để Chống Chai Pin Lâu Dài</h2>
<p>Cắm sạc liên tục ở mức 100% trong thời gian dài là nguyên nhân chính khiến pin Lithium-Ion nhanh bị chai và phồng.</p>

<h3>Sử dụng ứng dụng quản lý pin chính hãng (Dell Power Manager / MyAsus / Lenovo Vantage)</h3>
<p>Hầu hết các hãng laptop hiện nay đều trang bị công cụ giới hạn mức sạc pin ở ngưỡng <strong>80%</strong>:</p>

<table>
  <thead>
    <tr>
      <th>Thương hiệu</th>
      <th>Phần mềm quản lý</th>
      <th>Chế độ khuyến nghị</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><strong>Dell</strong></td>
      <td>Dell Power Manager / Dell Command</td>
      <td>Chế độ <em>Primarily AC Use</em> hoặc giới hạn sạc 80%</td>
    </tr>
    <tr>
      <td><strong>ASUS</strong></td>
      <td>MyASUS</td>
      <td>Chế độ <em>Maximum Lifespan Mode</em> (Sạc tối đa 80%)</td>
    </tr>
    <tr>
      <td><strong>Lenovo</strong></td>
      <td>Lenovo Vantage</td>
      <td>Chế độ <em>Conservation Mode</em> (Sạc tối đa 75-80%)</td>
    </tr>
  </tbody>
</table>

<h3>Giữ mát cho laptop - Tránh nhiệt độ cao</h3>
<p>Nhiệt độ là "kẻ thù số 1" của pin laptop. Tránh đặt máy lên nệm, chăn gối làm bít lỗ thông gió. Hãy sử dụng giá đỡ laptop nâng cao đế máy để quạt tản nhiệt hoạt động hiệu quả nhất.</p>

<h2>4. Kiểm Tra Sức Khỏe Pin Bằng Lệnh Battery Report Trong Windows 11</h2>
<p>Bạn có thể tự kiểm tra mức độ chai pin thực tế của laptop mà không cần cài thêm phần mềm bên thứ ba.</p>

<h3>Các bước xuất báo cáo Battery Report:</h3>
<ul>
  <li>Nhấn phím <code>Windows</code>, gõ <strong>cmd</strong>, nhấp chuột phải vào <em>Command Prompt</em> và chọn <strong>Run as administrator</strong>.</li>
  <li>Nhập lệnh: <code>powercfg /batteryreport</code> và nhấn <strong>Enter</strong>.</li>
  <li>Hệ thống sẽ tạo một file HTML tại đường dẫn: <code>C:\\Windows\\System32\\battery-report.html</code>.</li>
  <li>Mở file này bằng trình duyệt web để xem chỉ số <strong>Design Capacity</strong> (Dung lượng thiết kế) và <strong>Full Charge Capacity</strong> (Dung lượng sạc đầy hiện tại). Nếu chỉ số Full Charge Capacity bị giảm quá 30%, viên pin của bạn đã đến lúc cần thay thế.</li>
</ul>

<h2>5. Lời Kết</h2>
<p>Việc kết hợp giữa <strong>tinh chỉnh hệ thống Windows 11</strong> và <strong>thói quen sạc pin khoa học</strong> sẽ giúp chiếc laptop của bạn duy trì thời gian sử dụng bền bỉ suốt cả ngày dài, đồng thời kéo dài tuổi thọ viên pin thêm nhiều năm. Chúc bạn thực hiện thành công!</p>"""
}

def publish_article(art):
    print(f"Creating post: {art['title']}")
    
    tmp_content_file = f"/tmp/post_content_{art['category']}.html"
    with open(tmp_content_file, "w", encoding="utf-8") as f:
        f.write(art["content"])
        
    cmd = [
        WP_PHP,
        WP_CLI_PHAR,
        "post", "create",
        tmp_content_file,
        f"--path={WP_PATH}",
        f"--post_title={art['title']}",
        f"--post_name={art['slug']}",
        f"--post_category={art['category']}",
        "--post_status=publish",
        "--post_type=post",
        "--porcelain"
    ]
    
    res = subprocess.run(cmd, capture_output=True, text=True)
    post_id = res.stdout.strip()
    if not post_id.isdigit():
        print("Error creating post:", res.stderr, res.stdout)
        return None, None
        
    print(f"Post created successfully with ID: {post_id}")
    
    meta_updates = [
        ("rank_math_title", art["rank_title"]),
        ("rank_math_description", art["rank_desc"]),
        ("rank_math_focus_keyword", art["rank_keyword"])
    ]
    
    for key, val in meta_updates:
        meta_cmd = [
            WP_PHP,
            WP_CLI_PHAR,
            "post", "meta", "update", post_id, key, val,
            f"--path={WP_PATH}"
        ]
        subprocess.run(meta_cmd, capture_output=True, text=True)
        
    post_url = f"{BASE_URL}/{art['slug']}/"
    print(f"Published URL: {post_url}")
    return post_url, post_id

if __name__ == "__main__":
    url1, id1 = publish_article(article_1)
    url2, id2 = publish_article(article_2)
    
    print("\n=================== BÁO CÁO KẾT QUẢ ===================")
    print(f"1. Tin tức công nghệ (Category 545):")
    print(f"   - Title: {article_1['title']}")
    print(f"   - ID: {id1}")
    print(f"   - URL: {url1}")
    print(f"2. Thủ thuật (Category 543):")
    print(f"   - Title: {article_2['title']}")
    print(f"   - ID: {id2}")
    print(f"   - URL: {url2}")
    print("=======================================================")
