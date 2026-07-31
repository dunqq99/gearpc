"use client";
import Link from "next/link";
import Image from "next/image";
import { useCart } from "@/components/CartProvider";
import { formatPrice, decodeEntities, maskMediaUrl } from "@/lib/wc";

export default function CartPage() {
  const { cart, loading, updateItem, removeItem } = useCart();

  if (!cart || cart.items.length === 0) {
    return (
      <div className="mx-auto max-w-3xl px-4 py-16 text-center">
        <div className="text-6xl">🛒</div>
        <h1 className="mt-4 text-xl font-bold text-gray-900">Giỏ hàng trống</h1>
        <p className="mt-2 text-gray-500">Hãy thêm sản phẩm vào giỏ để tiếp tục.</p>
        <Link
          href="/"
          className="mt-6 inline-block rounded-lg bg-blue-700 px-6 py-3 font-semibold text-white hover:bg-blue-800"
        >
          Tiếp tục mua sắm
        </Link>
      </div>
    );
  }

  const mu = cart.totals.currency_minor_unit;

  return (
    <div className="mx-auto max-w-5xl px-4 py-8">
      <h1 className="mb-6 text-2xl font-bold text-gray-900">
        Giỏ hàng ({cart.items_count} sản phẩm)
      </h1>

      <div className="grid gap-6 lg:grid-cols-3">
        {/* Items */}
        <div className="space-y-3 lg:col-span-2">
          {cart.items.map((item) => (
            <div key={item.key} className="flex gap-4 rounded-lg bg-white p-4 shadow-sm">
              <div className="relative h-20 w-20 shrink-0 overflow-hidden rounded bg-gray-50">
                {item.images[0] && (
                  <Image
                    src={maskMediaUrl(item.images[0].thumbnail || item.images[0].src)}
                    alt={decodeEntities(item.name)}
                    fill
                    sizes="80px"
                    className="object-contain"
                  />
                )}
              </div>
              <div className="min-w-0 flex-1">
                <h3 className="line-clamp-2 text-sm font-medium text-gray-800">{decodeEntities(item.name)}</h3>
                <div className="mt-1 text-sm font-bold text-red-600">
                  {formatPrice(item.prices.price, item.prices.currency_minor_unit)}
                </div>
                <div className="mt-2 flex items-center gap-3">
                  <div className="flex items-center rounded border border-gray-300">
                    <button
                      disabled={loading}
                      onClick={() => updateItem(item.key, Math.max(1, item.quantity - 1))}
                      className="px-2.5 py-1 hover:bg-gray-100 disabled:opacity-50"
                    >
                      −
                    </button>
                    <span className="w-8 text-center text-sm">{item.quantity}</span>
                    <button
                      disabled={loading}
                      onClick={() => updateItem(item.key, item.quantity + 1)}
                      className="px-2.5 py-1 hover:bg-gray-100 disabled:opacity-50"
                    >
                      +
                    </button>
                  </div>
                  <button
                    disabled={loading}
                    onClick={() => removeItem(item.key)}
                    className="text-sm text-red-600 hover:underline disabled:opacity-50"
                  >
                    Xóa
                  </button>
                </div>
              </div>
              <div className="text-right text-sm font-bold text-gray-900">
                {formatPrice(item.totals.line_total, item.totals.currency_minor_unit)}
              </div>
            </div>
          ))}
        </div>

        {/* Summary */}
        <div className="h-fit rounded-lg bg-white p-5 shadow-sm">
          <h2 className="mb-4 text-lg font-bold text-gray-900">Tổng đơn hàng</h2>
          <div className="flex justify-between border-t border-gray-100 py-3 text-base font-bold">
            <span>Tổng cộng</span>
            <span className="text-red-600">{formatPrice(cart.totals.total_price, mu)}</span>
          </div>
          <Link
            href="/thanh-toan"
            className="mt-4 block rounded-lg bg-blue-700 py-3 text-center font-semibold text-white hover:bg-blue-800"
          >
            Tiến hành thanh toán
          </Link>
          <Link
            href="/"
            className="mt-2 block py-2 text-center text-sm text-blue-700 hover:underline"
          >
            ← Tiếp tục mua sắm
          </Link>
        </div>
      </div>
    </div>
  );
}
