import Link from "next/link";
import Image from "next/image";
import type { WCProduct } from "@/lib/types";
import { formatPrice, discountPercent, decodeEntities, maskMediaUrl } from "@/lib/wc";
import SpecChips from "./SpecChips";

export default function ProductCard({ product }: { product: WCProduct }) {
  const { prices } = product;
  const pct = discountPercent(prices.regular_price, prices.sale_price || prices.price);
  const img = product.images[0];
  const name = decodeEntities(product.name);

  return (
    <Link
      href={`/san-pham/${product.slug}`}
      className="group relative flex flex-col rounded-lg border border-gray-200 bg-white p-3 transition hover:shadow-lg hover:border-blue-300"
    >
      {pct > 0 && (
        <span className="absolute left-2 top-2 z-10 rounded bg-red-600 px-1.5 py-0.5 text-xs font-bold text-white">
          -{pct}%
        </span>
      )}
      <div className="relative aspect-square w-full overflow-hidden rounded">
        {img ? (
          <Image
            src={maskMediaUrl(img.src)}
            alt={img.alt || name}
            fill
            sizes="(max-width: 640px) 50vw, (max-width: 1024px) 33vw, 20vw"
            className="object-contain transition group-hover:scale-105"
          />
        ) : (
          <div className="flex h-full items-center justify-center bg-gray-100 text-gray-400 text-sm">
            Chưa có ảnh
          </div>
        )}
      </div>
      <h3 className="mt-3 line-clamp-2 min-h-10 text-sm font-medium text-gray-800 group-hover:text-blue-700">
        {name}
      </h3>
      <SpecChips attributes={product.attributes} />
      <div className="mt-2">
        {pct > 0 ? (
          <>
            <span className="text-xs text-gray-400 line-through">
              {formatPrice(prices.regular_price, prices.currency_minor_unit)}
            </span>
            <div className="text-base font-bold text-red-600">
              {formatPrice(prices.price, prices.currency_minor_unit)}
            </div>
          </>
        ) : (
          <div className="text-base font-bold text-red-600">
            {Number(prices.price) > 0
              ? formatPrice(prices.price, prices.currency_minor_unit)
              : "Liên hệ"}
          </div>
        )}
      </div>
      {!product.is_in_stock && (
        <span className="mt-1 text-xs text-gray-500">Hết hàng</span>
      )}
    </Link>
  );
}
