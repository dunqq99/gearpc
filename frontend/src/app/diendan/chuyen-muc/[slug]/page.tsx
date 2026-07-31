import Link from 'next/link';
import { getForumCategories, getForumTopics } from '@/lib/forum';
import { notFound } from 'next/navigation';
import ForumTopicCard from '@/components/ForumTopicCard';

export async function generateMetadata({ params }: { params: Promise<{ slug: string }> }) {
  const { slug } = await params;
  const categories = await getForumCategories();
  const category = categories.find((c) => c.slug === slug);
  
  if (!category) {
    return { title: 'Chuyên mục' };
  }

  return {
    title: `${category.name} - Diễn đàn Công nghệ | DÉLLSTORE`,
    description: `Thảo luận về ${category.name} tại diễn đàn DÉLLSTORE.`,
  };
}

export const dynamic = 'force-dynamic';

export default async function ForumCategoryPage({ params }: { params: Promise<{ slug: string }> }) {
  const { slug } = await params;
  const categories = await getForumCategories();
  const category = categories.find((c) => c.slug === slug);

  if (!category) {
    notFound();
  }

  const topics = await getForumTopics(category.id);

  return (
    <div className="max-w-7xl mx-auto px-4 py-8">
      {/* Breadcrumb */}
      <div className="text-sm text-gray-500 mb-6">
        <Link href="/diendan" className="hover:text-blue-600">Diễn đàn</Link>
        <span className="mx-2">›</span>
        <span className="text-gray-900 font-medium">{category.name}</span>
      </div>

      <div className="flex justify-between items-center mb-8">
        <div>
          <h1 className="text-3xl font-extrabold text-gray-900">{category.name}</h1>
          <p className="text-gray-600 mt-2">Chuyên mục thảo luận: {category.name}</p>
        </div>
        <Link href="/diendan/tao-chu-de" className="bg-blue-600 text-white font-bold py-2.5 px-5 rounded-lg hover:bg-blue-700 transition">
          + Tạo Chủ Đề Mới
        </Link>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-4 gap-8">
        {/* Main Content */}
        <div className="lg:col-span-3">
          <div className="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div className="px-6 py-4 border-b border-gray-100 bg-gray-50 font-bold text-gray-700 text-sm">
              Chủ đề mới nhất
            </div>
            
            {topics.length === 0 ? (
              <div className="p-8 text-center text-gray-500">Chuyên mục này chưa có chủ đề nào. Hãy là người đầu tiên tạo chủ đề!</div>
            ) : (
              <div className="divide-y divide-gray-100">
                {topics.map((topic: any) => (
                  <ForumTopicCard key={topic.id} topic={topic} categories={categories} />
                ))}
              </div>
            )}
          </div>
        </div>

        {/* Sidebar */}
        <div className="lg:col-span-1">
          <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 className="font-bold text-lg mb-4 text-gray-900 border-b border-gray-100 pb-2">Chuyên mục</h3>
            {categories.length === 0 ? (
              <p className="text-sm text-gray-500">Đang cập nhật...</p>
            ) : (
              <ul className="space-y-3">
                {categories.map((cat: any) => (
                  <li key={cat.id}>
                    <Link href={`/diendan/chuyen-muc/${cat.slug}`} className={`flex justify-between hover:text-blue-600 font-medium ${cat.id === category.id ? 'text-blue-600' : 'text-gray-600'}`}>
                      <span>{cat.name}</span>
                      <span className={`text-xs py-1 px-2 rounded-full ${cat.id === category.id ? 'bg-blue-100 text-blue-600' : 'bg-gray-100 text-gray-600'}`}>{cat.count}</span>
                    </Link>
                  </li>
                ))}
              </ul>
            )}
          </div>
        </div>
      </div>
    </div>
  );
}
