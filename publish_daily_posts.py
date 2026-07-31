import subprocess
import json
import os

WP_CLI = "/Applications/XAMPP/xamppfiles/bin/php /Applications/XAMPP/xamppfiles/htdocs/Dellstore/wp-cli.phar"
WP_PATH = "/Applications/XAMPP/xamppfiles/htdocs/Dellstore"
BASE_URL = "https://cms.dellstorevn.vn"

article_1 = {
    "title": "Dell XPS 13 & Dell Pro Series 2026: Đột Phá Thiết Kế Mỏng Nhẹ, Hồi Sinh Phím Vật Lý & Vi Xử Lý AI Mới",
    "slug": "dell-xps-13-dell-pro-series-2026-thiet-ke-mong-nhe-chip-ai",
    "category": 545, # Tin công nghệ
    "rank_title": "Dell XPS 13 & Dell Pro Series 2026: Thiết Kế Siêu Mỏng, Chip AI Đột Phá | Dell Store",
    "rank_desc": "Cập nhật tin tức mới nhất về dòng Dell XPS 13 siêu mỏng nhẹ 12.75mm và dải Dell Pro Series 2026 tích hợp vi xử lý AI Intel Core Ultra Series 3 và AMD Ryzen AI.",
    "rank_keyword": "dell xps 13 2026",
    "content": """<p>Năm 2026 đánh dấu bước chuyển mình công nghệ mạnh mẽ của tập đoàn Dell khi chính thức trình làng dải sản phẩm mới với triết lý thiết kế tối giản, tập trung tối đa vào trải nghiệm người dùng và tích hợp vi xử lý AI thế hệ mới. Trong đó, tâm điểm chú ý thuộc về sự lột xác của dòng flagship <strong>Dell XPS 13</strong> siêu mỏng nhẹ cùng sự ra đời của dải laptop doanh nghiệp <strong>Dell Pro Series</strong> hoàn toàn mới.</p>

<h2>1. Dell XPS 13 (2026): Laptop mỏng nhẹ nhất lịch sử thương hiệu Dell</h2>
<p>Tại các sự kiện công nghệ lớn trong năm 2026, Dell đã thu hút mọi ánh nhìn khi giới thiệu phiên bản <strong>Dell XPS 13</strong> hoàn toàn mới. Máy sở hữu độ mỏng ấn tượng chỉ <strong>12,75 mm</strong> cùng trọng lượng vỏn vẹn khoảng <strong>1 kg</strong>, chính thức trở thành mẫu XPS mỏng nhẹ nhất từng được chế tạo.</p>

<h3>Thiết kế nhôm CNC tinh xảo và logo XPS dập nổi</h3>
<p>Dell XPS 13 2026 tiếp tục duy trì vẻ đẹp sang trọng nhờ khung vỏ làm từ nhôm nguyên khối CNC kết hợp cùng kính Gorilla Glass gia cường. Điểm mới ấn tượng trên nắp lưng là logo XPS được khắc laser tinh xảo, thay thế cho logo Dell truyền thống trước đây, khẳng định vị thế cao cấp của dòng sản phẩm này.</p>

<h3>Lắng nghe người dùng: Hồi sinh hàng phím chức năng vật lý</h3>
<p>Một trong những cải tiến nhận được phản hồi rất tích cực từ cộng đồng công nghệ là việc Dell loại bỏ hàng phím dải cảm ứng (touch bar) gây tranh cãi trên các thế hệ trước. Hàng phím chức năng vật lý (Fn) chuẩn xác đã quay trở lại, kết hợp cùng bàn phím tràn viền (zero-lattice keyboard) và touchpad ẩn haptic tinh tế, mang đến cảm giác gõ mượt mà và chính xác tuyệt đối.</p>

<h3>Màn hình 2.5K tần số quét biến thiên 120Hz</h3>
<p>Dell XPS 13 được trang bị màn hình cảm ứng sắc nét với độ phân giải 2.5K, phủ 100% dải màu DCI-P3 chuyên nghiệp. Đặc biệt, công nghệ tần số quét biến thiên (VRR) từ 30 Hz đến 120 Hz giúp tối ưu hiển thị mượt mà cho mọi tác vụ đồ họa đồng thời tiết kiệm năng lượng tối đa.</p>

<h2>2. Vi xử lý AI thế hệ mới và thời lượng pin đột phá lên đến 17 giờ</h2>
<p>Bên trong vẻ ngoài siêu mỏng của Dell XPS 13 là sức mạnh từ dòng chip <strong>Intel Core Ultra Series 3</strong> (tích hợp NPU xử lý AI chuyên dụng). Kiến trúc mới không chỉ tối ưu hiệu năng tính toán đa nhân mà còn xử lý cực tốt các tác vụ trí tuệ nhân tạo local như khử tiếng ồn AI, dựng video thông minh và tổng hợp dữ liệu trực tiếp.</p>
<p>Nhờ quy trình sản xuất tiên tiến và quản lý nguồn điện tối ưu, Dell XPS 13 cho thời lượng pin hoạt động liên tục lên tới <strong>17 tiếng</strong>. Hơn nữa, máy còn tích hợp kết nối không dây chuẩn <strong>Wi-Fi 7</strong> tốc độ cao, đảm bảo truyền tải dữ liệu siêu tốc mọi lúc mọi nơi.</p>

<h2>3. Trình làng Dell Pro Series: Chuẩn mực mới cho laptop doanh nghiệp</h2>
<p>Bên cạnh dải XPS cao cấp, Dell cũng chính thức cơ cấu lại danh mục laptop dành cho doanh nghiệp bằng việc ra mắt dải sản phẩm <strong>Dell Pro Series</strong> (bao gồm Dell Pro 3, Dell Pro 5 và Dell Pro 7), thay thế cho các mã Latitude/Vostro truyền thống.</p>

<h3>Kiến trúc Mainboard Module dễ dàng bảo trì</h3>
<p>Điểm đột phá của Dell Pro Series nằm ở thiết kế bo mạch chủ dạng module thông minh. Thiết kế này giúp tổng thể máy gọn nhẹ hơn, tối ưu không gian tản nhiệt và cho phép đội ngũ IT dễ dàng nâng cấp, thay thế linh kiện khi cần thiết.</p>

<h3>Cấu hình linh hoạt Intel & AMD Ryzen AI Pro</h3>
<p>Doanh nghiệp có thể tùy chọn giữa các vi xử lý Intel Core Ultra Series 3 hoặc <strong>AMD Ryzen AI Pro</strong>. Cả hai nền tảng đều hỗ trợ các tính năng bảo mật phần cứng doanh nghiệp tiên tiến, mã hóa dữ liệu độc lập và sẵn sàng chạy mượt các ứng dụng AI tạo sinh (Generative AI) phục vụ công việc chuyên nghiệp.</p>

<h2>4. Tổng kết: Định hình tương lai laptop công nghệ 2026</h2>
<p>Sự kết hợp giữa <strong>thiết kế tinh xảo</strong>, <strong>tính thực dụng đỉnh cao</strong> và <strong>sức mạnh AI vượt trội</strong> đã giúp Dell tiếp tục khẳng định vị thế dẫn đầu trên thị trường laptop năm 2026. Dù bạn là người dùng cá nhân yêu thích sự mỏng nhẹ cao cấp hay doanh nghiệp đang tìm kiếm giải pháp máy tính an toàn, Dell XPS 13 và Dell Pro Series chắc chắn là những sự lựa chọn hàng đầu không thể bỏ qua.</p>"""
}

article_2 = {
    "title": "Top 5 Thủ Thuật Tăng Tốc & Khắc Phục Lỗi Treo Máy Windows 11 Cho Laptop Dell Mới Nhất 2026",
    "slug": "top-5-thu-thuat-tang-toc-khac-phuc-loi-windows-11-laptop-dell",
    "category": 543, # Thủ thuật
    "rank_title": "Top 5 Thủ Thuật Tăng Tốc & Xử Lý Lỗi Windows 11 Trên Laptop Dell | Dell Store",
    "rank_desc": "Hướng dẫn chi tiết 5 thủ thuật giúp tối ưu tốc độ, quản lý đa nhiệm và sửa lỗi treo máy Windows 11 cho laptop Dell nhanh chóng, an toàn nhất 2026.",
    "rank_keyword": "thủ thuật windows 11 laptop dell",
    "content": """<p>Hệ điều hành Windows 11 mang đến giao diện hiện đại cùng nhiều tính năng thông minh. Tuy nhiên, sau một thời gian sử dụng, laptop Dell của bạn có thể xuất hiện tình trạng chạy chậm, giật lag hoặc treo ứng dụng. Bài viết này sẽ hướng dẫn bạn <strong>5 thủ thuật cực kỳ hiệu quả</strong> giúp tăng tốc tối đa và xử lý triệt để các lỗi thường gặp trên Windows 11.</p>

<h2>1. Tắt các ứng dụng chạy ngầm & khởi động cùng hệ thống (Startup Apps)</h2>
<p>Một trong những nguyên nhân hàng đầu khiến laptop Dell khởi động chậm và hao dung lượng RAM là do quá nhiều phần mềm tự động chạy ngầm ngay khi bật máy.</p>

<h3>Cách thực hiện:</h3>
<ul>
  <li><strong>Bước 1:</strong> Nhấn tổ hợp phím <code>Ctrl + Shift + Esc</code> để mở cửa sổ <strong>Task Manager</strong>.</li>
  <li><strong>Bước 2:</strong> Chọn tab <strong>Startup apps</strong> (biểu tượng đồng hồ ở thanh menu bên trái).</li>
  <li><strong>Bước 3:</strong> Tìm các ứng dụng không cần thiết (như OneDrive, Spotify, Skype, Cortana...), nhấp chuột phải và chọn <strong>Disable</strong>.</li>
  <li><strong>Bước 4:</strong> Truy cập <code>Settings &gt; Apps &gt; Installed apps</code>, chọn biểu tượng 3 chấm ở các app chạy ngầm không quan trọng &gt; <strong>Advanced options</strong> &gt; tại mục <em>Background apps permissions</em> chuyển thành <strong>Never</strong>.</li>
</ul>

<h2>2. Bật Storage Sense dọn dẹp bộ nhớ tạm tự động</h2>
<p>Dữ liệu rác và file tạm (Temporary Files) tích tụ theo thời gian sẽ làm đầy ổ cứng C, khiến hệ thống phản hồi chậm chạp.</p>

<h3>Cách thực hiện:</h3>
<ul>
  <li>Nhấn <code>Windows + I</code> để mở <strong>Settings</strong> &gt; chọn <strong>System</strong> &gt; <strong>Storage</strong>.</li>
  <li>Bật tính năng <strong>Storage Sense</strong> sang chế độ <code>On</code>.</li>
  <li>Nhấp vào <strong>Storage Sense</strong> để cấu hình lịch dọn dẹp tự động (hàng ngày, hàng tuần hoặc khi dung lượng đĩa xuống thấp). Bạn cũng có thể nhấn <strong>Run Storage Sense now</strong> để giải phóng hàng GB bộ nhớ ngay lập tức.</li>
</ul>

<h2>3. Làm chủ Snap Layouts & Multiple Desktops tối ưu hiệu suất làm việc</h2>
<p>Tối ưu không gian làm việc giúp bạn làm việc đa nhiệm nhanh chóng hơn mà không bị rối mắt khi mở cùng lúc nhiều cửa sổ.</p>

<h3>Mẹo thao tác nhanh:</h3>
<ul>
  <li><strong>Snap Layouts:</strong> Di chuột vào nút Phóng to (Maximize) ở góc trên bên phải của bất kỳ cửa sổ nào, chọn sơ đồ chia 2, chia 3 hoặc chia 4 màn hình tùy nhu cầu. Bạn cũng có thể dùng phím tắt <code>Windows + Z</code>.</li>
  <li><strong>Multiple Desktops:</strong> Nhấn <code>Windows + Tab</code> &gt; chọn <strong>New desktop</strong> ở phía dưới. Bạn có thể phân chia 1 Desktop riêng cho Công việc và 1 Desktop riêng cho Giải trí để tập trung hơn.</li>
</ul>

<h2>4. Khắc phục nhanh sự cố treo thanh Taskbar hoặc File Explorer</h2>
<p>Khi gặp sự cố thanh Taskbar không phản hồi hoặc cửa sổ quản lý file bị đơ, bạn không cần phải khởi động lại toàn bộ máy tính mà chỉ cần reset lại tiến trình Windows Explorer.</p>

<h3>Cách xử lý cấp tốc:</h3>
<ul>
  <li><strong>Bước 1:</strong> Mở <strong>Task Manager</strong> bằng phím tắt <code>Ctrl + Shift + Esc</code>.</li>
  <li><strong>Bước 2:</strong> Tại tab <strong>Processes</strong>, cuộn xuống tìm tiến trình <strong>Windows Explorer</strong>.</li>
  <li><strong>Bước 3:</strong> Nhấp chuột phải vào <em>Windows Explorer</em> và chọn <strong>Restart</strong>. Màn hình sẽ chớp nhẹ trong 1 giây và giao diện Windows sẽ hoạt động bình thường trở lại.</li>
</ul>

<h2>5. Tạo điểm khôi phục hệ thống (System Restore Point) dự phòng lỗi</h2>
<p>Trước khi cài đặt phần mềm mới hoặc cập nhật driver, việc tạo System Restore Point giúp bạn dễ dàng đưa máy tính trở về trạng thái ổn định nhất nếu chẳng may gặp lỗi màn hình xanh (BSOD).</p>

<h3>Cách cài đặt:</h3>
<ul>
  <li>Nhấn phím <code>Windows</code>, gõ tìm kiếm <strong>Create a restore point</strong> và nhấn Enter.</li>
  <li>Tại tab <em>System Protection</em>, chọn ổ đĩa hệ thống (ổ C:) và nhấn nút <strong>Configure</strong> &gt; Tích chọn <strong>Turn on system protection</strong> &gt; Nhấn OK.</li>
  <li>Nhấn nút <strong>Create...</strong> ở bên dưới, nhập tên gợi nhớ (ví dụ: <code>Restore_Truoc_Khi_Update</code>) rồi nhấn <strong>Create</strong> để hoàn tất.</li>
</ul>

<h2>Lời kết</h2>
<p>Áp dụng thường xuyên 5 thủ thuật trên sẽ giúp chiếc laptop Dell của bạn luôn duy trì phong độ mượt mà, khởi động nhanh và hạn chế tối đa các lỗi vặt trong quá trình sử dụng Windows 11. Chúc bạn thực hiện thành công!</p>"""
}

def publish_article(art):
    print(f"Creating post: {art['title']}")

    tmp_content_file = f"/tmp/post_content_{art['category']}.html"
    with open(tmp_content_file, "w", encoding="utf-8") as f:
        f.write(art["content"])

    cmd = [
        "/Applications/XAMPP/xamppfiles/bin/php",
        "/Applications/XAMPP/xamppfiles/htdocs/Dellstore/wp-cli.phar",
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
    
    print(f"Post created with ID: {post_id}")
    
    meta_updates = [
        ("rank_math_title", art["rank_title"]),
        ("rank_math_description", art["rank_desc"]),
        ("rank_math_focus_keyword", art["rank_keyword"])
    ]
    
    for key, val in meta_updates:
        meta_cmd = [
            "/Applications/XAMPP/xamppfiles/bin/php",
            "/Applications/XAMPP/xamppfiles/htdocs/Dellstore/wp-cli.phar",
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
    print("\n--- SUMMARY ---")
    print(f"Article 1 (Tin công nghệ - Category 545): {url1} (ID: {id1})")
    print(f"Article 2 (Thủ thuật - Category 543): {url2} (ID: {id2})")
