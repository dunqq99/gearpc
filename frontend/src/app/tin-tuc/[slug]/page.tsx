import type { Metadata } from "next";
import Link from "next/link";
import Image from "next/image";
import { notFound } from "next/navigation";
import PostCard from "@/components/PostCard";
import ArticleTOC from "@/components/ArticleTOC";
import { getPostBySlug, getPosts, formatPostDate } from "@/lib/wp-posts";
import { buildToc } from "@/lib/toc";

export const revalidate = 300;

interface Props {
  params: Promise<{ slug: string }>;
}

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { slug } = await params;
  const post = await getPostBySlug(slug);
  if (!post) return { title: "Bài viết" };
  
  const seoTitle = post.rank_math_title ? post.rank_math_title : post.title;
  const seoDesc = post.rank_math_description ? post.rank_math_description : post.excerpt.slice(0, 160);

  return {
    title: {
      absolute: seoTitle
    },
    description: seoDesc,
    alternates: {
      canonical: `/tin-tuc/${slug}`,
    },
    openGraph: {
      title: seoTitle,
      description: seoDesc,
      type: "article",
      images: post.image ? [post.image] : [],
    },
  };
}

export default async function PostPage({ params }: Props) {
  const { slug } = await params;
  const post = await getPostBySlug(slug);
  if (!post) notFound();

  const mainCat = post.categories[0];
  const { html: contentHtml, items: tocItems } = buildToc(post.content);

  // Bài liên quan: cùng danh mục, loại trừ bài hiện tại
  const { posts: related } = await getPosts({
    per_page: 4,
    categoryId: mainCat?.id,
    exclude: [post.id],
  }).catch(() => ({ posts: [], total: 0, totalPages: 0 }));

  const jsonLd = {
    "@context": "https://schema.org",
    "@type": "Article",
    headline: post.title,
    image: post.image ? [post.image] : [],
    datePublished: post.date,
    description: post.rank_math_description ? post.rank_math_description : post.excerpt.slice(0, 200),
    author: post.author
      ? { "@type": "Person", name: post.author }
      : { "@type": "Organization", name: post.source || "DÉLLSTORE" },
    publisher: { "@type": "Organization", name: "DÉLLSTORE" },
  };

  return (
    <div className="mx-auto max-w-4xl px-3 py-4 sm:px-4 sm:py-6">
      <script
        type="application/ld+json"
        dangerouslySetInnerHTML={{ __html: JSON.stringify(jsonLd) }}
      />

      {/* Breadcrumb */}
      <nav className="mb-3 text-sm text-gray-500">
        <Link href="/" className="hover:text-dell">Trang chủ</Link>
        <span className="mx-2">/</span>
        <Link href="/tin-tuc" className="hover:text-dell">Tin tức</Link>
        {mainCat && (
          <>
            <span className="mx-2">/</span>
            <Link href={`/tin-tuc?cat=${mainCat.slug}`} className="hover:text-dell">
              {mainCat.name}
            </Link>
          </>
        )}
      </nav>

      <article className="rounded-2xl bg-white p-4 shadow-sm sm:p-8">
        {/* Meta */}
        <div className="mb-3 flex flex-wrap items-center gap-3 text-sm">
          {mainCat && (
            <Link
              href={`/tin-tuc?cat=${mainCat.slug}`}
              className="rounded-full bg-dell-light px-3 py-1 text-xs font-bold text-dell"
            >
              {mainCat.name}
            </Link>
          )}
          <span className="text-gray-400">🕐 {formatPostDate(post.date)}</span>
          {(post.author || post.source) && (
            <span className="flex items-center gap-1.5 text-gray-600">
              <span className="flex h-6 w-6 items-center justify-center rounded-full bg-dell-light text-[11px] font-bold text-dell">
                {(post.author || post.source).charAt(0).toUpperCase()}
              </span>
              <span className="font-medium">{post.author || post.source}</span>
              {post.author && post.source && (
                <span className="text-gray-400">· {post.source}</span>
              )}
            </span>
          )}
        </div>

        <h1 className="text-2xl font-extrabold leading-snug text-gray-900 sm:text-3xl">
          {post.title}
        </h1>

        {post.excerpt && (
          <p className="mt-3 border-l-4 border-dell pl-4 text-[15px] font-medium leading-relaxed text-gray-600">
            {post.excerpt}
          </p>
        )}

        {post.image && (
          <div className="relative mt-5 aspect-[16/9] w-full overflow-hidden rounded-xl">
            <Image
              src={post.image}
              alt={post.title}
              fill
              sizes="(max-width: 896px) 100vw, 896px"
              className="object-cover"
              priority
            />
          </div>
        )}

        {/* Mục lục (tự ẩn nếu bài < 2 heading) */}
        <ArticleTOC items={tocItems} />

        {/* Nội dung */}
        <div
          className="prose prose-sm mt-6 max-w-none sm:prose-base prose-img:rounded-lg prose-headings:font-bold"
          dangerouslySetInnerHTML={{ __html: contentHtml }}
        />
      </article>

      {/* Bài liên quan */}
      {related.length > 0 && (
        <section className="mt-8">
          <h2 className="mb-4 flex items-center gap-2.5 text-lg font-extrabold text-gray-900">
            <span className="h-5 w-1.5 rounded-full bg-dell" /> Bài viết liên quan
          </h2>
          <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            {related.map((p) => (
              <PostCard key={p.id} post={p} />
            ))}
          </div>
        </section>
      )}
    </div>
  );
}
