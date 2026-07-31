'use client';

import { useState } from 'react';
import { useAuth } from '@/lib/auth-context';
import { useRouter } from 'next/navigation';
import Link from 'next/link';

export default function LoginPage() {
  const [username, setUsername] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  const { login } = useAuth();
  const router = useRouter();

  const handleLogin = async (e: React.FormEvent) => {
    e.preventDefault();
    setLoading(true);
    setError('');

    try {
      const res = await fetch('https://cms.1tool.vn/wp-json/jwt-auth/v1/token', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          username,
          password,
        }),
      });

      const data = await res.json();

      if (res.ok && data.token) {
        try {
          const meRes = await fetch('https://cms.1tool.vn/wp-json/wp/v2/users/me', {
            headers: { 'Authorization': `Bearer ${data.token}` }
          });
          if (meRes.ok) {
            const meData = await meRes.json();
            login(data.token, {
              id: meData.id || 0,
              username: data.user_nicename,
              email: data.user_email,
              displayName: meData.name || data.user_display_name,
              avatarUrl: meData.ds_avatar || meData.avatar_urls?.['96'] || '',
            });
          } else {
            login(data.token, {
              id: 0,
              username: data.user_nicename,
              email: data.user_email,
              displayName: data.user_display_name,
            });
          }
        } catch (e) {
          login(data.token, {
            id: 0,
            username: data.user_nicename,
            email: data.user_email,
            displayName: data.user_display_name,
          });
        }
        router.push('/');
      } else {
        setError(data.message || 'Đăng nhập thất bại. Vui lòng kiểm tra lại thông tin.');
      }
    } catch (err) {
      setError('Lỗi kết nối đến máy chủ.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="max-w-md mx-auto mt-20 p-6 bg-white rounded-xl shadow-md border border-gray-100">
      <h1 className="text-2xl font-bold text-center mb-6 text-gray-800">Đăng Nhập</h1>
      {error && <div className="mb-4 p-3 bg-red-50 text-red-600 rounded-lg text-sm" dangerouslySetInnerHTML={{ __html: error }} />}
      <form onSubmit={handleLogin}>
        <div className="mb-4">
          <label className="block text-gray-700 text-sm font-bold mb-2">Tên đăng nhập hoặc Email</label>
          <input
            type="text"
            className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
            value={username}
            onChange={(e) => setUsername(e.target.value)}
            required
          />
        </div>
        <div className="mb-6">
          <label className="block text-gray-700 text-sm font-bold mb-2">Mật khẩu</label>
          <input
            type="password"
            className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
            value={password}
            onChange={(e) => setPassword(e.target.value)}
            required
          />
        </div>
        <button
          type="submit"
          disabled={loading}
          className="w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-700 disabled:opacity-50 transition-colors"
        >
          {loading ? 'Đang xử lý...' : 'Đăng Nhập'}
        </button>
      </form>
      <div className="mt-6 text-center text-sm text-gray-600">
        Chưa có tài khoản? <Link href="/dang-ky" className="text-blue-600 font-bold hover:underline">Đăng ký ngay</Link>
      </div>
    </div>
  );
}
