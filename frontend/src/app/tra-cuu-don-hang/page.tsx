"use client";
import Link from "next/link";
import { useState } from "react";
import { formatPrice } from "@/lib/wc";

const WP_URL = process.env.NEXT_PUBLIC_WP_URL ?? "http://localhost/DÉLLSTORE";

interface TrackResult {
  order_id: number;
  status: string;
  status_label: string;
  date_created: string;
  total: number;
  payment: string;
  customer: string;
  city: string;
  items: { name: string; quantity: number }[];
}

const STATUS_LABEL_VI: Record<string, string> = {
  pending: "Chờ xác nhận",
  processing: "Đang xử lý & giao hàng",
  "on-hold": "Tạm giữ",
  completed: "Hoàn thành",
  cancelled: "Đã hủy",
  refunded: "Đã hoàn tiền",
  failed: "Thất bại",
};

const STATUS_STYLE: Record<string, string> = {
  pending: "bg-amber-100 text-amber-700",
  processing: "bg-blue-100 text-blue-700",
  "on-hold": "bg-gray-100 text-gray-600",
  completed: "bg-emerald-100 text-emerald-700",
  cancelled: "bg-red-100 text-red-700",
  refunded: "bg-purple-100 text-purple-700",
  failed: "bg-red-100 text-red-700",
};

// Các bước hiển thị tiến trình đơn
const STEPS = ["pending", "processing", "completed"];
const STEP_LABELS = ["Đã tiếp nhận", "Đang xử lý & giao hàng", "Hoàn thành"];

export default function TrackOrderPage() {
  const [orderId, setOrderId] = useState("");
  const [contact, setContact] = useState("");
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");
  const [result, setResult] = useState<TrackResult | null>(null);

  async function onSubmit(e: React.FormEvent) {
    e.preventDefault();
    setError("");
    setResult(null);
    setLoading(true);
    try {
      const res = await fetch(
        `${WP_URL}/wp-json/ds/v1/track?order_id=${encodeURIComponent(orderId.replace(/\D/g, ""))}&contact=${encodeURIComponent(contact.trim())}`
      );
      const data = await res.json();
      if (!res.ok) {
        setError(data?.message ?? "Không tra cứu được đơn hàng.");
      } else {
        setResult(data as TrackResult);
      }
    } catch {
      setError("Không kết nối được máy chủ. Vui lòng thử lại.");
    } finally {
      setLoading(false);
    }
  }

  const stepIndex = result ? STEPS.indexOf(result.status) : -1;

  return (
    <div className="mx-auto max-w-2xl px-3 py-6 sm:px-4 sm:py-10">
      <nav className="mb-3 text-sm text-gray-500">
        <Link href="/" className="hover:text-dell">Trang chủ</Link>
        <span className="mx-2">/</span>
        <span className="text-gray-900">Tra cứu đơn hàng</span>
      </nav>

      <div className="rounded-2xl bg-white p-5 shadow-sm sm:p-8">
        <h1 className="text-2xl font-extrabold text-gray-900">📦 Tra cứu đơn hàng</h1>
        <p className="mt-1 text-sm text-gray-500">
          Nhập mã đơn hàng và email <em>hoặc</em> số điện thoại đã dùng khi đặt hàng.
        </p>

        <form onSubmit={onSubmit} className="mt-5 space-y-3">
          <input
            required
            value={orderId}
            onChange={(e) => setOrderId(e.target.value)}
            placeholder="Mã đơn hàng (vd: 307)"
            className="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm outline-none focus:border-dell"
          />
          <input
            required
            value={contact}
            onChange={(e) => setContact(e.target.value)}
            placeholder="Email hoặc số điện thoại đặt hàng"
            className="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm outline-none focus:border-dell"
          />
          <button
            type="submit"
            disabled={loading}
            className="w-full rounded-lg bg-dell py-3 font-bold text-white transition hover:bg-dell-dark disabled:opacity-50"
          >
            {loading ? "Đang tra cứu…" : "Tra cứu"}
          </button>
        </form>

        {error && (
          <p className="mt-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{error}</p>
        )}

        {result && (
          <div className="mt-6 rounded-xl border border-gray-200">
            {/* Header đơn */}
            <div className="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 px-4 py-3">
              <span className="font-bold text-gray-900">Đơn hàng #{result.order_id}</span>
              <span className={`rounded-full px-3 py-1 text-xs font-bold ${STATUS_STYLE[result.status] ?? "bg-gray-100 text-gray-600"}`}>
                {STATUS_LABEL_VI[result.status] ?? result.status_label}
              </span>
            </div>

            {/* Tiến trình */}
            {stepIndex >= 0 && (
              <div className="flex items-center gap-0 px-4 pt-4">
                {STEPS.map((s, i) => (
                  <div key={s} className="flex flex-1 items-center last:flex-none">
                    <div className="flex flex-col items-center">
                      <span
                        className={`flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold ${
                          i <= stepIndex ? "bg-dell text-white" : "bg-gray-200 text-gray-400"
                        }`}
                      >
                        {i < stepIndex ? "✓" : i + 1}
                      </span>
                      <span className="mt-1 w-20 text-center text-[10px] leading-tight text-gray-500">
                        {STEP_LABELS[i]}
                      </span>
                    </div>
                    {i < STEPS.length - 1 && (
                      <div className={`mx-1 mb-4 h-0.5 flex-1 ${i < stepIndex ? "bg-dell" : "bg-gray-200"}`} />
                    )}
                  </div>
                ))}
              </div>
            )}

            {/* Chi tiết */}
            <div className="space-y-1.5 px-4 py-4 text-sm text-gray-700">
              <p><span className="text-gray-500">Khách hàng:</span> <strong>{result.customer}</strong> — {result.city}</p>
              <p><span className="text-gray-500">Ngày đặt:</span> {result.date_created}</p>
              <p><span className="text-gray-500">Thanh toán:</span> {result.payment}</p>
            </div>

            {/* Sản phẩm */}
            <div className="border-t border-gray-100 px-4 py-3">
              {result.items.map((it, i) => (
                <p key={i} className="flex justify-between gap-3 py-1 text-sm text-gray-700">
                  <span className="line-clamp-1">{it.name}</span>
                  <span className="shrink-0 text-gray-500">×{it.quantity}</span>
                </p>
              ))}
              <p className="mt-2 flex justify-between border-t border-gray-100 pt-2 font-bold">
                <span>Tổng cộng</span>
                <span className="text-sale">{formatPrice(String(result.total), 0)}</span>
              </p>
            </div>
          </div>
        )}

        <p className="mt-6 text-center text-sm text-gray-500">
          Cần hỗ trợ? Gọi <a href="tel:19006789" className="font-bold text-dell">1900.6789</a> (8:00–21:00)
        </p>
      </div>
    </div>
  );
}
