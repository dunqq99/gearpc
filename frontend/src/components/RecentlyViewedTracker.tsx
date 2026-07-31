"use client";
import { useEffect } from "react";

interface RecentProduct {
  id: number;
  name: string;
  slug: string;
  image: string;
  price: string;
  regular_price: string;
  sale_price: string;
}

export default function RecentlyViewedTracker({ product }: { product: any }) {
  useEffect(() => {
    if (!product) return;
    try {
      const stored = localStorage.getItem("recently_viewed");
      let list: RecentProduct[] = stored ? JSON.parse(stored) : [];
      
      // Lọc bỏ sản phẩm trùng nếu có để đưa lên đầu danh sách
      list = list.filter((p) => p.id !== product.id);

      // Thêm sản phẩm hiện tại vào đầu
      list.unshift({
        id: product.id,
        name: product.name,
        slug: product.slug,
        image: product.images?.[0]?.src || "",
        price: product.prices?.price || "0",
        regular_price: product.prices?.regular_price || "0",
        sale_price: product.prices?.sale_price || "",
      });

      // Giới hạn lưu tối đa 12 sản phẩm gần nhất
      list = list.slice(0, 12);
      
      localStorage.setItem("recently_viewed", JSON.stringify(list));
    } catch (e) {
      console.error("Lỗi khi lưu sản phẩm đã xem:", e);
    }
  }, [product]);

  return null;
}
