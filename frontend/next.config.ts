import type { NextConfig } from "next";

const nextConfig: NextConfig = {
  output: "standalone",
  experimental: {
    staticGenerationMaxConcurrency: 1,
  },
  images: {
    unoptimized: true,
    dangerouslyAllowLocalIP: process.env.NODE_ENV !== "production",
    remotePatterns: [
      {
        protocol: "https",
        hostname: "cms.dellstorevn.vn",
        pathname: "/wp-content/uploads/**",
      },
      {
        protocol: "http",
        hostname: "localhost",
        pathname: "/Dellstore/wp-content/uploads/**",
      },
      {
        protocol: "https",
        hostname: "anphat.com.vn",
        pathname: "/media/**",
      },
      {
        protocol: "https",
        hostname: "product.hstatic.net",
      },
    ],
  },
  async rewrites() {
    return [
      {
        source: "/wp-content/:path*",
        destination: "https://cms.1tool.vn/wp-content/:path*",
      },
    ];
  },
};

export default nextConfig;
