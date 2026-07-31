import { Metadata } from 'next';
import Link from 'next/link';
import PostCard from '@/components/PostCard';
import { getPosts } from '@/lib/wp-posts';

interface Props {
  searchParams: Promise<{ q?: string; page?: string }>;
}

export async function generateMetadata({ searchParams }: Props): Promise<Metadata> {
  const s = await searchParams;
  const query = s.q || '';
  return {
    title: query ? `Tìm kiếm: ${query} | TechNews VN` : 'Tìm kiếm | TechNews VN',
  };
}

export default async function SearchPage({ searchParams }: Props) {
  const s = await searchParams;
  const query = s.q || '';
  const page = parseInt(s.page || '1', 10);
  
  let posts: import('@/lib/wp-posts').WPPost[] = [];
  let totalPages = 1;
  let total = 0;
  
  if (query) {
    try {
      const res = await getPosts({ search: query, page, per_page: 12 });
      posts = res.posts;
      totalPages = res.totalPages;
      total = res.total;
    } catch (error) {
      console.error('Lỗi tìm kiếm:', error);
    }
  }

  return (
    <div className="container mx-auto px-4 py-8 max-w-7xl">
      <div className="bg-white rounded-xl shadow-sm border border-slate-200 p-8 mb-8 text-center">
        <h1 className="text-2xl font-bold text-slate-900 mb-4">Kết quả tìm kiếm</h1>
        <form className="max-w-xl mx-auto flex gap-2" action="/tim-kiem">
          <input 
            type="text" 
            name="q" 
            defaultValue={query}
            placeholder="Nhập từ khóa tìm kiếm..." 
            className="flex-1 px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
          <button type="submit" className="px-6 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800 transition-colors">
            Tìm
          </button>
        </form>
        {query && (
          <p className="mt-4 text-slate-600">
            Tìm thấy <strong>{total}</strong> kết quả cho "{query}"
          </p>
        )}
      </div>

      {query && posts.length > 0 ? (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
          {posts.map(post => (
            <PostCard key={post.id} post={post} />
          ))}
        </div>
      ) : query && posts.length === 0 ? (
        <div className="text-center py-12 bg-white rounded-xl border border-slate-200">
          <p className="text-slate-500 text-lg">Không tìm thấy kết quả cho "{query}"</p>
          <p className="text-slate-400 mt-2">Vui lòng thử lại với từ khóa khác.</p>
        </div>
      ) : (
        <div className="text-center py-12 bg-white rounded-xl border border-slate-200">
          <p className="text-slate-500 text-lg">Nhập từ khóa để bắt đầu tìm kiếm.</p>
        </div>
      )}

      {totalPages > 1 && (
        <div className="flex justify-center items-center gap-4 mt-8">
          {page > 1 && (
            <Link 
              href={`/tim-kiem?q=${encodeURIComponent(query)}&page=${page - 1}`}
              className="px-4 py-2 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50"
            >
              Trang trước
            </Link>
          )}
          <span className="text-slate-600">Trang {page} / {totalPages}</span>
          {page < totalPages && (
            <Link 
              href={`/tim-kiem?q=${encodeURIComponent(query)}&page=${page + 1}`}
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
