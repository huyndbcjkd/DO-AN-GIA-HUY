
## Hướng dẫn cài đặt
1. Clone project về máy
2. Copy file `.env.example` thành `.env` và chỉnh sửa thông tin database, mail
3. Chạy `composer install` để cài đặt package
4. Chạy `php artisan key:generate` để tạo APP_KEY
5. Chạy `php artisan migrate --seed` để tạo bảng và dữ liệu mẫu
6. Chạy `php artisan serve` để khởi động server

## Các chức năng chính
- Đăng nhập, đăng ký, quên mật khẩu
- Quản lý sản phẩm, danh mục, đơn hàng, người dùng
- Giỏ hàng, đặt hàng, xem lịch sử đơn hàng
- Trang admin, customer
- API RESTful cho sản phẩm và đơn hàng
- Bảo mật: CSRF, validation, phân quyền

## Test
Chạy `php artisan test` để kiểm tra các chức năng

# HƯỚNG DẪN SỬ DỤNG VÀ CHẤM ĐIỂM ĐỒ ÁN BOOKSTORE (LARAVEL)

## 1. Yêu cầu môi trường
- PHP >= 8.1
- Composer
- MySQL/MariaDB
- Node.js & npm (nếu muốn build lại frontend)

## 2. Cài đặt dự án
1. **Clone source code:**
   ```bash
   git clone <link-repo-hoac-giai-nen-file.zip>
   cd bookstore
   ```
2. **Cài đặt thư viện PHP:**
   ```bash
   composer install
   ```
3. **Cài đặt thư viện JS (nếu cần):**
   ```bash
   npm install
   npm run build
   ```
4. **Tạo file cấu hình:**
   ```bash
   cp .env.example .env
   ```
5. **Cấu hình database** trong file `.env`:
   ```env
   DB_DATABASE=ten_database
   DB_USERNAME=ten_user
   DB_PASSWORD=mat_khau
   ```
6. **Tạo database trống** trên MySQL (nếu chưa có).

## 3. Khởi tạo dữ liệu
- **Cách 1: Import file SQL** (nếu có file bookstore.sql kèm theo):
   - Import vào database vừa tạo.
- **Cách 2: Dùng migrate & seed:**
   ```bash
   php artisan migrate --seed
   ```

## 4. Khởi động website
```bash
php artisan serve
```
- Truy cập: http://127.0.0.1:8000

## 5. Tài khoản mẫu
- **Admin:**
  - Email: admin@example.com
  - Mật khẩu: 12345678
- **Khách hàng:**
  - Đăng ký trực tiếp trên website hoặc dùng tài khoản mẫu nếu có.

## 6. Các chức năng chính
- Đăng nhập/Đăng ký, phân quyền Admin/Khách hàng
- Quản lý sản phẩm, danh mục, đơn hàng, giỏ hàng, đánh giá, wishlist
- Đăng ký nhận tin khuyến mãi (newsletter)
- Responsive, giao diện đẹp, dễ sử dụng

## 7. Lưu ý
- Nếu gặp lỗi migrate, hãy kiểm tra lại cấu hình database và quyền user.
- Nếu thiếu ảnh, hãy chạy lại lệnh `php artisan storage:link`.
- Nếu cần reset dữ liệu: `php artisan migrate:fresh --seed`

## 8. Liên hệ hỗ trợ
- Sinh viên: <Tên, MSSV, email, SĐT>

---
**Mọi thắc mắc hoặc lỗi phát sinh, xin liên hệ sinh viên thực hiện đồ án để được hỗ trợ trực tiếp.**
