'use client';

import { useState } from 'react';
import { useRouter } from 'next/navigation';
import Link from 'next/link';
import { useAuth } from '@/lib/auth-context';

export default function RegisterPage() {
  const [username, setUsername] = useState('');
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  const router = useRouter();
  const { login } = useAuth();

  const handleRegister = async (e: React.FormEvent) => {
    e.preventDefault();
    setLoading(true);
    setError('');

    try {
      // 1. Đăng ký tài khoản qua custom API
      const res = await fetch('https://cms.1tool.vn/wp-json/dellstore/v1/register', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          username,
          email,
          password,
        }),
      });

      const data = await res.json();

      if (res.ok && data.code === 'success') {
        // 2. Đăng ký thành công thì gọi API đăng nhập để lấy token luôn
        const loginRes = await fetch('https://cms.1tool.vn/wp-json/jwt-auth/v1/token', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ username, password }),
        });
        const loginData = await loginRes.json();
        if (loginRes.ok && loginData.token) {
          try {
            const meRes = await fetch('https://cms.1tool.vn/wp-json/wp/v2/users/me', {
              headers: { 'Authorization': `Bearer ${loginData.token}` }
            });
            if (meRes.ok) {
              const meData = await meRes.json();
              login(loginData.token, {
                id: meData.id || data.data.user_id || 0,
                username: loginData.user_nicename,
                email: loginData.user_email,
                displayName: meData.name || loginData.user_display_name,
                avatarUrl: meData.ds_avatar || meData.avatar_urls?.['96'] || '',
              });
            } else {
              login(loginData.token, {
                id: data.data.user_id || 0,
                username: loginData.user_nicename,
                email: loginData.user_email,
                displayName: loginData.user_display_name,
              });
            }
          } catch (e) {
            login(loginData.token, {
              id: data.data.user_id || 0,
              username: loginData.user_nicename,
              email: loginData.user_email,
              displayName: loginData.user_display_name,
            });
          }
          router.push('/');
        } else {
          router.push('/dang-nhap');
        }
      } else {
        setError(data.message || 'Đăng ký thất bại. Vui lòng thử lại.');
      }
    } catch (err) {
      setError('Lỗi kết nối đến máy chủ.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="max-w-md mx-auto mt-20 p-6 bg-white rounded-xl shadow-md border border-gray-100">
      <h1 className="text-2xl font-bold text-center mb-6 text-gray-800">Đăng Ký Tài Khoản</h1>
      {error && <div className="mb-4 p-3 bg-red-50 text-red-600 rounded-lg text-sm" dangerouslySetInnerHTML={{ __html: error }} />}
      <form onSubmit={handleRegister}>
        <div className="mb-4">
          <label className="block text-gray-700 text-sm font-bold mb-2">Tên đăng nhập (Username)</label>
          <input
            type="text"
            className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
            value={username}
            onChange={(e) => setUsername(e.target.value)}
            required
            pattern="^[a-zA-Z0-9_]{3,20}$"
            title="Tên đăng nhập chỉ chứa chữ cái, số, dấu gạch dưới và dài 3-20 ký tự"
          />
        </div>
        <div className="mb-4">
          <label className="block text-gray-700 text-sm font-bold mb-2">Email</label>
          <input
            type="email"
            className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
            value={email}
            onChange={(e) => setEmail(e.target.value)}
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
            minLength={6}
          />
        </div>
        <button
          type="submit"
          disabled={loading}
          className="w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-700 disabled:opacity-50 transition-colors"
        >
          {loading ? 'Đang xử lý...' : 'Đăng Ký'}
        </button>
      </form>
      <div className="mt-6 text-center text-sm text-gray-600">
        Đã có tài khoản? <Link href="/dang-nhap" className="text-blue-600 font-bold hover:underline">Đăng nhập</Link>
      </div>
    </div>
  );
}
