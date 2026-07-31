"use client";
import { useState } from "react";
import Link from "next/link";
import { useCart } from "@/components/CartProvider";
import { placeOrder } from "@/lib/cart-api";
import { formatPrice, decodeEntities } from "@/lib/wc";

export default function CheckoutPage() {
  const { cart, refresh } = useCart();
  const [form, setForm] = useState({
    first_name: "",
    last_name: "",
    phone: "",
    email: "",
    address_1: "",
    city: "",
  });
  const [submitting, setSubmitting] = useState(false);
  const [error, setError] = useState("");
  const [orderId, setOrderId] = useState<number | null>(null);

  function set(k: keyof typeof form) {
    return (e: React.ChangeEvent<HTMLInputElement>) =>
      setForm((f) => ({ ...f, [k]: e.target.value }));
  }

  async function handleSubmit(e: React.FormEvent) {
    e.preventDefault();
    setError("");
    setSubmitting(true);
    try {
      const res = await placeOrder({
        ...form,
        country: "VN",
        postcode: "700000",
      });
      setOrderId(res.order_id);
      await refresh();
    } catch (err) {
      setError(err instanceof Error ? err.message : "Đặt hàng thất bại");
    } finally {
      setSubmitting(false);
    }
  }

  // Đặt hàng thành công
  if (orderId) {
    return (
      <div className="mx-auto max-w-2xl px-4 py-16 text-center">
        <div className="text-6xl">🎉</div>
        <h1 className="mt-4 text-2xl font-bold text-green-700">Đặt hàng thành công!</h1>
        <p className="mt-2 text-gray-600">
          Mã đơn hàng: <strong>#{orderId}</strong> — Chúng tôi sẽ liên hệ xác nhận trong ít phút.
        </p>
        <Link
          href="/"
          className="mt-6 inline-block rounded-lg bg-blue-700 px-6 py-3 font-semibold text-white hover:bg-blue-800"
        >
          Về trang chủ
        </Link>
      </div>
    );
  }

  if (!cart || cart.items.length === 0) {
    return (
      <div className="mx-auto max-w-2xl px-4 py-16 text-center">
        <h1 className="text-xl font-bold text-gray-900">Giỏ hàng trống</h1>
        <Link href="/" className="mt-4 inline-block text-blue-700 hover:underline">
          ← Quay lại mua sắm
        </Link>
      </div>
    );
  }

  const mu = cart.totals.currency_minor_unit;
  const inputCls =
    "w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm outline-none focus:border-blue-600";

  return (
    <div className="mx-auto max-w-5xl px-4 py-8">
      <h1 className="mb-6 text-2xl font-bold text-gray-900">Thanh toán</h1>

      <form onSubmit={handleSubmit} className="grid gap-6 lg:grid-cols-3">
        {/* Form */}
        <div className="space-y-4 rounded-lg bg-white p-6 shadow-sm lg:col-span-2">
          <h2 className="text-lg font-bold text-gray-900">Thông tin giao hàng</h2>
          <div className="grid gap-4 sm:grid-cols-2">
            <input required placeholder="Họ *" value={form.last_name} onChange={set("last_name")} className={inputCls} />
            <input required placeholder="Tên *" value={form.first_name} onChange={set("first_name")} className={inputCls} />
          </div>
          <div className="grid gap-4 sm:grid-cols-2">
            <input required type="tel" placeholder="Số điện thoại *" value={form.phone} onChange={set("phone")} className={inputCls} />
            <input required type="email" placeholder="Email *" value={form.email} onChange={set("email")} className={inputCls} />
          </div>
          <input required placeholder="Địa chỉ (số nhà, đường, phường/xã) *" value={form.address_1} onChange={set("address_1")} className={inputCls} />
          <input required placeholder="Tỉnh / Thành phố *" value={form.city} onChange={set("city")} className={inputCls} />

          <h2 className="pt-2 text-lg font-bold text-gray-900">Phương thức thanh toán</h2>
          <label className="flex items-center gap-3 rounded-lg border-2 border-blue-600 bg-blue-50 p-4">
            <input type="radio" checked readOnly />
            <div>
              <div className="font-semibold text-gray-900">Thanh toán khi nhận hàng (COD)</div>
              <div className="text-sm text-gray-500">Kiểm tra hàng trước khi thanh toán</div>
            </div>
          </label>

          {error && (
            <p className="rounded-lg bg-red-50 p-3 text-sm text-red-700">{error}</p>
          )}
        </div>

        {/* Summary */}
        <div className="h-fit rounded-lg bg-white p-5 shadow-sm">
          <h2 className="mb-4 text-lg font-bold text-gray-900">Đơn hàng</h2>
          <ul className="space-y-2 text-sm">
            {cart.items.map((item) => (
              <li key={item.key} className="flex justify-between gap-2">
                <span className="line-clamp-1 text-gray-700">
                  {decodeEntities(item.name)} ×{item.quantity}
                </span>
                <span className="shrink-0 font-medium">
                  {formatPrice(item.totals.line_total, item.totals.currency_minor_unit)}
                </span>
              </li>
            ))}
          </ul>
          <div className="mt-4 flex justify-between border-t border-gray-100 pt-3 text-base font-bold">
            <span>Tổng cộng</span>
            <span className="text-red-600">{formatPrice(cart.totals.total_price, mu)}</span>
          </div>
          <button
            type="submit"
            disabled={submitting}
            className="mt-4 w-full rounded-lg bg-red-600 py-3 font-bold text-white hover:bg-red-700 disabled:opacity-50"
          >
            {submitting ? "Đang xử lý…" : "ĐẶT HÀNG"}
          </button>
        </div>
      </form>
    </div>
  );
}
