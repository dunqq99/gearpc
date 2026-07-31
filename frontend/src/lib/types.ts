// Types cho WooCommerce Store API (/wp-json/wc/store/v1)

export interface WCImage {
  id: number;
  src: string;
  thumbnail: string;
  srcset: string;
  sizes: string;
  name: string;
  alt: string;
}

export interface WCPrices {
  price: string;          // minor units — VND có currency_minor_unit=0 nên là VND trực tiếp
  regular_price: string;
  sale_price: string;
  currency_code: string;
  currency_minor_unit: number;
  currency_symbol: string;
}

export interface WCAttributeTerm {
  id: number;
  name: string;
  slug: string;
}

export interface WCAttribute {
  id: number;
  name: string;
  taxonomy: string | null;
  has_variations: boolean;
  terms: WCAttributeTerm[];
}

export interface WCCategoryRef {
  id: number;
  name: string;
  slug: string;
  link: string;
}

export interface WCProduct {
  id: number;
  name: string;
  slug: string;
  permalink: string;
  sku: string;
  description: string;
  short_description: string;
  on_sale: boolean;
  prices: WCPrices;
  images: WCImage[];
  categories: WCCategoryRef[];
  attributes: WCAttribute[];
  is_in_stock: boolean;
  is_purchasable: boolean;
  average_rating: string;
  review_count: number;
  rank_math_title?: string;
  rank_math_description?: string;
}

export interface WCCategory {
  id: number;
  name: string;
  slug: string;
  description: string;
  parent: number;
  count: number;
  image: WCImage | null;
}

// ── Cart ──
export interface WCCartItem {
  key: string;
  id: number;
  name: string;
  quantity: number;
  images: WCImage[];
  prices: WCPrices;
  totals: {
    line_total: string;
    currency_minor_unit: number;
  };
}

export interface WCCartTotals {
  total_items: string;
  total_price: string;
  currency_code: string;
  currency_minor_unit: number;
  currency_symbol: string;
}

export interface WCCart {
  items: WCCartItem[];
  items_count: number;
  totals: WCCartTotals;
}

export interface WCAddress {
  first_name: string;
  last_name: string;
  address_1: string;
  address_2?: string;
  city: string;
  state?: string;
  postcode?: string;
  country: string;
  email?: string;
  phone?: string;
}

export interface WCOrderResponse {
  order_id: number;
  status: string;
  order_key: string;
  payment_result: {
    payment_status: string;
    redirect_url: string;
  };
}
