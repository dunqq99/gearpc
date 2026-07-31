import { Metadata } from 'next';
import { notFound } from 'next/navigation';
import Link from 'next/link';
import PostCard from '@/components/PostCard';
import { getPosts, getPostCategories } from '@/lib/wp-posts';

interface Props {
  params: Promise<{ slug: string }>;
  searchParams: Promise<{ page?: string }>;
}

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const p = await params;
  const categories = await getPostCategories();
  const category = categories.find(c => c.slug === p.slug);
  
  if (!category) {
    return { title: 'Không tìm thấy chuyên mục' };
  }

  return {
    title: `${category.name} | TechNews VN`,
    description: `Các bài viết về chuyên mục ${category.name}`,
  };
}

export default async function CategoryPage({ params, searchParams }: Props) {
  const p = await params;
  const s = await searchParams;
  const categories = await getPostCategories();
  const category = categories.find(c => c.slug === p.slug);
  
  if (!category) {
    notFound();
  }

  const page = parseInt(s.page || '1', 10);
  let posts: import('@/lib/wp-posts').WPPost[] = [];
  let totalPages = 1;
  
  try {
    const res = await getPosts({ categoryId: category.id, page, per_page: 12 });
    posts = res.posts;
    totalPages = res.totalPages;
  } catch (error) {
    console.error('Lỗi tải bài viết chuyên mục:', error);
  }

  return (
    <div className="container mx-auto px-4 py-8 max-w-7xl">
      <div className="bg-white rounded-xl shadow-sm border border-slate-200 p-8 mb-8 text-center">
        <h1 className="text-3xl font-bold text-slate-900 mb-2">{category.name}</h1>
        <p className="text-slate-600">Khám phá các bài viết mới nhất thuộc chuyên mục {category.name}</p>
      </div>

      {posts.length > 0 ? (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
          {posts.map(post => (
            <PostCard key={post.id} post={post} />
          ))}
        </div>
      ) : (
        <div className="text-center py-12 bg-white rounded-xl border border-slate-200">
          <p className="text-slate-500">Chưa có bài viết nào trong chuyên mục này.</p>
        </div>
      )}

      {totalPages > 1 && (
        <div className="flex justify-center items-center gap-4 mt-8">
          {page > 1 && (
            <Link 
              href={`/chuyen-muc/${p.slug}?page=${page - 1}`}
              className="px-4 py-2 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50"
            >
              Trang trước
            </Link>
          )}
          <span className="text-slate-600">Trang {page} / {totalPages}</span>
          {page < totalPages && (
            <Link 
              href={`/chuyen-muc/${p.slug}?page=${page + 1}`}
              className="px-4 py-2 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50"
            >
              Trang sau
            </Link>
          )}
        </div>
      )}
    </div>
  );
}
