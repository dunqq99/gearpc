'use client';

import { useState, useEffect } from 'react';
import { useAuth } from '@/lib/auth-context';
import { decodeHtmlEntities } from '@/lib/forum';
import { useRouter } from 'next/navigation';

export default function CreateTopicPage() {
  const { user, token, isLoading } = useAuth();
  const router = useRouter();
  
  const [title, setTitle] = useState('');
  const [content, setContent] = useState('');
  const [category, setCategory] = useState('');
  const [categories, setCategories] = useState<any[]>([]);
  const [submitting, setSubmitting] = useState(false);
  const [error, setError] = useState('');

  useEffect(() => {
    if (!isLoading && !user) {
      router.push('/dang-nhap');
    }
  }, [user, isLoading, router]);

  useEffect(() => {
    fetch('https://cms.1tool.vn/wp-json/wp/v2/forum-categories?slug=may-tinh')
      .then(res => res.json())
      .then(parentData => {
        if (Array.isArray(parentData) && parentData.length > 0) {
          const parentId = parentData[0].id;
          return fetch(`https://cms.1tool.vn/wp-json/wp/v2/forum-categories?parent=${parentId}`);
        }
        throw new Error('Parent category not found');
      })
      .then(res => res.json())
      .then(data => {
        const decoded = data.map((cat: any) => ({
          ...cat,
          name: decodeHtmlEntities(cat.name)
        }));
        setCategories(decoded);
        if (decoded.length > 0) setCategory(decoded[0].id.toString());
      })
      .catch(() => {});
  }, []);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!token) return;
    setSubmitting(true);
    setError('');

    try {
      const res = await fetch('https://cms.1tool.vn/wp-json/wp/v2/forums', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${token}`
        },
        body: JSON.stringify({
          title,
          content,
          status: 'publish', // Or 'pending' if you want moderation
          'forum-categories': [parseInt(category)]
        })
      });

      const data = await res.json();
      if (res.ok && data.id) {
        router.push(`/diendan/${data.slug}`);
      } else {
        setError(data.message || 'Lỗi khi tạo bài viết.');
      }
    } catch (err) {
      setError('Lỗi kết nối.');
    } finally {
      setSubmitting(false);
    }
  };

  if (isLoading || !user) return <div className="p-8 text-center">Đang tải...</div>;

  return (
    <div className="max-w-4xl mx-auto px-4 py-8">
      <h1 className="text-2xl font-bold mb-6">Tạo Chủ Đề Mới</h1>
      
      <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        {error && <div className="mb-4 p-3 bg-red-50 text-red-600 rounded-lg">{error}</div>}
        <form onSubmit={handleSubmit}>
          <div className="mb-4">
            <label className="block text-sm font-bold text-gray-700 mb-2">Tiêu đề</label>
            <input 
              type="text" 
              required
              className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
              value={title}
              onChange={e => setTitle(e.target.value)}
              placeholder="Nhập tiêu đề ngắn gọn, rõ ràng"
            />
          </div>

          <div className="mb-4">
            <label className="block text-sm font-bold text-gray-700 mb-2">Chuyên mục</label>
            <select 
              className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
              value={category}
              onChange={e => setCategory(e.target.value)}
            >
              {categories.map(cat => (
                <option key={cat.id} value={cat.id}>{cat.name}</option>
              ))}
            </select>
          </div>

          <div className="mb-6">
            <label className="block text-sm font-bold text-gray-700 mb-2">Nội dung</label>
            <textarea 
              required
              rows={10}
              className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
              value={content}
              onChange={e => setContent(e.target.value)}
              placeholder="Bạn muốn hỏi gì hoặc chia sẻ điều gì?"
            />
          </div>

          <div className="flex gap-4">
            <button 
              type="submit" 
              disabled={submitting}
              className="bg-blue-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-blue-700 disabled:opacity-50 transition"
            >
              {submitting ? 'Đang đăng bài...' : 'Đăng Chủ Đề'}
            </button>
            <button 
              type="button"
              onClick={() => router.back()}
              className="bg-gray-100 text-gray-700 font-bold py-3 px-6 rounded-lg hover:bg-gray-200 transition"
            >
              Hủy
            </button>
          </div>
        </form>
      </div>
    </div>
  );
}
