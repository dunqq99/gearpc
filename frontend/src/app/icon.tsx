import { ImageResponse } from 'next/og';

export const runtime = 'edge';

// Kích thước 256x256 để hiển thị cực nét trên mọi màn hình
export const size = {
  width: 256,
  height: 256,
};
export const contentType = 'image/png';

export default function Icon() {
  return new ImageResponse(
    (
      <div
        style={{
          width: '100%',
          height: '100%',
          display: 'flex',
          alignItems: 'center',
          justifyContent: 'center',
          background: 'linear-gradient(135deg, #0076CE 0%, #004d8a 100%)',
          borderRadius: '50%',
          color: 'white',
          fontSize: 160,
          fontWeight: 900,
          fontFamily: 'system-ui, "Segoe UI", Roboto, Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol"',
        }}
      >
        <div
          style={{
            display: 'flex',
            position: 'relative',
            alignItems: 'center',
            justifyContent: 'center',
            // Nghiêng chữ E
            transform: 'rotate(-15deg)',
            // Chỉnh nhẹ vị trí E cho cân giữa
            marginLeft: 10,
            marginBottom: 15,
          }}
        >
          <span>E</span>
          {/* Lá Apple (dấu sắc) */}
          <svg
            width="60"
            height="60"
            viewBox="0 0 24 24"
            style={{
              position: 'absolute',
              top: -30,
              right: 0,
              // Xoay nhẹ lá để trông giống dấu sắc tự nhiên hơn
              transform: 'rotate(5deg)',
            }}
          >
            <path d="M24 0C24 12 12 24 0 24C0 12 12 0 24 0Z" fill="white" />
          </svg>
        </div>
      </div>
    ),
    { ...size }
  );
}
