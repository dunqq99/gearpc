import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import ProductCard from "@/components/ProductCard";
import FilterSidebar from "@/components/FilterSidebar";
import SortSelect from "@/components/SortSelect";
import { getProductsPaged, getCategoryBySlug, type ProductQuery } from "@/lib/wc";
import { getFilterGroups, selectionToAttributes } from "@/lib/filters";

export const revalidate = 300;

interface Props {
  params: Promise<{ slug: string }>;
  searchParams: Promise<Record<string, string | undefined>>;
}

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { slug } = await params;
  const cat = await getCategoryBySlug(slug).catch(() => null);
  if (!cat) return { title: "Danh mục" };
  return {
    title: `${cat.name} chính hãng, giá tốt`,
    description:
      cat.description?.replace(/<[^>]+>/g, "").slice(0, 160) ||
      `Mua ${cat.name} chính hãng tại DÉLLSTORE — bảo hành uy tín, giao toàn quốc.`,
  };
}

const SORT_MAP: Record<string, { orderby: ProductQuery["orderby"]; order: ProductQuery["order"] }> = {
  popular: { orderby: "popularity", order: "desc" },
  price_asc: { orderby: "price", order: "asc" },
  price_desc: { orderby: "price", order: "desc" },
  latest: { orderby: "date", order: "desc" },
};

export default async function CategoryPage({ params, searchParams }: Props) {
  const { slug } = await params;
  const sp = await searchParams;

  const [cat, filterGroups] = await Promise.all([
    getCategoryBySlug(slug).catch(() => null),
    getFilterGroups().catch(() => []),
  ]);
  if (!cat) notFound();

  const page = Math.max(1, Number(sp.page) || 1);
  const sort = SORT_MAP[sp.sort ?? "popular"] ?? SORT_MAP.popular;
  const perPage = 20;

  // Lọc danh sách filter group theo danh mục
  let allowedFilterKeys: string[] = [];
  const slugLower = slug.toLowerCase();
  
  if (slugLower.includes('man-hinh')) {
    allowedFilterKeys = ['kich-thuoc', 'do-phan-giai', 'tan-so-quet'];
  } else if (slugLower.includes('pc-dell')) {
    allowedFilterKeys = ['cpu', 'ram', 'ssd', 'gpu'];
  } else if (slugLower.includes('phu-kien') || slugLower.includes('chuot') || slugLower.includes('ban-phim')) {
    allowedFilterKeys = []; // Phụ kiện không cần filter cấu hình
  } else {
    // Laptop (laptop-dell, inspiron, xps, latitude...)
    allowedFilterKeys = ['cpu', 'ram', 'ssd', 'gpu', 'kich-thuoc', 'do-phan-giai', 'tan-so-quet'];
  }

  const categoryFilterGroups = filterGroups.filter(g => allowedFilterKeys.includes(g.key));

  // URL selection → attribute term_ids
  const selection: Record<string, string[]> = {};
  for (const g of categoryFilterGroups) {
    selection[g.key] = (sp[g.key] ?? "").split(",").filter(Boolean);
  }
  const attributes = selectionToAttributes(categoryFilterGroups, selection);

  const { products, total, totalPages } = await getProductsPaged({
    category: String(cat.id),
    per_page: perPage,
    page,
    orderby: sort.orderby,
    order: sort.order,
    min_price: sp.min || undefined,
    max_price: sp.max || undefined,
    attributes: attributes.length ? attributes : undefined,
  }).catch(() => ({ products: [], total: 0, totalPages: 0 }));

  // Link phân trang giữ nguyên filter hiện tại
  const pageUrl = (p: number) => {
    const q = new URLSearchParams();
    for (const [k, v] of Object.entries(sp)) if (v) q.set(k, v);
    if (p > 1) q.set("page", String(p));
    else q.delete("page");
    const qs = q.toString();
    return `/danh-muc/${slug}${qs ? `?${qs}` : ""}`;
  };

  // Cửa sổ số trang: tối đa 5 nút quanh trang hiện tại
  const pageWindow = Array.from({ length: totalPages }, (_, i) => i + 1).filter(
    (p) => Math.abs(p - page) <= 2 || p === 1 || p === totalPages
  );

  return (
    <div className="mx-auto max-w-7xl px-3 py-4 sm:px-4 sm:py-6">
      {/* Breadcrumb */}
      <nav className="mb-3 text-sm text-gray-500">
        <Link href="/" className="hover:text-dell">Trang chủ</Link>
        <span className="mx-2">/</span>
        <span className="text-gray-900">{cat.name}</span>
      </nav>

      <h1 className="mb-4 text-xl font-extrabold text-gray-900 sm:text-2xl">
        {cat.name}
        <span className="ml-2 text-sm font-normal text-gray-500">({total} sản phẩm)</span>
      </h1>

      <div className="grid gap-4 lg:grid-cols-[250px_1fr]">
        {/* Sidebar desktop */}
        <FilterSidebar groups={categoryFilterGroups} variant="desktop" />

        <div>
          {/* Toolbar: nút Lọc (mobile) + đếm + sort */}
          <div className="mb-4 flex items-center justify-between gap-3 rounded-xl bg-white p-3 shadow-sm">
            <div className="flex items-center gap-3">
              <div className="lg:hidden">
                <FilterSidebar groups={categoryFilterGroups} variant="mobile" />
              </div>
              <span className="hidden text-sm text-gray-500 sm:block">
                Hiển thị <strong className="text-gray-900">{products.length}</strong> / {total} sản phẩm
              </span>
            </div>
            <SortSelect />
          </div>

          {/* Grid sản phẩm */}
          {products.length > 0 ? (
            <div className="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-4">
              {products.map((p) => (
                <ProductCard key={p.id} product={p} />
              ))}
            </div>
          ) : (
            <div className="rounded-xl bg-white p-10 text-center text-gray-500">
              <p className="text-3xl">🔍</p>
              <p className="mt-2 font-medium">Không có sản phẩm phù hợp bộ lọc.</p>
              <Link href={`/danh-muc/${slug}`} className="mt-2 inline-block text-sm text-dell hover:underline">
                Xóa bộ lọc và xem tất cả
              </Link>
            </div>
          )}

          {/* Phân trang */}
          {totalPages > 1 && (
            <div className="mt-6 flex flex-wrap items-center justify-center gap-1.5">
              {page > 1 && (
                <Link href={pageUrl(page - 1)}
                      className="rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm hover:border-dell hover:text-dell">
                  ‹
                </Link>
              )}
              {pageWindow.map((p, i) => (
                <span key={p} className="flex items-center gap-1.5">
                  {i > 0 && pageWindow[i - 1] !== p - 1 && (
                    <span className="px-1 text-gray-400">…</span>
                  )}
                  <Link
                    href={pageUrl(p)}
                    className={`rounded-lg px-3.5 py-2 text-sm font-medium ${
                      p === page
                        ? "bg-dell text-white"
                        : "border border-gray-300 bg-white hover:border-dell hover:text-dell"
                    }`}
                  >
                    {p}
                  </Link>
                </span>
              ))}
              {page < totalPages && (
                <Link href={pageUrl(page + 1)}
                      className="rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm hover:border-dell hover:text-dell">
                  ›
                </Link>
              )}
            </div>
          )}
        </div>
      </div>

      {/* SEO description */}
      {cat.description && (
        <div
          className="prose prose-sm mt-8 max-w-none rounded-xl bg-white p-6"
          dangerouslySetInnerHTML={{ __html: cat.description }}
        />
      )}
    </div>
  );
}
