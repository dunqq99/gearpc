"use client";
import { useState } from "react";
import { useRouter } from "next/navigation";
import { useCart } from "./CartProvider";

export default function AddToCartButton({
  productId,
  inStock,
}: {
  productId: number;
  inStock: boolean;
}) {
  const { addItem, loading } = useCart();
  const router = useRouter();
  const [qty, setQty] = useState(1);
  const [added, setAdded] = useState(false);
  const [error, setError] = useState("");

  async function handleAdd() {
    setError("");
    try {
      await addItem(productId, qty);
      setAdded(true);
      setTimeout(() => setAdded(false), 2000);
    } catch (e) {
      setError(e instanceof Error ? e.message : "Có lỗi xảy ra");
    }
  }

  async function handleBuyNow() {
    setError("");
    try {
      await addItem(productId, qty);
      router.push("/thanh-toan");
    } catch (e) {
      setError(e instanceof Error ? e.message : "Có lỗi xảy ra");
    }
  }

  if (!inStock) {
    return (
      <div className="rounded-lg bg-gray-100 p-4 text-gray-500">
        Sản phẩm tạm hết hàng — liên hệ để được tư vấn.
      </div>
    );
  }

  return (
    <div>
      <div className="mb-4 flex items-center gap-3">
        <span className="text-sm font-medium">Số lượng:</span>
        <div className="flex items-center rounded border border-gray-300">
          <button
            onClick={() => setQty((v) => Math.max(1, v - 1))}
            className="px-3 py-1.5 text-lg hover:bg-gray-100"
          >
            −
          </button>
          <span className="w-10 text-center text-sm">{qty}</span>
          <button
            onClick={() => setQty((v) => v + 1)}
            className="px-3 py-1.5 text-lg hover:bg-gray-100"
          >
            +
          </button>
        </div>
      </div>

      <div className="flex gap-3">
        <button
          onClick={handleAdd}
          disabled={loading}
          className="flex-1 rounded-lg border-2 border-blue-700 py-3 font-semibold text-blue-700 transition hover:bg-blue-50 disabled:opacity-50"
        >
          {added ? "✓ Đã thêm vào giỏ" : "🛒 Thêm vào giỏ"}
        </button>
        <button
          onClick={handleBuyNow}
          disabled={loading}
          className="flex-1 rounded-lg bg-blue-700 py-3 font-semibold text-white transition hover:bg-blue-800 disabled:opacity-50"
        >
          ⚡ Mua ngay
        </button>
      </div>

      {error && <p className="mt-2 text-sm text-red-600">{error}</p>}
    </div>
  );
}
