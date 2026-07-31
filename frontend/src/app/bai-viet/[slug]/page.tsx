import { Metadata } from 'next';
import Image from 'next/image';
import Link from 'next/link';
import { notFound } from 'next/navigation';
import { getPostBySlug, getPosts, formatPostDateTime } from '@/lib/wp-posts';
import { buildToc } from '@/lib/toc';
import PostCard from '@/components/PostCard';

interface Props {
  params: Promise<{ slug: string }>;
}

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const p = await params;
  const post = await getPostBySlug(p.slug);
  
  if (!post) {
    return { title: 'Không tìm thấy bài viết' };
  }

  return {
    title: post.rank_math_title || post.title,
    description: post.rank_math_description || (post.excerpt ? post.excerpt.replace(/<[^>]+>/g, '') : ''),
    alternates: {
      canonical: `/bai-viet/${post.slug}`,
    }
  };
}

export default async function PostPage({ params }: Props) {
  const p = await params;
  const post = await getPostBySlug(p.slug);
  
  if (!post) {
    notFound();
  }

  const { html, items: tocItems } = buildToc(post.content);
  
  let relatedPosts: import('@/lib/wp-posts').WPPost[] = [];
  try {
    if (post.categories?.length) {
      const related = await getPosts({ categoryId: post.categories[0].id, per_page: 4 });
      relatedPosts = related.posts.filter(rp => rp.id !== post.id).slice(0, 3);
    }
  } catch (error) {
    console.error('Lỗi tải bài viết liên quan:', error);
  }

  const firstCategory = post.categories?.[0];

  const jsonLd = {
    '@context': 'https://schema.org',
    '@type': 'Article',
    headline: post.title,
    image: post.image ? [post.image] : [],
    datePublished: post.date,
    dateModified: post.date,
    author: {
      '@type': 'Person',
      name: post.author || 'Admin'
    },
    publisher: {
      '@type': 'Organization',
      name: 'TechNews VN',
      logo: {
        '@type': 'ImageObject',
        url: 'https://dellstorevn.vn/logo.png'
      }
    }
  };

  return (
    <div className="bg-slate-50 pb-12">
      <script
        type="application/ld+json"
        dangerouslySetInnerHTML={{ __html: JSON.stringify(jsonLd) }}
      />
      <div className="container mx-auto px-4 max-w-4xl pt-6">
        <nav className="text-sm text-slate-500 mb-6 flex items-center flex-wrap gap-2">
          <Link href="/" className="hover:text-blue-700">Trang chủ</Link>
          <span>/</span>
          <span className="hover:text-blue-700">Tin tức</span>
          {firstCategory && (
            <>
              <span>/</span>
              <Link href={`/chuyen-muc/${firstCategory.slug}`} className="hover:text-blue-700">
                {firstCategory.name}
              </Link>
            </>
          )}
        </nav>

        <article className="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
          <header className="p-6 md:p-10 border-b border-slate-100">
            {firstCategory && (
              <Link 
                href={`/chuyen-muc/${firstCategory.slug}`}
                className="inline-block bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-sm font-medium mb-4"
              >
                {firstCategory.name}
              </Link>
            )}
            <h1 className="text-3xl md:text-4xl font-bold text-slate-900 mb-4 leading-tight">
              {post.title}
            </h1>
            <div className="flex flex-wrap items-center text-sm text-slate-500 gap-4">
              <div className="flex items-center gap-2">
                <div className="w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center overflow-hidden">
                  <span className="text-blue-700 font-bold">{(post.author || 'A').charAt(0).toUpperCase()}</span>
                </div>
                <span className="font-medium text-slate-700">{post.author || 'Admin'}</span>
              </div>
              <div>• {formatPostDateTime(post.date)}</div>
              {post.source && <div>• Nguồn: {post.source}</div>}
            </div>
          </header>

          {post.image && (
            <div className="relative aspect-video w-full">
              <Image 
                src={post.image} 
                alt={post.title} 
                fill 
                className="object-cover"
                priority
              />
            </div>
          )}

          <div className="p-6 md:p-10 flex flex-col md:flex-row gap-10">
            <div className="md:w-3/4">
              {post.excerpt && (
                <div 
                  className="text-lg font-medium text-slate-700 mb-8 leading-relaxed"
                  dangerouslySetInnerHTML={{ __html: post.excerpt }}
                />
              )}
              <div 
                className="prose prose-slate prose-blue max-w-none prose-img:rounded-xl prose-a:text-blue-700"
                dangerouslySetInnerHTML={{ __html: html }}
              />
            </div>

            {tocItems.length > 0 && (
              <aside className="md:w-1/4">
                <div className="sticky top-24 bg-slate-50 rounded-xl p-5 border border-slate-100">
                  <h3 className="font-bold text-slate-900 mb-3 uppercase text-sm tracking-wider">Mục lục</h3>
                  <ul className="space-y-2 text-sm text-slate-600">
                    {tocItems.map(item => (
                      <li key={item.id} style={{ marginLeft: `${(item.level - 2) * 0.75}rem` }}>
                        <a href={`#${item.id}`} className="hover:text-blue-700 block py-1">
                          {item.text}
                        </a>
                      </li>
                    ))}
                  </ul>
                </div>
              </aside>
            )}
          </div>
        </article>

        {relatedPosts.length > 0 && (
          <div className="mt-12">
            <h3 className="text-2xl font-bold text-slate-900 mb-6">Bài viết cùng chuyên mục</h3>
            <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
              {relatedPosts.map(rp => (
                <PostCard key={rp.id} post={rp} />
              ))}
            </div>
          </div>
        )}
      </div>
    </div>
  );
}
