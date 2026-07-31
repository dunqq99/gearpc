import Link from 'next/link';

export default function Footer() {
  return (
    <footer className="bg-slate-900 text-gray-300 py-10 mt-10">
      <div className="container mx-auto px-4">
        <div className="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
          <div>
            <h3 className="text-xl font-bold text-white mb-4">TechNews VN</h3>
            <p className="text-sm">Trang thông tin, tin tức công nghệ cập nhật nhanh chóng và chính xác.</p>
          </div>
          <div>
            <h3 className="text-xl font-bold text-white mb-4">Liên kết</h3>
            <ul className="flex flex-col gap-2">
              <li><Link href="/" className="hover:text-white transition">Trang chủ</Link></li>
              <li><Link href="/tin-tuc" className="hover:text-white transition">Tin tức</Link></li>
              <li><Link href="/gioi-thieu" className="hover:text-white transition">Giới thiệu</Link></li>
            </ul>
          </div>
        </div>

        <div className="border-l-4 border-amber-500 bg-amber-500/10 p-4 mb-8 text-sm text-amber-200">
          <p className="font-semibold mb-1">DISCLAIMER:</p>
          <p>
            Website dellstorevn.vn là trang tin tức công nghệ độc lập, KHÔNG phải website chính thức và KHÔNG được ủy quyền bởi Dell Technologies Inc. hoặc bất kỳ công ty con nào của Dell. Tất cả tên thương hiệu, nhãn hiệu và logo được đề cập trong các bài viết đều thuộc quyền sở hữu của chủ sở hữu tương ứng và chỉ được sử dụng nhằm mục đích thông tin, bình luận báo chí. "Dell" là thương hiệu đã đăng ký của Dell Technologies Inc.
          </p>
        </div>

        <div className="border-t border-gray-700 pt-6 text-center text-sm">
          &copy; 2026 TechNews VN. All rights reserved.
        </div>
      </div>
    </footer>
  );
}
