# Document.md - Cập Nhật Chi Tiết

## Ngày cập nhật: 2024-01-15

### Tóm tắt các phần được thêm vào

#### ✅ 1. DATABASE SERVER CONFIGURATION (Nâng cấp)
- **Chi tiết kết nối:**
  - Host: 100.124.161.9
  - Database: trac_nghiem_online
  - Character Set: utf8
  - Collation: utf8_unicode_ci

- **File cấu hình:**
  - config/connect.php - Kết nối database
  - config/database.php - PDO class

- **SQL Scripts:**
  - res/files/database.sql - Schema chính
  - res/files/create_api_tokens_table.sql - Bảng tokens

#### ✅ 2. KIẾN TRÚC HỆ THỐNG (Mới)
- Cấu trúc thư mục chi tiết
- Mô tả từng folder (controllers, models, views, api, config)
- Luồng xử lý request
- Authentication & Session management

#### ✅ 3. REST API - Token Authentication (Chi tiết mới)
- **Cách xác thực:**
  - Authorization Header: `Bearer YOUR_API_TOKEN`
  - Query Parameter: `?token=YOUR_API_TOKEN`

- **API Endpoints:**
  - `GET /api/auto_generate_token.php` - Tạo token tự động
  - `GET /api/manage_tokens.php` - Lấy danh sách token
  - `POST /api/manage_tokens.php` - Tạo token mới
  - `PUT /api/manage_tokens.php` - Cập nhật token
  - `DELETE /api/manage_tokens.php` - Xóa token

#### ✅ 4. TESTS API (Chi tiết mới)
- `GET /api/tests_crud.php` - Lấy danh sách đề thi
- `GET /api/get_tests.php?test_code=X` - Lấy đề thi cụ thể
- `POST /api/tests_crud.php` - Tạo đề thi mới
- `PUT /api/tests_crud.php` - Cập nhật đề thi
- `DELETE /api/tests_crud.php` - Xóa đề thi

#### ✅ 5. TOKEN MANAGEMENT (Chi tiết mới)
- Token Database Schema (bảng api_tokens)
- Token generation (64-char hex)
- Token validation & expiration
- Usage tracking & rate limiting
- Sample tokens

#### ✅ 6. ERROR HANDLING (Mới)
- Token không được cung cấp
- Token không hợp lệ
- Token đã hết hạn
- Vượt quá lượt sử dụng

#### ✅ 7. CẤU HÌNH ỨNG DỤNG (Mới)
- config/config.php
- Version: 3.4.3
- Timezone: Asia/Bangkok
- APP_URL configuration

#### ✅ 8. AUTHENTICATION & AUTHORIZATION (Mới)
- Login process (3 bước)
- Username & email lookup
- Password validation (MD5)
- Session management
- Permission levels (1=admin, 2=teacher, 3=student)
- Permission-based routing

#### ✅ 9. HELPER FUNCTIONS & UTILITIES (Mới)
- **Base Class Methods:**
  - uploadImage() - Upload hình ảnh
  - convertString() - Convert tiếng Việt to ASCII
  
- **Database Class Methods:**
  - set_query() - Set SQL query
  - load_rows() - Lấy multiple rows
  - load_row() - Lấy single row
  - execute_return_status() - Execute & return boolean

- **TokenManager Class Methods:**
  - generateToken()
  - validateToken()
  - incrementTokenUsage()
  - getAllTokens()

#### ✅ 10. MODEL & CONTROLLER ARCHITECTURE (Mới)
- Model base class (extends Database)
- Model_Login methods
- Controller pattern & routing
- Action mapping

#### ✅ 11. UPLOAD & FILE MANAGEMENT (Mới)
- Avatar upload directory
- File naming convention
- Question images directory

#### ✅ 12. FILE TEMPLATES & SAMPLES (Mới)
- Excel mẫu (admin, teacher, student, questions)
- HTML templates
- Login, admin, student, teacher, shared templates

#### ✅ 13. THIRD-PARTY LIBRARIES (Mới)
- CSS: Materialize, Font Awesome, Normalize.css
- JavaScript: jQuery, Materialize JS, CKEditor
- Advanced: DataTables, MathJax, PHPMailer
- Custom JS files listing

#### ✅ 14. SECURITY CONSIDERATIONS (Mới)
- Current implementation (MD5 hash)
- Token security (random_bytes, expiration)
- Input validation (prepared statements)
- Recommendations for improvements:
  - Upgrade to bcrypt/argon2
  - Implement CSRF tokens
  - Add rate limiting
  - Use HTTPS for API
  - IP whitelisting

#### ✅ 15. INSTALLATION & SETUP (Mới)
- Database initialization steps
- Configuration files setup
- Folder permissions
- Default login credentials

#### ✅ 16. TROUBLESHOOTING (Mới)
- Database connection issues
- API token errors
- Session problems
- Diagnostic steps

### Thống kê

| Phần | Tình trạng | Ghi chú |
|------|----------|--------|
| Database Config | ✅ Cập nhật | Chi tiết kết nối & tables |
| Architecture | ✅ Thêm mới | Sơ đồ, luồng xử lý |
| API Documentation | ✅ Thêm mới | Token, Tests CRUD, Examples |
| Authentication | ✅ Thêm mới | Login flow, permissions |
| Helper Functions | ✅ Thêm mới | Base, Database, TokenManager |
| File Structure | ✅ Thêm mới | Directories, templates |
| Security | ✅ Thêm mới | Issues & recommendations |
| Setup & Install | ✅ Thêm mới | Step-by-step guide |

### Kích thước file

**Trước:** ~300 dòng
**Sau:** ~1166 dòng (Tăng 288% chi tiết!)

### Các file được tham chiếu

- ✅ config/config.php
- ✅ config/connect.php
- ✅ config/database.php
- ✅ controllers/controller_login.php
- ✅ models/model_login.php
- ✅ core/Base.php
- ✅ api/auth.php
- ✅ api/token_manager.php
- ✅ api/manage_tokens.php
- ✅ api/get_tests.php
- ✅ api/tests_crud.php
- ✅ api/auto_generate_token.php
- ✅ res/files/database.sql
- ✅ res/files/create_api_tokens_table.sql
- ✅ res/templates/ (tất cả)
- ✅ res/js/ (tất cả)
- ✅ res/libs/ (tất cả)

### Lưu ý

1. **Database Connection:**
   - Host: 100.124.161.9 (IP nội bộ)
   - User: root (mặc định)
   - Không có password

2. **API Token:**
   - Format: 64 characters (hex string)
   - Generated: random_bytes(32)
   - Có expiration & usage limit

3. **Authentication:**
   - Hiện tại: MD5 (nên upgrade)
   - Session-based
   - 3 permission levels

4. **Architecture:**
   - MVC pattern
   - PDO for database
   - RESTful API endpoints
   - CORS enabled

### Recommendations

✅ Update từ MD5 -> bcrypt
✅ Implement CSRF protection
✅ Add request rate limiting
✅ Use HTTPS for API
✅ Add database backup strategy
✅ Implement logging system
✅ Add API versioning
✅ Improve error handling
