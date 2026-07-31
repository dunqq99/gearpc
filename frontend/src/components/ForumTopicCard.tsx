import Link from 'next/link';

interface ForumCategory {
  id: number;
  name: string;
  slug: string;
}

interface ForumTopicCardProps {
  topic: any;
  categories: ForumCategory[];
}

const CATEGORY_COLORS: Record<number, { bg: string; text: string; border: string }> = {
  550: { bg: "bg-rose-50", text: "text-rose-700", border: "border-rose-200/60" },       // Đánh giá & Review sản phẩm
  547: { bg: "bg-amber-50", text: "text-amber-700", border: "border-amber-200/60" },    // Hỏi đáp & Tư vấn mua sắm
  548: { bg: "bg-emerald-50", text: "text-emerald-700", border: "border-emerald-200/60" },// Sửa chữa & Khắc phục lỗi
  549: { bg: "bg-blue-50", text: "text-blue-700", border: "border-blue-200/60" },       // Thảo luận phần cứng & Linh kiện
};

function getRelativeTimeString(dateStr: string): string {
  const date = new Date(dateStr);
  const now = new Date();
  const diffMs = now.getTime() - date.getTime();
  const diffSecs = Math.max(0, Math.floor(diffMs / 1000));
  const diffMins = Math.floor(diffSecs / 60);
  const diffHours = Math.floor(diffMins / 60);
  const diffDays = Math.floor(diffHours / 24);
  const diffWeeks = Math.floor(diffDays / 7);
  const diffMonths = Math.floor(diffDays / 30);
  
  if (diffSecs < 60) return "vừa xong";
  if (diffMins < 60) return `${diffMins} phút trước`;
  if (diffHours < 24) return `${diffHours} giờ trước`;
  if (diffDays < 7) return `${diffDays} ngày trước`;
  if (diffWeeks < 4) return `${diffWeeks} tuần trước`;
  if (diffMonths < 12) return `${diffMonths} tháng trước`;
  return date.toLocaleDateString("vi-VN");
}

export default function ForumTopicCard({ topic, categories }: ForumTopicCardProps) {
  // Find associated category
  const topicCatIds = topic['forum-categories'] || [];
  const topicCatId = topicCatIds[0];
  const category = categories.find((c) => c.id === topicCatId);

  // Author avatar mapping
  const authorAvatarRaw = topic._embedded?.author?.[0]?.ds_avatar || 
                          topic._embedded?.author?.[0]?.avatar_urls?.['96'] || 
                          `https://api.dicebear.com/7.x/bottts/svg?seed=${topic.author_name}`;
  const authorAvatar = authorAvatarRaw.replace(/https:\/\/cms\.1tool\.vn/g, '');

  const colors = CATEGORY_COLORS[topicCatId] || { bg: "bg-gray-50", text: "text-gray-700", border: "border-gray-200/60" };

  return (
    <div className="flex gap-4 p-5 hover:bg-gray-50/50 transition duration-150">
      {/* Left: Author Avatar */}
      <div className="h-11 w-11 shrink-0 overflow-hidden rounded-full border border-gray-200 bg-gray-50 shadow-sm">
        <img
          src={authorAvatar}
          alt={topic.author_name}
          className="h-full w-full object-cover"
        />
      </div>

      {/* Right: Content details */}
      <div className="flex-1 min-w-0">
        <Link
          href={`/diendan/${topic.slug}`}
          className="text-base md:text-lg font-bold text-gray-900 hover:text-blue-600 transition block leading-tight mb-2"
        >
          {topic.title?.rendered}
        </Link>

        {/* Badges & Meta */}
        <div className="flex flex-wrap items-center gap-2 text-xs md:text-sm text-gray-500">
          {category && (
            <Link
              href={`/diendan/chuyen-muc/${category.slug}`}
              className={`inline-block rounded-lg px-2.5 py-0.5 text-xs font-bold border transition hover:opacity-85 ${colors.bg} ${colors.text} ${colors.border}`}
            >
              {category.name}
            </Link>
          )}
          <span className="text-gray-400">
            đăng bởi <strong className="font-semibold text-gray-700">{topic.author_name}</strong>
          </span>
          <span className="text-gray-300">·</span>
          <span>{getRelativeTimeString(topic.date)}</span>
        </div>

        {/* Dashed line spacer */}
        <div className="border-t border-dashed border-gray-200/80 my-3" />

        {/* Stats footer (Answers and Views) */}
        <div className="flex items-center gap-4 text-xs md:text-sm text-gray-500">
          <span className="flex items-center gap-1">
            <strong className="font-extrabold text-blue-600">{topic.replies_count}</strong> phản hồi
          </span>
          <span className="text-gray-300">·</span>
          <span className="flex items-center gap-1">
            <strong className="font-extrabold text-blue-600">{topic.views_count}</strong> lượt xem
          </span>
        </div>
      </div>
    </div>
  );
}
