// Gom attribute terms (chuỗi dài lộn xộn từ scraper) thành nhóm lọc sạch
// kiểu GearVN: "Core i5", "16GB", "512GB", "NVIDIA rời"…
// Lọc bằng term_id qua Store API: attributes[i][attribute] + attributes[i][term_id][]

const WP_URL = process.env.NEXT_PUBLIC_WP_URL || "https://cms.1tool.vn";
const STORE_API = `${WP_URL}/wp-json/wc/store/v1`;

export interface FilterOption {
  value: string;      // key trên URL, vd "core-i5"
  label: string;      // hiển thị, vd "Core i5"
  termIds: number[];  // term ids thuộc nhóm này
}

export interface FilterGroup {
  key: string;        // param URL: cpu | ram | ssd | gpu
  label: string;
  taxonomy: string;
  options: FilterOption[];
}

interface WCTerm { id: number; name: string; count: number }

/* ─── Định nghĩa nhóm: term khớp regex ĐẦU TIÊN sẽ thuộc nhóm đó ─── */
const GROUP_DEFS: {
  key: string;
  label: string;
  taxonomy: string;
  buckets: { value: string; label: string; match: RegExp }[];
}[] = [
  {
    key: "cpu",
    label: "CPU",
    taxonomy: "pa_cpu",
    buckets: [
      { value: "core-ultra", label: "Core Ultra", match: /ultra/i },
      { value: "core-i3", label: "Core i3", match: /i3[- ]?\d|core\s*i3/i },
      { value: "core-i5", label: "Core i5", match: /i5[- ]?\d|core\s*i5/i },
      { value: "core-i7", label: "Core i7", match: /i7[- ]?\d|core\s*i7/i },
      { value: "core-i9", label: "Core i9", match: /i9[- ]?\d|core\s*i9/i },
      { value: "core-series", label: "Core 5/7 (thế hệ mới)", match: /\bcore\s+[357]\b/i },
      { value: "xeon", label: "Intel Xeon", match: /xeon/i },
      { value: "ryzen", label: "AMD Ryzen", match: /ryzen/i },
    ],
  },
  {
    key: "ram",
    label: "RAM",
    taxonomy: "pa_ram",
    buckets: [
      { value: "8gb", label: "8GB", match: /(?<!\d)8\s?gb/i },
      { value: "16gb", label: "16GB", match: /(?<!\d)16\s?gb/i },
      { value: "32gb", label: "32GB", match: /(?<!\d)32\s?gb/i },
      { value: "64gb", label: "64GB trở lên", match: /(?<!\d)(64|128)\s?gb/i },
    ],
  },
  {
    key: "ssd",
    label: "Ổ cứng",
    taxonomy: "pa_o-cung",
    buckets: [
      { value: "256gb", label: "256GB", match: /256\s?gb/i },
      { value: "512gb", label: "512GB", match: /512\s?gb/i },
      { value: "1tb", label: "1TB trở lên", match: /[12]\s?tb/i },
    ],
  },
  {
    key: "gpu",
    label: "Card đồ họa",
    taxonomy: "pa_gpu",
    buckets: [
      { value: "nvidia", label: "NVIDIA (card rời)", match: /rtx|gtx|nvidia|quadro/i },
      { value: "amd", label: "AMD Radeon", match: /radeon|\brx\s?\d/i },
      { value: "onboard", label: "Onboard (Intel/Iris/Arc)", match: /intel|iris|uhd|arc|graphics/i },
    ],
  },
  {
    key: "kich-thuoc",
    label: "Kích thước màn hình",
    taxonomy: "pa_man-hinh",
    buckets: [
      { value: "13-14-inch", label: "13 - 14 inch", match: /13(\.\d)?\s?inch|14(\.\d)?\s?inch/i },
      { value: "15-16-inch", label: "15 - 16 inch", match: /15(\.\d)?\s?inch|16(\.\d)?\s?inch/i },
      { value: "24-inch", label: "24 inch", match: /24\s?inch|23\.8/i },
      { value: "27-inch", label: "27 inch", match: /27\s?inch/i },
      { value: "32-inch", label: "32 inch", match: /32\s?inch/i },
      { value: "34-38-inch", label: "34 - 38 inch (Ultrawide)", match: /34\s?inch|38\s?inch/i },
    ],
  },
  {
    key: "do-phan-giai",
    label: "Độ phân giải",
    taxonomy: "pa_man-hinh",
    buckets: [
      { value: "fhd", label: "FHD / FHD+", match: /fhd|1920\s?x|1920\s?\*/i },
      { value: "2k", label: "2K (QHD/WQXGA)", match: /2k|qhd|wqxga|2560\s?x/i },
      { value: "4k", label: "4K (UHD)", match: /4k|uhd|3840\s?x/i },
    ],
  },
  {
    key: "tan-so-quet",
    label: "Tần số quét",
    taxonomy: "pa_man-hinh",
    buckets: [
      { value: "60hz", label: "60Hz", match: /60hz/i },
      { value: "120hz", label: "120Hz", match: /120hz/i },
      { value: "144hz", label: "144Hz", match: /144hz/i },
      { value: "165hz-up", label: "165Hz trở lên", match: /165hz|240hz|360hz/i },
    ],
  },
];

/* ─── Fetch toàn bộ terms của một attribute (có phân trang) ─── */
async function fetchTerms(attributeId: number): Promise<WCTerm[]> {
  const all: WCTerm[] = [];
  for (let page = 1; page <= 3; page++) {
    const res = await fetch(
      `${STORE_API}/products/attributes/${attributeId}/terms?per_page=100&page=${page}`,
      { 
        next: { revalidate: 600 },
        headers: {
          "Accept": "application/json"
        }
      }
    );
    if (!res.ok) break;
    const batch = (await res.json()) as WCTerm[];
    all.push(...batch);
    if (batch.length < 100) break;
  }
  return all;
}

/** Build các nhóm lọc từ attribute terms thật trong DB. Cache 10 phút. */
export async function getFilterGroups(): Promise<FilterGroup[]> {
  // Lấy danh sách attributes để map taxonomy → id
  const res = await fetch(`${STORE_API}/products/attributes`, {
    next: { revalidate: 600 },
    headers: {
      "Accept": "application/json"
    }
  });
  if (!res.ok) return [];
  const attrs = (await res.json()) as { id: number; taxonomy: string }[];
  const idByTax = new Map(attrs.map((a) => [a.taxonomy, a.id]));

  const groups: FilterGroup[] = [];

  for (const def of GROUP_DEFS) {
    const attrId = idByTax.get(def.taxonomy);
    if (!attrId) continue;

    const terms = await fetchTerms(attrId);
    const byBucket = new Map<string, number[]>();

    for (const term of terms) {
      // Term thuộc bucket đầu tiên khớp regex (tránh đếm trùng)
      const bucket = def.buckets.find((b) => b.match.test(term.name));
      if (!bucket) continue;
      const list = byBucket.get(bucket.value) ?? [];
      list.push(term.id);
      byBucket.set(bucket.value, list);
    }

    const options: FilterOption[] = def.buckets
      .filter((b) => byBucket.has(b.value))
      .map((b) => ({ value: b.value, label: b.label, termIds: byBucket.get(b.value)! }));

    if (options.length) {
      groups.push({ key: def.key, label: def.label, taxonomy: def.taxonomy, options });
    }
  }

  return groups;
}

/** Chuyển selection trên URL (vd cpu=core-i5,core-i7) → attributes query cho Store API */
export function selectionToAttributes(
  groups: FilterGroup[],
  selection: Record<string, string[]>
): { attribute: string; term_id: number[] }[] {
  const out: { attribute: string; term_id: number[] }[] = [];
  for (const g of groups) {
    const chosen = selection[g.key];
    if (!chosen?.length) continue;
    const ids = g.options
      .filter((o) => chosen.includes(o.value))
      .flatMap((o) => o.termIds);
    if (ids.length) out.push({ attribute: g.taxonomy, term_id: ids });
  }
  return out;
}
