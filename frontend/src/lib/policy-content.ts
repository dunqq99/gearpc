// Nội dung các trang chính sách / hướng dẫn (render bởi PolicyPage)

export interface PolicySection {
  heading: string;
  paras?: string[];
  bullets?: string[];
  table?: [string, string][];
}

export interface PolicyDoc {
  slug: string;
  group: "chinh-sach" | "huong-dan";
  title: string;
  short: string; // mô tả meta + sidebar
  sections: PolicySection[];
}

export const POLICY_DOCS: PolicyDoc[] = [
  {
    slug: "bao-hanh",
    group: "chinh-sach",
    title: "Chính sách bảo hành",
    short: "Bảo hành chính hãng DÉLLSTORE 12–36 tháng, hỗ trợ tận nơi",
    sections: [
      {
        heading: "Thời gian bảo hành",
        table: [
          ["Laptop (Inspiron, Vostro)", "12 tháng chính hãng"],
          ["Laptop XPS, Dòng doanh nhân, Máy trạm", "12–36 tháng ProSupport theo model"],
          ["PC (OptiPlex, Máy trạm)", "36 tháng chính hãng tận nơi"],
          ["Màn hình", "36 tháng, 1 đổi 1 lỗi điểm ảnh theo tiêu chuẩn DÉLLSTORE"],
          ["Phụ kiện", "12 tháng"],
        ],
      },
      {
        heading: "Điều kiện bảo hành",
        bullets: [
          "Sản phẩm còn trong thời hạn bảo hành, tem/serial nguyên vẹn.",
          "Lỗi được xác định do nhà sản xuất (lỗi phần cứng, linh kiện).",
          "Không áp dụng với hư hỏng do rơi vỡ, vào nước, cháy nổ, tự ý tháo lắp, hoặc sử dụng sai hướng dẫn.",
        ],
      },
      {
        heading: "Quy trình bảo hành",
        bullets: [
          "Bước 1: Liên hệ hotline 1900.6789 hoặc mang sản phẩm đến cửa hàng.",
          "Bước 2: Kỹ thuật viên kiểm tra và xác nhận tình trạng lỗi.",
          "Bước 3: Với sản phẩm hỗ trợ bảo hành tận nơi (OptiPlex, Dòng doanh nhân, ProSupport), DÉLLSTORE cử kỹ thuật đến địa chỉ của bạn trong 1–3 ngày làm việc.",
          "Bước 4: Nhận lại sản phẩm đã xử lý kèm phiếu bảo hành cập nhật.",
        ],
      },
      {
        heading: "Lưu ý",
        paras: [
          "Serial number của máy được kích hoạt bảo hành điện tử với DÉLLSTORE Việt Nam ngay khi xuất kho — bạn có thể tự tra cứu trên trang hỗ trợ của DÉLLSTORE bằng Service Tag.",
        ],
      },
    ],
  },
  {
    slug: "doi-tra",
    group: "chinh-sach",
    title: "Chính sách đổi trả",
    short: "Đổi mới trong 7 ngày nếu lỗi nhà sản xuất",
    sections: [
      {
        heading: "Đổi mới trong 7 ngày",
        paras: [
          "Trong vòng 7 ngày kể từ ngày nhận hàng, nếu sản phẩm phát sinh lỗi phần cứng do nhà sản xuất, DÉLLSTORE đổi ngay sản phẩm mới cùng model (hoặc model tương đương nếu hết hàng).",
        ],
      },
      {
        heading: "Điều kiện đổi trả",
        bullets: [
          "Sản phẩm còn đầy đủ hộp, phụ kiện, quà tặng kèm theo (nếu có).",
          "Không trầy xước, móp méo, vào nước; tem niêm phong nguyên vẹn.",
          "Có hóa đơn mua hàng tại DÉLLSTORE.",
        ],
      },
      {
        heading: "Trường hợp không muốn tiếp tục sử dụng",
        bullets: [
          "Trong 7 ngày đầu: hoàn trả với phí 10% giá trị sản phẩm (sản phẩm không lỗi).",
          "Từ ngày thứ 8 đến 30: thu lại theo thỏa thuận dựa trên tình trạng máy.",
          "Sản phẩm đã kích hoạt Windows/Office bản quyền không hoàn được phần mềm.",
        ],
      },
      {
        heading: "Cách yêu cầu đổi trả",
        paras: [
          "Gọi hotline 1900.6789 hoặc email support@dellstorevn.vn kèm số đơn hàng và video/ảnh tình trạng lỗi. Chúng tôi phản hồi trong tối đa 24 giờ làm việc.",
        ],
      },
    ],
  },
  {
    slug: "van-chuyen",
    group: "chinh-sach",
    title: "Chính sách vận chuyển",
    short: "Giao toàn quốc, miễn phí đơn từ 5 triệu",
    sections: [
      {
        heading: "Phí vận chuyển",
        table: [
          ["Đơn hàng từ 5.000.000₫", "Miễn phí toàn quốc"],
          ["Đơn dưới 5.000.000₫ — nội thành TP.HCM / Hà Nội", "30.000₫"],
          ["Đơn dưới 5.000.000₫ — tỉnh thành khác", "Theo biểu phí đơn vị vận chuyển (40.000–80.000₫)"],
        ],
      },
      {
        heading: "Thời gian giao hàng",
        table: [
          ["Nội thành TP.HCM", "Trong ngày hoặc hôm sau"],
          ["Hà Nội, Đà Nẵng, Cần Thơ", "1–2 ngày làm việc"],
          ["Tỉnh thành khác", "2–4 ngày làm việc"],
        ],
      },
      {
        heading: "Kiểm tra hàng khi nhận",
        bullets: [
          "Bạn được đồng kiểm với shipper: mở hộp, kiểm tra ngoại quan máy trước khi thanh toán COD.",
          "Nếu hộp móp méo hoặc có dấu hiệu can thiệp, vui lòng từ chối nhận và báo ngay hotline.",
          "Đơn giá trị cao được đóng thùng gỗ/xốp chống sốc và mua bảo hiểm hàng hóa.",
        ],
      },
    ],
  },
  {
    slug: "bao-mat",
    group: "chinh-sach",
    title: "Chính sách bảo mật",
    short: "Cam kết bảo vệ thông tin cá nhân khách hàng",
    sections: [
      {
        heading: "Thông tin chúng tôi thu thập",
        bullets: [
          "Họ tên, số điện thoại, email, địa chỉ giao hàng — khi bạn đặt hàng.",
          "Lịch sử đơn hàng và yêu cầu bảo hành — để phục vụ hậu mãi.",
        ],
      },
      {
        heading: "Mục đích sử dụng",
        bullets: [
          "Xử lý đơn hàng, giao nhận và xuất hóa đơn.",
          "Kích hoạt bảo hành điện tử với DÉLLSTORE Việt Nam.",
          "Thông báo khuyến mãi (chỉ khi bạn đồng ý nhận tin).",
        ],
      },
      {
        heading: "Cam kết của DÉLLSTORE",
        bullets: [
          "Không bán, trao đổi hay chia sẻ thông tin khách hàng cho bên thứ ba ngoài đối tác vận chuyển và DÉLLSTORE Việt Nam (phục vụ giao hàng, bảo hành).",
          "Dữ liệu được lưu trữ trên hệ thống có mã hóa và phân quyền truy cập.",
          "Bạn có quyền yêu cầu xem, sửa hoặc xóa thông tin cá nhân bất kỳ lúc nào qua email support@dellstorevn.vn.",
        ],
      },
    ],
  },
  {
    slug: "tra-gop",
    group: "huong-dan",
    title: "Hướng dẫn mua hàng trả góp",
    short: "Trả góp 0% qua thẻ tín dụng, duyệt nhanh 15 phút",
    sections: [
      {
        heading: "Hình thức trả góp",
        table: [
          ["Qua thẻ tín dụng", "0% lãi suất, kỳ hạn 3–12 tháng, hầu hết ngân hàng lớn"],
          ["Qua công ty tài chính", "Duyệt hồ sơ 15–30 phút, chỉ cần CCCD, trả trước từ 20%"],
        ],
      },
      {
        heading: "Điều kiện",
        bullets: [
          "Đơn hàng từ 3.000.000₫ trở lên.",
          "Thẻ tín dụng: thẻ do ngân hàng phát hành còn hạn mức đủ giá trị đơn.",
          "Công ty tài chính: công dân Việt Nam từ 20 tuổi, có CCCD gắn chip.",
        ],
      },
      {
        heading: "Các bước thực hiện",
        bullets: [
          "Bước 1: Chọn sản phẩm và liên hệ hotline 1900.6789 (hoặc để lại ghi chú \"trả góp\" khi đặt hàng).",
          "Bước 2: Nhân viên tư vấn kỳ hạn và khoản trả hàng tháng phù hợp.",
          "Bước 3: Cung cấp hồ sơ (ảnh CCCD + thẻ tín dụng nếu có) — duyệt trong 15–30 phút.",
          "Bước 4: Nhận máy ngay sau khi hồ sơ được duyệt.",
        ],
      },
      {
        heading: "Ví dụ khoản trả hàng tháng",
        table: [
          ["Laptop 20.000.000₫ — kỳ hạn 6 tháng", "≈ 3.334.000₫/tháng, 0% lãi"],
          ["Laptop 20.000.000₫ — kỳ hạn 12 tháng", "≈ 1.667.000₫/tháng, 0% lãi"],
        ],
      },
    ],
  },
  {
    slug: "thanh-toan",
    group: "huong-dan",
    title: "Hướng dẫn thanh toán",
    short: "COD, chuyển khoản, quẹt thẻ — linh hoạt và an toàn",
    sections: [
      {
        heading: "Các hình thức thanh toán",
        table: [
          ["COD — thanh toán khi nhận hàng", "Kiểm tra máy xong mới trả tiền, áp dụng toàn quốc"],
          ["Chuyển khoản ngân hàng", "Thông tin tài khoản gửi kèm email xác nhận đơn"],
          ["Thẻ ATM / Visa / Mastercard", "Quẹt thẻ tại cửa hàng, không phụ phí"],
        ],
      },
      {
        heading: "Thông tin chuyển khoản",
        paras: [
          "Ngân hàng Vietcombank — Chi nhánh TP.HCM",
          "Số tài khoản: 0071 000 xxxxxx — Chủ tài khoản: CÔNG TY TNHH DÉLLSTORE",
          "Nội dung chuyển khoản: [Số đơn hàng] + [Số điện thoại], ví dụ: DH307 0901234567",
        ],
      },
      {
        heading: "Lưu ý an toàn",
        bullets: [
          "DÉLLSTORE chỉ dùng duy nhất số tài khoản công bố trên website và email xác nhận đơn — không thanh toán vào tài khoản cá nhân khác.",
          "Đơn chuyển khoản được xử lý ngay khi tiền báo có (thường 5–15 phút).",
          "Hóa đơn VAT xuất theo thông tin bạn cung cấp khi đặt hàng, gửi qua email trong 24 giờ.",
        ],
      },
    ],
  },
];

export function getPolicyDoc(group: string, slug: string): PolicyDoc | undefined {
  return POLICY_DOCS.find((d) => d.group === group && d.slug === slug);
}

export function policyHref(d: PolicyDoc): string {
  return `/${d.group}/${d.slug}`;
}
