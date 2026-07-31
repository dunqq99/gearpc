// Tạo mục lục từ H2/H3 trong nội dung bài viết:
// gắn id="toc-N" vào từng heading + trả danh sách mục

export interface TocItem {
  id: string;
  text: string;
  level: 2 | 3;
}

export function buildToc(html: string): { html: string; items: TocItem[] } {
  const items: TocItem[] = [];
  let index = 0;

  const processed = html.replace(
    /<h([23])([^>]*)>([\s\S]*?)<\/h\1>/gi,
    (match, level: string, attrs: string, inner: string) => {
      const text = inner.replace(/<[^>]+>/g, "").trim();
      if (!text) return match;
      const id = `toc-${index++}`;
      items.push({ id, text, level: Number(level) as 2 | 3 });
      // Bỏ id cũ nếu có, gắn id mới
      const cleanAttrs = attrs.replace(/\sid="[^"]*"/i, "");
      return `<h${level}${cleanAttrs} id="${id}">${inner}</h${level}>`;
    }
  );

  // Dưới 2 mục thì không đáng hiện mục lục
  if (items.length < 2) return { html, items: [] };
  return { html: processed, items };
}
