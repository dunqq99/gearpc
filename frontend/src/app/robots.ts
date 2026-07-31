import { MetadataRoute } from 'next';

export default function robots(): MetadataRoute.Robots {
  const domain = 'https://dellstorevn.vn';
  return {
    rules: {
      userAgent: '*',
      allow: '/',
      disallow: ['/gio-hang', '/thanh-toan', '/api/'],
    },
    sitemap: `${domain}/sitemap.xml`,
  };
}
