"use client";

import { useEffect, useState } from "react";
import { useAuth } from "@/lib/auth-context";
import { useRouter } from "next/navigation";
import Link from "next/link";
import { formatPrice } from "@/lib/wc";
import ProductCard from "@/components/ProductCard";

interface OrderItem {
  name: string;
  quantity: number;
}

interface Order {
  order_id: number;
  status: string;
  status_label: string;
  date_created: string;
  total: number;
  payment: string;
  items: OrderItem[];
}

interface Notification {
  id: string;
  type: string;
  from_name: string;
  post_id: number;
  post_slug: string;
  comment_id: number;
  post_title: string;
  date: string;
  read: boolean;
}

interface ForumTopic {
  id: number;
  title: { rendered: string };
  slug: string;
  date: string;
  replies_count?: number;
  views_count?: number;
}

interface StoredProduct {
  id: number;
  name: string;
  slug: string;
  image: string;
  price: string;
  regular_price: string;
  sale_price: string;
}

const TABS = [
  { id: "orders", label: "📦 Đơn hàng của tôi" },
  { id: "viewed", label: "💾 Sản phẩm đã xem" },
  { id: "posts", label: "💬 Bài viết của tôi" },
  { id: "notifications", label: "🔔 Thông báo" },
];

const STATUS_STYLE: Record<string, string> = {
  pending: "bg-amber-50 text-amber-700 border border-amber-200",
  processing: "bg-blue-50 text-blue-700 border border-blue-200",
  "on-hold": "bg-gray-50 text-gray-600 border border-gray-200",
  completed: "bg-emerald-50 text-emerald-700 border border-emerald-200",
  cancelled: "bg-red-50 text-red-700 border border-red-200",
  refunded: "bg-purple-50 text-purple-700 border border-purple-200",
  failed: "bg-red-50 text-red-700 border border-red-200",
};

const PRESET_AVATARS = [
  "https://api.dicebear.com/7.x/bottts/svg?seed=Felix",
  "https://api.dicebear.com/7.x/bottts/svg?seed=Aneka",
  "https://api.dicebear.com/7.x/bottts/svg?seed=Jack",
  "https://api.dicebear.com/7.x/bottts/svg?seed=Buster",
  "https://api.dicebear.com/7.x/pixel-art/svg?seed=John",
  "https://api.dicebear.com/7.x/pixel-art/svg?seed=Mary",
  "https://api.dicebear.com/7.x/avataaars/svg?seed=Oliver",
  "https://api.dicebear.com/7.x/avataaars/svg?seed=Sophia",
];

export default function UserProfilePage() {
  const { user, token, updateUser, isLoading: authLoading } = useAuth();
  const router = useRouter();

  const [activeTab, setActiveTab] = useState("orders");
  const [orders, setOrders] = useState<Order[]>([]);
  const [ordersLoading, setOrdersLoading] = useState(false);
  const [viewedProducts, setViewedProducts] = useState<StoredProduct[]>([]);
  const [topics, setTopics] = useState<ForumTopic[]>([]);
  const [topicsLoading, setTopicsLoading] = useState(false);
  const [notifications, setNotifications] = useState<Notification[]>([]);
  const [notifsLoading, setNotifsLoading] = useState(false);

  // Edit Modal States
  const [showEditModal, setShowEditModal] = useState(false);
  const [editDisplayName, setEditDisplayName] = useState("");
  const [editAvatarType, setEditAvatarType] = useState<"preset" | "url" | "upload">("preset");
  const [editAvatarVal, setEditAvatarVal] = useState("");
  const [uploadBase64, setUploadBase64] = useState("");
  const [uploadFileName, setUploadFileName] = useState("");
  const [editLoading, setEditLoading] = useState(false);
  const [editError, setEditError] = useState("");

  // Chuyển hướng nếu chưa đăng nhập
  useEffect(() => {
    if (!authLoading && !user) {
      router.push("/dang-nhap");
    }
  }, [user, authLoading, router]);

  // Load user data into edit fields on user change
  useEffect(() => {
    if (user) {
      setEditDisplayName(user.displayName || "");
      if (user.avatarUrl) {
        const masked = user.avatarUrl.replace(/https:\/\/cms\.1tool\.vn/g, '');
        if (PRESET_AVATARS.includes(masked)) {
          setEditAvatarType("preset");
          setEditAvatarVal(masked);
        } else {
          setEditAvatarType("url");
          setEditAvatarVal(masked);
        }
      } else {
        setEditAvatarType("preset");
        setEditAvatarVal(PRESET_AVATARS[0]);
      }
    }
  }, [user]);

  // Tải danh sách đơn hàng
  useEffect(() => {
    if (!user) return;
    setOrdersLoading(true);
    fetch(`https://cms.1tool.vn/wp-json/ds/v1/my-orders?user_id=${user.id}&email=${encodeURIComponent(user.email)}`)
      .then((res) => res.json())
      .then((data) => {
        if (Array.isArray(data)) {
          setOrders(data);
        }
      })
      .catch((err) => console.error(err))
      .finally(() => setOrdersLoading(false));
  }, [user]);

  // Tải sản phẩm đã xem từ localStorage
  useEffect(() => {
    try {
      const stored = localStorage.getItem("recently_viewed");
      if (stored) {
        setViewedProducts(JSON.parse(stored));
      }
    } catch (e) {
      console.error(e);
    }
  }, []);

  // Tải bài viết diễn đàn của user
  useEffect(() => {
    if (!user) return;
    setTopicsLoading(true);
    fetch(`https://cms.1tool.vn/wp-json/wp/v2/forums?author=${user.id}`)
      .then((res) => res.json())
      .then((data) => {
        if (Array.isArray(data)) {
          setTopics(data);
        }
      })
      .catch((err) => console.error(err))
      .finally(() => setTopicsLoading(false));
  }, [user]);

  // Tải danh sách thông báo
  useEffect(() => {
    if (!user) return;
    setNotifsLoading(true);
    fetch(`https://cms.1tool.vn/wp-json/ds/v1/notifications?user_id=${user.id}`)
      .then((res) => res.json())
      .then((data) => {
        if (Array.isArray(data)) {
          setNotifications(data);
        }
      })
      .catch((err) => console.error(err))
      .finally(() => setNotifsLoading(false));
  }, [user]);

  // Hàm xử lý file upload ở client
  const handleFileChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;

    // Giới hạn dung lượng 2MB
    if (file.size > 2 * 1024 * 1024) {
      setEditError("Kích thước tệp tin không được vượt quá 2MB.");
      return;
    }

    setUploadFileName(file.name);
    const reader = new FileReader();
    reader.onloadend = () => {
      setUploadBase64(reader.result as string);
    };
    reader.readAsDataURL(file);
  };

  // Lưu thông tin chỉnh sửa profile
  const handleSaveProfile = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!user || !token) return;

    setEditLoading(true);
    setEditError("");

    try {
      const res = await fetch("https://cms.1tool.vn/wp-json/ds/v1/update-profile", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "Authorization": `Bearer ${token}`,
        },
        body: JSON.stringify({
          user_id: user.id,
          display_name: editDisplayName,
          avatar_type: editAvatarType,
          avatar_val: editAvatarVal,
          file_base64: editAvatarType === "upload" ? uploadBase64 : "",
          file_name: editAvatarType === "upload" ? uploadFileName : "",
        }),
      });

      const data = await res.json();

      if (res.ok && data.success) {
        // Cập nhật thông tin trong Auth context & localStorage
        updateUser({
          ...user,
          displayName: data.display_name,
          avatarUrl: data.avatar_url ? data.avatar_url.replace(/https:\/\/cms\.1tool\.vn/g, '') : '',
        });
        
        setShowEditModal(false);
        setUploadBase64("");
        setUploadFileName("");
      } else {
        setEditError(data.message || "Lỗi khi cập nhật thông tin.");
      }
    } catch (err) {
      setEditError("Lỗi kết nối đến máy chủ.");
    } finally {
      setEditLoading(false);
    }
  };

  // Hàm đánh dấu thông báo đã đọc
  const handleReadNotification = async (notifId: string, slug: string, commentId: number) => {
    if (!user) return;
    
    setNotifications((prev) =>
      prev.map((n) => (n.id === notifId ? { ...n, read: true } : n))
    );

    try {
      await fetch(
        `https://cms.1tool.vn/wp-json/ds/v1/notifications/read?user_id=${user.id}&notification_id=${notifId}`,
        { method: "POST" }
      );
      window.dispatchEvent(new Event("notifications_updated"));
    } catch (e) {
      console.error(e);
    }

    router.push(`/diendan/${slug}#comment-${commentId}`);
  };

  const handleReadAllNotifications = async () => {
    if (!user || notifications.length === 0) return;
    setNotifications((prev) => prev.map((n) => ({ ...n, read: true })));
    try {
      await fetch(
        `https://cms.1tool.vn/wp-json/ds/v1/notifications/read?user_id=${user.id}`,
        { method: "POST" }
      );
      window.dispatchEvent(new Event("notifications_updated"));
    } catch (e) {
      console.error(e);
    }
  };

  if (authLoading || !user) {
    return (
      <div className="flex min-h-[400px] items-center justify-center">
        <div className="h-8 w-8 animate-spin rounded-full border-4 border-dell border-t-transparent" />
      </div>
    );
  }

  const unreadCount = notifications.filter((n) => !n.read).length;

  return (
    <div className="mx-auto max-w-7xl px-3 py-6 sm:px-4 sm:py-10">
      <nav className="mb-6 text-sm text-gray-500">
        <Link href="/" className="hover:text-dell">Trang chủ</Link>
        <span className="mx-2">/</span>
        <span className="text-gray-900">Trang cá nhân</span>
      </nav>

      {/* ══ Card thông tin cá nhân ══ */}
      <div className="relative overflow-hidden rounded-3xl bg-gradient-to-r from-dell-deep to-dell p-6 text-white shadow-xl sm:p-8">
        <div className="absolute -right-16 -top-16 h-48 w-48 rounded-full bg-white/10 blur-2xl" />
        <div className="absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-accent/20 blur-3xl" />
        
        <div className="relative flex flex-col items-center gap-4 sm:flex-row sm:gap-6 justify-between w-full">
          <div className="flex flex-col items-center gap-4 sm:flex-row sm:gap-6">
            {/* Avatar container */}
            <div className="relative h-20 w-20 shrink-0 overflow-hidden rounded-2xl bg-white/15 backdrop-blur-md shadow-inner border border-white/10">
              {user.avatarUrl ? (
                <img
                  src={user.avatarUrl.replace(/https:\/\/cms\.1tool\.vn/g, '')}
                  alt={user.displayName || user.username}
                  className="h-full w-full object-cover"
                />
              ) : (
                <div className="flex h-full w-full items-center justify-center text-3xl font-bold">
                  {user.displayName ? user.displayName.slice(0, 1).toUpperCase() : user.username.slice(0, 1).toUpperCase()}
                </div>
              )}
            </div>
            
            <div className="text-center sm:text-left">
              <div className="flex flex-wrap items-center justify-center gap-2.5 sm:justify-start">
                <h1 className="text-2xl font-extrabold sm:text-3xl">
                  {user.displayName || user.username}
                </h1>
                <span className="rounded-full bg-accent/30 border border-accent/40 px-3 py-0.5 text-xs font-bold text-accent">
                  Thành viên Kim cương
                </span>
              </div>
              <p className="mt-1 text-blue-100/90 text-sm">@{user.username} · {user.email}</p>
            </div>
          </div>

          <button
            onClick={() => {
              if (user) {
                setEditDisplayName(user.displayName || "");
                if (user.avatarUrl) {
                  const masked = user.avatarUrl.replace(/https:\/\/cms\.1tool\.vn/g, '');
                  if (PRESET_AVATARS.includes(masked)) {
                    setEditAvatarType("preset");
                    setEditAvatarVal(masked);
                  } else {
                    setEditAvatarType("url");
                    setEditAvatarVal(masked);
                  }
                } else {
                  setEditAvatarType("preset");
                  setEditAvatarVal(PRESET_AVATARS[0]);
                }
              }
              setShowEditModal(true);
            }}
            className="rounded-xl bg-white/15 border border-white/20 px-4 py-2 text-xs font-bold text-white hover:bg-white/25 transition shadow-sm"
          >
            ✏️ Sửa thông tin
          </button>
        </div>
      </div>

      {/* ══ Danh sách Tab ══ */}
      <div className="mt-8 flex flex-wrap gap-2 border-b border-gray-200 pb-2">
        {TABS.map((tab) => (
          <button
            key={tab.id}
            onClick={() => setActiveTab(tab.id)}
            className={`relative rounded-xl px-4 py-2.5 text-sm font-bold transition-all ${
              activeTab === tab.id
                ? "bg-dell text-white shadow-md shadow-dell/20"
                : "text-gray-600 hover:bg-gray-100 hover:text-gray-900"
            }`}
          >
            {tab.label}
            {tab.id === "notifications" && unreadCount > 0 && (
              <span className="ml-1.5 rounded-full bg-sale px-1.5 py-0.5 text-[10px] font-extrabold text-white">
                {unreadCount}
              </span>
            )}
          </button>
        ))}
      </div>

      {/* ══ Nội dung các Tab ══ */}
      <div className="mt-6">
        
        {/* TAB 1: ĐƠN HÀNG CỦA TÔI */}
        {activeTab === "orders" && (
          <div className="space-y-4">
            {ordersLoading ? (
              <div className="flex py-12 justify-center"><div className="h-6 w-6 animate-spin rounded-full border-2 border-dell border-t-transparent" /></div>
            ) : orders.length > 0 ? (
              orders.map((order) => (
                <div key={order.order_id} className="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm hover:shadow-md transition">
                  <div className="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 pb-3">
                    <div>
                      <span className="text-sm font-bold text-gray-900">Mã đơn: #{order.order_id}</span>
                      <span className="mx-2 text-gray-300">|</span>
                      <span className="text-xs text-gray-500">Ngày đặt: {order.date_created}</span>
                    </div>
                    <span className={`rounded-full px-3 py-1 text-xs font-bold ${STATUS_STYLE[order.status] ?? "bg-gray-100 text-gray-600 border border-gray-200"}`}>
                      {order.status_label}
                    </span>
                  </div>
                  <div className="py-4">
                    {order.items.map((item, i) => (
                      <p key={i} className="flex justify-between text-sm text-gray-700 py-0.5">
                        <span className="font-medium">{item.name}</span>
                        <span className="text-gray-400">×{item.quantity}</span>
                      </p>
                    ))}
                  </div>
                  <div className="flex flex-wrap items-center justify-between border-t border-gray-100 pt-3">
                    <span className="text-xs text-gray-400">Hình thức: {order.payment}</span>
                    <p className="text-sm font-bold">
                      Tổng tiền: <span className="text-lg text-sale">{formatPrice(order.total)}</span>
                    </p>
                  </div>
                </div>
              ))
            ) : (
              <div className="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">
                Bạn chưa thực hiện đơn hàng nào.
              </div>
            )}
          </div>
        )}

        {/* TAB 2: SẢN PHẨM ĐÃ XEM */}
        {activeTab === "viewed" && (
          <div>
            {viewedProducts.length > 0 ? (
              <div className="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                {viewedProducts.map((p) => {
                  const mockProduct = {
                    id: p.id,
                    name: p.name,
                    slug: p.slug,
                    images: p.image ? [{ src: p.image, alt: p.name }] : [],
                    prices: {
                      price: p.price,
                      regular_price: p.regular_price,
                      sale_price: p.sale_price,
                      currency_minor_unit: 0,
                    },
                    is_in_stock: true,
                    categories: [],
                    attributes: [],
                  } as any;
                  return <ProductCard key={p.id} product={mockProduct} />;
                })}
              </div>
            ) : (
              <div className="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">
                Bạn chưa xem sản phẩm nào gần đây.
              </div>
            )}
          </div>
        )}

        {/* TAB 3: BÀI VIẾT DIỄN ĐÀN */}
        {activeTab === "posts" && (
          <div className="space-y-3">
            {topicsLoading ? (
              <div className="flex py-12 justify-center"><div className="h-6 w-6 animate-spin rounded-full border-2 border-dell border-t-transparent" /></div>
            ) : topics.length > 0 ? (
              topics.map((topic) => (
                <div key={topic.id} className="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm hover:border-blue-200 transition">
                  <Link href={`/diendan/${topic.slug}`} className="block font-bold text-gray-900 hover:text-dell text-base">
                    {topic.title?.rendered}
                  </Link>
                  <div className="mt-2 flex items-center gap-4 text-xs text-gray-500">
                    <span>📅 {new Date(topic.date).toLocaleDateString("vi-VN")}</span>
                    <span>💬 {topic.replies_count ?? 0} trả lời</span>
                    <span>👁️ {topic.views_count ?? 0} lượt xem</span>
                  </div>
                </div>
              ))
            ) : (
              <div className="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">
                Bạn chưa tạo chủ đề thảo luận nào.
              </div>
            )}
          </div>
        )}

        {/* TAB 4: THÔNG BÁO PHẢN HỒI */}
        {activeTab === "notifications" && (
          <div className="space-y-3">
            {notifications.length > 0 && (
              <div className="flex justify-end mb-2">
                <button
                  onClick={handleReadAllNotifications}
                  className="text-xs font-bold text-blue-600 hover:underline"
                >
                  ✓ Đánh dấu tất cả đã đọc
                </button>
              </div>
            )}
            
            {notifsLoading ? (
              <div className="flex py-12 justify-center"><div className="h-6 w-6 animate-spin rounded-full border-2 border-dell border-t-transparent" /></div>
            ) : notifications.length > 0 ? (
              notifications.map((notif) => (
                <div
                  key={notif.id}
                  onClick={() => handleReadNotification(notif.id, notif.post_slug, notif.comment_id)}
                  className={`relative flex items-center justify-between gap-4 rounded-2xl border p-4 shadow-sm cursor-pointer transition ${
                    notif.read
                      ? "bg-white border-gray-200 hover:bg-gray-50"
                      : "bg-blue-50/50 border-blue-200 hover:bg-blue-50"
                  }`}
                >
                  <div className="flex-1">
                    <p className="text-sm text-gray-800">
                      <strong>{notif.from_name}</strong> đã trả lời bình luận của bạn trong bài viết:{" "}
                      <span className="font-bold text-dell">{notif.post_title}</span>
                    </p>
                    <span className="mt-1 block text-xs text-gray-400">
                      {new Date(notif.date).toLocaleString("vi-VN")}
                    </span>
                  </div>
                  {!notif.read && (
                    <span className="h-2 w-2 shrink-0 rounded-full bg-sale" />
                  )}
                </div>
              ))
            ) : (
              <div className="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">
                Bạn không có thông báo phản hồi nào.
              </div>
            )}
          </div>
        )}

      </div>

      {/* ══ MODAL CHỈNH SỬA THÔNG TIN CÁ NHÂN ══ */}
      {showEditModal && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm animate-in fade-in duration-200">
          <div className="w-full max-w-lg rounded-3xl bg-white p-6 shadow-2xl animate-in zoom-in-95 duration-200 border border-gray-100">
            <div className="flex items-center justify-between border-b border-gray-100 pb-3 mb-4">
              <h3 className="text-lg font-bold text-gray-900">✏️ Chỉnh sửa thông tin</h3>
              <button
                onClick={() => { setShowEditModal(false); setEditError(""); }}
                className="text-gray-400 hover:text-gray-600 text-xl font-bold"
              >
                ×
              </button>
            </div>

            {editError && (
              <div className="mb-4 p-3 bg-red-50 text-red-600 rounded-xl text-xs font-bold border border-red-100">
                {editError}
              </div>
            )}

            <form onSubmit={handleSaveProfile} className="space-y-4">
              {/* Họ tên hiển thị */}
              <div>
                <label className="block text-xs font-extrabold uppercase tracking-wider text-gray-500 mb-1.5">
                  Họ tên hiển thị (Display Name)
                </label>
                <input
                  type="text"
                  required
                  value={editDisplayName}
                  onChange={(e) => setEditDisplayName(e.target.value)}
                  className="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-base outline-none focus:border-dell focus:ring-2 focus:ring-blue-100 transition"
                  placeholder="Nhập tên của bạn"
                />
              </div>

              {/* Lựa chọn Avatar */}
              <div>
                <label className="block text-xs font-extrabold uppercase tracking-wider text-gray-500 mb-2">
                  Ảnh đại diện (Avatar)
                </label>
                <div className="flex gap-4 border-b border-gray-100 pb-2 mb-3 text-xs">
                  <button
                    type="button"
                    onClick={() => setEditAvatarType("preset")}
                    className={`pb-1 font-bold ${editAvatarType === "preset" ? "text-dell border-b-2 border-dell" : "text-gray-400"}`}
                  >
                    Mẫu có sẵn
                  </button>
                  <button
                    type="button"
                    onClick={() => setEditAvatarType("url")}
                    className={`pb-1 font-bold ${editAvatarType === "url" ? "text-dell border-b-2 border-dell" : "text-gray-400"}`}
                  >
                    Nhập link ảnh
                  </button>
                  <button
                    type="button"
                    onClick={() => setEditAvatarType("upload")}
                    className={`pb-1 font-bold ${editAvatarType === "upload" ? "text-dell border-b-2 border-dell" : "text-gray-400"}`}
                  >
                    Tải ảnh lên
                  </button>
                </div>

                {/* Preset List */}
                {editAvatarType === "preset" && (
                  <div className="grid grid-cols-4 gap-3">
                    {PRESET_AVATARS.map((url) => (
                      <button
                        key={url}
                        type="button"
                        onClick={() => setEditAvatarVal(url)}
                        className={`relative rounded-xl border-2 overflow-hidden aspect-square transition-all ${
                          editAvatarVal === url ? "border-dell bg-blue-50 scale-105" : "border-gray-200 hover:border-gray-300"
                        }`}
                      >
                        <img src={url} alt="preset" className="h-full w-full object-cover" />
                      </button>
                    ))}
                  </div>
                )}

                {/* URL Input */}
                {editAvatarType === "url" && (
                  <div>
                    <input
                      type="url"
                      value={editAvatarVal.replace(/https:\/\/cms\.1tool\.vn/g, '')}
                      onChange={(e) => setEditAvatarVal(e.target.value.replace(/https:\/\/cms\.1tool\.vn/g, ''))}
                      className="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-base outline-none focus:border-dell"
                      placeholder="https://example.com/avatar.png"
                    />
                    <p className="text-[10px] text-gray-400 mt-1">Dán link ảnh đại diện từ các nguồn bên ngoài.</p>
                  </div>
                )}

                {/* Upload local file */}
                {editAvatarType === "upload" && (
                  <div className="space-y-2">
                    <div className="relative flex items-center justify-center border-2 border-dashed border-gray-300 rounded-xl p-4 hover:border-dell transition cursor-pointer">
                      <input
                        type="file"
                        accept="image/*"
                        onChange={handleFileChange}
                        className="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
                      />
                      <span className="text-sm font-bold text-gray-500">
                        {uploadFileName ? `📁 ${uploadFileName}` : "📁 Chọn tệp tin hình ảnh..."}
                      </span>
                    </div>
                    {uploadBase64 && (
                      <div className="flex justify-center">
                        <img src={uploadBase64} alt="Preview" className="h-16 w-16 rounded-xl object-cover border border-gray-200" />
                      </div>
                    )}
                  </div>
                )}
              </div>

              {/* Nút lưu */}
              <div className="flex gap-3 pt-4 border-t border-gray-100">
                <button
                  type="submit"
                  disabled={editLoading}
                  className="flex-1 rounded-xl bg-dell py-3 font-bold text-white hover:bg-dell-dark transition disabled:opacity-50 text-sm"
                >
                  {editLoading ? "Đang lưu..." : "Lưu thay đổi"}
                </button>
                <button
                  type="button"
                  onClick={() => { setShowEditModal(false); setEditError(""); }}
                  className="rounded-xl bg-gray-100 px-6 py-3 font-bold text-gray-700 hover:bg-gray-200 transition text-sm"
                >
                  Hủy
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
}
