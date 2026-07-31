"use client";
// Client-side cart qua WooCommerce Store API + Cart-Token (headless session)
import type { WCCart, WCAddress, WCOrderResponse } from "./types";

const WP_URL = process.env.NEXT_PUBLIC_WP_URL ?? "http://localhost/DÉLLSTORE";
const STORE_API = `${WP_URL}/wp-json/wc/store/v1`;
const TOKEN_KEY = "ds_cart_token";

function getToken(): string | null {
  if (typeof window === "undefined") return null;
  return localStorage.getItem(TOKEN_KEY);
}

function saveToken(res: Response) {
  const token = res.headers.get("Cart-Token");
  if (token) localStorage.setItem(TOKEN_KEY, token);
}

async function cartFetch(path: string, init: RequestInit = {}): Promise<Response> {
  const headers: Record<string, string> = {
    "Content-Type": "application/json",
    "Nonce": "wc_store_api",
    ...(init.headers as Record<string, string>),
  };
  const token = getToken();
  if (token) headers["Cart-Token"] = token;

  const res = await fetch(`${STORE_API}${path}`, { ...init, headers });
  saveToken(res);
  return res;
}

export async function fetchCart(): Promise<WCCart> {
  const res = await cartFetch("/cart");
  if (!res.ok) throw new Error("Không tải được giỏ hàng");
  return res.json();
}

export async function addToCart(productId: number, quantity = 1): Promise<WCCart> {
  const res = await cartFetch("/cart/add-item", {
    method: "POST",
    body: JSON.stringify({ id: productId, quantity }),
  });
  if (!res.ok) {
    const err = await res.json().catch(() => null);
    throw new Error(err?.message ?? "Không thêm được vào giỏ");
  }
  return res.json();
}

export async function updateCartItem(key: string, quantity: number): Promise<WCCart> {
  const res = await cartFetch("/cart/update-item", {
    method: "POST",
    body: JSON.stringify({ key, quantity }),
  });
  if (!res.ok) throw new Error("Không cập nhật được giỏ hàng");
  return res.json();
}

export async function removeCartItem(key: string): Promise<WCCart> {
  const res = await cartFetch("/cart/remove-item", {
    method: "POST",
    body: JSON.stringify({ key }),
  });
  if (!res.ok) throw new Error("Không xóa được sản phẩm");
  return res.json();
}

export async function placeOrder(
  address: WCAddress,
  paymentMethod = "cod"
): Promise<WCOrderResponse> {
  const res = await cartFetch("/checkout", {
    method: "POST",
    body: JSON.stringify({
      billing_address: address,
      shipping_address: address,
      payment_method: paymentMethod,
    }),
  });
  if (!res.ok) {
    const err = await res.json().catch(() => null);
    throw new Error(err?.message ?? "Đặt hàng thất bại");
  }
  const data = await res.json();
  localStorage.removeItem(TOKEN_KEY); // giỏ đã chuyển thành đơn → reset session
  return data;
}
