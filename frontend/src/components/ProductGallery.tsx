"use client";
import Image from "next/image";
import { useEffect, useRef, useState } from "react";
import type { WCImage } from "@/lib/types";
import { maskMediaUrl } from "@/lib/wc";

export default function ProductGallery({
  images,
  name,
}: {
  images: WCImage[];
  name: string;
}) {
  const [active, setActive] = useState(0);
  const [lightbox, setLightbox] = useState(false);
  const touchX = useRef<number | null>(null);

  const go = (i: number) => setActive((i + images.length) % images.length);

  // Khóa scroll + phím tắt khi mở lightbox
  useEffect(() => {
    document.body.style.overflow = lightbox ? "hidden" : "";
    if (!lightbox) return;
    const onKey = (e: KeyboardEvent) => {
      if (e.key === "Escape") setLightbox(false);
      if (e.key === "ArrowRight") go(active + 1);
      if (e.key === "ArrowLeft") go(active - 1);
    };
    window.addEventListener("keydown", onKey);
    return () => {
      window.removeEventListener("keydown", onKey);
      document.body.style.overflow = "";
    };
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [lightbox, active]);

  if (!images.length) {
    return (
      <div className="flex aspect-square items-center justify-center rounded-xl bg-gray-100 text-gray-400">
        Chưa có ảnh
      </div>
    );
  }

  const current = images[active];
  const arrow =
    "absolute top-1/2 z-10 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full bg-white/80 text-lg text-gray-700 shadow transition hover:bg-white";

  return (
    <div className="min-w-0">
      {/* Ảnh chính */}
      <div
        className="group relative aspect-square w-full cursor-zoom-in overflow-hidden rounded-xl bg-white"
        onClick={() => setLightbox(true)}
        onTouchStart={(e) => { touchX.current = e.touches[0].clientX; }}
        onTouchEnd={(e) => {
          if (touchX.current === null) return;
          const dx = e.changedTouches[0].clientX - touchX.current;
          if (Math.abs(dx) > 40) go(active + (dx < 0 ? 1 : -1));
          touchX.current = null;
        }}
      >
        <Image
          src={maskMediaUrl(current.src)}
          alt={current.alt || name}
          fill
          sizes="(max-width: 1024px) 100vw, 50vw"
          className="object-contain p-3"
          priority
        />
        {images.length > 1 && (
          <>
            <button
              onClick={(e) => { e.stopPropagation(); go(active - 1); }}
              aria-label="Ảnh trước"
              className={`${arrow} left-2 opacity-0 group-hover:opacity-100`}
            >
              ‹
            </button>
            <button
              onClick={(e) => { e.stopPropagation(); go(active + 1); }}
              aria-label="Ảnh sau"
              className={`${arrow} right-2 opacity-0 group-hover:opacity-100`}
            >
              ›
            </button>
            <span className="absolute bottom-2 right-2 rounded-full bg-black/55 px-2.5 py-0.5 text-xs font-medium text-white">
              {active + 1}/{images.length}
            </span>
          </>
        )}
        {/* Hint zoom */}
        <span className="absolute bottom-2 left-2 hidden rounded-full bg-black/55 px-2.5 py-0.5 text-xs text-white opacity-0 transition group-hover:opacity-100 sm:block">
          🔍 Bấm để phóng to
        </span>
      </div>

      {/* Thumbnails */}
      {images.length > 1 && (
        <div className="mt-3 flex gap-2 overflow-x-auto pb-1">
          {images.map((img, i) => (
            <button
              key={img.id || i}
              onClick={() => setActive(i)}
              aria-label={`Ảnh ${i + 1}`}
              className={`relative h-16 w-16 shrink-0 overflow-hidden rounded-lg border-2 bg-white transition ${
                i === active ? "border-dell" : "border-gray-200 hover:border-gray-400"
              }`}
            >
              <Image
                src={maskMediaUrl(img.thumbnail || img.src)}
                alt=""
                fill
                sizes="64px"
                className="object-contain"
              />
            </button>
          ))}
        </div>
      )}

      {/* ══ Lightbox ══ */}
      {lightbox && (
        <div
          className="fixed inset-0 z-[90] flex items-center justify-center bg-black/90"
          onClick={() => setLightbox(false)}
        >
          <button
            onClick={() => setLightbox(false)}
            aria-label="Đóng"
            className="absolute right-4 top-4 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-white/15 text-xl text-white hover:bg-white/30"
          >
            ✕
          </button>
          {images.length > 1 && (
            <>
              <button
                onClick={(e) => { e.stopPropagation(); go(active - 1); }}
                aria-label="Ảnh trước"
                className="absolute left-3 top-1/2 z-10 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/15 text-2xl text-white hover:bg-white/30"
              >
                ‹
              </button>
              <button
                onClick={(e) => { e.stopPropagation(); go(active + 1); }}
                aria-label="Ảnh sau"
                className="absolute right-3 top-1/2 z-10 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/15 text-2xl text-white hover:bg-white/30"
              >
                ›
              </button>
            </>
          )}
          <div
            className="relative h-[82vh] w-[92vw]"
            onClick={(e) => e.stopPropagation()}
            onTouchStart={(e) => { touchX.current = e.touches[0].clientX; }}
            onTouchEnd={(e) => {
              if (touchX.current === null) return;
              const dx = e.changedTouches[0].clientX - touchX.current;
              if (Math.abs(dx) > 40) go(active + (dx < 0 ? 1 : -1));
              touchX.current = null;
            }}
          >
            <Image
              src={maskMediaUrl(current.src)}
              alt={current.alt || name}
              fill
              sizes="92vw"
              className="object-contain"
            />
          </div>
          <span className="absolute bottom-5 left-1/2 -translate-x-1/2 rounded-full bg-white/15 px-3 py-1 text-sm text-white">
            {active + 1} / {images.length}
          </span>
        </div>
      )}
    </div>
  );
}
