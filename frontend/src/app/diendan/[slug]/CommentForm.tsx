'use client';

import { useState, useEffect } from 'react';
import { useAuth } from '@/lib/auth-context';
import Link from 'next/link';

export default function CommentForm({ topicId }: { topicId: number }) {
  const { user, token } = useAuth();
  const [commentContent, setCommentContent] = useState('');
  const [submitting, setSubmitting] = useState(false);

  useEffect(() => {
    fetch(`https://cms.1tool.vn/wp-json/dellstore/v1/forums/${topicId}/view`, { method: 'POST' })
      .catch(() => {});
  }, [topicId]);

  const handlePostComment = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!token) return;
    setSubmitting(true);

    try {
      const res = await fetch('https://cms.1tool.vn/wp-json/wp/v2/comments', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${token}`
        },
        body: JSON.stringify({
          post: topicId,
          content: commentContent
        })
      });
      
      const newComment = await res.json();
      if (res.ok) {
        setCommentContent('');
        window.location.reload(); // Simple reload to show new comment
      } else {
        alert(newComment.message || 'Lỗi khi gửi bình luận');
      }
    } catch (err) {
      alert('Lỗi kết nối');
    } finally {
      setSubmitting(false);
    }
  };

  if (!user) {
    return (
      <div className="text-center p-6 bg-white rounded-lg border border-gray-200">
        <p className="text-gray-600 mb-4">Bạn cần đăng nhập để tham gia thảo luận.</p>
        <Link href="/dang-nhap" className="inline-block bg-blue-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-blue-700 transition">
          Đăng nhập ngay
        </Link>
      </div>
    );
  }

  return (
    <form onSubmit={handlePostComment}>
      <textarea
        className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none mb-4"
        rows={4}
        placeholder="Bạn nghĩ gì về chủ đề này?"
        value={commentContent}
        onChange={(e) => setCommentContent(e.target.value)}
        required
      />
      <button
        type="submit"
        disabled={submitting || !commentContent.trim()}
        className="bg-blue-600 text-white font-bold py-2.5 px-6 rounded-lg hover:bg-blue-700 disabled:opacity-50 transition"
      >
        {submitting ? 'Đang gửi...' : 'Gửi bình luận'}
      </button>
    </form>
  );
}
