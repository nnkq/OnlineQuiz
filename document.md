# HỆ THỐNG TRẮC NGHIỆM ONLINE

Một nền tảng quản lý và tổ chức thi trắc nghiệm trực tuyến cho các trường THPT, THCS. Hệ thống tự động hóa các quy trình tạo đề, chấm điểm và quản lý kết quả.

## Các Tính Năng Chính

- Quản lý người dùng (Admin, Giáo viên, Học sinh)
- Tạo và quản lý câu hỏi, đề thi
- Thi online với tự động lưu đáp án
- Chấm điểm tự động
- Chat và thông báo giữa các người dùng
- Xuất kết quả ra Excel
- Hỗ trợ công thức toán học (LaTeX)

---

## Các Đối Tượng Sử Dụng

### Admin (Quản trị viên)
Quản lý toàn bộ hệ thống: người dùng, câu hỏi, đề thi, lớp học và xem báo cáo.

### Giáo viên
Quản lý lớp của mình, tạo đề thi, xem điểm học sinh và gửi thông báo.

### Học sinh
Làm bài thi, xem kết quả, chat với bạn cùng lớp và nhận thông báo từ giáo viên.

---

## Các Chức Năng Chính

1. **Đăng nhập** - Xác thực người dùng và tạo session
2. **Quản lý người dùng** - Thêm, sửa, xóa tài khoản
3. **Quản lý câu hỏi** - Tạo câu hỏi trắc nghiệm, hỗ trợ hình ảnh và LaTeX
4. **Tạo đề thi** - Lựa chọn câu hỏi từ ngân hàng
5. **Làm bài thi** - Tự động lưu đáp án, hiển thị thời gian
6. **Xem kết quả** - Chấm điểm tự động và chi tiết bài làm
7. **Quản lý lớp** - Tạo lớp, phân công giáo viên
8. **Chat trong lớp** - Giao lưu giữa học sinh
9. **Thông báo** - Gửi thông báo cho nhóm người dùng
10. **Xuất điểm** - Tải điểm ra file Excel

---

## Xác Thực & Phân Quyền

**Quy trình đăng nhập:**
1. Nhập username/email
2. Hệ thống kiểm tra xem tồn tại trong bảng admin, teacher hay student
3. Nhập password (so sánh với MD5 hash)
4. Tạo session với thông tin user
5. Redirect đến dashboard theo quyền

**Mức quyền:**
- `1` hoặc `admin` → Admin (quản lý toàn bộ hệ thống)
- `2` hoặc `teacher` → Giáo viên (quản lý lớp và đề thi)
- `3` hoặc `student` → Học sinh (làm bài thi)

**Tài khoản mặc định:**
- Username: `admin`
- Password: `123456`

---

## Hàm Tiện Ích

**Base::uploadImage($file, $path)**
- Upload hình ảnh (jpg, png, jpeg)
- Trả về tên file: `{hash}_{tên chuỗi an toàn}.{ext}`

**Base::convertString($str)**
- Chuyển đổi chuỗi tiếng Việt thành ASCII
- Loại bỏ diacritics, chuyển thường, thay space bằng dấu gạch

**Database::set_query($sql, $params)**
- Chuẩn bị query SQL (PreparedStatement)

**Database::load_rows()**
- Lấy nhiều dòng từ database (trả về array of objects)

**Database::load_row()**
- Lấy một dòng từ database (trả về object)

**Database::execute_return_status()**
- Thực thi query INSERT/UPDATE/DELETE (trả về true/false)

---

## Upload File

**Avatar:** `upload/avatar/`
- Format file: `{hash}_{tên}_{phần mở rộng}`

**Hình ảnh câu hỏi:** `upload/question_images/`
- Hỗ trợ jpg, png, jpeg

**Excel mẫu:** `res/files/`
- Mẫu thêm admin
- Mẫu thêm giáo viên, học sinh
- Mẫu thêm câu hỏi

---

## Bảo Mật

**Hiện tại:**
- Password: Mã hóa MD5 (nên nâng cấp lên bcrypt)
- Database: Sử dụng PDO prepared statements (chống SQL injection)
- Input: Validate với htmlspecialchars()
- CORS: Kích hoạt

**Khuyến cáo:**
1. Nâng cấp MD5 → bcrypt hoặc argon2
2. Thêm CSRF token protection
3. Kích hoạt HTTPS
4. Thêm request rate limiting
5. Logging chi tiết các lỗi

---

## Cài Đặt & Cấu Hình

**1. Tạo database:**
```bash
mysql -h 100.124.161.9 -u root < res/files/database.sql
mysql -h 100.124.161.9 -u root < res/files/create_api_tokens_table.sql
```

**2. Cập nhật `config/connect.php`:**
```php
return (object) array(
    'host' => '100.124.161.9',
    'user' => 'root',
    'password' => '',
    'dbname' => 'trac_nghiem_online',
    'INSTALL_MODE' => false
);
```

**3. Phân quyền thư mục:**
```bash
chmod 755 upload/
chmod 755 upload/avatar/
chmod 755 upload/question_images/
```

**4. Truy cập:**
```
http://100.121.64.29/tracnghiem/
Username: admin
Password: 123456
```

---

## Khắc Phục Sự Cố

**Kết nối database lỗi:**
- Kiểm tra server MySQL/MariaDB chạy
- Kiểm tra host, user, password trong config/connect.php
- Kiểm tra quyền truy cập database

**API Token lỗi:**
- Token không được cung cấp: Kiểm tra Authorization header
- Token không tồn tại: Tạo token mới từ `/api/auto_generate_token.php`
- Token đã hết hạn: Tạo token mới
- Vượt lượt sử dụng: Tạo token mới

**Vấn đề Session:**
- Xóa cookie browser và đăng nhập lại
- Kiểm tra `session_start()` trong index.php

---

## Công Nghệ Sử Dụng

- **Backend:** PHP 7.2+, MySQL/MariaDB
- **Frontend:** HTML5, CSS3, JavaScript
- **Database:** MySQL 5.7+ hoặc MariaDB 10.1.31+
- **Architecture:** MVC Pattern

## Cấu Trúc Thư Mục

```
config/          - Cấu hình ứng dụng
controllers/     - Xử lý logic
models/          - Giao tiếp database
views/           - Giao diện
api/             - API endpoints
core/            - Hàm tiện ích
res/             - Tài nguyên (CSS, JS, hình ảnh)
upload/          - Thư mục upload
```

## Cơ Sở Dữ Liệu

**Thông tin kết nối:**
```
Host: 100.124.161.9
Database: trac_nghiem_online
User: root
Password: (trống)
Character Set: utf8
```

**Các bảng chính:**
- `admins`, `teachers`, `students` - Người dùng
- `classes`, `grades`, `subjects` - Học vụ
- `questions`, `tests`, `quest_of_test` - Nội dung
- `student_test_detail`, `scores` - Kết quả
- `chats`, `notifications` - Giao tiếp
- `api_tokens` - Xác thực API

**Cài đặt database:**
```bash
mysql -h 100.124.161.9 -u root < res/files/database.sql
mysql -h 100.124.161.9 -u root < res/files/create_api_tokens_table.sql
```

---

## API REST

**Cách xác thực API token:**
- Authorization header: `Authorization: Bearer YOUR_TOKEN`
- Query parameter: `?token=YOUR_TOKEN`

**Headers API:**
```
Content-Type: application/json; charset=utf-8
Access-Control-Allow-Origin: *
```

**Endpoints Token Management:**

| Phương thức | Endpoint | Mô tả |
|-----------|----------|-------|
| GET | `/api/auto_generate_token.php` | Tạo token tự động |
| GET | `/api/manage_tokens.php?admin_key=X` | Danh sách token |
| POST | `/api/manage_tokens.php?admin_key=X` | Tạo token mới |
| PUT | `/api/manage_tokens.php?admin_key=X` | Cập nhật token |
| DELETE | `/api/manage_tokens.php?admin_key=X` | Xóa token |

**Endpoints Tests (Đề thi):**

| Phương thức | Endpoint | Mô tả |
|-----------|----------|-------|
| GET | `/api/tests_crud.php?token=X` | Danh sách đề |
| GET | `/api/get_tests.php?test_code=1&token=X` | Lấy một đề |
| POST | `/api/tests_crud.php?token=X` | Tạo đề thi |
| PUT | `/api/tests_crud.php?token=X` | Cập nhật đề |
| DELETE | `/api/tests_crud.php?token=X` | Xóa đề |

**Token Database:**
```sql
CREATE TABLE api_tokens (
  token_id INT PRIMARY KEY AUTO_INCREMENT,
  token VARCHAR(255) UNIQUE NOT NULL,
  name VARCHAR(100) NOT NULL,
  max_requests INT DEFAULT 1000,
  current_requests INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  expires_at DATETIME,
  is_active TINYINT DEFAULT 1,
  created_by VARCHAR(50),
  last_used DATETIME
)
```

---

## Cấu Hình Ứng Dụng

**Thông tin chung:**
```
Tiêu đề: Hệ Thống Trắc Nghiệm Online
Phiên bản: 3.4.3
Tác giả: Nong Van Du (Dzu)
Email: dzu6996@gmail.com
Năm phát hành: 2020
Timezone: Asia/Bangkok (UTC+7)
URL: http://100.121.64.29/tracnghiem/
```

**File cấu hình chính:** `config/config.php`
**File kết nối database:** `config/connect.php`