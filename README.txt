========================================================================
BÁO CÁO ĐỒ ÁN CUỐI KỲ: ỨNG DỤNG QUẢN LÝ GHI CHÚ (NOTE APP)
Môn học: Lập trình Web
========================================================================

Thầy có thể xem file Hướng_dẫn_sử_dụng_phần_mềm.pdf hoặc xem chi tiết bên dưới:

GitHub Repository: WEB-GK-NoteApp-52300256
Liên kết: https://github.com/ThangNguyenSociu/WEB-GK-NoteApp-52300256.git

1. THÔNG TIN VIDEO DEMO & TÀI LIỆU
------------------------------------------------------------------------
- Video Demo (YouTube): https://www.youtube.com/watch?v=dNjkq9rXjB4t=1866s
- Chất lượng: 1080p
- Nội dung: Giới thiệu kiến trúc và demo chi tiết 28 chức năng theo Rubrik.
====> Đạt 26/28 chức năng.

2. HƯỚNG DẪN CÀI ĐẶT VÀ KHỞI CHẠY (DOCKER)
------------------------------------------------------------------------
Yêu cầu: Máy đã cài đặt Docker Desktop và Docker Compose.

Bước 1: Khởi chạy các Container (Deploy)
Mở Terminal tại thư mục gốc của dự án và chạy lệnh:

docker-compose up -d --build

Bước 2: Thiết lập môi trường Backend (Laravel)

docker-compose exec app composer install

Bước 3: Cài đặt và Build giao diện Frontend

docker-compose exec app npm install
docker-compose exec app npm run build

Bước 4: Cấu hình lưu trữ hình ảnh (Storage Link)

docker-compose exec app rm -rf public/storage
docker-compose exec app php artisan storage:link

3. THÔNG TIN TRUY CẬP VÀ KIỂM THỬ
------------------------------------------------------------------------
- Địa chỉ Website: http://localhost:8080
- Địa chỉ Mailpit (Xem email kích hoạt/OTP): http://localhost:8025

Tài khoản kiểm thử (Đã có sẵn dữ liệu mẫu):
- Email: test@example.com
- Password: password123

4. XỬ LÝ LỖI THƯỜNG GẶP (TROUBLESHOOTING)
------------------------------------------------------------------------
Lỗi xung đột cổng (Port Conflict 8080):
Nếu máy thầy/cô đã có ứng dụng chạy cổng 8080, vui lòng thực hiện:

- Cách 1: Tắt ứng dụng đang chiếm dụng cổng 8080.
- Cách 2: Mở file `docker-compose.yml`, tìm dòng "8080:80" tại dịch vụ Nginx 
  và sửa thành cổng khác (Ví dụ: "8000:80"). 
  Sau đó truy cập qua: http://localhost:8000
========================================================================
Cảm ơn Thầy đã dành thời gian xem và đánh giá đồ án của nhóm!