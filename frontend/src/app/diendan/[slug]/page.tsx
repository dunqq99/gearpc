import { getForumTopicBySlug, getTopicComments } from '@/lib/forum';
import { formatPostDate, formatPostDateTime } from '@/lib/wp-posts';
import Link from 'next/link';
import { notFound } from 'next/navigation';
import CommentsSection from './CommentsSection';

export const dynamic = 'force-dynamic';

export default async function TopicDetailPage({ params }: { params: Promise<{ slug: string }> }) {
  const { slug } = await params;
  const topic = await getForumTopicBySlug(slug);
  
  if (!topic) {
    notFound();
  }

  const comments = await getTopicComments(topic.id);

  return (
    <div className="max-w-4xl mx-auto px-4 py-8">
      {/* Breadcrumb */}
      <div className="text-sm text-gray-500 mb-6">
        <Link href="/diendan" className="hover:text-blue-600">Diễn đàn</Link>
        <span className="mx-2">›</span>
        <span className="text-gray-900 font-medium" dangerouslySetInnerHTML={{ __html: topic.title.rendered }} />
      </div>

      {/* Main Post */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-100 mb-8">
        <div className="p-6 border-b border-gray-100 bg-gray-50 rounded-t-xl">
          <h1 className="text-2xl font-bold text-gray-900" dangerouslySetInnerHTML={{ __html: topic.title.rendered }} />
          <div className="mt-2 text-sm text-gray-500 flex items-center gap-4">
            <span>Đăng bởi: <strong className="text-gray-700">{topic.author_name || 'Thành viên'}</strong></span>
            <span>Ngày: {formatPostDate(topic.date)}</span>
          </div>
        </div>
        <div 
          className="p-6 prose max-w-none text-gray-800"
          dangerouslySetInnerHTML={{ __html: topic.content?.rendered || '' }}
        />
      </div>

      {/* Comments Section (List & Form) */}
      <CommentsSection topicId={topic.id} initialComments={comments || []} />
    </div>
  );
}
