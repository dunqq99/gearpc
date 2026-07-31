import Link from "next/link";
import Image from "next/image";
import { formatPostDate, type WPPost } from "@/lib/wp-posts";

export default function PostCard({ post, large = false }: { post: WPPost; large?: boolean }) {
  return (
    <Link
      href={`/tin-tuc/${post.slug}`}
      className="group flex flex-col overflow-hidden rounded-xl bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
    >
      <div className={`relative w-full overflow-hidden bg-gray-100 ${large ? "aspect-[16/8]" : "aspect-[16/9]"}`}>
        {post.image ? (
          <Image
            src={post.image}
            alt={post.title}
            fill
            sizes={large ? "(max-width: 1024px) 100vw, 66vw" : "(max-width: 640px) 100vw, 33vw"}
            className="object-cover transition duration-300 group-hover:scale-105"
          />
        ) : (
          <div className="flex h-full items-center justify-center text-3xl text-gray-300">📰</div>
        )}
        {post.categories[0] && (
          <span className="absolute left-2.5 top-2.5 rounded-full bg-blue-700 px-2.5 py-0.5 text-[11px] font-bold text-white">
            {post.categories[0].name}
          </span>
        )}
      </div>
      <div className="flex flex-1 flex-col p-3.5">
        <h3
          className={`line-clamp-2 font-bold leading-snug text-gray-900 group-hover:text-blue-700 ${
            large ? "text-lg sm:text-xl" : "text-[15px]"
          }`}
        >
          {post.title}
        </h3>
        {large && post.excerpt && (
          <p className="mt-2 line-clamp-2 text-sm text-gray-600">{post.excerpt}</p>
        )}
        <span className="mt-auto pt-2 text-xs text-gray-400">🕐 {formatPostDate(post.date)}</span>
      </div>
    </Link>
  );
}
