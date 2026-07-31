import { MetadataRoute } from 'next';
import { getProducts, getCategories } from '@/lib/wc';
import { getPosts } from '@/lib/wp-posts';

export default async function sitemap(): Promise<MetadataRoute.Sitemap> {
  const domain = 'https://dellstorevn.vn';

  const routes = [
    '',
    '/chinh-sach/bao-hanh',
    '/chinh-sach/doi-tra',
    '/chinh-sach/van-chuyen',
    '/chinh-sach/bao-mat',
    '/huong-dan/tra-gop',
    '/huong-dan/thanh-toan',
  ].map((route) => ({
    url: `${domain}${route}`,
    lastModified: new Date(),
    changeFrequency: 'daily' as const,
    priority: route === '' ? 1 : 0.8,
  }));

  // Lấy dữ liệu sản phẩm & danh mục
  const products = await getProducts({ per_page: 100 }).catch(() => []);
  const categories = await getCategories().catch(() => []);
  const posts = await getPosts({ page: 1, per_page: 100 }).catch(() => ({ posts: [] }));

  const productRoutes = products.map((product) => ({
    url: `${domain}/san-pham/${product.slug}`,
    lastModified: new Date(),
    changeFrequency: 'weekly' as const,
    priority: 0.9,
  }));

  const categoryRoutes = categories.map((cat) => ({
    url: `${domain}/danh-muc/${cat.slug}`,
    lastModified: new Date(),
    changeFrequency: 'weekly' as const,
    priority: 0.8,
  }));

  const postRoutes = posts.posts.map((post) => ({
    url: `${domain}/tin-tuc/${post.slug}`,
    lastModified: new Date(post.date),
    changeFrequency: 'monthly' as const,
    priority: 0.7,
  }));

  return [...routes, ...categoryRoutes, ...productRoutes, ...postRoutes];
}
