# ĐỒ ÁN CHUYÊN NGÀNH - QUẢN LÝ TIỆM BÁNH

### 1. Thông tin nhóm và Website
- **Nhóm số:** [nhóm 8]
- **Đề tài:** Quản lý tiệm bánh
- **Địa chỉ website:** http://phandatthanhdanh.infinityfree.me
- **Danh sách thành viên:** [Phan Đạt Thành Danh - MSSV DH52200453]

### 2. Thông tin đăng nhập (Admin/User)
- **Tài khoản Admin:** [ phandatthanhdanh789@gmail.com] / **Mật khẩu:** [ thanhdanh11]
- **Tài khoản User:** [ thinh@gmail.com] / **Mật khẩu:** [ 12345678 ]

### 3. Hướng dẫn cài đặt & Sử dụng
- **Bước 1:** Tải mã nguồn về máy và giải nén.
- **Bước 2:** Mở Terminal chạy lệnh `composer install` và `npm install`.
- **Bước 3:** Tạo database tên `donhang_db` trong phpMyAdmin.
- **Bước 4:** Import file `donhang_db (3).sql` (có sẵn trong thư mục này) vào database.
- **Bước 5:** Cấu hình file `.env` cho khớp với database local.
- **Bước 6:** Chạy lệnh `php artisan storage:link` để hiển thị hình ảnh sản phẩm.
- **Bước 7:** Khởi động dự án bằng lệnh `php artisan serve`.