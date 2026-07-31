import type { WCAttribute } from "@/lib/types";

/**
 * Chip thông số trên thẻ sản phẩm (kiểu GearVN):
 * [CPU] i7-150U   [GPU] RTX 4060
 * [RAM] 16GB      [SSD] 512GB
 */

const CHIP_CONFIG: {
  taxonomy: string;
  icon: string;
  max: number;
  prefer?: RegExp;  // term phải khớp mới được ưu tiên
  exclude?: RegExp; // term khớp sẽ bị loại
}[] = [
  {
    taxonomy: "pa_cpu",
    icon: "cpu",
    max: 1,
    prefer: /core|ryzen|ultra|xeon|i[3579][- ]|celeron|pentium|athlon|snapdragon/i,
  },
  {
    taxonomy: "pa_gpu",
    icon: "gpu",
    max: 1,
    prefer: /rtx|gtx|radeon|arc|iris|graphics|rx ?\d|nvidia|amd|intel/i,
    exclude: /hdmi|displayport|d-sub|vga port|cổng/i,
  },
  {
    taxonomy: "pa_ram",
    icon: "ram",
    max: 1,
    prefer: /\d+\s?GB/i,
  },
  {
    taxonomy: "pa_o-cung",
    icon: "ssd",
    max: 1,
    prefer: /\d+\s?(GB|TB)/i,
  },
  {
    taxonomy: "pa_man-hinh",
    icon: "screen",
    max: 4, // màn hình không có CPU/RAM nên dùng đủ 4 slot
    prefer: /\d+\s?(inch|hz)|\b[248]k\b|qhd|fhd|uhd|wqhd|ips|oled|\bva\b/i,
    exclude: /in x|đóng gói/i,
  },
];

// Icon nhỏ 12px, nét mảnh màu xám (stroke=currentColor)
function Icon({ name }: { name: string }) {
  const common = {
    width: 12,
    height: 12,
    viewBox: "0 0 24 24",
    fill: "none",
    stroke: "currentColor",
    strokeWidth: 2,
    strokeLinecap: "round" as const,
    strokeLinejoin: "round" as const,
    className: "shrink-0",
  };
  switch (name) {
    case "cpu":
      return (
        <svg {...common}>
          <rect x="5" y="5" width="14" height="14" rx="2" />
          <rect x="10" y="10" width="4" height="4" />
          <path d="M9 2v3M15 2v3M9 19v3M15 19v3M2 9h3M2 15h3M19 9h3M19 15h3" />
        </svg>
      );
    case "gpu":
      return (
        <svg {...common}>
          <rect x="2" y="7" width="19" height="11" rx="2" />
          <circle cx="9" cy="12.5" r="2.5" />
          <circle cx="16" cy="12.5" r="2.5" />
          <path d="M2 7V5" />
        </svg>
      );
    case "ram":
      return (
        <svg {...common}>
          <rect x="3" y="8" width="18" height="9" rx="1" />
          <path d="M7 17v3M12 17v3M17 17v3M7 8v3M11 8v3M15 8v3" />
        </svg>
      );
    case "ssd":
      return (
        <svg {...common}>
          <rect x="4" y="4" width="16" height="16" rx="2" />
          <path d="M8 8h8M8 12h8M8 16h4" />
        </svg>
      );
    case "screen":
      return (
        <svg {...common}>
          <rect x="2" y="4" width="20" height="13" rx="2" />
          <path d="M8 21h8M12 17v4" />
        </svg>
      );
    default:
      return null;
  }
}

/** Chọn term gọn nhất, loại term rác ("-", quá ngắn/dài, khớp exclude) */
function pickTerms(
  terms: { name: string }[],
  max: number,
  prefer?: RegExp,
  exclude?: RegExp
): string[] {
  let cleaned = terms
    .map((t) => shorten(t.name))
    .filter((v) => v.length >= 2 && v !== "-")
    .filter((v) => !exclude || !exclude.test(v));

  // Nếu có term khớp prefer thì chỉ dùng nhóm đó (loại term lạc chủ đề)
  if (prefer) {
    const matched = cleaned.filter((v) => prefer.test(v));
    if (matched.length) cleaned = matched;
    else return []; // không có term đúng chủ đề → bỏ chip còn hơn hiện rác
  }

  // Term ngắn gọn thường là bản compact: "i7-150U" thay vì cả dòng spec
  cleaned.sort((a, b) => a.length - b.length);
  return [...new Set(cleaned)].slice(0, max);
}

/** Rút gọn giá trị: bỏ phần trong ngoặc, gọn khoảng trắng, chặn tối đa 60 ký tự */
function shorten(v: string): string {
  return v
    .replace(/\(.*?\)/g, "")
    .replace(/\s+/g, " ")
    .trim()
    .slice(0, 60);
}

export default function SpecChips({ attributes }: { attributes: WCAttribute[] }) {
  const chips: { icon: string; label: string }[] = [];

  for (const cfg of CHIP_CONFIG) {
    if (chips.length >= 4) break;
    const attr = attributes.find((a) => a.taxonomy === cfg.taxonomy);
    if (!attr?.terms?.length) continue;
    for (const label of pickTerms(attr.terms, cfg.max, cfg.prefer, cfg.exclude)) {
      if (chips.length >= 4) break;
      chips.push({ icon: cfg.icon, label });
    }
  }

  if (!chips.length) return null;

  return (
    <div className="mt-2 grid grid-cols-2 gap-1">
      {chips.map((c, i) => (
        <span
          key={i}
          className="flex items-center gap-1 rounded bg-gray-100 px-1.5 py-0.5 text-[11px] text-gray-600"
          title={c.label}
        >
          <Icon name={c.icon} />
          <span className="truncate">{c.label}</span>
        </span>
      ))}
    </div>
  );
}
