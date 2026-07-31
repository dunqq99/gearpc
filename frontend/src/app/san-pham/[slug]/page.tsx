import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import ProductGallery from "@/components/ProductGallery";
import AddToCartButton from "@/components/AddToCartButton";
import StickyBuyBar from "@/components/StickyBuyBar";
import ProductCard from "@/components/ProductCard";
import RecentlyViewedTracker from "@/components/RecentlyViewedTracker";
import { getProductBySlug, getProducts, formatPrice, discountPercent, decodeEntities, maskMediaUrl } from "@/lib/wc";

export const revalidate = 300;

interface Props {
  params: Promise<{ slug: string }>;
}

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { slug } = await params;
  const product = await getProductBySlug(slug).catch(() => null);
  if (!product) return { title: "Sản phẩm" };
  const name = decodeEntities(product.name);
  
  const seoTitle = product.rank_math_title ? decodeEntities(product.rank_math_title) : name;
  const seoDesc = product.rank_math_description
    ? decodeEntities(product.rank_math_description)
    : product.short_description?.replace(/<[^>]+>/g, "").slice(0, 160) ||
      `Mua ${name} chính hãng tại DÉLLSTORE.`;

  return {
    title: {
      absolute: seoTitle
    },
    description: seoDesc,
    alternates: {
      canonical: `/san-pham/${slug}`,
    },
    openGraph: {
      title: seoTitle,
      description: seoDesc,
      images: product.images[0]?.src ? ["https://dellstorevn.vn" + maskMediaUrl(product.images[0].src)] : [],
    },
  };
}

/* Icon nhỏ cho spec nổi bật */
const SPEC_META: Record<string, { icon: string; order: number }> = {
  pa_cpu: { icon: "⚙️", order: 1 },
  pa_ram: { icon: "🧠", order: 2 },
  "pa_o-cung": { icon: "💾", order: 3 },
  pa_gpu: { icon: "🎮", order: 4 },
  "pa_man-hinh": { icon: "🖥️", order: 5 },
};

export default async function ProductPage({ params }: Props) {
  const { slug } = await params;
  const product = await getProductBySlug(slug).catch(() => null);
  if (!product) notFound();

  const name = decodeEntities(product.name);
  const { prices } = product;
  const mu = prices.currency_minor_unit;
  const pct = discountPercent(prices.regular_price, prices.sale_price || prices.price);
  const saveAmount = pct > 0 ? Number(prices.regular_price) - Number(prices.price) : 0;
  const mainCat = product.categories[0];

  const related = mainCat
    ? await getProducts({ category: String(mainCat.id), per_page: 6 }).catch(() => [])
    : [];

  // Spec nổi bật: mỗi taxonomy lấy term ngắn nhất (bản compact)
  const highlightSpecs = product.attributes
    .filter((a) => a.taxonomy && SPEC_META[a.taxonomy] && a.terms.length)
    .sort((a, b) => SPEC_META[a.taxonomy!].order - SPEC_META[b.taxonomy!].order)
    .map((a) => {
      const term = [...a.terms].sort((x, y) => x.name.length - y.name.length)[0];
      return { icon: SPEC_META[a.taxonomy!].icon, label: a.name, value: term.name };
    });

  // JSON-LD: Product + Breadcrumb
  const jsonLd = [
    {
      "@context": "https://schema.org",
      "@type": "Product",
      name,
      image: product.images.map((i) => "https://dellstorevn.vn" + maskMediaUrl(i.src)),
      description: product.short_description?.replace(/<[^>]+>/g, "").slice(0, 300),
      sku: product.sku,
      brand: { "@type": "Brand", name: "DÉLLSTORE" },
      offers: {
        "@type": "Offer",
        price: Number(prices.price) / Math.pow(10, mu),
        priceCurrency: prices.currency_code,
        availability: product.is_in_stock
          ? "https://schema.org/InStock"
          : "https://schema.org/OutOfStock",
      },
    },
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      itemListElement: [
        { "@type": "ListItem", position: 1, name: "Trang chủ", item: "/" },
        ...(mainCat
          ? [{ "@type": "ListItem", position: 2, name: mainCat.name, item: `/danh-muc/${mainCat.slug}` }]
          : []),
        { "@type": "ListItem", position: mainCat ? 3 : 2, name },
      ],
    },
  ];

  return (
    <div className="mx-auto max-w-7xl px-3 pb-24 pt-4 sm:px-4 lg:pb-8">
      <script
        type="application/ld+json"
        dangerouslySetInnerHTML={{ __html: JSON.stringify(jsonLd) }}
      />

      {/* Breadcrumb */}
      <nav className="mb-3 text-sm text-gray-500">
        <Link href="/" className="hover:text-dell">Trang chủ</Link>
        {mainCat && (
          <>
            <span className="mx-2">/</span>
            <Link href={`/danh-muc/${mainCat.slug}`} className="hover:text-dell">
              {mainCat.name}
            </Link>
          </>
        )}
      </nav>

      {/* ══ KHỐI CHÍNH: gallery + info ══ */}
      <div className="grid gap-6 rounded-2xl bg-white p-4 shadow-sm sm:p-6 lg:grid-cols-2 lg:gap-10">
        <ProductGallery images={product.images} name={name} />

        <div className="min-w-0">
          <h1 className="text-xl font-extrabold leading-snug text-gray-900 sm:text-2xl">
            {name}
          </h1>

          <div className="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-gray-500">
            {product.sku && <span>Mã: <strong className="text-gray-700">{product.sku}</strong></span>}
            <span className={product.is_in_stock ? "font-medium text-emerald-600" : "font-medium text-sale"}>
              {product.is_in_stock ? "✓ Còn hàng" : "✗ Hết hàng"}
            </span>
            <span>Thương hiệu: <strong className="text-dell">DÉLLSTORE</strong></span>
          </div>

          {/* Giá */}
          <div className="mt-4 rounded-xl border border-red-100 bg-red-50 p-4">
            <div className="flex flex-wrap items-baseline gap-x-3 gap-y-1">
              <span className="text-3xl font-extrabold text-sale">
                {Number(prices.price) > 0 ? formatPrice(prices.price, mu) : "Liên hệ"}
              </span>
              {pct > 0 && (
                <>
                  <span className="text-base text-gray-400 line-through">
                    {formatPrice(prices.regular_price, mu)}
                  </span>
                  <span className="rounded bg-sale px-1.5 py-0.5 text-xs font-bold text-white">
                    -{pct}%
                  </span>
                </>
              )}
            </div>
            {saveAmount > 0 && (
              <p className="mt-1 text-sm text-gray-600">
                Tiết kiệm <strong className="text-sale">{formatPrice(String(saveAmount), mu)}</strong> so với giá niêm yết
              </p>
            )}
          </div>

          {/* Spec nổi bật */}
          {highlightSpecs.length > 0 && (
            <div className="mt-4 grid grid-cols-1 gap-2 sm:grid-cols-2">
              {highlightSpecs.map((s) => (
                <div key={s.label} className="flex items-center gap-2.5 rounded-lg bg-gray-50 px-3 py-2">
                  <span className="text-lg">{s.icon}</span>
                  <span className="min-w-0 leading-tight">
                    <span className="block text-[11px] uppercase tracking-wide text-gray-400">{s.label}</span>
                    <span className="block truncate text-[13px] font-semibold text-gray-800" title={s.value}>
                      {s.value}
                    </span>
                  </span>
                </div>
              ))}
            </div>
          )}

          {/* Mua hàng */}
          <div className="mt-5">
            <AddToCartButton productId={product.id} inStock={product.is_in_stock} />
          </div>

          {/* Cam kết */}
          <ul className="mt-5 space-y-2.5 rounded-xl border border-gray-100 bg-gray-50 p-4 text-sm text-gray-700">
            <li className="flex gap-2.5">🛡️ <span>Bảo hành chính hãng DÉLLSTORE <strong>12–36 tháng</strong>, hỗ trợ tận nơi</span></li>
            <li className="flex gap-2.5">🚚 <span>Giao hàng toàn quốc, <strong>miễn phí đơn từ 5 triệu</strong></span></li>
            <li className="flex gap-2.5">🔄 <span>Đổi mới trong <strong>7 ngày</strong> nếu lỗi nhà sản xuất</span></li>
            <li className="flex gap-2.5">🧾 <span>Xuất hóa đơn VAT đầy đủ cho doanh nghiệp</span></li>
          </ul>
        </div>
      </div>

      {/* ══ ĐẶC ĐIỂM NỔI BẬT (short_description từ scraper) ══ */}
      {product.short_description && (
        <section className="mt-5 rounded-2xl bg-white p-4 shadow-sm sm:p-6">
          <h2 className="mb-3 flex items-center gap-2.5 text-lg font-extrabold text-gray-900">
            <span className="h-5 w-1.5 rounded-full bg-dell" /> Đặc điểm nổi bật
          </h2>
          <div
            className="prose prose-sm max-w-none text-gray-700"
            dangerouslySetInnerHTML={{ __html: product.short_description }}
          />
        </section>
      )}

      {/* ══ THÔNG SỐ KỸ THUẬT ══ */}
      {product.attributes.length > 0 && (
        <section className="mt-5 rounded-2xl bg-white p-4 shadow-sm sm:p-6">
          <h2 className="mb-3 flex items-center gap-2.5 text-lg font-extrabold text-gray-900">
            <span className="h-5 w-1.5 rounded-full bg-dell" /> Thông số kỹ thuật
          </h2>
          <div className="overflow-x-auto">
            <table className="w-full overflow-hidden rounded-lg text-sm">
              <tbody>
                {product.attributes.map((attr, i) => (
                  <tr key={attr.taxonomy ?? attr.name} className={i % 2 ? "bg-white" : "bg-gray-50"}>
                    <td className="w-1/3 px-4 py-3 align-top font-semibold text-gray-600">{attr.name}</td>
                    <td className="px-4 py-3 text-gray-800">
                      {[...new Set(attr.terms.map((t) => t.name.trim()))].join(" · ")}
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </section>
      )}

      {/* ══ MÔ TẢ ══ */}
      {product.description && (
        <section className="mt-5 rounded-2xl bg-white p-4 shadow-sm sm:p-6">
          <h2 className="mb-3 flex items-center gap-2.5 text-lg font-extrabold text-gray-900">
            <span className="h-5 w-1.5 rounded-full bg-dell" /> Mô tả sản phẩm
          </h2>
          <div
            className="prose prose-sm max-w-none"
            dangerouslySetInnerHTML={{ __html: product.description }}
          />
        </section>
      )}

      {/* ══ SẢN PHẨM LIÊN QUAN ══ */}
      {related.filter((r) => r.id !== product.id).length > 0 && (
        <section className="mt-8">
          <h2 className="mb-4 flex items-center gap-2.5 text-lg font-extrabold text-gray-900 sm:text-xl">
            <span className="h-6 w-1.5 rounded-full bg-dell" /> Sản phẩm liên quan
          </h2>
          <div className="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
            {related
              .filter((r) => r.id !== product.id)
              .slice(0, 5)
              .map((p) => (
                <ProductCard key={p.id} product={p} />
              ))}
          </div>
        </section>
      )}

      {/* ══ Thanh mua nhanh mobile ══ */}
      <StickyBuyBar
        productId={product.id}
        inStock={product.is_in_stock}
        price={Number(prices.price) > 0 ? formatPrice(prices.price, mu) : "Liên hệ"}
        oldPrice={pct > 0 ? formatPrice(prices.regular_price, mu) : undefined}
      />

      {/* Theo dõi sản phẩm đã xem */}
      <RecentlyViewedTracker product={product} />
    </div>
  );
}
