'use client';

import Link from 'next/link';
import { usePathname } from 'next/navigation';
import { useState } from 'react';

export default function Header() {
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
  const pathname = usePathname();

  const navLinks = [
    { href: '/', label: 'Trang chủ' },
    { href: '/tin-tuc', label: 'Tin tức' },
    { href: '/tim-kiem', label: 'Tìm kiếm' },
    { href: '/gioi-thieu', label: 'Giới thiệu' },
  ];

  return (
    <header className="bg-slate-900 text-white sticky top-0 z-50 shadow-md">
      <div className="container mx-auto px-4 h-16 flex items-center justify-between">
        <Link href="/" className="text-2xl font-bold tracking-wider">
          TechNews VN
        </Link>
        
        {/* Desktop Nav */}
        <nav className="hidden md:flex gap-6 items-center">
          {navLinks.map((link) => (
            <Link 
              key={link.href} 
              href={link.href}
              className={`hover:text-blue-400 transition ${pathname === link.href ? 'text-blue-400 font-semibold' : ''}`}
            >
              {link.label}
            </Link>
          ))}
          <form action="/tim-kiem" className="flex ml-4">
            <input 
              name="q" 
              type="text" 
              placeholder="Tìm kiếm..." 
              className="px-3 py-1 rounded-l text-black focus:outline-none text-sm w-48"
            />
            <button type="submit" className="bg-blue-600 px-3 py-1 rounded-r hover:bg-blue-500 transition text-sm">
              🔍
            </button>
          </form>
        </nav>

        {/* Mobile Nav Toggle */}
        <button 
          className="md:hidden text-2xl"
          onClick={() => setMobileMenuOpen(true)}
        >
          ☰
        </button>
      </div>

      {/* Mobile Drawer */}
      {mobileMenuOpen && (
        <div className="md:hidden fixed inset-0 z-50 flex">
          <div className="w-64 bg-slate-900 text-white h-full flex flex-col p-4 shadow-xl">
            <button 
              className="self-end text-2xl mb-4"
              onClick={() => setMobileMenuOpen(false)}
            >
              ✕
            </button>
            <form action="/tim-kiem" className="flex mb-6">
              <input 
                name="q" 
                type="text" 
                placeholder="Tìm kiếm..." 
                className="px-3 py-2 w-full rounded-l text-black focus:outline-none"
              />
              <button type="submit" className="bg-blue-600 px-3 py-2 rounded-r">
                🔍
              </button>
            </form>
            <nav className="flex flex-col gap-4">
              {navLinks.map((link) => (
                <Link 
                  key={link.href} 
                  href={link.href}
                  onClick={() => setMobileMenuOpen(false)}
                  className={`text-lg hover:text-blue-400 transition ${pathname === link.href ? 'text-blue-400 font-semibold' : ''}`}
                >
                  {link.label}
                </Link>
              ))}
            </nav>
          </div>
          <div 
            className="flex-1 bg-black/50" 
            onClick={() => setMobileMenuOpen(false)}
          />
        </div>
      )}
    </header>
  );
}
