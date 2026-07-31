"use client";
import Link from "next/link";
import Image from "next/image";
import { useCallback, useEffect, useRef, useState } from "react";

export interface HeroSlide {
  eyebrow: string;   // dòng nhỏ phía trên
  title: string;     // tiêu đề lớn
  subtitle: string;  // mô tả ngắn
  price?: string;    // "Chỉ từ 22.490.000₫"
  href: string;
  img?: string;      // ảnh sản phẩm (nền trong suốt càng đẹp)
  bg: string;        // class gradient nền
}

const AUTOPLAY_MS = 5000;

export default function HeroSlider({ slides }: { slides: HeroSlide[] }) {
  const [index, setIndex] = useState(0);
  const touchX = useRef<number | null>(null);
  const timer = useRef<ReturnType<typeof setInterval> | null>(null);

  const go = useCallback(
    (i: number) => setIndex((i + slides.length) % slides.length),
    [slides.length]
  );

  // Autoplay
  useEffect(() => {
    if (slides.length < 2) return;
    timer.current = setInterval(() => go(index + 1), AUTOPLAY_MS);
    return () => { if (timer.current) clearInterval(timer.current); };
  }, [index, go, slides.length]);

  if (!slides.length) return null;

  return (
    <div
      className="group relative overflow-hidden rounded-2xl"
      onTouchStart={(e) => { touchX.current = e.touches[0].clientX; }}
      onTouchEnd={(e) => {
        if (touchX.current === null) return;
        const dx = e.changedTouches[0].clientX - touchX.current;
        if (Math.abs(dx) > 40) go(index + (dx < 0 ? 1 : -1));
        touchX.current = null;
      }}
    >
      {/* Track */}
      <div
        className="flex transition-transform duration-500 ease-out"
        style={{ transform: `translateX(-${index * 100}%)` }}
      >
        {slides.map((s, i) => (
          <Link
            key={i}
            href={s.href}
            className={`relative flex min-h-[210px] w-full shrink-0 items-center overflow-hidden px-6 py-6 sm:min-h-[260px] sm:px-10 lg:min-h-[320px] ${s.bg}`}
          >
            {/* Text */}
            <div className="relative z-10 max-w-[62%] text-white sm:max-w-[55%]">
              <span className="mb-2 inline-block rounded-full bg-white/15 px-3 py-1 text-[11px] font-bold uppercase tracking-wide sm:text-xs">
                {s.eyebrow}
              </span>
              <h2 className="text-xl font-extrabold leading-tight sm:text-3xl lg:text-4xl">
                {s.title}
              </h2>
              <p className="mt-2 hidden text-sm text-blue-100 sm:block">{s.subtitle}</p>
              {s.price && (
                <p className="mt-2 text-base font-extrabold text-accent sm:text-xl">{s.price}</p>
              )}
              <span className="mt-3 inline-block rounded-lg bg-accent px-4 py-2 text-sm font-bold text-dell-deep transition group-hover:brightness-105 sm:mt-4 sm:px-5 sm:py-2.5">
                Xem ngay →
              </span>
            </div>
            {/* Ảnh sản phẩm */}
            {s.img && (
              <div className="absolute right-1 top-1/2 h-[80%] w-[36%] -translate-y-1/2 sm:right-6 sm:h-[85%] sm:w-[40%]">
                <Image
                  src={s.img}
                  alt={s.title}
                  fill
                  sizes="(max-width: 640px) 45vw, 35vw"
                  className="object-contain drop-shadow-2xl"
                  priority={i === 0}
                />
              </div>
            )}
          </Link>
        ))}
      </div>

      {/* Mũi tên — desktop, hiện khi hover */}
      {slides.length > 1 && (
        <>
          <button
            onClick={() => go(index - 1)}
            aria-label="Slide trước"
            className="absolute left-3 top-1/2 hidden h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/20 text-white opacity-0 backdrop-blur transition hover:bg-white/40 group-hover:opacity-100 lg:flex"
          >
            ‹
          </button>
          <button
            onClick={() => go(index + 1)}
            aria-label="Slide sau"
            className="absolute right-3 top-1/2 hidden h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/20 text-white opacity-0 backdrop-blur transition hover:bg-white/40 group-hover:opacity-100 lg:flex"
          >
            ›
          </button>
          {/* Chấm điều hướng */}
          <div className="absolute bottom-3 left-1/2 flex -translate-x-1/2 gap-1.5">
            {slides.map((_, i) => (
              <button
                key={i}
                onClick={() => go(i)}
                aria-label={`Slide ${i + 1}`}
                className={`h-1.5 rounded-full transition-all ${
                  i === index ? "w-5 bg-white" : "w-1.5 bg-white/50"
                }`}
              />
            ))}
          </div>
        </>
      )}
    </div>
  );
}
