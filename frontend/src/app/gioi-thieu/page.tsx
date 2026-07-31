import { Metadata } from 'next';

export const metadata: Metadata = {
  title: 'Giới thiệu',
};

export default function AboutPage() {
  return (
    <div className="container mx-auto px-4 py-12 max-w-3xl">
      <h1 className="text-4xl font-bold text-slate-900 mb-8 text-center">Giới thiệu</h1>
      
      <div className="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 md:p-10 mb-8">
        <div className="prose prose-slate prose-blue max-w-none">
          <p className="text-lg text-slate-700 leading-relaxed mb-6">
            Chào mừng bạn đến với TechNews VN, một trang thông tin chuyên về công nghệ, cung cấp các tin tức cập nhật, 
            đánh giá sản phẩm chi tiết, cùng những thủ thuật và hướng dẫn hữu ích dành cho người đam mê công nghệ.
          </p>
          <p className="text-slate-600 mb-6">
            Chúng tôi luôn nỗ lực mang đến cho độc giả những thông tin nhanh chóng, chính xác và đa chiều nhất 
            về thế giới công nghệ, các thiết bị điện tử, máy tính, điện thoại, và các xu hướng công nghệ mới nhất.
          </p>
        </div>
      </div>

      <div className="bg-amber-50 border-l-4 border-amber-500 p-6 md:p-8 rounded-r-xl shadow-sm">
        <h3 className="text-amber-800 font-bold text-lg mb-3">Tuyên bố miễn trừ trách nhiệm (Disclaimer)</h3>
        <p className="text-amber-900 leading-relaxed font-medium">
          Website dellstorevn.vn là trang tin tức công nghệ độc lập, KHÔNG phải website chính thức và KHÔNG được ủy quyền bởi Dell Technologies Inc. hoặc bất kỳ công ty con nào của Dell. Tất cả tên thương hiệu, nhãn hiệu và logo được đề cập trong các bài viết đều thuộc quyền sở hữu của chủ sở hữu tương ứng và chỉ được sử dụng nhằm mục đích thông tin, bình luận báo chí. 'Dell' là thương hiệu đã đăng ký của Dell Technologies Inc.
        </p>
      </div>
    </div>
  );
}
