'use client';

import React, { createContext, useContext, useState, useEffect } from 'react';

type User = {
  id: number;
  username: string;
  email: string;
  displayName: string;
  avatarUrl?: string;
};

type AuthContextType = {
  user: User | null;
  token: string | null;
  login: (token: string, user: User) => void;
  updateUser: (user: User) => void;
  logout: () => void;
  isLoading: boolean;
};

const AuthContext = createContext<AuthContextType | undefined>(undefined);

export function AuthProvider({ children }: { children: React.ReactNode }) {
  const [user, setUser] = useState<User | null>(null);
  const [token, setToken] = useState<string | null>(null);
  const [isLoading, setIsLoading] = useState(true);

  useEffect(() => {
    // Load auth from localStorage on mount
    const storedToken = localStorage.getItem('jwt_token');
    const storedUser = localStorage.getItem('jwt_user');

    if (storedToken && storedUser) {
      setToken(storedToken);
      try {
        const parsed = JSON.parse(storedUser);
        setUser(parsed);

        // Fetch fresh profile from API to update ID & avatar URL
        fetch('https://cms.1tool.vn/wp-json/wp/v2/users/me', {
          headers: {
            'Authorization': `Bearer ${storedToken}`
          }
        })
        .then(res => res.json())
        .then(data => {
          if (data && data.id) {
            const updated = {
              id: data.id,
              username: data.slug,
              email: parsed.email,
              displayName: data.name,
              avatarUrl: (data.ds_avatar || data.avatar_urls?.['96'] || '').replace(/https:\/\/cms\.1tool\.vn/g, ''),
            };
            setUser(updated);
            localStorage.setItem('jwt_user', JSON.stringify(updated));
          } else if (data && data.code && (data.code.includes('jwt') || data.data?.status === 401 || data.data?.status === 403)) {
            // Token is invalid or expired
            localStorage.removeItem('jwt_token');
            localStorage.removeItem('jwt_user');
            setToken(null);
            setUser(null);
          }
        })
        .catch(() => {});
      } catch (e) {}
    }
    setIsLoading(false);
  }, []);

  const login = (newToken: string, newUser: User) => {
    setToken(newToken);
    setUser(newUser);
    localStorage.setItem('jwt_token', newToken);
    localStorage.setItem('jwt_user', JSON.stringify(newUser));
  };

  const updateUser = (newUser: User) => {
    setUser(newUser);
    localStorage.setItem('jwt_user', JSON.stringify(newUser));
  };

  const logout = () => {
    setToken(null);
    setUser(null);
    localStorage.removeItem('jwt_token');
    localStorage.removeItem('jwt_user');
  };

  return (
    <AuthContext.Provider value={{ user, token, login, updateUser, logout, isLoading }}>
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth() {
  const context = useContext(AuthContext);
  if (context === undefined) {
    throw new Error('useAuth must be used within an AuthProvider');
  }
  return context;
}
