import type { Metadata } from 'next';
import Link from 'next/link';
import Image from 'next/image';
import PostCard from '@/components/PostCard';
import { getPosts, getPostCategories, formatPostDate } from '@/lib/wp-posts';

export const revalidate = 300;

export const metadata: Metadata = {
  title: { absolute: 'TechNews VN — Tin tức công nghệ, đánh giá & thủ thuật' },
  description: 'Cập nhật tin tức công nghệ mới nhất, đánh giá sản phẩm, thủ thuật và hướng dẫn. Trang tin tức độc lập.',
};

export default async function HomePage() {
  let initialPosts: import('@/lib/wp-posts').WPPost[] = [];
  let categories: import('@/lib/wp-posts').WPCategoryLite[] = [];
  
  try {
    const postsRes = await getPosts({ per_page: 13 });
    initialPosts = postsRes.posts;
    categories = await getPostCategories();
  } catch (error) {
    console.error('Lỗi khi tải dữ liệu bài viết:', error);
  }

  const featuredPost = initialPosts[0];
  const otherPosts = initialPosts.slice(1);

  return (
    <div className="container mx-auto px-4 py-8 max-w-7xl">
      <div className="flex flex-col lg:flex-row gap-8">
        <div className="lg:w-3/4 flex flex-col gap-8">
          {featuredPost && (
            <Link href={`/bai-viet/${featuredPost.slug}`} className="block group">
              <div className="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden flex flex-col md:flex-row transition-shadow hover:shadow-md">
                <div className="md:w-3/5 relative aspect-video md:aspect-auto">
                  <Image
                    src={featuredPost.image || '/placeholder.jpg'}
                    alt={featuredPost.title}
                    fill
                    className="object-cover transition-transform duration-300 group-hover:scale-105"
                    sizes="(max-width: 768px) 100vw, 60vw"
                  />
                </div>
                <div className="md:w-2/5 p-6 flex flex-col justify-center">
                  <div className="text-sm text-blue-700 font-semibold mb-2">
                    {featuredPost.categories?.[0]?.name || 'Tin tức'}
                  </div>
                  <h2 className="text-2xl md:text-3xl font-bold text-slate-900 mb-4 group-hover:text-blue-700 transition-colors line-clamp-3">
                    {featuredPost.title}
                  </h2>
                  <div 
                    className="text-slate-600 mb-4 line-clamp-3"
                    dangerouslySetInnerHTML={{ __html: featuredPost.excerpt || '' }}
                  />
                  <div className="text-sm text-slate-500">
                    {formatPostDate(featuredPost.date)}
                  </div>
                </div>
              </div>
            </Link>
          )}

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            {otherPosts.map(post => (
              <PostCard key={post.id} post={post} />
            ))}
          </div>
        </div>
        
        <aside className="lg:w-1/4">
          <div className="bg-white rounded-xl shadow-sm border border-slate-200 p-6 sticky top-24">
            <h3 className="text-lg font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">Chuyên mục</h3>
            <ul className="space-y-2">
              {categories.map(category => (
                <li key={category.id}>
                  <Link 
                    href={`/chuyen-muc/${category.slug}`}
                    className="flex justify-between items-center text-slate-700 hover:text-blue-700 transition-colors py-1"
                  >
                    <span>{category.name}</span>
                    {category.count !== undefined && (
                      <span className="text-xs bg-slate-100 px-2 py-1 rounded-full text-slate-500">
                        {category.count}
                      </span>
                    )}
                  </Link>
                </li>
              ))}
            </ul>
          </div>
        </aside>
      </div>
    </div>
  );
}
