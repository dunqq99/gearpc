import Link from "next/link";

const HOTLINE = "1900.6789";

/* ─── USP: cam kết dịch vụ ─── */
const USPS = [
  {
    icon: (
      <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" strokeLinejoin="round">
        <path d="M3 7h11v8H3zM14 10h4l3 3v2h-7z" /><circle cx="7" cy="17" r="1.8" /><circle cx="17" cy="17" r="1.8" />
      </svg>
    ),
    title: "Giao hàng toàn quốc",
    desc: "Miễn phí đơn từ 5 triệu",
    href: "/chinh-sach/van-chuyen",
  },
  {
    icon: (
      <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" strokeLinejoin="round">
        <path d="M12 3l7 3v5c0 5-3.5 8-7 10-3.5-2-7-5-7-10V6l7-3Z" /><path d="m9 12 2 2 4-4" />
      </svg>
    ),
    title: "Bảo hành chính hãng",
    desc: "12–36 tháng theo hãng",
    href: "/chinh-sach/bao-hanh",
  },
  {
    icon: (
      <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" strokeLinejoin="round">
        <path d="M3 12a9 9 0 1 0 3-6.7" /><path d="M3 4v5h5" /><path d="M12 8v4l3 2" />
      </svg>
    ),
    title: "Đổi mới trong 7 ngày",
    desc: "Lỗi nhà sản xuất đổi ngay",
    href: "/chinh-sach/doi-tra",
  },
  {
    icon: (
      <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" strokeLinejoin="round">
        <path d="M5 4h4l1.5 4L8 10a12 12 0 0 0 6 6l2-2.5L20 15v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z" />
      </svg>
    ),
    title: "Hỗ trợ 8:00–21:00",
    desc: `Hotline ${HOTLINE}`,
    href: "/tra-cuu-don-hang",
  },
];

const CATEGORY_LINKS = [
  { label: "Laptop", slug: "laptop-dell" },
  { label: "PC", slug: "pc-dell" },
  { label: "Màn hình", slug: "man-hinh-dell" },
  { label: "Phụ kiện", slug: "phu-kien-dell" },
  { label: "Laptop XPS cao cấp", slug: "xps" },
  { label: "Laptop Gaming G-Series", slug: "g-series" },
];

const POLICY_LINKS = [
  { label: "Chính sách bảo hành", href: "/chinh-sach/bao-hanh" },
  { label: "Chính sách đổi trả", href: "/chinh-sach/doi-tra" },
  { label: "Chính sách vận chuyển", href: "/chinh-sach/van-chuyen" },
  { label: "Chính sách bảo mật", href: "/chinh-sach/bao-mat" },
  { label: "Hướng dẫn mua hàng trả góp", href: "/huong-dan/tra-gop" },
  { label: "Hướng dẫn thanh toán", href: "/huong-dan/thanh-toan" },
  { label: "Tra cứu đơn hàng", href: "/tra-cuu-don-hang" },
  { label: "Tin công nghệ & thủ thuật", href: "/tin-tuc" },
];

export default function Footer() {
  return (
    <footer className="mt-12">
      {/* ══ Dải cam kết dịch vụ — link tới trang chính sách tương ứng ══ */}
      <div className="border-y border-gray-200 bg-white">
        <div className="mx-auto grid max-w-7xl grid-cols-2 gap-x-4 gap-y-5 px-4 py-5 lg:grid-cols-4">
          {USPS.map((u) => (
            <Link key={u.title} href={u.href} className="group flex items-center gap-3">
              <span className="shrink-0 text-dell">{u.icon}</span>
              <span>
                <span className="block text-[13px] font-bold text-gray-800 group-hover:text-dell sm:text-sm">
                  {u.title}
                </span>
                <span className="block text-xs text-gray-500">{u.desc}</span>
              </span>
            </Link>
          ))}
        </div>
      </div>

      {/* ══ Footer chính ══
           Mobile: 2 cột (Danh mục ‖ Chính sách), thương hiệu & kết nối full hàng
           Desktop: 4 cột */}
      <div className="bg-dell-deep text-blue-100">
        <div className="mx-auto grid max-w-7xl grid-cols-2 gap-x-4 gap-y-7 px-4 py-8 lg:grid-cols-[1.4fr_1fr_1fr_1.2fr] lg:gap-x-8 lg:py-10">

          {/* Cột 1: thương hiệu + liên hệ — full hàng trên mobile */}
          <div className="col-span-2 lg:col-span-1">
            <Link href="/" className="text-2xl font-extrabold tracking-tight text-white">
              GEAR<span className="text-accent">PC</span>
            </Link>
            <p className="mt-3 text-sm leading-relaxed">
              Hệ thống bán lẻ laptop, PC, màn hình và phụ kiện chính hãng.
              Cam kết giá tốt, bảo hành uy tín, giao hàng toàn quốc.
            </p>
            <ul className="mt-4 space-y-2 text-sm">
              <li className="flex gap-2">
                <span>📍</span> 123 Lê Lợi, Quận 1, TP. Hồ Chí Minh
              </li>
              <li className="flex gap-2">
                <span>✉️</span> support@dellstorevn.vn
              </li>
              <li className="flex gap-2">
                <span>📞</span>
                <a href={`tel:${HOTLINE.replace(/\./g, "")}`} className="font-bold text-accent">
                  {HOTLINE}
                </a>
                <span className="text-blue-300">(8:00–21:00)</span>
              </li>
            </ul>
          </div>

          {/* Cột 2: danh mục */}
          <div>
            <h4 className="mb-3 text-sm font-bold uppercase tracking-wide text-white">
              Danh mục
            </h4>
            <ul className="space-y-2 text-sm">
              {CATEGORY_LINKS.map((c) => (
                <li key={c.slug}>
                  <Link href={`/danh-muc/${c.slug}`} className="transition hover:text-white hover:underline">
                    {c.label}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          {/* Cột 3: chính sách */}
          <div>
            <h4 className="mb-3 text-sm font-bold uppercase tracking-wide text-white">
              Chính sách
            </h4>
            <ul className="space-y-2 text-sm">
              {POLICY_LINKS.map((p) => (
                <li key={p.href}>
                  <Link href={p.href} className="transition hover:text-white hover:underline">
                    {p.label}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          {/* Cột 4: kết nối + thanh toán — full hàng trên mobile, 2 khối cạnh nhau */}
          <div className="col-span-2 grid grid-cols-2 gap-x-4 lg:col-span-1 lg:block">
            <div>
            <h4 className="mb-3 text-sm font-bold uppercase tracking-wide text-white">
              Kết nối
            </h4>
            <div className="flex flex-wrap gap-2.5">
              {/* Facebook */}
              <a href="#" aria-label="Facebook"
                 className="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 transition hover:bg-white/25">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M13.5 21v-7h2.4l.4-3h-2.8V9.1c0-.9.2-1.5 1.5-1.5h1.4V4.9c-.3 0-1.1-.1-2.1-.1-2.1 0-3.6 1.3-3.6 3.7V11H8.3v3h2.4v7h2.8Z" />
                </svg>
              </a>
              {/* YouTube */}
              <a href="#" aria-label="YouTube"
                 className="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 transition hover:bg-white/25">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.8 1.8c1.6.4 7.8.4 7.8.4s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8ZM10 15.2V8.8L15.5 12 10 15.2Z" />
                </svg>
              </a>
              {/* TikTok */}
              <a href="#" aria-label="TikTok"
                 className="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 transition hover:bg-white/25">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M16.6 3c.4 2.1 1.8 3.5 3.9 3.7v3c-1.5 0-2.8-.5-3.9-1.3v5.7a5.6 5.6 0 1 1-5.6-5.6c.3 0 .6 0 .9.1v3.1a2.6 2.6 0 1 0 1.8 2.4V3h2.9Z" />
                </svg>
              </a>
              {/* Zalo */}
              <a href="#" aria-label="Zalo"
                 className="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-[10px] font-extrabold transition hover:bg-white/25">
                Zalo
              </a>
            </div>
            </div>

            <div>
              <h4 className="mb-3 text-sm font-bold uppercase tracking-wide text-white lg:mt-6">
                Thanh toán
              </h4>
              <div className="flex flex-wrap gap-2">
                {["COD", "Chuyển khoản", "VISA", "Trả góp 0%"].map((m) => (
                  <span key={m}
                        className="rounded border border-white/20 bg-white/5 px-2.5 py-1 text-xs font-semibold">
                    {m}
                  </span>
                ))}
              </div>
            </div>
          </div>
        </div>

        {/* Bottom bar */}
        <div className="border-t border-white/10">
          <div className="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 py-4 text-center text-xs text-blue-300 sm:flex-row sm:text-left">
            <span suppressHydrationWarning>© {new Date().getFullYear()} DÉLLSTORE. All rights reserved.</span>
            <span>DÉLLSTORE là đại lý bán lẻ máy tính và phụ kiện độc lập.</span>
          </div>
        </div>
      </div>
    </footer>
  );
}
