# -*- coding: utf-8 -*-
import subprocess
import json
import sys

# Define the articles to publish
articles = [
    {
        "title": "Dell XPS 13 2026 Trình Làng: Siêu Phẩm Laptop Mỏng Nhẹ Nhất Lịch Sử Dòng XPS Với Thời Lượng Pin 17 Tiếng",
        "slug": "dell-xps-13-2026-trinh-lang-sieu-pham-laptop-mong-nhe-nhat-lich-su-xps",
        "category": "545", # Tin công nghệ
        "content": """<p>Tại sự kiện Computex 2026 vừa qua, giới công nghệ lại một lần nữa trầm trồ trước màn lột xác đầy ấn tượng của nhà Dell. Hãng công nghệ Mỹ đã chính thức trình làng thế hệ <strong>Dell XPS 13 2026 (mã hiệu DX13260)</strong> hoàn toàn mới. Đây được ghi nhận là chiếc laptop mỏng nhẹ nhất trong lịch sử phát triển của dòng XPS huyền thoại, hứa hẹn sẽ là đối thủ nặng ký trực tiếp thách thức vị thế của các dòng Macbook mỏng nhẹ hiện nay.</p>

<h2>1. Thiết Kế Siêu Mỏng Nhẹ Đến Ngỡ Ngàng</h2>
<p>Dòng XPS vốn nổi danh với thiết kế sang trọng, lịch lãm và Dell XPS 13 2026 đã đưa triết lý này lên một tầm cao mới. Chiếc máy sở hữu độ dày chỉ <strong>12.7 mm</strong> và trọng lượng vỏn vẹn <strong>1 kg</strong> (khoảng 2.2 lbs). Đây là những thông số vô cùng ấn tượng giúp người dùng, đặc biệt là các bạn học sinh, sinh viên và nhân viên văn phòng có thể dễ dàng bỏ máy vào balo và di chuyển cả ngày dài mà không hề cảm thấy mệt mỏi.</p>
<p>Toàn bộ phần khung và vỏ máy vẫn được gia công từ nhôm nguyên khối CNC cao cấp kết hợp với những đường cắt kim cương tinh xảo, mang lại độ bền bỉ đạt chuẩn quân đội cùng vẻ ngoài cực kỳ hiện đại. Sản phẩm được ra mắt với hai tùy chọn màu sắc thời thượng: <strong>Sky</strong> (xanh bầu trời) dịu nhẹ và <strong>Storm</strong> (màu bão) cá tính, lịch lãm.</p>

<h2>2. Màn Hình InfinityEdge 2.5K Cực Đỉnh Với Tần Số Quét Biến Thiên 120Hz</h2>
<p>Dell tiếp tục giữ vững vị trí dẫn đầu về công nghệ hiển thị với màn hình 13.4 inch InfinityEdge viền siêu mỏng trên XPS 13 2026. Màn hình sở hữu độ phân giải <strong>2.5K (2560 x 1600 pixel)</strong>, mang đến chất lượng hình ảnh sắc nét, sống động đến từng chi tiết nhỏ.</p>
<p>Điểm nâng cấp đắt giá nhất trên tấm nền này chính là hỗ trợ tần số quét biến thiên (VRR) linh hoạt từ <strong>30Hz đến 120Hz</strong>. Công nghệ này giúp mọi chuyển động cuộn trang, chơi game hay xem video trở nên vô cùng mượt mà, đồng thời tự động giảm tần số quét khi hiển thị hình ảnh tĩnh để tối ưu hóa thời lượng pin. Bên cạnh đó, độ sáng màn hình đạt mức 500 nits cùng độ phủ màu 100% DCI-P3 chuẩn điện ảnh và lớp phủ chống chói giúp người dùng thoải mái làm việc ở mọi điều kiện ánh sáng, kể cả ngoài trời nắng gắt.</p>

<h2>3. Hiệu Năng Vượt Trội Với Vi Xử Lý Thế Hệ Mới</h2>
<p>Bên trong thân hình siêu mỏng của Dell XPS 13 2026 là sức mạnh phần cứng vô cùng đáng nể. Máy được trang bị vi xử lý Intel Core Series 3 ("Wildcat Lake") thế hệ mới nhất tại thời điểm ra mắt, tối ưu cực tốt giữa hiệu năng và điện năng tiêu thụ. Đối với những người dùng có nhu cầu khắt khe hơn, Dell cũng sẽ sớm bổ sung tùy chọn vi xử lý tích hợp AI thế hệ mới là <strong>Intel Core Ultra Series 3</strong>.</p>
<p>Để đảm bảo khả năng đa nhiệm mượt mà, máy đi kèm các tùy chọn bộ nhớ RAM chuẩn <strong>LPDDR5X-7467</strong> dung lượng từ 8GB lên đến 32GB, cùng ổ cứng lưu trữ siêu tốc SSD M.2 PCIe 4.0 NVMe dung lượng 512GB hoặc 1TB. Đặc biệt, dù có độ mỏng đáng kinh ngạc, Dell vẫn tích hợp hệ thống quạt kép (dual-fan) cải tiến giúp máy luôn vận hành mát mẻ và duy trì hiệu suất tối đa trong thời gian dài.</p>

<h2>4. Thời Lượng Pin Ấn Tượng Lên Đến 17 Giờ</h2>
<p>Một trong những nỗi lo lớn nhất của người dùng laptop mỏng nhẹ là thời lượng pin. Dell XPS 13 2026 đã giải quyết triệt để vấn đề này. Theo công bố từ nhà sản xuất, máy sở hữu viên pin dung lượng lớn cho phép phát video liên tục lên đến <strong>17 giờ</strong> chỉ với một lần sạc đầy. Nhờ đó, bạn hoàn toàn có thể tự tin làm việc cả ngày ở quán cà phê hay trong các cuộc họp kéo dài mà không cần phải mang theo bộ sạc cồng kềnh.</p>

<h2>5. Kết Nối Không Dây Hiện Đại Nhưng Cắt Giảm Cổng Vật Lý</h2>
<p>Về khả năng kết nối, Dell XPS 13 2026 được trang bị những công nghệ tiên tiến nhất hiện nay như Wi-Fi 7 và Bluetooth 6.0, giúp tốc độ truyền tải dữ liệu không dây nhanh và ổn định hơn bao giờ hết. Máy được trang bị 2 cổng USB-C hỗ trợ giao thức Thunderbolt 4 siêu tốc để truyền dữ liệu và sạc nhanh.</p>
<p>Tuy nhiên, để đánh đổi lấy độ mỏng tuyệt đối, Dell đã loại bỏ hoàn toàn jack cắm tai nghe 3.5mm truyền thống. Người dùng sẽ cần sử dụng tai nghe bluetooth hoặc cổng chuyển đổi USB-C sang 3.5mm đi kèm.</p>

<h2>Tổng Kết Và Giá Bán</h2>
<p>Dell XPS 13 2026 hiện có mức giá khởi điểm vô cùng hấp dẫn tại thị trường quốc tế là <strong>699 USD</strong> (khoảng hơn 17 triệu đồng), và đặc biệt có chương trình ưu đãi học sinh - sinh viên chỉ từ <strong>599 USD</strong>. Với thiết kế siêu mỏng nhẹ dưới 1kg, màn hình 2.5K 120Hz sắc nét cùng thời lượng pin ấn tượng, Dell XPS 13 2026 chắc chắn sẽ là một trong những chiếc laptop đáng mua nhất trong phân khúc cao cấp năm nay.</p>""",
        "meta": {
            "_rank_math_title": "Dell XPS 13 2026: Laptop Mỏng Nhẹ Nhất Lịch Sử XPS | Dell Store",
            "_rank_math_description": "Đánh giá chi tiết Dell XPS 13 2026 vừa ra mắt tại Computex 2026. Siêu phẩm laptop mỏng nhẹ nhất lịch sử XPS với độ dày 12.7mm, trọng lượng 1kg và pin 17 giờ.",
            "_rank_math_focus_keyword": "Dell XPS 13 2026, laptop mỏng nhẹ nhất",
            "_ds_source_url": "https://www.windowscentral.com/dell-xps-13-computex-2026",
            "_ds_source_name": "Windows Central",
            "_ds_author": "Dell Store AI"
        }
    },
    {
        "title": "Bật Mí 5+ Cách Tối Ưu Pin Laptop Dell Chạy Windows 11 Hiệu Quả 100% Tránh Chai Pin",
        "slug": "cach-toi-uu-pin-laptop-dell-windows-11-tranh-chai-pin",
        "category": "543", # Thủ thuật
        "content": """<p>Hệ điều hành Windows 11 mang đến giao diện đẹp mắt cùng nhiều tính năng hiện đại, nhưng cũng đi kèm với việc tiêu thụ lượng điện năng không hề nhỏ. Đối với những ai đang sử dụng laptop Dell, việc làm thế nào để kéo dài thời lượng sử dụng pin trong mỗi lần sạc và bảo vệ tuổi thọ pin lâu dài luôn là mối quan tâm hàng đầu. Bài viết dưới đây sẽ hướng dẫn bạn chi tiết các cách tối ưu pin laptop Dell trên Windows 11 cực kỳ đơn giản và hiệu quả 100%.</p>

<h2>1. Điều Chỉnh Chế Độ Quản Lý Năng Lượng (Power Mode)</h2>
<p>Windows 11 cung cấp sẵn các chế độ hoạt động được tối ưu cho các nhu cầu khác nhau. Để tiết kiệm pin tối đa, bạn nên chuyển hệ thống sang chế độ tối ưu năng lượng:</p>
<ul>
    <li>Bước 1: Nhấn tổ hợp phím <strong>Windows + I</strong> để mở cửa sổ <strong>Settings</strong>.</li>
    <li>Bước 2: Chọn mục <strong>System</strong> ở thanh bên trái, sau đó click chọn <strong>Power & battery</strong>.</li>
    <li>Bước 3: Tại mục <strong>Power mode</strong>, hãy nhấp chọn tùy chọn <strong>Best power efficiency</strong> (Hiệu quả năng lượng tốt nhất). Lúc này hệ thống sẽ tự động giảm tải các tiến trình không cần thiết để ưu tiên thời gian dùng pin.</li>
</ul>

<h2>2. Bật Tính Năng Battery Saver (Trình Tiết Kiệm Pin)</h2>
<p>Battery Saver là công cụ đắc lực giúp bạn nhanh chóng cắt giảm lượng điện tiêu thụ khi pin bắt đầu xuống thấp:</p>
<ul>
    <li>Bạn có thể bật nhanh bằng cách nhấn tổ hợp phím <strong>Windows + A</strong> để mở bảng điều khiển <em>Quick Settings</em> (Cài đặt nhanh) và click chọn biểu tượng <strong>Battery saver</strong>.</li>
    <li>Hoặc bạn có thể thiết lập cho tính năng này tự động kích hoạt khi pin giảm xuống một mức nhất định (ví dụ 20%) trong mục <strong>Settings > System > Power & battery > Battery saver</strong>.</li>
</ul>

<h2>3. Giảm Độ Sáng Màn Hình Và Tận Dụng Chế Độ Dark Mode</h2>
<p>Màn hình luôn là bộ phận tiêu thụ nhiều năng lượng nhất trên laptop. Hãy áp dụng hai mẹo nhỏ sau để giảm lượng điện tiêu thụ của màn hình:</p>
<h3>Giảm độ sáng màn hình thủ công</h3>
<p>Hãy giữ độ sáng màn hình ở mức vừa phải (khoảng 40% - 60%) khi làm việc trong phòng. Bạn có thể điều chỉnh nhanh bằng thanh trượt độ sáng trong Quick Settings (Windows + A) hoặc phím tắt trên bàn phím laptop Dell.</p>
<h3>Bật chế độ giao diện tối (Dark Mode)</h3>
<p>Nếu chiếc laptop Dell của bạn sở hữu màn hình OLED (như trên các dòng Dell XPS hay Precision cao cấp), việc sử dụng Dark Mode sẽ giúp tiết kiệm pin đáng kể vì các điểm ảnh màu đen sẽ hoàn toàn không tiêu thụ điện. Để bật, truy cập <strong>Settings > Personalization > Colors</strong> và chọn <strong>Dark</strong> trong mục <em>Choose your mode</em>.</p>

<h2>4. Thiết Lập Thời Gian Chờ Tắt Màn Hình Ngắn Hơn</h2>
<p>Để tránh lãng phí năng lượng khi bạn tạm thời rời khỏi máy tính, hãy rút ngắn thời gian chờ tắt màn hình và đưa máy vào chế độ ngủ (Sleep):</p>
<ul>
    <li>Truy cập vào <strong>Settings > System > Power & battery</strong>.</li>
    <li>Nhấp chọn mục <strong>Screen and sleep</strong>.</li>
    <li>Điều chỉnh thời gian tại mục <em>On battery power, turn off my screen after</em> (Khi dùng pin, tắt màn hình sau) và <em>On battery power, put my device to sleep after</em> (Khi dùng pin, đưa máy vào chế độ ngủ sau) xuống mức ngắn, khuyên dùng là <strong>2 phút</strong> cho màn hình và <strong>5 phút</strong> cho chế độ ngủ.</li>
</ul>

<h2>5. Giới Hạn Sạc Pin Chống Chai Với Phần Mềm Dell Power Manager</h2>
<p>Một trong những thủ thuật "vàng" dành riêng cho người dùng laptop Dell để kéo dài tuổi thọ vật lý của pin là thiết lập giới hạn sạc tối đa:</p>
<p>Nếu bạn thường xuyên cắm sạc laptop liên tục tại bàn làm việc, việc sạc đầy 100% liên tục sẽ khiến pin nhanh bị chai. Bạn hãy mở ứng dụng <strong>Dell Power Manager</strong> (hoặc thiết lập trực tiếp trong BIOS của Dell) và chọn chế độ sạc <strong>Custom</strong>. Thiết lập giới hạn bắt đầu sạc khi pin dưới 50% và dừng sạc khi pin đạt <strong>80% hoặc 90%</strong>. Điều này giúp giảm áp lực điện áp lên pin, kéo dài tuổi thọ của pin lên gấp 2 lần.</p>

<h2>6. Quản Lý Các Ứng Dụng Chạy Ngầm Và Thiết Bị Ngoại Vi</h2>
<p>Các phần mềm chạy ngầm không sử dụng và các thiết bị ngoại vi kết nối liên tục cũng là nguyên nhân âm thầm rút cạn pin của bạn:</p>
<ul>
    <li><strong>Tắt ứng dụng chạy ngầm không cần thiết:</strong> Truy cập <strong>Settings > Apps > Installed apps</strong>. Với các ứng dụng không cần thiết chạy ngầm, hãy nhấp vào dấu 3 chấm, chọn <em>Advanced options</em> và chỉnh mục <em>Background apps permissions</em> thành <strong>Never</strong>.</li>
    <li><strong>Rút các thiết bị ngoại vi:</strong> Hãy rút chuột USB, USB Flash, ổ cứng di động ra khỏi máy khi không dùng đến, vì laptop vẫn phải cấp nguồn để duy trì hoạt động cho các thiết bị này.</li>
    <li><strong>Tắt Wi-Fi/Bluetooth khi không sử dụng:</strong> Nếu bạn đang làm việc ngoại tuyến (offline) như soạn thảo văn bản, đọc tài liệu, hãy bật chế độ máy bay hoặc tắt Wi-Fi, Bluetooth để tiết kiệm pin.</li>
</ul>

<h2>Lời Kết</h2>
<p>Bằng việc áp dụng đồng bộ các thủ thuật trên, bạn không chỉ kéo dài thêm từ 1 - 2 tiếng sử dụng pin mỗi ngày mà còn giúp quả pin chiếc laptop Dell của mình luôn khỏe mạnh, tránh tình trạng chai pin nhanh chóng. Hãy thực hiện ngay để trải nghiệm sự khác biệt nhé!</p>""",
        "meta": {
            "_rank_math_title": "5+ Cách Tối Ưu Pin Laptop Dell Chạy Windows 11 | Dell Store",
            "_rank_math_description": "Hướng dẫn chi tiết cách tối ưu pin laptop Dell chạy Windows 11 hiệu quả nhất. Mẹo tiết kiệm pin, quản lý năng lượng hệ thống và bảo vệ tuổi thọ pin tránh chai.",
            "_rank_math_focus_keyword": "tối ưu pin laptop dell, tiết kiệm pin laptop dell",
            "_ds_source_url": "https://funix.edu.vn/tin-tuc/thu-thuat-toi-uu-pin-laptop-dell-windows-11/",
            "_ds_source_name": "FUNiX",
            "_ds_author": "Dell Store AI"
        }
    }
]

php_bin = "/Applications/XAMPP/xamppfiles/bin/php"
wp_cli = "wp-cli.phar"

for i, art in enumerate(articles, 1):
    print(f"=== Publishing Article {i}: {art['title']} ===")
    
    # 1. Create post
    cmd_create = [
        php_bin, wp_cli, "post", "create",
        f"--post_title={art['title']}",
        f"--post_content={art['content']}",
        "--post_status=publish",
        f"--post_name={art['slug']}",
        f"--post_category={art['category']}",
        "--porcelain"
    ]
    
    try:
        res = subprocess.run(cmd_create, capture_output=True, text=True, check=True)
        post_id = res.stdout.strip()
        print(f"Success: Created post ID {post_id}")
    except subprocess.CalledProcessError as e:
        print(f"Error creating post: {e.stderr}")
        continue
        
    # 2. Add metadata
    for key, value in art['meta'].items():
        cmd_meta = [
            php_bin, wp_cli, "post", "meta", "set",
            post_id, key, value
        ]
        try:
            subprocess.run(cmd_meta, capture_output=True, text=True, check=True)
            print(f"  Set meta '{key}' successfully.")
        except subprocess.CalledProcessError as e:
            print(f"  Error setting meta '{key}': {e.stderr}")
            
    # Output links
    local_link = f"http://localhost/Dellstore/{art['slug']}/"
    prod_link = f"https://cms.dellstorevn.vn/{art['slug']}/"
    print(f"Local URL: {local_link}")
    print(f"Production URL: {prod_link}")
    print("-" * 50)
