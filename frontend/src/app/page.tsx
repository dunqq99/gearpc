import Link from "next/link";
import ProductCard from "@/components/ProductCard";
import PostCard from "@/components/PostCard";
import HeroSlider, { type HeroSlide } from "@/components/HeroSlider";
import Countdown from "@/components/Countdown";
import { getProducts, getCategories, formatPrice, discountPercent, decodeEntities, maskMediaUrl } from "@/lib/wc";
import { getPosts } from "@/lib/wp-posts";
import type { WCProduct, WCCategory } from "@/lib/types";

export const revalidate = 300;

/* ─── Section config ─── */
const SECTIONS = [
  {
    title: "Laptop bán chạy",
    slug: "laptop-dell",
    chips: [
      { label: "Inspiron", slug: "inspiron" },
      { label: "XPS", slug: "xps" },
      { label: "Vostro", slug: "vostro" },
      { label: "Dòng doanh nhân", slug: "latitude" },
      { label: "Gaming", slug: "g-series" },
    ],
  },
  { title: "Màn hình chính hãng", slug: "man-hinh-dell", chips: [] },
  { title: "PC", slug: "pc-dell", chips: [] },
];

/* ─── Icon danh mục ─── */
function CatIcon({ slug }: { slug: string }) {
  const p = {
    width: 30, height: 30, viewBox: "0 0 24 24", fill: "none",
    stroke: "currentColor", strokeWidth: 1.6,
    strokeLinecap: "round" as const, strokeLinejoin: "round" as const,
  };
  if (slug.includes("laptop"))
    return <svg {...p}><path d="M4 5h16v10H4zM2 18h20l-1.5 2h-17z" /></svg>;
  if (slug.includes("pc"))
    return <svg {...p}><rect x="7" y="3" width="10" height="18" rx="1.5" /><path d="M10 7h4M10 10h4" /><circle cx="12" cy="16" r="1" /></svg>;
  if (slug.includes("man-hinh"))
    return <svg {...p}><rect x="2" y="4" width="20" height="13" rx="2" /><path d="M8 21h8M12 17v4" /></svg>;
  return <svg {...p}><path d="M6 7a6 6 0 0 1 12 0v6a6 6 0 0 1-12 0zM12 4v5" /></svg>;
}

/* ─── Tiêu đề section ─── */
function SectionHead({
  title, slug, chips,
}: {
  title: string; slug: string; chips: { label: string; slug: string }[];
}) {
  return (
    <div className="mb-4 flex flex-wrap items-center gap-3">
      <h2 className="flex items-center gap-2.5 text-lg font-extrabold text-gray-900 sm:text-xl">
        <span className="h-6 w-1.5 rounded-full bg-dell" />
        {title}
      </h2>
      <div className="hidden gap-1.5 md:flex">
        {chips.map((c) => (
          <Link
            key={c.slug}
            href={`/danh-muc/${c.slug}`}
            className="rounded-full border border-gray-200 bg-white px-3 py-1 text-xs font-medium text-gray-600 transition hover:border-dell hover:text-dell"
          >
            {c.label}
          </Link>
        ))}
      </div>
      <Link
        href={`/danh-muc/${slug}`}
        className="ml-auto text-sm font-semibold text-dell hover:underline"
      >
        Xem tất cả →
      </Link>
    </div>
  );
}

/* ─── Data helpers ─── */
async function safeProducts(q: Parameters<typeof getProducts>[0]): Promise<WCProduct[]> {
  try { return await getProducts(q); } catch { return []; }
}

function firstImg(p?: WCProduct): string | undefined {
  return p?.images[0]?.src ? maskMediaUrl(p.images[0].src) : undefined;
}

function buildSlides(byCat: Map<string, WCProduct[]>): HeroSlide[] {
  const slides: HeroSlide[] = [];

  const laptop = byCat.get("laptop-dell")?.find((p) => /xps/i.test(p.name) && p.images.length)
    ?? byCat.get("laptop-dell")?.find((p) => p.images.length);
  if (laptop) {
    slides.push({
      eyebrow: "Laptop cao cấp",
      title: "DÉLLSTORE XPS — mỏng nhẹ, đẳng cấp",
      subtitle: "Màn hình InfinityEdge tuyệt đẹp, hiệu năng Intel Core Ultra mới nhất.",
      price: "Chỉ từ " + formatPrice(laptop.prices.price, laptop.prices.currency_minor_unit),
      href: `/san-pham/${laptop.slug}`,
      img: firstImg(laptop),
      bg: "bg-gradient-to-r from-dell-deep via-dell to-sky-500",
    });
  }

  const monitor = byCat.get("man-hinh-dell")?.find((p) => p.on_sale && p.images.length)
    ?? byCat.get("man-hinh-dell")?.find((p) => p.images.length);
  if (monitor) {
    slides.push({
      eyebrow: "Màn hình đồ họa",
      title: "UltraSharp — chuẩn màu chuyên nghiệp",
      subtitle: "IPS Black, 4K 120Hz, USB-C 90W — một dây cáp cho tất cả.",
      price: "Chỉ từ " + formatPrice(monitor.prices.price, monitor.prices.currency_minor_unit),
      href: `/san-pham/${monitor.slug}`,
      img: firstImg(monitor),
      bg: "bg-gradient-to-r from-slate-900 via-slate-700 to-dell",
    });
  }

  const pc = byCat.get("pc-dell")?.find((p) => p.on_sale && p.images.length)
    ?? byCat.get("pc-dell")?.find((p) => p.images.length);
  if (pc) {
    slides.push({
      eyebrow: "PC văn phòng",
      title: "OptiPlex — bền bỉ cho doanh nghiệp",
      subtitle: "Máy bộ chính hãng, bảo hành tận nơi, tiết kiệm điện.",
      price: "Chỉ từ " + formatPrice(pc.prices.price, pc.prices.currency_minor_unit),
      href: `/san-pham/${pc.slug}`,
      img: firstImg(pc),
      bg: "bg-gradient-to-r from-indigo-950 via-indigo-800 to-dell",
    });
  }

  return slides;
}

export default async function HomePage() {
  let categories: WCCategory[] = [];
  try { categories = await getCategories(); } catch { /* WP chưa chạy */ }

  const catBySlug = new Map(categories.map((c) => [c.slug, c]));

  // Fetch song song: sản phẩm theo section + hàng sale + bài viết mới
  const [saleRaw, postsPage, ...sectionProducts] = await Promise.all([
    safeProducts({ on_sale: true, per_page: 20, orderby: "popularity" }),
    getPosts({ per_page: 4 }).catch(() => ({ posts: [], total: 0, totalPages: 0 })),
    ...SECTIONS.map((s) =>
      safeProducts({
        per_page: 10,
        category: catBySlug.get(s.slug) ? String(catBySlug.get(s.slug)!.id) : undefined,
        orderby: "popularity",
      })
    ),
  ]);
  const latestPosts = postsPage.posts;

  const byCat = new Map(SECTIONS.map((s, i) => [s.slug, sectionProducts[i]]));
  const slides = buildSlides(byCat);

  // Flash sale: giảm sâu nhất trước
  const flashSale = [...saleRaw]
    .sort(
      (a, b) =>
        discountPercent(b.prices.regular_price, b.prices.price) -
        discountPercent(a.prices.regular_price, a.prices.price)
    )
    .slice(0, 10);

  const hasData = slides.length > 0 || flashSale.length > 0;

  return (
    <div className="mx-auto max-w-7xl px-3 py-4 sm:px-4 sm:py-6">

      {/* ══ HERO: slider + 2 banner phụ ══ */}
      <section className="mb-8 grid gap-3 lg:grid-cols-[2fr_1fr]">
        <HeroSlider slides={slides} />
        <div className="hidden grid-rows-2 gap-3 lg:grid">
          <Link
            href="/danh-muc/laptop-dell"
            className="flex flex-col justify-center rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 px-6 text-white transition hover:brightness-105"
          >
            <span className="text-xs font-bold uppercase tracking-wide text-amber-100">Ưu đãi sinh viên</span>
            <span className="mt-1 text-xl font-extrabold leading-tight">Trả góp 0%<br />duyệt nhanh 15 phút</span>
          </Link>
          <Link
            href="/danh-muc/man-hinh-dell"
            className="flex flex-col justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 px-6 text-white transition hover:brightness-105"
          >
            <span className="text-xs font-bold uppercase tracking-wide text-emerald-100">Combo tiết kiệm</span>
            <span className="mt-1 text-xl font-extrabold leading-tight">Mua laptop kèm màn hình giảm thêm 5%</span>
          </Link>
        </div>
      </section>

      {/* ══ DANH MỤC ══ */}
      {categories.length > 0 && (
        <section className="mb-8 grid grid-cols-2 gap-3 sm:grid-cols-4">
          {categories
            .filter((c) => c.parent === 0)
            .slice(0, 4)
            .map((c) => (
              <Link
                key={c.id}
                href={`/danh-muc/${c.slug}`}
                className="group flex items-center gap-3 rounded-xl bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
              >
                <span className="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-dell-light text-dell transition group-hover:bg-dell group-hover:text-white">
                  <CatIcon slug={c.slug} />
                </span>
                <span>
                  <span className="block text-sm font-bold text-gray-800">{c.name}</span>
                  <span className="block text-xs text-gray-500">{c.count} sản phẩm</span>
                </span>
              </Link>
            ))}
        </section>
      )}

      {/* ══ FLASH SALE ══ */}
      {flashSale.length > 0 && (
        <section className="mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-sale to-rose-600 p-3 sm:p-4">
          <div className="mb-3 flex flex-wrap items-center gap-3 px-1">
            <h2 className="text-lg font-extrabold uppercase italic text-white sm:text-xl">
              ⚡ Flash Sale
            </h2>
            <Countdown />
            <span className="ml-auto hidden text-xs text-rose-100 sm:block">
              Giá sốc mỗi ngày — số lượng có hạn
            </span>
          </div>
          {/* Mobile: vuốt ngang | Desktop: 5 cột */}
          <div className="-mx-1 flex snap-x gap-3 overflow-x-auto px-1 pb-1 lg:grid lg:grid-cols-5 lg:overflow-visible">
            {flashSale.map((p) => (
              <div key={p.id} className="w-[46%] shrink-0 snap-start sm:w-[30%] lg:w-auto">
                <ProductCard product={p} />
              </div>
            ))}
          </div>
        </section>
      )}

      {/* ══ SECTIONS SẢN PHẨM ══ */}
      {SECTIONS.map((s) => {
        const products = byCat.get(s.slug) ?? [];
        if (!products.length) return null;
        return (
          <section key={s.slug} className="mb-8">
            <SectionHead title={s.title} slug={s.slug} chips={s.chips} />
            <div className="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
              {products.slice(0, 10).map((p) => (
                <ProductCard key={p.id} product={p} />
              ))}
            </div>
          </section>
        );
      })}

      {/* ══ TIN TỨC & THỦ THUẬT ══ */}
      {latestPosts.length > 0 && (
        <section className="mb-8">
          <div className="mb-4 flex items-center justify-between">
            <h2 className="flex items-center gap-2.5 text-lg font-extrabold text-gray-900 sm:text-xl">
              <span className="h-6 w-1.5 rounded-full bg-dell" />
              Tin công nghệ & Thủ thuật
            </h2>
            <Link href="/tin-tuc" className="text-sm font-semibold text-dell hover:underline">
              Xem tất cả →
            </Link>
          </div>
          <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            {latestPosts.map((p) => (
              <PostCard key={p.id} post={p} />
            ))}
          </div>
        </section>
      )}

      {!hasData && (
        <div className="rounded-lg bg-white p-10 text-center text-gray-500">
          <p className="text-lg font-medium">Chưa kết nối được backend WordPress</p>
          <p className="mt-2 text-sm">
            Hãy chắc chắn XAMPP Apache đang chạy tại{" "}
            <code className="rounded bg-gray-100 px-1">{process.env.NEXT_PUBLIC_WP_URL}</code>
          </p>
        </div>
      )}
    </div>
  );
}
