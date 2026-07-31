"use client";
import { useEffect, useState } from "react";

/** Đếm ngược đến hết ngày hôm nay (flash sale reset mỗi ngày) */
export default function Countdown() {
  const [left, setLeft] = useState<number | null>(null);

  useEffect(() => {
    function tick() {
      const now = new Date();
      const end = new Date(now);
      end.setHours(23, 59, 59, 999);
      setLeft(Math.max(0, end.getTime() - now.getTime()));
    }
    tick();
    const t = setInterval(tick, 1000);
    return () => clearInterval(t);
  }, []);

  // Chưa hydrate xong → giữ chỗ tránh layout shift
  if (left === null) {
    return <span className="inline-block w-[108px]" />;
  }

  const h = Math.floor(left / 3600000);
  const m = Math.floor((left % 3600000) / 60000);
  const s = Math.floor((left % 60000) / 1000);

  const cell = "flex h-7 min-w-7 items-center justify-center rounded bg-white px-1 text-sm font-extrabold text-sale";

  return (
    <span className="flex items-center gap-1">
      <span className={cell}>{String(h).padStart(2, "0")}</span>
      <span className="font-bold text-white">:</span>
      <span className={cell}>{String(m).padStart(2, "0")}</span>
      <span className="font-bold text-white">:</span>
      <span className={cell}>{String(s).padStart(2, "0")}</span>
    </span>
  );
}
