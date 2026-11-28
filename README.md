# Thư viện Sách – Demo Yii 2

Demo cho đề tài **“Tìm hiểu Yii Framework”**, môn Web sử dụng Framework.
Ứng dụng quản lý sách xây dựng trên **Yii 2 (mẫu Basic)**, PHP và MySQL.

Nhóm: Nam (trưởng nhóm) – Danh – Trung.

## Chức năng

| Chức năng | Bài | File chính |
|---|---|---|
| Tạo project, cấu trúc MVC, trang Hello | 1–2 | `controllers/SiteController.php`, `views/site/hello.php` |
| Kết nối MySQL, migration tạo bảng | 3–4 | `config/db.php`, `migrations/` |
| Model và CRUD sinh bằng Gii | 5 | `models/Book.php`, `models/Category.php`, `controllers/BookController.php` |
| Kiểm tra dữ liệu (validation), báo lỗi tiếng Việt | 6 | `models/Book.php` (`rules()`), `views/book/_form.php` |
| Danh sách dạng bảng (GridView): lọc, sắp xếp | 7 | `views/book/index.php`, `models/BookSearch.php` |
| Đăng nhập, đăng xuất, phân quyền (AccessControl) | 8 | `controllers/SiteController.php`, `models/LoginForm.php`, `models/User.php`, `views/site/toi.php`, `controllers/BookController.php` |
| REST API `/books`, khóa bằng token | 9 | `controllers/BookApiController.php`, `config/web.php` |
| Debug Toolbar, cache, eager loading | 10 | `config/db.php`, `models/BookSearch.php` |
| Giao diện thư viện, ảnh bìa | – | `views/`, `web/css/library.css`, `web/uploads/covers/` |

Lịch sử commit đi theo từng bài (`Xong bài 1`, `Xong bài 2-5`…). Mở tab **Commits** trên GitHub để xem từng bài đã thêm/sửa những dòng nào.

## Yêu cầu

- **PHP 8.2 trở lên**, bật các extension: `pdo_mysql`, `mbstring`, `fileinfo` (nên bật thêm `intl`)
- **Composer** 2
- **MySQL 8** (hoặc MariaDB)

Cách dễ nhất trên Windows: cài **Laragon** (có sẵn PHP, Composer, MySQL và HeidiSQL).

## Cài đặt và chạy

1. **Tải code** về máy:

   ```bash
   git clone https://github.com/2006tranminhnam-png/demo-yii-framework.git
   cd demo-yii-framework
   ```

   Không dùng Git thì bấm nút **Code → Download ZIP** trên GitHub rồi giải nén.

2. **Cài thư viện** (tạo thư mục `vendor/`, mất vài phút lần đầu):

   ```bash
   composer install
   ```

3. **Bật MySQL** (Laragon: bấm *Start All*), rồi **tạo database** tên `quanlysach`:

   ```sql
   CREATE DATABASE quanlysach CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

   (Chạy câu lệnh này trong HeidiSQL, hoặc trong terminal: `mysql -uroot -e "CREATE DATABASE quanlysach CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"`.)
   Nếu MySQL của bạn có mật khẩu, sửa `password` trong `config/db.php`.

4. **Tạo bảng và dữ liệu mẫu** (gõ `yes` khi được hỏi):

   ```bash
   php yii migrate
   ```

   Lệnh này tạo bảng `category`, `book` và thêm 2 thể loại, 5 cuốn sách mẫu có ảnh bìa.

5. **Chạy web**:

   ```bash
   php yii serve
   ```

   Mở trình duyệt: <http://localhost:8080>

## Tài khoản và địa chỉ

| Mục | Giá trị |
|---|---|
| Tài khoản | `admin` / `admin` (token API `100-token`), `demo` / `demo` (token `101-token`) |
| Kho sách | `/book/index` (thêm `?kieu=bang` để xem dạng bảng GridView) |
| Thể loại | `/category/index` |
| Trang “Tôi là ai?” | `/site/toi` |
| API | `GET /books`, `GET /books/1`, `POST /books`, `PUT /books/1`, `DELETE /books/1` |
| Công cụ sinh code | `/gii` |

Thêm, sửa, xóa qua API cần header `Authorization: Bearer 100-token`. Thử bằng Postman.

## Lỗi thường gặp

| Lỗi | Cách sửa |
|---|---|
| `SQLSTATE[HY000] [2002]` | MySQL chưa bật. Laragon: bấm *Start All*. |
| `SQLSTATE[HY000] [1049] Unknown database` | Chưa tạo database `quanlysach` (bước 3). |
| `composer` không chạy được | Chưa cài Composer, hoặc chưa mở terminal của Laragon. |
| Báo thiếu extension (`pdo_mysql`, `fileinfo`…) | Bật extension đó trong `php.ini` (Laragon: Menu → PHP → Extensions). |
| Thêm cột mới mà Yii không thấy | Đã bật cache cấu trúc bảng; chạy `php yii cache/flush-schema`. |
| Cổng 8080 đã bị dùng | Chạy `php yii serve --port=8081` rồi mở <http://localhost:8081>. |
