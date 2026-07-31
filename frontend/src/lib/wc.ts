// Server-side fetchers cho WooCommerce Store API (dùng trong Server Components)
import type { WCProduct, WCCategory } from "./types";

const WP_URL = process.env.NEXT_PUBLIC_WP_URL || "https://cms.1tool.vn";
export const STORE_API = `${WP_URL}/wp-json/wc/store/v1`;

async function storeGet<T>(path: string, revalidate = 300): Promise<T> {
  const res = await fetch(`${STORE_API}${path}`, {
    next: { revalidate },
    headers: {
      "Accept": "application/json"
    },
  });
  if (!res.ok) {
    throw new Error(`Store API ${res.status}: ${path}`);
  }
  return res.json() as Promise<T>;
}

export interface ProductQuery {
  per_page?: number;
  page?: number;
  category?: string; // category id hoặc slug-resolved id
  search?: string;
  orderby?: "date" | "price" | "popularity" | "rating" | "title";
  order?: "asc" | "desc";
  min_price?: string;
  max_price?: string;
  on_sale?: boolean;
  /** Lọc theo attribute terms: [{attribute: "pa_cpu", term_id: [1,2]}] */
  attributes?: { attribute: string; term_id: number[] }[];
}

function buildProductParams(query: ProductQuery): URLSearchParams {
  const params = new URLSearchParams();
  params.set("per_page", String(query.per_page ?? 12));
  if (query.page) params.set("page", String(query.page));
  if (query.category) params.set("category", query.category);
  if (query.search) params.set("search", query.search);
  if (query.orderby) params.set("orderby", query.orderby);
  if (query.order) params.set("order", query.order);
  if (query.min_price) params.set("min_price", query.min_price);
  if (query.max_price) params.set("max_price", query.max_price);
  if (query.on_sale) params.set("on_sale", "true");
  query.attributes?.forEach((a, i) => {
    params.set(`attributes[${i}][attribute]`, a.attribute);
    a.term_id.forEach((id, j) => {
      params.set(`attributes[${i}][term_id][${j}]`, String(id));
    });
  });
  return params;
}

export async function getProducts(query: ProductQuery = {}): Promise<WCProduct[]> {
  return storeGet<WCProduct[]>(`/products?${buildProductParams(query).toString()}`);
}

export interface PagedProducts {
  products: WCProduct[];
  total: number;
  totalPages: number;
}

/** Fetch kèm tổng số SP + số trang (đọc từ header X-WP-Total) */
export async function getProductsPaged(query: ProductQuery = {}): Promise<PagedProducts> {
  const res = await fetch(`${STORE_API}/products?${buildProductParams(query).toString()}`, {
    next: { revalidate: 300 },
    headers: { Accept: "application/json" },
  });
  if (!res.ok) throw new Error(`Store API ${res.status}: /products`);
  const products = (await res.json()) as WCProduct[];
  return {
    products,
    total: Number(res.headers.get("X-WP-Total")) || products.length,
    totalPages: Number(res.headers.get("X-WP-TotalPages")) || 1,
  };
}

export async function getProductBySlug(slug: string): Promise<WCProduct | null> {
  const list = await storeGet<WCProduct[]>(`/products?slug=${encodeURIComponent(slug)}`);
  return list[0] ?? null;
}

export async function getCategories(): Promise<WCCategory[]> {
  return storeGet<WCCategory[]>(`/products/categories?per_page=50&hide_empty=true`, 600);
}

export async function getCategoryBySlug(slug: string): Promise<WCCategory | null> {
  const cats = await getCategories();
  return cats.find((c) => c.slug === slug) ?? null;
}

// ── Helpers ──

/** Decode HTML entities trong tên SP từ WordPress (&#8243; → ″, &amp; → &, …) */
export function decodeEntities(s: string): string {
  return s
    .replace(/&#(\d+);/g, (_, n: string) => String.fromCodePoint(Number(n)))
    .replace(/&#x([0-9a-f]+);/gi, (_, n: string) => String.fromCodePoint(parseInt(n, 16)))
    .replace(/&amp;/g, "&")
    .replace(/&lt;/g, "<")
    .replace(/&gt;/g, ">")
    .replace(/&quot;/g, '"')
    .replace(/&apos;/g, "'")
    .replace(/&nbsp;/g, " ");
}

export function formatPrice(raw: string | number, minorUnit = 0): string {
  const n = Number(raw) / Math.pow(10, minorUnit);
  if (isNaN(n)) return String(raw);
  // Format as integer with dots as thousand separator
  const formatted = Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
  return formatted + "₫";
}

/** % giảm giá */
export function discountPercent(regular: string, sale: string): number {
  const r = Number(regular);
  const s = Number(sale);
  if (!r || !s || s >= r) return 0;
  return Math.round(((r - s) / r) * 100);
}

export function maskMediaUrl(url: string | undefined): string {
  if (!url) return "";
  return url
    .replace(/https:\/\/cms\.1tool\.vn/g, "")
    .replace(/https:\/\/cms\.dellstorevn\.vn/g, "")
    .replace(/http:\/\/localhost\/Dellstore/g, "");
}
