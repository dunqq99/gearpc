"use client";
import { useState } from "react";
import { useRouter } from "next/navigation";
import { useCart } from "./CartProvider";

/** Thanh mua hàng ghim đáy màn hình — chỉ mobile/tablet */
export default function StickyBuyBar({
  productId,
  price,
  oldPrice,
  inStock,
}: {
  productId: number;
  price: string;      // đã format "22.490.000₫"
  oldPrice?: string;
  inStock: boolean;
}) {
  const { addItem, loading } = useCart();
  const router = useRouter();
  const [added, setAdded] = useState(false);

  async function handleAdd() {
    try {
      await addItem(productId, 1);
      setAdded(true);
      setTimeout(() => setAdded(false), 1500);
    } catch { /* lỗi hiện ở AddToCartButton chính */ }
  }

  async function handleBuyNow() {
    try {
      await addItem(productId, 1);
      router.push("/thanh-toan");
    } catch { /* noop */ }
  }

  if (!inStock) return null;

  return (
    <div className="fixed inset-x-0 bottom-0 z-40 border-t border-gray-200 bg-white px-3 py-2 shadow-[0_-4px_12px_rgba(0,0,0,0.08)] lg:hidden">
      <div className="flex items-center gap-3">
        <div className="min-w-0 flex-1 leading-tight">
          {oldPrice && (
            <span className="block text-[11px] text-gray-400 line-through">{oldPrice}</span>
          )}
          <span className="block truncate text-lg font-extrabold text-sale">{price}</span>
        </div>
        <button
          onClick={handleAdd}
          disabled={loading}
          className="flex h-11 items-center rounded-lg border-2 border-dell px-3.5 text-sm font-bold text-dell disabled:opacity-50"
        >
          {added ? "✓" : "🛒"}
        </button>
        <button
          onClick={handleBuyNow}
          disabled={loading}
          className="h-11 rounded-lg bg-sale px-5 text-sm font-bold text-white disabled:opacity-50"
        >
          Mua ngay
        </button>
      </div>
    </div>
  );
}
