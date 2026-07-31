// Fetch bài viết từ WordPress REST API (/wp/v2)

const WP_URL = process.env.NEXT_PUBLIC_WP_URL ?? "http://localhost/TechNews VN";
const WP_API = `${WP_URL}/wp-json/wp/v2`;

function decodeEntities(html: string): string {
  const map: Record<string, string> = {
    '&amp;': '&', '&lt;': '<', '&gt;': '>', '&quot;': '"',
    '&#039;': "'", '&#8211;': '\u2013', '&#8212;': '\u2014', '&#8216;': '\u2018',
    '&#8217;': '\u2019', '&#8220;': '\u201c', '&#8221;': '\u201d', '&#8230;': '\u2026',
  };
  return html.replace(/&[^;]+;/g, (m) => map[m] ?? m);
}

export interface WPPost {
  id: number;
  slug: string;
  date: string;
  title: string;        // đã decode
  excerpt: string;      // plain text, đã strip tag
  content: string;      // HTML
  image: string | null; // featured image URL
  categories: { id: number; name: string; slug: string }[];
  author: string;       // tác giả gốc từ nguồn (rỗng nếu không có)
  source: string;       // tên nguồn (GenK, VnExpress…)
  rank_math_title?: string;
  rank_math_description?: string;
}

export interface WPCategoryLite {
  id: number;
  name: string;
  slug: string;
  count: number;
}

async function wpGet<T>(url: string, revalidate = 300): Promise<T> {
  const res = await fetch(url, {
    next: { revalidate },
    headers: {
      "Accept": "application/json"
    },
  });
  if (!res.ok) throw new Error(`WP API ${res.status}: ${url}`);
  return res.json();
}

/* eslint-disable @typescript-eslint/no-explicit-any */
function mapPost(raw: any): WPPost {
  const media = raw._embedded?.["wp:featuredmedia"]?.[0];
  const terms: any[] = raw._embedded?.["wp:term"]?.[0] ?? [];
  return {
    id: raw.id,
    slug: raw.slug,
    date: raw.date,
    title: decodeEntities(raw.title?.rendered ?? ""),
    excerpt: decodeEntities((raw.excerpt?.rendered ?? "").replace(/<[^>]+>/g, "")).trim(),
    content: raw.content?.rendered ?? "",
    image:
      media?.media_details?.sizes?.medium_large?.source_url ||
      media?.media_details?.sizes?.large?.source_url ||
      media?.source_url ||
      null,
    categories: terms
      .filter((t) => t.taxonomy === "category")
      .map((t) => ({ id: t.id, name: decodeEntities(t.name), slug: t.slug })),
    author: raw.ds_author ?? "",
    source: raw.ds_source ?? "",
    rank_math_title: raw.rank_math_title ?? "",
    rank_math_description: raw.rank_math_description ?? "",
  };
}

export interface PostsPage {
  posts: WPPost[];
  total: number;
  totalPages: number;
}

export async function getPosts(opts: {
  page?: number;
  per_page?: number;
  categoryId?: number;
  exclude?: number[];
  search?: string;
} = {}): Promise<PostsPage> {
  const params = new URLSearchParams();
  params.set("per_page", String(opts.per_page ?? 12));
  params.set("_embed", "wp:featuredmedia,wp:term");
  if (opts.page) params.set("page", String(opts.page));
  if (opts.categoryId) params.set("categories", String(opts.categoryId));
  if (opts.exclude?.length) params.set("exclude", opts.exclude.join(","));
  if (opts.search) params.set("search", opts.search);

  const res = await fetch(`${WP_API}/posts?${params.toString()}`, {
    next: { revalidate: 300 },
    headers: {
      "Accept": "application/json"
    },
  });
  if (!res.ok) throw new Error(`WP API ${res.status}: /posts`);
  const raw = await res.json();
  return {
    posts: (raw as any[]).map(mapPost),
    total: Number(res.headers.get("X-WP-Total")) || raw.length,
    totalPages: Number(res.headers.get("X-WP-TotalPages")) || 1,
  };
}

export async function getPostBySlug(slug: string): Promise<WPPost | null> {
  const res = await fetch(
    `${WP_API}/posts?slug=${encodeURIComponent(slug)}&_embed=wp:featuredmedia,wp:term`,
    { 
      next: { revalidate: 300 },
      headers: {
        "Accept": "application/json"
      }
    }
  );
  if (!res.ok) return null;
  const raw = await res.json();
  if (!Array.isArray(raw) || !raw.length) return null;
  return mapPost(raw[0]);
}

/** Danh mục bài viết (bỏ Uncategorized) */
export async function getPostCategories(): Promise<WPCategoryLite[]> {
  const res = await fetch(`${WP_API}/categories?per_page=30&hide_empty=true`, {
    next: { revalidate: 600 },
    headers: {
      "Accept": "application/json"
    },
  });
  if (!res.ok) return [];
  const raw = (await res.json()) as any[];
  return raw
    .filter((c) => c.slug !== "uncategorized" && c.slug !== "chua-phan-loai")
    .map((c) => ({ id: c.id, name: decodeEntities(c.name), slug: c.slug, count: c.count }));
}

export function formatPostDate(iso: string): string {
  if (!iso) return "";
  const datePart = iso.split("T")[0];
  const parts = datePart.split("-");
  if (parts.length === 3) {
    return `${parts[2]}/${parts[1]}/${parts[0]}`;
  }
  return iso;
}

export function formatPostDateTime(iso: string): string {
  if (!iso) return "";
  const parts = iso.split("T");
  if (parts.length === 2) {
    const dateParts = parts[0].split("-");
    const timeParts = parts[1].split(":");
    if (dateParts.length === 3 && timeParts.length >= 2) {
      return `${dateParts[2]}/${dateParts[1]}/${dateParts[0]} ${timeParts[0]}:${timeParts[1]}`;
    }
  }
  return formatPostDate(iso);
}
