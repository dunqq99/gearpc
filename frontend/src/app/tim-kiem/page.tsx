import type { Metadata } from "next";
import ProductCard from "@/components/ProductCard";
import { getProducts } from "@/lib/wc";

export const metadata: Metadata = { title: "Tìm kiếm" };

interface Props {
  searchParams: Promise<{ q?: string }>;
}

export default async function SearchPage({ searchParams }: Props) {
  const { q } = await searchParams;
  const query = (q ?? "").trim();

  const products = query
    ? await getProducts({ search: query, per_page: 20 }).catch(() => [])
    : [];

  return (
    <div className="mx-auto max-w-7xl px-4 py-6">
      <h1 className="mb-6 text-2xl font-bold text-gray-900">
        {query ? `Kết quả tìm kiếm: “${query}”` : "Tìm kiếm"}
      </h1>

      {products.length > 0 ? (
        <div className="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
          {products.map((p) => (
            <ProductCard key={p.id} product={p} />
          ))}
        </div>
      ) : (
        <div className="rounded-lg bg-white p-10 text-center text-gray-500">
          {query ? "Không tìm thấy sản phẩm phù hợp." : "Nhập từ khóa để tìm sản phẩm."}
        </div>
      )}
    </div>
  );
}
