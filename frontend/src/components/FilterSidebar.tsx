"use client";
import { usePathname, useRouter, useSearchParams } from "next/navigation";
import { useEffect, useState } from "react";
import type { FilterGroup } from "@/lib/filters";

const PRICE_RANGES = [
  { label: "Dưới 10 triệu", min: "0", max: "10000000" },
  { label: "10 – 20 triệu", min: "10000000", max: "20000000" },
  { label: "20 – 30 triệu", min: "20000000", max: "30000000" },
  { label: "30 – 50 triệu", min: "30000000", max: "50000000" },
  { label: "Trên 50 triệu", min: "50000000", max: "" },
];

function FilterContent({
  groups,
  onNavigate,
}: {
  groups: FilterGroup[];
  onNavigate?: () => void;
}) {
  const router = useRouter();
  const pathname = usePathname();
  const sp = useSearchParams();

  const selected = (key: string): string[] =>
    (sp.get(key) ?? "").split(",").filter(Boolean);

  function push(params: URLSearchParams) {
    params.delete("page"); // đổi filter → về trang 1
    const qs = params.toString();
    router.push(qs ? `${pathname}?${qs}` : pathname, { scroll: false });
    onNavigate?.();
  }

  function toggle(key: string, value: string) {
    const params = new URLSearchParams(sp.toString());
    const cur = selected(key);
    const next = cur.includes(value) ? cur.filter((v) => v !== value) : [...cur, value];
    if (next.length) params.set(key, next.join(","));
    else params.delete(key);
    push(params);
  }

  function setPrice(min: string, max: string) {
    const params = new URLSearchParams(sp.toString());
    const isActive = sp.get("min") === min && (sp.get("max") ?? "") === max;
    if (isActive) {
      params.delete("min");
      params.delete("max");
    } else {
      params.set("min", min);
      if (max) params.set("max", max);
      else params.delete("max");
    }
    push(params);
  }

  function clearAll() {
    const params = new URLSearchParams(sp.toString());
    ["min", "max", ...groups.map((g) => g.key)].forEach((k) => params.delete(k));
    push(params);
  }

  const hasFilter =
    !!sp.get("min") || !!sp.get("max") || groups.some((g) => selected(g.key).length > 0);

  const checkbox =
    "h-4 w-4 shrink-0 rounded border-gray-300 accent-[#0076ce]";

  return (
    <div className="divide-y divide-gray-100">
      {/* Khoảng giá */}
      <div className="pb-4">
        <h3 className="mb-2.5 text-sm font-bold text-gray-900">Khoảng giá</h3>
        <div className="space-y-1.5">
          {PRICE_RANGES.map((r) => {
            const active = sp.get("min") === r.min && (sp.get("max") ?? "") === r.max;
            return (
              <button
                key={r.label}
                onClick={() => setPrice(r.min, r.max)}
                className={`block w-full rounded-lg border px-3 py-1.5 text-left text-[13px] transition ${
                  active
                    ? "border-dell bg-dell-light font-semibold text-dell"
                    : "border-gray-200 text-gray-600 hover:border-dell hover:text-dell"
                }`}
              >
                {r.label}
              </button>
            );
          })}
        </div>
      </div>

      {/* Nhóm thuộc tính */}
      {groups.map((g) => (
        <div key={g.key} className="py-4">
          <h3 className="mb-2.5 text-sm font-bold text-gray-900">{g.label}</h3>
          <div className="space-y-2">
            {g.options.map((o) => (
              <label
                key={o.value}
                className="flex cursor-pointer items-center gap-2.5 text-[13px] text-gray-700 hover:text-dell"
              >
                <input
                  type="checkbox"
                  className={checkbox}
                  checked={selected(g.key).includes(o.value)}
                  onChange={() => toggle(g.key, o.value)}
                />
                {o.label}
              </label>
            ))}
          </div>
        </div>
      ))}

      {hasFilter && (
        <div className="pt-4">
          <button
            onClick={clearAll}
            className="w-full rounded-lg border border-sale py-2 text-sm font-semibold text-sale transition hover:bg-red-50"
          >
            ✕ Xóa tất cả bộ lọc
          </button>
        </div>
      )}
    </div>
  );
}

export default function FilterSidebar({
  groups,
  variant = "desktop",
}: {
  groups: FilterGroup[];
  variant?: "desktop" | "mobile";
}) {
  const [open, setOpen] = useState(false);
  const sp = useSearchParams();

  // Đếm số filter đang bật để hiện badge trên nút mobile
  const activeCount =
    groups.reduce((n, g) => n + ((sp.get(g.key) ?? "").split(",").filter(Boolean).length), 0) +
    (sp.get("min") || sp.get("max") ? 1 : 0);

  useEffect(() => {
    document.body.style.overflow = open ? "hidden" : "";
    return () => { document.body.style.overflow = ""; };
  }, [open]);

  if (variant === "desktop") {
    return (
      <aside className="hidden h-fit rounded-xl bg-white p-4 shadow-sm lg:sticky lg:top-[120px] lg:block">
        <h2 className="mb-3 flex items-center gap-2 border-b border-gray-100 pb-3 text-base font-extrabold text-gray-900">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round">
            <path d="M4 6h16M7 12h10M10 18h4" />
          </svg>
          Bộ lọc
        </h2>
        <FilterContent groups={groups} />
      </aside>
    );
  }

  return (
    <>
      {/* ══ Mobile: nút mở + bottom sheet ══ */}
      <button
        onClick={() => setOpen(true)}
        className="flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-700 lg:hidden"
      >
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round">
          <path d="M4 6h16M7 12h10M10 18h4" />
        </svg>
        Lọc
        {activeCount > 0 && (
          <span className="flex h-5 w-5 items-center justify-center rounded-full bg-dell text-[11px] font-bold text-white">
            {activeCount}
          </span>
        )}
      </button>

      {/* Overlay */}
      <div
        onClick={() => setOpen(false)}
        className={`fixed inset-0 z-[60] bg-black/50 transition-opacity lg:hidden ${
          open ? "opacity-100" : "pointer-events-none opacity-0"
        }`}
      />
      {/* Bottom sheet */}
      <div
        className={`fixed inset-x-0 bottom-0 z-[70] max-h-[80vh] overflow-y-auto rounded-t-2xl bg-white transition-transform duration-300 lg:hidden ${
          open ? "translate-y-0" : "translate-y-full"
        }`}
      >
        <div className="sticky top-0 flex items-center justify-between border-b border-gray-100 bg-white px-4 py-3">
          <h2 className="text-base font-extrabold text-gray-900">Bộ lọc sản phẩm</h2>
          <button
            onClick={() => setOpen(false)}
            aria-label="Đóng bộ lọc"
            className="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-gray-600"
          >
            ✕
          </button>
        </div>
        <div className="p-4">
          <FilterContent groups={groups} />
        </div>
        <div className="sticky bottom-0 border-t border-gray-100 bg-white p-3">
          <button
            onClick={() => setOpen(false)}
            className="w-full rounded-lg bg-dell py-3 font-bold text-white"
          >
            Xem kết quả
          </button>
        </div>
      </div>
    </>
  );
}
