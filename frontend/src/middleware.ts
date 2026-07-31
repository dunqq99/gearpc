import { NextResponse } from 'next/server';
import type { NextRequest } from 'next/server';

/**
 * Next.js Middleware: Tự động redirect 301 để loại bỏ các tham số tracking
 * (srsltid, gclid, fbclid, utm_*) khỏi URL.
 * 
 * Khi Google Search thêm ?srsltid=... vào URL, middleware sẽ redirect
 * người dùng về URL sạch (ví dụ: dellstorevn.vn thay vì dellstorevn.vn/?srsltid=...)
 * 
 * Lợi ích:
 * - SEO: Google bot nhận redirect 301, tránh duplicate content
 * - UX: URL sạch sẽ ngay lập tức, không nháy
 * - Performance: Xử lý ở server-side, nhanh hơn client-side
 */

const TRACKING_PARAMS = [
  'srsltid',
  'gclid',
  'fbclid',
  'utm_source',
  'utm_medium',
  'utm_campaign',
  'utm_term',
  'utm_content',
];

export function middleware(request: NextRequest) {
  const url = request.nextUrl.clone();
  let changed = false;

  for (const param of TRACKING_PARAMS) {
    if (url.searchParams.has(param)) {
      url.searchParams.delete(param);
      changed = true;
    }
  }

  if (changed) {
    // 301 Permanent Redirect → URL sạch
    return NextResponse.redirect(url, 301);
  }

  return NextResponse.next();
}

// Chỉ chạy middleware trên các route chính (không chạy trên API, _next, static files)
export const config = {
  matcher: [
    /*
     * Match tất cả request paths ngoại trừ:
     * - api (API routes)
     * - _next/static (static files)
     * - _next/image (image optimization)
     * - favicon.ico, icon.png (browser icons)
     * - sitemap.xml, robots.txt (SEO files)
     */
    '/((?!api|_next/static|_next/image|favicon\\.ico|icon\\.png|sitemap\\.xml|robots\\.txt).*)',
  ],
};
