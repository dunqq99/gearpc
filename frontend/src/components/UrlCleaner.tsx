"use client";
import { useEffect, Suspense } from "react";
import { usePathname, useSearchParams, useRouter } from "next/navigation";

function CleanerEffect() {
  const pathname = usePathname();
  const searchParams = useSearchParams();
  const router = useRouter();

  useEffect(() => {
    if (typeof window !== "undefined") {
      try {
        const url = new URL(window.location.href);
        let changed = false;
        
        // Clean tracker parameters to keep URLs clean and beautiful
        const paramsToClean = [
          "srsltid", 
          "gclid", 
          "fbclid", 
          "utm_source", 
          "utm_medium", 
          "utm_campaign", 
          "utm_term", 
          "utm_content"
        ];
        
        paramsToClean.forEach((param) => {
          if (url.searchParams.has(param)) {
            url.searchParams.delete(param);
            changed = true;
          }
        });
        
        if (changed) {
          // Reconstruct path, query (if any remaining), and hash
          const searchStr = url.searchParams.toString();
          const cleanUrl = url.pathname + (searchStr ? "?" + searchStr : "") + url.hash;
          
          // Use Next.js Router replace to prevent conflict with Next.js router state
          router.replace(cleanUrl);
        }
      } catch (e) {
        console.error("Error cleaning URL parameters:", e);
      }
    }
  }, [pathname, searchParams, router]);

  return null;
}

export default function UrlCleaner() {
  return (
    <Suspense fallback={null}>
      <CleanerEffect />
    </Suspense>
  );
}
