import type { Metadata, Viewport } from "next";
import { Be_Vietnam_Pro } from "next/font/google";
import "./globals.css";
import { CartProvider } from "@/components/CartProvider";
import Header from "@/components/Header";
import Footer from "@/components/Footer";
import { AuthProvider } from "@/lib/auth-context";
import UrlCleaner from "@/components/UrlCleaner";

const beVietnam = Be_Vietnam_Pro({
  variable: "--font-be-vietnam",
  subsets: ["latin", "vietnamese"],
  weight: ["400", "500", "600", "700", "800"],
});

export const metadata: Metadata = {
  metadataBase: new URL("https://dellstorevn.vn"),
  title: {
    default: "DÉLLSTORE — Laptop, PC, Màn hình chính hãng",
    template: "%s | DÉLLSTORE",
  },
  description:
    "Chuyên laptop DÉLLSTORE, PC, màn hình DÉLLSTORE UltraSharp chính hãng. Giá tốt, bảo hành uy tín, giao hàng toàn quốc.",
  alternates: {
    canonical: "/",
  },
};

export const viewport: Viewport = {
  width: "device-width",
  initialScale: 1,
  maximumScale: 1,
  userScalable: false,
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="vi" className={`${beVietnam.variable} h-full antialiased`}>
      <body className="min-h-full flex flex-col bg-gray-100 font-sans">
        <AuthProvider>
          <CartProvider>
            <UrlCleaner />
            <Header />
            <main className="flex-1">{children}</main>
            <Footer />
          </CartProvider>
        </AuthProvider>
      </body>
    </html>
  );
}
