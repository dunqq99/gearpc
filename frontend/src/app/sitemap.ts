import { MetadataRoute } from 'next';
import { getPosts } from '@/lib/wp-posts';

export default async function sitemap(): Promise<MetadataRoute.Sitemap> {
  const domain = 'https://dellstorevn.vn';

  const routes = [
    '',
    '/gioi-thieu',
  ].map((route) => ({
    url: `${domain}${route}`,
    lastModified: new Date(),
    changeFrequency: 'daily' as const,
    priority: route === '' ? 1 : 0.8,
  }));

  const posts = await getPosts({ page: 1, per_page: 500 }).catch(() => ({ posts: [] }));

  const postRoutes = posts.posts.map((post) => ({
    url: `${domain}/bai-viet/${post.slug}`,
    lastModified: new Date(post.date),
    changeFrequency: 'monthly' as const,
    priority: 0.7,
  }));

  return [...routes, ...postRoutes];
}
