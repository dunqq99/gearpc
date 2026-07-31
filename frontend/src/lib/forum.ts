export type ForumTopic = {
  id: number;
  title: { rendered: string };
  content: { rendered: string };
  excerpt: { rendered: string };
  slug: string;
  date: string;
  author_name: string;
  author: number;
  replies_count: number;
  views_count: number;
  categories: number[];
};

export type ForumCategory = {
  id: number;
  name: string;
  slug: string;
  count: number;
};

export function decodeHtmlEntities(str: string): string {
  if (!str) return "";
  let prev = "";
  let curr = str;
  while (curr !== prev) {
    prev = curr;
    curr = curr
      .replace(/&amp;/g, "&")
      .replace(/&lt;/g, "<")
      .replace(/&gt;/g, ">")
      .replace(/&quot;/g, '"')
      .replace(/&#039;/g, "'")
      .replace(/&nbsp;/g, " ");
  }
  return curr;
}

export async function getForumCategories(): Promise<ForumCategory[]> {
  try {
    // 1. Fetch parent category by slug
    const parentRes = await fetch('https://cms.1tool.vn/wp-json/wp/v2/forum-categories?slug=may-tinh', { next: { revalidate: 60 } });
    if (!parentRes.ok) return [];
    const parentData = await parentRes.json();
    if (!Array.isArray(parentData) || parentData.length === 0) return [];
    const parentId = parentData[0].id;

    // 2. Fetch children of this parent
    const res = await fetch(`https://cms.1tool.vn/wp-json/wp/v2/forum-categories?parent=${parentId}`, { next: { revalidate: 60 } });
    if (!res.ok) return [];
    const data = await res.json();
    return data.map((cat: any) => ({
      ...cat,
      name: decodeHtmlEntities(cat.name),
    }));
  } catch (error) {
    return [];
  }
}

export async function getForumTopics(categoryId?: number): Promise<ForumTopic[]> {
  try {
    let url = 'https://cms.1tool.vn/wp-json/wp/v2/forums?_embed=author';
    if (categoryId) {
      url += `&forum_category=${categoryId}`;
    } else {
      const categories = await getForumCategories();
      if (categories.length > 0) {
        const catIds = categories.map(c => c.id).join(',');
        url += `&forum_category=${catIds}`;
      } else {
        return [];
      }
    }
    const res = await fetch(url, { cache: 'no-store' });
    if (!res.ok) return [];
    
    const data = await res.json();
    // Parse _embed for author name
    return data.map((item: any) => ({
      ...item,
      title: {
        ...item.title,
        rendered: decodeHtmlEntities(item.title?.rendered || ''),
      },
      author_name: item._embedded?.author?.[0]?.name || 'Thành viên',
      replies_count: item.replies_count || 0,
      views_count: item.views_count || 0,
    }));
  } catch (error) {
    return [];
  }
}

export async function getForumTopicBySlug(slug: string): Promise<ForumTopic | null> {
  try {
    const res = await fetch(`https://cms.1tool.vn/wp-json/wp/v2/forums?slug=${slug}&_embed=author`, { cache: 'no-store' });
    if (!res.ok) return null;
    const data = await res.json();
    if (data.length > 0) {
      const item = data[0];
      return {
        ...item,
        title: {
          ...item.title,
          rendered: decodeHtmlEntities(item.title?.rendered || ''),
        },
        author_name: item._embedded?.author?.[0]?.name || 'Thành viên',
        replies_count: item.replies_count || 0,
        views_count: item.views_count || 0,
      };
    }
    return null;
  } catch (error) {
    return null;
  }
}

export async function getTopicComments(topicId: number) {
  try {
    const res = await fetch(`https://cms.1tool.vn/wp-json/wp/v2/comments?post=${topicId}&per_page=100`, { cache: 'no-store' });
    if (!res.ok) return [];
    return res.json();
  } catch (error) {
    return [];
  }
}
