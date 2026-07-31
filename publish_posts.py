import subprocess
import json
import os

PHP_BIN = "/Applications/XAMPP/xamppfiles/bin/php"
WP_CLI = "/Applications/XAMPP/xamppfiles/htdocs/Dellstore/wp-cli.phar"
CWD = "/Applications/XAMPP/xamppfiles/htdocs/Dellstore"

# Article 1 Data (Category 545 - Tin công nghệ)
post1_title = "Dell Ra Mắt Dải Laptop Dell Pro 2026: Đột Phá Thiết Kế Mô-Đun & Vi Xử Lý AI Intel Core Ultra Series 3"
post1_slug = "dell-ra-mat-dai-laptop-dell-pro-2026-dot-pha-thiet-ke-mo-dun-chip-ai-intel-core-ultra-series-3"
post1_focus = "laptop Dell Pro 2026 AI PC"
post1_meta_title = "Dell Ra Mắt Dải Laptop Dell Pro 2026: Đột Phá Thiết Kế Mô-Đun & AI PC"
post1_meta_desc = "Dell chính thức trình làng dải laptop Dell Pro 2026 hoàn toàn mới với chip Intel Core Ultra Series 3, AMD Ryzen AI 400, thiết kế mô-đun siêu mỏng nhẹ và trải nghiệm AI vượt trội."

post1_content = """<p>Trong năm 2026, thị trường laptop thương mại chứng kiến bước chuyển mình mạnh mẽ từ thương hiệu <strong>Dell</strong> với dải sản phẩm hoàn toàn mới mang tên <strong>Dell Pro Series 2026</strong>. Thay thế cho các dòng máy truyền thống, dải laptop thế hệ mới này được định hình theo triết lý thiết kế <em>"mỏng hơn – nhẹ hơn – mạnh mẽ hơn"</em>, tối ưu hóa toàn diện sức mạnh xử lý AI cục bộ (On-device AI) và kiến trúc mô-đun thế hệ mới.</p>

<h2>1. Kiến trúc mô-đun đột phá: Siêu mỏng nhẹ và tối ưu tản nhiệt</h2>
<p>Một trong những điểm nhấn ấn tượng nhất trên dải laptop Dell Pro 2026 là sự xuất hiện của <strong>kiến trúc mô-đun bo mạch chủ tân tiến</strong>. Nhờ thiết kế tối giản không gian phần cứng bên trong, Dell đã thu gọn độ mỏng của thiết bị tới 18% so với thế hệ tiền nhiệm, đồng thời tạo khoảng trống rộng rãi cho hệ thống quạt tản nhiệt kép và viên pin dung lượng lớn hơn.</p>
<ul>
  <li><strong>Vật liệu cao cấp:</strong> Khung vỏ máy được chế tác từ hợp kim magie siêu bền nhẹ, mang lại cảm giác sang trọng và di động tối đa.</li>
  <li><strong>Màn hình & Camera tân tiến:</strong> Tùy chọn màn hình <strong>Tandem OLED</strong> chuẩn màu sắc nét kết hợp cùng camera 8MP HDR hỗ trợ tính năng làm nét hình ảnh tự động bằng AI.</li>
</ul>

<h2>2. Hiệu năng đỉnh cao với chip Intel Core Ultra Series 3 & AMD Ryzen AI 400</h2>
<p>Dải laptop Dell Pro 2026 được trang bị các dòng vi xử lý mới nhất từ Intel và AMD, bao gồm <strong>Intel Core Ultra Series 3</strong> và <strong>AMD Ryzen AI 400</strong>. Điểm cốt lõi của các dòng chip này là bộ xử lý thần kinh NPU thế hệ mới với sức mạnh tính toán vượt trội, đạt chuẩn <strong>Copilot+ PC</strong>.</p>
<p>Nhờ khả năng xử lý AI trực tiếp trên phần cứng (On-device AI), người dùng có thể trải nghiệm các tính năng thông minh như:</p>
<ul>
  <li>Khử ồn micro hai chiều bằng thuật toán AI học sâu.</li>
  <li>Tách nền webcam và làm mờ phông nền thời gian thực không gây hao pin.</li>
  <li>Dịch thuật ngôn ngữ trực tiếp và tóm tắt cuộc họp nhanh chóng, đảm bảo tuyệt đối tính bảo mật dữ liệu doanh nghiệp.</li>
</ul>

<h2>3. Phân hạng dải sản phẩm Dell Pro 2026 cho mọi phân khúc</h2>
<p>Dell chia dải sản phẩm Pro 2026 thành nhiều phân khúc rõ ràng nhằm đáp ứng đa dạng nhu cầu của người dùng cá nhân và doanh nghiệp:</p>

<h3>Dell Pro Premium – Đỉnh cao dành cho doanh nhân & lãnh đạo</h3>
<p>Dòng laptop cao cấp nhất được trang bị vỏ hợp kim magie nguyên khối, màn hình Tandem OLED tràn viền, hệ thống âm thanh 4 loa cao cấp và thời lượng pin sử dụng liên tục lên đến hơn 18 tiếng.</p>

<h3>Dell Pro 7 & Dell Pro 5 – Cân bằng giữa hiệu năng và tính linh hoạt</h3>
<p>Đáp ứng tốt cho các quản lý dự án, kỹ sư và chuyên viên phân tích dữ liệu. Dòng máy cung cấp đầy đủ các cổng kết nối tốc độ cao, tùy chọn xoay gập 2-trong-1 tiện lợi và sức mạnh đồ họa tích hợp ấn tượng.</p>

<h3>Dell Pro 3 – Tối ưu chi phí cho văn phòng & doanh nghiệp</h3>
<p>Dòng laptop phổ thông với trọng lượng khởi điểm chỉ từ 1,3 kg, thiết kế tối giản, độ bền chuẩn quân đội MIL-STD 810H và mức chi phí vô cùng hợp lý cho việc trang bị hàng loạt trong doanh nghiệp.</p>

<h2>4. Định hướng AI PC thực dụng: Tập trung vào trải nghiệm người dùng</h2>
<p>Tại triển lãm công nghệ năm 2026, đại diện Dell khẳng định hãng không chỉ chạy theo xu hướng gắn mác "AI PC", mà tập trung vào những giá trị thực tế nhất cho người dùng: <strong>thời lượng pin dài hơn, máy mát hơn, bảo mật cao hơn và tốc độ xử lý công việc nhanh hơn</strong>.</p>

<h2>Lời kết</h2>
<p>Sự ra mắt của dải laptop Dell Pro 2026 không chỉ củng cố vị thế dẫn đầu của Dell trong phân khúc laptop doanh nghiệp mà còn mở ra kỷ nguyên mới cho dòng máy tính cá nhân tích hợp AI toàn diện. Đây hứa hẹn sẽ là sự lựa chọn hàng đầu cho các chuyên gia và doanh nghiệp đang tìm kiếm giải pháp làm việc hiện đại, bền bỉ và thông minh.</p>"""


# Article 2 Data (Category 543 - Thủ thuật)
post2_title = "7+ Thủ Thuật Tăng Tốc Windows 11 & Tối Ưu Pin Laptop Hiệu Quả Nhất 2026"
post2_slug = "7-thu-thuat-tang-toc-windows-11-toi-uu-pin-laptop-hieu-qua-nhat-2026"
post2_focus = "tăng tốc windows 11 tối ưu pin laptop"
post2_meta_title = "7+ Thủ Thuật Tăng Tốc Windows 11 & Tối Ưu Pin Laptop Hiệu Quả 2026"
post2_meta_desc = "Hướng dẫn chi tiết các thủ thuật tăng tốc Windows 11, giảm độ trễ hệ thống, quản lý ứng dụng chạy ngầm và kéo dài thời lượng pin laptop hiệu quả nhất năm 2026."

post2_content = """<p>Hệ điều hành <strong>Windows 11</strong> mang đến giao diện hiện đại và nhiều tính năng thông minh. Tuy nhiên, sau một thời gian sử dụng, laptop của bạn có thể gặp tình trạng phản hồi chậm, giật lag hoặc tiêu tốn quá nhiều dung lượng pin. Trong bài viết này, <strong>Dellstore</strong> sẽ chia sẻ <strong>7+ thủ thuật tăng tốc Windows 11 và tối ưu pin laptop hiệu quả nhất năm 2026</strong> giúp máy tính của bạn luôn hoạt động mượt mà như mới.</p>

<h2>1. Top 4 Thủ thuật tăng tốc độ Windows 11 tức thì</h2>

<h3>Thủ thuật 1: Tối ưu Registry giảm độ trễ hiển thị menu (MenuShowDelay)</h3>
<p>Windows 11 mặc định đặt độ trễ hiển thị menu là 400ms. Bạn có thể rút ngắn thời gian phản hồi này xuống gần như tức thì bằng cách:</p>
<ol>
  <li>Nhấn tổ hợp phím <code>Windows + R</code>, gõ <strong>regedit</strong> và nhấn Enter.</li>
  <li>Truy cập theo đường dẫn: <code>HKEY_CURRENT_USER\\Control Panel\\Desktop</code>.</li>
  <li>Tìm mục <strong>MenuShowDelay</strong>, nhấp đôi và đổi giá trị từ <code>400</code> xuống <code>100</code> (hoặc <code>0</code>).</li>
  <li>Chuyển sang nhánh <code>HKEY_CURRENT_USER\\Control Panel\\Mouse</code>, đổi giá trị <strong>MouseHoverTime</strong> xuống <code>100</code>.</li>
  <li>Khởi động lại laptop để cảm nhận tốc độ mở menu và tooltip mượt mà hơn rõ rệt.</li>
</ol>

<h3>Thủ thuật 2: Tắt các ứng dụng khởi động cùng hệ thống (Startup Apps)</h3>
<p>Nhiều phần mềm tự động chạy ngầm ngay khi bật máy làm kéo dài thời gian khởi động và ngốn dung lượng RAM:</p>
<ul>
  <li>Mở <strong>Task Manager</strong> bằng phím tắt <code>Ctrl + Shift + Esc</code>.</li>
  <li>Chọn tab <strong>Startup apps</strong> (Ứng dụng khởi động).</li>
  <li>Nhấp chuột phải vào những ứng dụng không thực sự cần thiết (như Skype, OneDrive, Spotify...) và chọn <strong>Disable</strong>.</li>
</ul>

<h3>Thủ thuật 3: Tối ưu hiệu ứng hình ảnh (Adjust for best performance)</h3>
<p>Nếu bạn muốn ưu tiên tốc độ tối đa cho công việc:</p>
<ul>
  <li>Mở thanh tìm kiếm Windows, gõ <em>"Adjust the appearance and performance of Windows"</em>.</li>
  <li>Tích chọn <strong>Adjust for best performance</strong> để tắt các hiệu ứng chuyển cảnh rườm rà.</li>
</ul>

<h3>Thủ thuật 4: Tận dụng tính năng Low Latency Profile trên các bản cập nhật Windows 11 mới</h3>
<p>Đảm bảo hệ điều hành của bạn luôn được cập nhật phiên bản mới nhất từ <code>Settings > Windows Update</code>. Các bản cập nhật năm 2026 đã tích hợp hồ sơ độ trễ thấp (Low Latency Profile) giúp CPU phân bổ luồng xử lý cực nhanh cho Menu Start và thanh tìm kiếm.</p>

<h2>2. Top 3 Thủ thuật tiết kiệm pin & kéo dài tuổi thọ pin laptop</h2>

<h3>Thủ thuật 5: Chuyển đổi chế độ Power Mode sang Best Power Efficiency</h3>
<p>Khi sử dụng pin để làm việc văn phòng hoặc di chuyển bên ngoài:</p>
<ul>
  <li>Vào <code>Settings > System > Power & battery</code>.</li>
  <li>Tại mục <strong>Power mode</strong>, chọn <strong>Best power efficiency</strong> (Tiết kiệm năng lượng tốt nhất). Hệ thống sẽ tự động điều chỉnh xung nhịp CPU vừa đủ cho nhu cầu công việc.</li>
</ul>

<h3>Thủ thuật 6: Quản lý quyền ứng dụng chạy ngầm (Background App Permissions)</h3>
<p>Ngăn chặn các ứng dụng âm thầm rút pin laptop của bạn:</p>
<ul>
  <li>Vào <code>Settings > Apps > Installed apps</code>.</li>
  <li>Tìm ứng dụng muốn giới hạn > chọn biểu tượng 3 chấm <code>...</code> > <strong>Advanced options</strong>.</li>
  <li>Tại mục <strong>Background app permissions</strong>, đổi thiết lập thành <strong>Never</strong>.</li>
</ul>

<h3>Thủ thuật 7: Bật Battery Saver tự động & Điều chỉnh độ sáng màn hình</h3>
<p>Màn hình là linh kiện tiêu thụ pin nhiều nhất trên laptop. Hãy chủ động:</p>
<ul>
  <li>Bật <strong>Battery Saver</strong> từ Quick Settings (<code>Windows + A</code>).</li>
  <li>Thiết lập cho máy tự động bật Battery Saver khi dung lượng pin xuống dưới 20%-30%.</li>
  <li>Giảm độ sáng màn hình xuống mức 50-60% vừa phải khi làm việc trong nhà.</li>
</ul>

<h2>3. Hướng dẫn chẩn đoán nhanh bằng Task Manager khi máy bị lag</h2>
<p>Khi nhận thấy laptop có dấu hiệu nóng lên hoặc giật lag, hãy mở ngay <strong>Task Manager</strong> (<code>Ctrl + Shift + Esc</code>) để kiểm tra 3 chỉ số quan trọng:</p>
<ul>
  <li><strong>CPU > 80%:</strong> Kiểm tra ứng dụng nào đang chiếm tài nguyên cao đột biến và nhấn <em>End Task</em>.</li>
  <li><strong>RAM > 85%:</strong> Đóng bớt các tab trình duyệt web không dùng đến.</li>
  <li><strong>Disk 100%:</strong> Nếu máy vẫn dùng ổ cứng HDD, bạn nên cân nhắc nâng cấp lên <strong>SSD NVMe</strong> – đây là giải pháp tăng tốc độ laptop hiệu quả nhất.</li>
</ul>

<h2>Lời kết</h2>
<p>Chỉ với vài thao tác thiết lập đơn giản trên, bạn đã có thể giúp chiếc laptop Windows 11 của mình chạy nhanh hơn, mượt mà hơn và duy trì thời lượng sử dụng pin ấn tượng. Hãy áp dụng ngay các thủ thuật này và chia sẻ bài viết nếu thấy hữu ích nhé!</p>"""

def run_cmd(cmd):
    result = subprocess.run(cmd, shell=True, cwd=CWD, capture_output=True, text=True)
    return result.stdout, result.stderr

def create_post(title, slug, content, category_id, meta_title, meta_desc, focus_kw):
    # Save content to temporary file to avoid shell escaping issues
    tmp_file = "/tmp/post_tmp.html"
    with open(tmp_file, "w", encoding="utf-8") as f:
        f.write(content)
        
    cmd = f"{PHP_BIN} {WP_CLI} post create {tmp_file} --post_title=\"{title}\" --post_name=\"{slug}\" --post_status=publish --post_category={category_id} --porcelain"
    stdout, stderr = run_cmd(cmd)
    
    if not stdout.strip().isdigit():
        print(f"Error creating post: {stderr}")
        return None
        
    post_id = stdout.strip()
    print(f"Created Post ID: {post_id}")
    
    # Set RankMath Meta
    run_cmd(f"{PHP_BIN} {WP_CLI} post meta update {post_id} rank_math_title \"{meta_title}\"")
    run_cmd(f"{PHP_BIN} {WP_CLI} post meta update {post_id} rank_math_description \"{meta_desc}\"")
    run_cmd(f"{PHP_BIN} {WP_CLI} post meta update {post_id} rank_math_focus_keyword \"{focus_kw}\"")
    run_cmd(f"{PHP_BIN} {WP_CLI} post meta update {post_id} rank_math_internal_links_processed 1")
    
    # Get Permalink / URL
    url_out, _ = run_cmd(f"{PHP_BIN} {WP_CLI} post list --post__in={post_id} --fields=post_name --format=json")
    try:
        data = json.loads(url_out)
        post_slug = data[0]['post_name']
        permalink = f"https://cms.dellstorevn.vn/{post_slug}/"
    except Exception as e:
        permalink = f"https://cms.dellstorevn.vn/?p={post_id}"
        
    return post_id, permalink

print("Creating Post 1 (Tin công nghệ)...")
id1, url1 = create_post(post1_title, post1_slug, post1_content, 545, post1_meta_title, post1_meta_desc, post1_focus)
print(f"Post 1 created successfully: {url1}")

print("Creating Post 2 (Thủ thuật)...")
id2, url2 = create_post(post2_title, post2_slug, post2_content, 543, post2_meta_title, post2_meta_desc, post2_focus)
print(f"Post 2 created successfully: {url2}")

results = {
    "post1": {"id": id1, "url": url1, "title": post1_title},
    "post2": {"id": id2, "url": url2, "title": post2_title}
}

with open("created_posts.json", "w", encoding="utf-8") as f:
    json.dump(results, f, ensure_ascii=False, indent=2)

print("Done!")
