# HỆ THỐNG MÃ LỖI API (Error Code System)

## 📋 Tổng Quan

Hệ thống mã lỗi API cung cấp các mã lỗi chuẩn hóa để xác định chính xác vấn đề xảy ra khi sử dụng API. Mỗi mã lỗi có định dạng 7 chữ số với ý nghĩa cụ thể.

## 🔍 Cấu Trúc Mã Lỗi (Format: XYZAAA)

```
X   = Loại lỗi (Digit 1)
Y   = Module (Digit 2)
Z   = Sub-category (Digit 3)
AAA = Số thứ tự lỗi (Digits 4-6)
```

### Loại Lỗi (X - Digit 1):
- **1**: Authentication (Xác thực)
- **2**: Validation (Xác thực dữ liệu)
- **3**: Business Logic (Nghiệp vụ)
- **4**: Database (Cơ sở dữ liệu)
- **5**: Server (Máy chủ)

### Module (Y - Digit 2):
- **0**: General (Chung)
- **1**: Authentication (Xác thực)
- **2**: Tests (Bài test)
- **3**: Questions (Câu hỏi)
- **4**: Results (Kết quả)
- **5**: Users (Người dùng)
- **6**: Classes (Lớp học)

## 📊 Danh Sách Mã Lỗi Chi Tiết

### I. AUTHENTICATION ERRORS (1XXXXXX)

| Mã Lỗi | HTTP Status | Mô Tả | Giải Pháp |
|--------|------------|-------|----------|
| 1010001 | 401 | Token không được cung cấp | Cung cấp token trong header `Authorization` hoặc query parameter `token` |
| 1010002 | 401 | Token không hợp lệ | Kiểm tra lại token, có thể bị hư hỏng |
| 1010003 | 401 | Token đã hết hạn | Yêu cầu token mới |
| 1010004 | 401 | Token đã bị blacklist | Token này không còn hợp lệ, yêu cầu token mới |
| 1010005 | 401 | Không có quyền truy cập | Kiểm tra quyền của tài khoản |
| 1010006 | 401 | Quyền hạn không đủ | Sử dụng tài khoản với quyền cao hơn |
| 1010007 | 401 | Người dùng không tìm thấy | Kiểm tra lại username/email |
| 1010008 | 401 | Tài khoản bị vô hiệu hóa | Liên hệ admin để kích hoạt tài khoản |

### II. VALIDATION ERRORS (2XXXXXX)

#### General Validation (201XXXX):
| Mã Lỗi | HTTP Status | Mô Tả | Cách Khắc Phục |
|--------|------------|-------|----------------|
| 2010001 | 400 | JSON không hợp lệ | Kiểm tra định dạng JSON gửi đi |
| 2010002 | 400 | Trường bắt buộc không có | Cung cấp đầy đủ tất cả trường bắt buộc |
| 2010003 | 400 | Kiểu dữ liệu không đúng | Kiểm tra lại kiểu dữ liệu của các trường |
| 2010004 | 400 | Định dạng không đúng | Sử dụng đúng định dạng (email, date, etc) |
| 2010005 | 400 | Giá trị ngoài phạm vi | Đảm bảo giá trị nằm trong khoảng cho phép |
| 2010006 | 400 | Chuỗi quá dài | Giảm độ dài chuỗi ký tự |
| 2010007 | 400 | Chuỗi quá ngắn | Tăng độ dài chuỗi ký tự |

#### Tests Validation (202XXXX):
| Mã Lỗi | HTTP Status | Mô Tả |
|--------|------------|-------|
| 2020001 | 400 | test_code không được để trống |
| 2020002 | 400 | test_name không được để trống |
| 2020003 | 400 | grade_id không hợp lệ |
| 2020004 | 400 | Thời gian làm bài không hợp lệ |
| 2020005 | 400 | Số câu hỏi không hợp lệ |

#### Questions Validation (203XXXX):
| Mã Lỗi | HTTP Status | Mô Tả |
|--------|------------|-------|
| 2030001 | 400 | Nội dung câu hỏi không được để trống |
| 2030002 | 400 | Các lựa chọn trả lời không hợp lệ |
| 2030003 | 400 | Phải xác định câu trả lời đúng |

### III. BUSINESS LOGIC ERRORS (3XXXXXX)

#### Tests (302XXXX):
| Mã Lỗi | HTTP Status | Mô Tả | Cách Khắc Phục |
|--------|------------|-------|----------------|
| 3020001 | 409 | Mã bài test đã tồn tại | Sử dụng mã test khác |
| 3020002 | 404 | Bài test không tìm thấy | Kiểm tra lại test_code |
| 3020003 | 401 | Mật khẩu bài test sai | Nhập mật khẩu đúng |
| 3020004 | 400 | Trạng thái bài test không hợp lệ | Sử dụng trạng thái hợp lệ |
| 3020005 | 400 | Không thể xóa bài test có kết quả | Xóa kết quả trước hoặc liên hệ admin |
| 3020006 | 400 | Bài test đã bắt đầu | Không thể sửa bài test đang chạy |
| 3020007 | 400 | Thời gian làm bài đã hết | Bài test đã quá hạn |
| 3020008 | 400 | Bài test chưa bắt đầu | Chờ đến thời gian bắt đầu |

#### Questions (303XXXX):
| Mã Lỗi | HTTP Status | Mô Tả |
|--------|------------|-------|
| 3030001 | 404 | Câu hỏi không tìm thấy |
| 3030002 | 409 | Câu hỏi đã tồn tại |
| 3030003 | 400 | Không thể xóa câu hỏi đã được sử dụng |
| 3030004 | 400 | Môn học không khớp với bài test |
| 3030005 | 400 | Câu hỏi bị trùng lặp trong bài test |

#### Users (305XXXX):
| Mã Lỗi | HTTP Status | Mô Tả |
|--------|------------|-------|
| 3050001 | 404 | Người dùng không tìm thấy |
| 3050002 | 409 | Email đã được đăng ký |
| 3050003 | 409 | Tên đăng nhập đã tồn tại |
| 3050004 | 400 | Không thể xóa người dùng |
| 3050005 | 400 | Mật khẩu không hợp lệ |

### IV. DATABASE ERRORS (4XXXXXX)

| Mã Lỗi | HTTP Status | Mô Tả | Giải Pháp |
|--------|------------|-------|----------|
| 4000001 | 500 | Kết nối CSDL thất bại | Kiểm tra cấu hình database, máy chủ DB đang chạy? |
| 4000002 | 500 | Lỗi truy vấn CSDL | Liên hệ nhóm phát triển |
| 4000003 | 500 | Bản ghi trùng lặp | Dữ liệu đã tồn tại |
| 4000004 | 500 | Lỗi ràng buộc khóa ngoại | Dữ liệu tham chiếu không tồn tại |
| 4000005 | 500 | Bản ghi không tìm thấy | Dữ liệu đã bị xóa |
| 4000006 | 500 | Cập nhật thất bại | Thử lại, nếu vẫn lỗi liên hệ admin |
| 4000007 | 500 | Xóa thất bại | Thử lại, nếu vẫn lỗi liên hệ admin |
| 4000008 | 500 | Chèn dữ liệu thất bại | Kiểm tra dữ liệu, thử lại |

### V. SERVER ERRORS (5XXXXXX)

| Mã Lỗi | HTTP Status | Mô Tả | Cách Khắc Phục |
|--------|------------|-------|----------------|
| 5000001 | 500 | Lỗi máy chủ nội bộ | Thử lại, nếu vẫn lỗi liên hệ admin |
| 5000002 | 500 | Chức năng chưa triển khai | Chung năng này không khả dụng |
| 5000003 | 503 | Dịch vụ không khả dụng | Thử lại sau vài phút |
| 5000004 | 500 | Lỗi tải tệp lên | Kiểm tra dung lượng, định dạng tệp |
| 5000005 | 404 | Tệp không tìm thấy | Tệp đã bị xóa hoặc đường dẫn sai |
| 5000006 | 404 | Quyền truy cập bị từ chối | Không có quyền truy cập tệp/thư mục |
| 5000007 | 405 | Phương thức yêu cầu không hợp lệ | Sử dụng đúng phương thức (GET, POST, PUT, DELETE) |

## 📝 Ví Dụ Response

### Success Response:
```json
{
  "success": true,
  "message": "Tạo bài test thành công",
  "data": {
    "test_code": 101
  }
}
```

### Error Response (Standard):
```json
{
  "success": false,
  "error": {
    "code": "2020001",
    "message": "Mã bài test không được để trống"
  }
}
```

### Error Response (With Details):
```json
{
  "success": false,
  "error": {
    "code": "2010002",
    "message": "Trường bắt buộc không được để trống",
    "details": "Các trường sau không được để trống: test_code, test_name"
  },
  "data": {
    "missing_fields": ["test_code", "test_name"],
    "required_fields": ["test_code", "test_name", "grade_id"]
  }
}
```

### Error Response (Validation):
```json
{
  "success": false,
  "error": {
    "code": "2010003",
    "message": "Kiểu dữ liệu không đúng",
    "details": "Dữ liệu không hợp lệ"
  },
  "data": {
    "validation_errors": [
      {
        "field": "grade_id",
        "errorCode": "2010003",
        "message": "grade_id phải là số nguyên"
      }
    ]
  }
}
```

## 🔧 Cách Sử Dụng trong Code

### Import Error Code System:
```php
require_once 'error_codes.php';
```

### Gửi Error Response:
```php
// Đơn giản
sendErrorResponse(ErrorCodes::TEST_NOT_FOUND);

// Với dữ liệu bổ sung
sendErrorResponse(
    ErrorCodes::VALIDATION_MISSING_FIELD,
    ['missing_fields' => ['test_code', 'test_name']],
    'Các trường sau không được để trống'
);
```

### Gửi Success Response:
```php
// Đơn giản
sendSuccessResponse([], 'Thành công');

// Với dữ liệu
sendSuccessResponse($testData, 'Lấy thông tin thành công');

// Với custom HTTP status
sendSuccessResponse($testCode, 'Tạo bài test thành công', 201);
```

## 📊 Lợi Ích

✅ **Chuẩn hóa**: Tất cả API trả về mã lỗi theo cùng một định dạng  
✅ **Dễ Debug**: Client có thể xác định chính xác vấn đề dựa trên mã lỗi  
✅ **Dễ Bảo Trì**: Quản lý và cập nhật lỗi tập trung một nơi  
✅ **Kiểm Soát**: HTTP status code tự động được ánh xạ với mã lỗi  
✅ **Quốc Tế Hóa**: Dễ dàng hỗ trợ nhiều ngôn ngữ  

## 🔄 Integration Checklist

- [x] Tạo file `error_codes.php`
- [x] Cập nhật `tests_crud.php` để sử dụng hệ thống mã lỗi
- [ ] Cập nhật `auth.php`
- [ ] Cập nhật `get_tests.php`
- [ ] Cập nhật `manage_tokens.php`
- [ ] Cập nhật các file CRUD khác
- [ ] Cập nhật tài liệu API

---
**Last Updated**: 2026-02-03  
**Author**: Nong Van Du (Dzu)
