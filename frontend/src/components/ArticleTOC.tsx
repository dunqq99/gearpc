"use client";
import { useEffect, useRef, useState } from "react";
import type { TocItem } from "@/lib/toc";

/**
 * Mục lục bài viết kiểu FixedTOC:
 * - Hộp mục lục inline đầu bài (thu gọn được)
 * - Cuộn qua hộp → hiện nút nổi cố định góc phải, bấm mở panel mục lục
 * - Tự highlight mục đang đọc (IntersectionObserver)
 */
export default function ArticleTOC({ items }: { items: TocItem[] }) {
  const [collapsed, setCollapsed] = useState(false);
  const [fixedOpen, setFixedOpen] = useState(false);
  const [showFab, setShowFab] = useState(false);
  const [activeId, setActiveId] = useState("");
  const boxRef = useRef<HTMLElement | null>(null);

  // Hiện nút nổi khi hộp inline ra khỏi màn hình
  useEffect(() => {
    const box = boxRef.current;
    if (!box) return;
    const io = new IntersectionObserver(
      ([entry]) => setShowFab(!entry.isIntersecting && entry.boundingClientRect.top < 0),
      { threshold: 0 }
    );
    io.observe(box);
    return () => io.disconnect();
  }, []);

  // Theo dõi heading đang đọc
  useEffect(() => {
    const headings = items
      .map((i) => document.getElementById(i.id))
      .filter(Boolean) as HTMLElement[];
    if (!headings.length) return;
    const io = new IntersectionObserver(
      (entries) => {
        for (const e of entries) {
          if (e.isIntersecting) { setActiveId(e.target.id); break; }
        }
      },
      { rootMargin: "-100px 0px -70% 0px" }
    );
    headings.forEach((h) => io.observe(h));
    return () => io.disconnect();
  }, [items]);

  if (!items.length) return null;

  function jump(id: string) {
    document.getElementById(id)?.scrollIntoView({ behavior: "smooth" });
    setFixedOpen(false);
  }

  const list = (compact = false) => (
    <ol className={compact ? "space-y-1" : "space-y-1.5"}>
      {items.map((item, i) => (
        <li key={item.id} className={item.level === 3 ? "pl-4" : ""}>
          <button
            onClick={() => jump(item.id)}
            className={`flex w-full gap-2 rounded px-2 py-1 text-left text-[13.5px] leading-snug transition ${
              activeId === item.id
                ? "bg-blue-50 font-semibold text-blue-700"
                : "text-gray-600 hover:text-blue-700"
            }`}
          >
            <span className="shrink-0 font-semibold text-blue-700/60">{i + 1}.</span>
            <span>{item.text}</span>
          </button>
        </li>
      ))}
    </ol>
  );

  return (
    <>
      {/* ══ Hộp mục lục inline ══ */}
      <section
        ref={boxRef}
        className="mt-5 rounded-xl border border-blue-700/15 bg-blue-50/50 p-4"
      >
        <button
          onClick={() => setCollapsed(!collapsed)}
          className="flex w-full items-center justify-between text-left"
        >
          <span className="flex items-center gap-2 font-extrabold text-gray-900">
            📑 Mục lục bài viết
          </span>
          <span className={`text-gray-500 transition-transform ${collapsed ? "" : "rotate-180"}`}>
            ▾
          </span>
        </button>
        {!collapsed && <div className="mt-3">{list()}</div>}
      </section>

      {/* ══ Nút nổi + panel cố định ══ */}
      <div
        className={`fixed bottom-20 right-3 z-50 transition-all lg:bottom-6 lg:right-6 ${
          showFab ? "translate-y-0 opacity-100" : "pointer-events-none translate-y-3 opacity-0"
        }`}
      >
        {/* Panel */}
        {fixedOpen && (
          <div className="absolute bottom-14 right-0 max-h-[55vh] w-[290px] overflow-y-auto rounded-xl border border-gray-200 bg-white p-3.5 shadow-2xl">
            <p className="mb-2 flex items-center justify-between font-extrabold text-gray-900">
              📑 Mục lục
              <button
                onClick={() => setFixedOpen(false)}
                aria-label="Đóng mục lục"
                className="flex h-6 w-6 items-center justify-center rounded-full bg-gray-100 text-xs text-gray-500"
              >
                ✕
              </button>
            </p>
            {list(true)}
          </div>
        )}
        {/* FAB */}
        <button
          onClick={() => setFixedOpen(!fixedOpen)}
          aria-label="Mở mục lục"
          className="flex h-12 w-12 items-center justify-center rounded-full bg-blue-700 text-xl text-white shadow-lg transition hover:bg-blue-800"
        >
          {fixedOpen ? "✕" : "☰"}
        </button>
      </div>
    </>
  );
}
