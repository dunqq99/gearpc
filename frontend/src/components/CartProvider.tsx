"use client";
import {
  createContext,
  useCallback,
  useContext,
  useEffect,
  useState,
  type ReactNode,
} from "react";
import type { WCCart } from "@/lib/types";
import * as cartApi from "@/lib/cart-api";

interface CartContextValue {
  cart: WCCart | null;
  loading: boolean;
  addItem: (productId: number, quantity?: number) => Promise<void>;
  updateItem: (key: string, quantity: number) => Promise<void>;
  removeItem: (key: string) => Promise<void>;
  refresh: () => Promise<void>;
}

const CartContext = createContext<CartContextValue | null>(null);

export function CartProvider({ children }: { children: ReactNode }) {
  const [cart, setCart] = useState<WCCart | null>(null);
  const [loading, setLoading] = useState(false);

  const refresh = useCallback(async () => {
    try {
      setCart(await cartApi.fetchCart());
    } catch {
      // WP chưa chạy hoặc lỗi mạng — giỏ hàng để trống, không crash UI
    }
  }, []);

  useEffect(() => {
    refresh();
  }, [refresh]);

  const addItem = useCallback(async (productId: number, quantity = 1) => {
    setLoading(true);
    try {
      setCart(await cartApi.addToCart(productId, quantity));
    } finally {
      setLoading(false);
    }
  }, []);

  const updateItem = useCallback(async (key: string, quantity: number) => {
    setLoading(true);
    try {
      setCart(await cartApi.updateCartItem(key, quantity));
    } finally {
      setLoading(false);
    }
  }, []);

  const removeItem = useCallback(async (key: string) => {
    setLoading(true);
    try {
      setCart(await cartApi.removeCartItem(key));
    } finally {
      setLoading(false);
    }
  }, []);

  return (
    <CartContext.Provider value={{ cart, loading, addItem, updateItem, removeItem, refresh }}>
      {children}
    </CartContext.Provider>
  );
}

export function useCart(): CartContextValue {
  const ctx = useContext(CartContext);
  if (!ctx) throw new Error("useCart phải dùng bên trong <CartProvider>");
  return ctx;
}
