"use client";
import Link from "next/link";
import { useRouter } from "next/navigation";
import { useEffect, useState } from "react";
import { useCart } from "./CartProvider";
import { useAuth } from "@/lib/auth-context";
/* ─── Menu data (khớp danh mục WooCommerce) ─── */
const NAV: { label: string; slug: string; children?: { label: string; slug: string }[] }[] = [
  {
    label: "Laptop",
    slug: "laptop-dell",
    children: [
      { label: "Inspiron", slug: "inspiron" },
      { label: "XPS", slug: "xps" },
      { label: "Vostro", slug: "vostro" },
      { label: "Dòng doanh nhân", slug: "latitude" },
      { label: "Máy trạm", slug: "precision" },
      { label: "Gaming G-Series", slug: "g-series" },
    ],
  },
  { label: "PC", slug: "pc-dell" },
  { label: "Màn hình", slug: "man-hinh-dell" },
  {
    label: "Phụ kiện",
    slug: "phu-kien-dell",
    children: [
      { label: "Chuột", slug: "chuot" },
      { label: "Bàn phím", slug: "ban-phim" },
    ],
  },
];

const HOTLINE = "1900.6789";

/* ─── Icons (stroke, 1.8px, kế thừa màu) ─── */
function Icon({ name, size = 22 }: { name: string; size?: number }) {
  const p = {
    width: size,
    height: size,
    viewBox: "0 0 24 24",
    fill: "none",
    stroke: "currentColor",
    strokeWidth: 1.8,
    strokeLinecap: "round" as const,
    strokeLinejoin: "round" as const,
  };
  switch (name) {
    case "menu":
      return <svg {...p}><path d="M4 6h16M4 12h16M4 18h16" /></svg>;
    case "close":
      return <svg {...p}><path d="M6 6l12 12M18 6L6 18" /></svg>;
    case "search":
      return <svg {...p}><circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" /></svg>;
    case "cart":
      return (
        <svg {...p}>
          <circle cx="9" cy="20" r="1.5" /><circle cx="17" cy="20" r="1.5" />
          <path d="M3 4h2l2.5 12h10L20 8H6" />
        </svg>
      );
    case "phone":
      return (
        <svg {...p}>
          <path d="M5 4h4l1.5 4L8 10a12 12 0 0 0 6 6l2-2.5L20 15v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z" />
        </svg>
      );
    case "box":
      return (
        <svg {...p}>
          <path d="M12 3 4 7v10l8 4 8-4V7l-8-4ZM4 7l8 4m0 0 8-4m-8 4v10" />
        </svg>
      );
    case "chevron":
      return <svg {...p}><path d="m9 6 6 6-6 6" /></svg>;
    default:
      return null;
  }
}

/* ─── Search form dùng chung ─── */
function SearchForm({ onDone }: { onDone?: () => void }) {
  const router = useRouter();
  const [q, setQ] = useState("");

  function onSearch(e: React.FormEvent) {
    e.preventDefault();
    if (!q.trim()) return;
    router.push(`/tim-kiem?q=${encodeURIComponent(q.trim())}`);
    onDone?.();
  }

  return (
    <form onSubmit={onSearch} className="flex w-full overflow-hidden rounded-full bg-white">
      <input
        value={q}
        onChange={(e) => setQ(e.target.value)}
        placeholder="Bạn cần tìm laptop, màn hình gì?"
        className="min-w-0 flex-1 bg-transparent px-4 py-2.5 text-sm text-gray-900 placeholder:text-gray-400 outline-none"
      />
      <button
        type="submit"
        aria-label="Tìm kiếm"
        className="flex items-center px-4 text-dell transition hover:text-dell-dark"
      >
        <Icon name="search" size={20} />
      </button>
    </form>
  );
}

export default function Header() {
  const { cart } = useCart();
  const { user, logout, isLoading } = useAuth();
  const [open, setOpen] = useState(false);       // drawer mobile
  const [expanded, setExpanded] = useState(""); // danh mục con đang mở trong drawer
  const count = cart?.items_count ?? 0;
  const [unreadNotifs, setUnreadNotifs] = useState(0);

  // Khóa scroll body khi drawer mở
  useEffect(() => {
    document.body.style.overflow = open ? "hidden" : "";
    return () => { document.body.style.overflow = ""; };
  }, [open]);

  // Theo dõi thông báo chưa đọc
  useEffect(() => {
    if (!user) {
      setUnreadNotifs(0);
      return;
    }

    const fetchNotifs = () => {
      fetch(`https://cms.1tool.vn/wp-json/ds/v1/notifications?user_id=${user.id}`)
        .then((res) => res.json())
        .then((data) => {
          if (Array.isArray(data)) {
            setUnreadNotifs(data.filter((n: any) => !n.read).length);
          }
        })
        .catch(() => {});
    };

    fetchNotifs();

    window.addEventListener("notifications_updated", fetchNotifs);
    return () => window.removeEventListener("notifications_updated", fetchNotifs);
  }, [user]);

  return (
    <header className="sticky top-0 z-50 shadow-md">
      {/* ══ Top bar — ẩn trên mobile ══ */}
      <div className="hidden bg-dell-deep text-xs text-blue-100 md:block">
        <div className="mx-auto flex max-w-7xl items-center justify-between px-4 py-1.5">
          <span>🚚 Miễn phí vận chuyển cho đơn từ 5 triệu</span>
          <div className="flex items-center gap-5">
            <Link href="/tra-cuu-don-hang" className="flex items-center gap-1.5 transition hover:text-white">
              <Icon name="box" size={14} /> Tra cứu đơn hàng
            </Link>
            <a href={`tel:${HOTLINE.replace(/\./g, "")}`} className="flex items-center gap-1.5 font-semibold text-white">
              <Icon name="phone" size={14} /> {HOTLINE}
            </a>
          </div>
        </div>
      </div>

      {/* ══ Main bar ══ */}
      <div className="bg-dell">
        <div className="mx-auto max-w-7xl px-3 sm:px-4">
          <div className="flex h-14 items-center gap-2 sm:gap-4 lg:h-16">
            {/* Hamburger — chỉ mobile/tablet */}
            <button
              onClick={() => setOpen(true)}
              aria-label="Mở menu"
              className="-ml-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-white transition hover:bg-white/15 lg:hidden"
            >
              <Icon name="menu" />
            </button>

            {/* Logo */}
            <Link href="/" className="flex items-center gap-1.5 shrink-0 group">
              <div className="flex items-center text-white font-extrabold tracking-tighter text-[26px] sm:text-[32px] uppercase">
                <span>D</span>
                <div className="relative inline-flex items-center mx-[1px] transform -rotate-12 origin-bottom">
                  <span className="relative z-10">E</span>
                  {/* Apple leaf accent */}
                  <svg
                    viewBox="0 0 24 24"
                    className="absolute -top-[0.25em] -right-[0.1em] w-[0.45em] h-[0.45em] fill-current text-white transition-colors group-hover:text-sky-300"
                  >
                    <path d="M24 0C24 12 12 24 0 24C0 12 12 0 24 0Z" />
                  </svg>
                </div>
                <span>LL</span>
              </div>
              <span className="text-xl font-extrabold tracking-tight text-white/90 sm:text-2xl mt-0.5">STORE</span>
            </Link>

            {/* Search — desktop */}
            <div className="mx-auto hidden max-w-xl flex-1 lg:block">
              <SearchForm />
            </div>

            {/* Hotline — desktop rộng */}
            <a
              href={`tel:${HOTLINE.replace(/\./g, "")}`}
              className="hidden items-center gap-2 text-white xl:flex"
            >
              <span className="flex h-9 w-9 items-center justify-center rounded-full bg-white/15">
                <Icon name="phone" size={18} />
              </span>
              <span className="leading-tight">
                <span className="block text-[11px] text-blue-100">Tư vấn mua hàng</span>
                <span className="block text-sm font-bold">{HOTLINE}</span>
              </span>
            </a>

            <div className="flex-1 lg:hidden" />

            {/* User Auth — TẠM ẨN đăng nhập/đăng ký để xử lý khiếu nại. Chỉ hiện cho user đã đăng nhập */}
            {!isLoading && user && (
              <div className="hidden items-center gap-2 lg:flex">
                <div className="relative group">
                  <button className="relative flex h-10 items-center gap-2 rounded-lg px-2 text-white transition hover:bg-white/15">
                    {user.avatarUrl ? (
                      <img
                        src={user.avatarUrl.replace(/https:\/\/cms\.1tool\.vn/g, '')}
                        alt={user.displayName || user.username}
                        className="h-6 w-6 rounded-full object-cover border border-white/20"
                      />
                    ) : (
                      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    )}
                    <span className="text-sm font-medium">{user.displayName || user.username}</span>
                    {unreadNotifs > 0 && (
                      <span className="absolute -top-0.5 -right-0.5 flex h-2.5 w-2.5 rounded-full bg-accent animate-pulse border border-dell" />
                    )}
                  </button>
                  <div className="invisible absolute right-0 top-full z-50 mt-1 min-w-[160px] rounded-xl border border-gray-100 bg-white opacity-0 shadow-lg transition-all group-hover:visible group-hover:opacity-100 p-1.5">
                    <Link href="/trang-ca-nhan" className="flex items-center justify-between rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 font-medium">
                      <span>Trang cá nhân</span>
                      {unreadNotifs > 0 && (
                        <span className="rounded-full bg-sale px-1.5 py-0.5 text-[10px] font-extrabold text-white">
                          {unreadNotifs}
                        </span>
                      )}
                    </Link>
                    <Link href="/diendan" className="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 font-medium">Diễn đàn</Link>
                    <div className="my-1 border-t border-gray-100" />
                    <button onClick={logout} className="block w-full rounded-lg px-3 py-2 text-left text-sm text-red-600 hover:bg-gray-50 font-bold">Đăng xuất</button>
                  </div>
                </div>
              </div>
            )}

            {/* Giỏ hàng */}
            <Link
              href="/gio-hang"
              aria-label="Giỏ hàng"
              className="relative flex h-10 shrink-0 items-center gap-2 rounded-lg px-2 text-white transition hover:bg-white/15 sm:px-3"
            >
              <span className="relative">
                <Icon name="cart" />
                {count > 0 && (
                  <span className="absolute -right-2 -top-1.5 flex h-[18px] min-w-[18px] items-center justify-center rounded-full bg-sale px-1 text-[11px] font-bold leading-none">
                    {count > 99 ? "99+" : count}
                  </span>
                )}
              </span>
              <span className="hidden text-sm font-medium md:block">Giỏ hàng</span>
            </Link>
          </div>

          {/* Search — mobile/tablet: hàng riêng, luôn hiện */}
          <div className="pb-3 lg:hidden">
            <SearchForm />
          </div>
        </div>
      </div>

      {/* ══ Nav desktop với dropdown ══ */}
      <nav className="hidden border-b border-gray-200 bg-white lg:block">
        <div className="mx-auto flex max-w-7xl px-4">
          {NAV.map((item) => (
            <div key={item.slug} className="group relative">
              <Link
                href={`/danh-muc/${item.slug}`}
                className="flex items-center gap-1 px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-dell-light hover:text-dell"
              >
                {item.label}
                {item.children && (
                  <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" className="mt-0.5 rotate-90">
                    <path d="m9 6 6 6-6 6" />
                  </svg>
                )}
              </Link>
              {item.children && (
                <div className="invisible absolute left-0 top-full z-50 min-w-48 rounded-b-lg border border-t-0 border-gray-200 bg-white opacity-0 shadow-lg transition-all group-hover:visible group-hover:opacity-100">
                  {item.children.map((c) => (
                    <Link
                      key={c.slug}
                      href={`/danh-muc/${c.slug}`}
                      className="block px-4 py-2.5 text-sm text-gray-600 transition hover:bg-dell-light hover:text-dell"
                    >
                      {c.label}
                    </Link>
                  ))}
                </div>
              )}
            </div>
          ))}
          <Link
            href="/tin-tuc"
            className="flex items-center px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-dell-light hover:text-dell"
          >
            Tin tức
          </Link>
          <Link
            href="/diendan"
            className="flex items-center px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-dell-light hover:text-dell"
          >
            Diễn đàn
          </Link>
          <Link
            href="/tim-kiem?q=dell"
            className="ml-auto flex items-center px-4 py-2.5 text-sm font-semibold text-sale"
          >
            🔥 Khuyến mãi
          </Link>
        </div>
      </nav>

      {/* ══ Drawer mobile ══ */}
      {/* Overlay */}
      <div
        onClick={() => setOpen(false)}
        className={`fixed inset-0 z-[60] bg-black/50 transition-opacity lg:hidden ${
          open ? "opacity-100" : "pointer-events-none opacity-0"
        }`}
      />
      {/* Panel */}
      <aside
        className={`fixed left-0 top-0 z-[70] flex h-full w-[300px] max-w-[85vw] flex-col bg-white transition-transform duration-300 lg:hidden ${
          open ? "translate-x-0" : "-translate-x-full"
        }`}
      >
        {/* Drawer header */}
        <div className="flex items-center justify-between bg-dell px-4 py-3">
          <span className="text-lg font-extrabold text-white">
            DÉLL<span className="text-accent">STORE</span>
          </span>
          <button
            onClick={() => setOpen(false)}
            aria-label="Đóng menu"
            className="flex h-9 w-9 items-center justify-center rounded-lg text-white hover:bg-white/15"
          >
            <Icon name="close" size={20} />
          </button>
        </div>

        {/* Drawer nav */}
        <nav className="flex-1 overflow-y-auto">
          <p className="px-4 pb-1 pt-4 text-xs font-bold uppercase tracking-wide text-gray-400">
            Danh mục sản phẩm
          </p>
          {NAV.map((item) => (
            <div key={item.slug} className="border-b border-gray-100">
              <div className="flex items-center">
                <Link
                  href={`/danh-muc/${item.slug}`}
                  onClick={() => setOpen(false)}
                  className="flex-1 px-4 py-3 text-[15px] font-medium text-gray-800"
                >
                  {item.label}
                </Link>
                {item.children && (
                  <button
                    onClick={() => setExpanded(expanded === item.slug ? "" : item.slug)}
                    aria-label={`Mở ${item.label}`}
                    className={`flex h-11 w-11 items-center justify-center text-gray-400 transition-transform ${
                      expanded === item.slug ? "rotate-90" : ""
                    }`}
                  >
                    <Icon name="chevron" size={16} />
                  </button>
                )}
              </div>
              {item.children && expanded === item.slug && (
                <div className="bg-gray-50 pb-1">
                  {item.children.map((c) => (
                    <Link
                      key={c.slug}
                      href={`/danh-muc/${c.slug}`}
                      onClick={() => setOpen(false)}
                      className="block py-2.5 pl-8 pr-4 text-sm text-gray-600"
                    >
                      {c.label}
                    </Link>
                  ))}
                </div>
              )}
            </div>
          ))}

          <p className="px-4 pb-1 pt-5 text-xs font-bold uppercase tracking-wide text-gray-400">
            Hỗ trợ
          </p>
          <Link href="/gio-hang" onClick={() => setOpen(false)}
                className="block border-b border-gray-100 px-4 py-3 text-[15px] text-gray-800">
            🛒 Giỏ hàng {count > 0 && <span className="font-bold text-sale">({count})</span>}
          </Link>
          <Link href="/tra-cuu-don-hang" onClick={() => setOpen(false)}
                className="block border-b border-gray-100 px-4 py-3 text-[15px] text-gray-800">
            📦 Tra cứu đơn hàng
          </Link>
          <Link href="/tin-tuc" onClick={() => setOpen(false)}
                className="block border-b border-gray-100 px-4 py-3 text-[15px] text-gray-800">
            📰 Tin công nghệ & thủ thuật
          </Link>
          <Link href="/diendan" onClick={() => setOpen(false)}
                className="block border-b border-gray-100 px-4 py-3 text-[15px] text-gray-800">
            💬 Cộng đồng / Diễn đàn
          </Link>
          {/* TẠM ẨN đăng nhập/đăng ký trên mobile — chỉ hiện cho user đã đăng nhập */}
          {!isLoading && user && (
            <>
              <Link href="/trang-ca-nhan" onClick={() => setOpen(false)} className="block border-b border-gray-100 px-4 py-3 text-[15px] text-gray-800 font-medium flex items-center justify-between">
                <div className="flex items-center gap-2">
                  {user.avatarUrl ? (
                    <img src={user.avatarUrl.replace(/https:\/\/cms\.1tool\.vn/g, '')} alt="avatar" className="h-6 w-6 rounded-full object-cover border border-gray-200" />
                  ) : (
                    <span>👤</span>
                  )}
                  <span>Trang cá nhân</span>
                </div>
                {unreadNotifs > 0 && (
                  <span className="rounded-full bg-sale px-2 py-0.5 text-[10px] font-extrabold text-white">
                    {unreadNotifs}
                  </span>
                )}
              </Link>
              <button onClick={() => { logout(); setOpen(false); }} className="block w-full text-left border-b border-gray-100 px-4 py-3 text-[15px] text-red-600">
                🚪 Đăng xuất ({user.username})
              </button>
            </>
          )}
        </nav>

        {/* Drawer footer: hotline CTA */}
        <a
          href={`tel:${HOTLINE.replace(/\./g, "")}`}
          className="flex items-center justify-center gap-2 bg-accent py-3.5 font-bold text-dell-deep"
        >
          <Icon name="phone" size={18} /> Gọi mua hàng: {HOTLINE}
        </a>
      </aside>
    </header>
  );
}
