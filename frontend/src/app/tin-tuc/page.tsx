import type { Metadata } from "next";
import Link from "next/link";
import PostCard from "@/components/PostCard";
import { getPosts, getPostCategories } from "@/lib/wp-posts";

export const revalidate = 300;

export const metadata: Metadata = {
  title: "Tin công nghệ, thủ thuật & hướng dẫn",
  description:
    "Tin tức công nghệ mới nhất, thủ thuật máy tính, hướng dẫn sử dụng laptop DÉLLSTORE, mẹo hay điện thoại — cập nhật hằng ngày tại DÉLLSTORE.",
};

interface Props {
  searchParams: Promise<{ cat?: string; page?: string }>;
}

export default async function NewsPage({ searchParams }: Props) {
  const sp = await searchParams;
  const page = Math.max(1, Number(sp.page) || 1);

  const categories = await getPostCategories().catch(() => []);
  const activeCat = categories.find((c) => c.slug === sp.cat);

  const { posts, totalPages } = await getPosts({
    page,
    per_page: 13, // 1 bài lớn + 12 bài lưới
    categoryId: activeCat?.id,
  }).catch(() => ({ posts: [], total: 0, totalPages: 0 }));

  const [featured, ...rest] = posts;

  const pageUrl = (p: number) => {
    const q = new URLSearchParams();
    if (sp.cat) q.set("cat", sp.cat);
    if (p > 1) q.set("page", String(p));
    const qs = q.toString();
    return `/tin-tuc${qs ? `?${qs}` : ""}`;
  };

  return (
    <div className="mx-auto max-w-7xl px-3 py-4 sm:px-4 sm:py-6">
      {/* Breadcrumb */}
      <nav className="mb-3 text-sm text-gray-500">
        <Link href="/" className="hover:text-dell">Trang chủ</Link>
        <span className="mx-2">/</span>
        <span className="text-gray-900">Tin tức</span>
      </nav>

      <h1 className="mb-4 text-xl font-extrabold text-gray-900 sm:text-2xl">
        {activeCat ? activeCat.name : "Tin công nghệ & Thủ thuật"}
      </h1>

      {/* Chip danh mục */}
      <div className="mb-5 flex flex-wrap gap-2">
        <Link
          href="/tin-tuc"
          className={`rounded-full px-3.5 py-1.5 text-sm font-medium transition ${
            !activeCat ? "bg-dell text-white" : "bg-white text-gray-600 shadow-sm hover:text-dell"
          }`}
        >
          Tất cả
        </Link>
        {categories.map((c) => (
          <Link
            key={c.id}
            href={`/tin-tuc?cat=${c.slug}`}
            className={`rounded-full px-3.5 py-1.5 text-sm font-medium transition ${
              activeCat?.id === c.id
                ? "bg-dell text-white"
                : "bg-white text-gray-600 shadow-sm hover:text-dell"
            }`}
          >
            {c.name} <span className="opacity-60">({c.count})</span>
          </Link>
        ))}
      </div>

      {posts.length === 0 ? (
        <div className="rounded-xl bg-white p-10 text-center text-gray-500">
          Chưa có bài viết nào.
        </div>
      ) : (
        <>
          {/* Bài nổi bật (trang 1, không lọc thì to) */}
          {page === 1 && featured && (
            <div className="mb-5 grid gap-4 lg:grid-cols-3">
              <div className="lg:col-span-2">
                <PostCard post={featured} large />
              </div>
              <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-1">
                {rest.slice(0, 2).map((p) => (
                  <PostCard key={p.id} post={p} />
                ))}
              </div>
            </div>
          )}

          {/* Lưới bài */}
          <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            {(page === 1 ? rest.slice(2) : posts).map((p) => (
              <PostCard key={p.id} post={p} />
            ))}
          </div>

          {/* Phân trang */}
          {totalPages > 1 && (
            <div className="mt-8 flex justify-center gap-1.5">
              {page > 1 && (
                <Link href={pageUrl(page - 1)}
                      className="rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm hover:border-dell hover:text-dell">
                  ‹ Trước
                </Link>
              )}
              <span className="rounded-lg bg-dell px-3.5 py-2 text-sm font-medium text-white">
                {page} / {totalPages}
              </span>
              {page < totalPages && (
                <Link href={pageUrl(page + 1)}
                      className="rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm hover:border-dell hover:text-dell">
                  Sau ›
                </Link>
              )}
            </div>
          )}
        </>
      )}
    </div>
  );
}
