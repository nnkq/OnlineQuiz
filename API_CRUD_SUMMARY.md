# REST API CRUD - Summary

## 📋 Tổng quan dự án

Đã xây dựng hoàn chỉnh **REST API CRUD** cho 3 bảng chính trong hệ thống trắc nghiệm online:

### ✅ Các tệp được tạo/cập nhật

| Tệp | Mô tả | Trạng thái |
|-----|-------|-----------|
| `api/questions_crud.php` | API CRUD cho bảng questions | ✅ Tạo mới |
| `api/tests_questions_crud.php` | API CRUD cho bảng test_questions | ✅ Tạo mới |
| `api/tests_crud.php` | API CRUD cho bảng tests | ✅ Sử dụng có sẵn |
| `api/error_codes.php` | Thêm error codes cho test_questions | ✅ Cập nhật |
| `API_CRUD_DOCUMENTATION.md` | Tài liệu chi tiết toàn bộ API | ✅ Tạo mới |
| `API_CRUD_TESTING.md` | Hướng dẫn test API | ✅ Tạo mới |

---

## 🎯 Chức năng API

### 1️⃣ Questions CRUD (Quản lý Câu hỏi)
**File:** `api/questions_crud.php`

- **GET** `/api/questions_crud.php` - Lấy danh sách/chi tiết câu hỏi
  - Filter: subject_id, grade_id, level_id, status_id
  - Pagination: limit, offset
  
- **POST** `/api/questions_crud.php` - Tạo câu hỏi mới
  - Bắt buộc: question_content, answer_a/b/c/d, correct_answer, grade_id, subject_id
  - Tùy chọn: unit, level_id, sent_by, status_id

- **PUT** `/api/questions_crud.php` - Cập nhật câu hỏi
  - Bắt buộc: question_id
  - Tùy chọn: bất kỳ trường nào khác

- **DELETE** `/api/questions_crud.php` - Xóa câu hỏi
  - Bắt buộc: question_id (query param hoặc request body)

### 2️⃣ Tests CRUD (Quản lý Bài thi)
**File:** `api/tests_crud.php`

- **GET** `/api/tests_crud.php` - Lấy danh sách/chi tiết bài test
- **POST** `/api/tests_crud.php` - Tạo bài test
- **PUT** `/api/tests_crud.php` - Cập nhật bài test
- **DELETE** `/api/tests_crud.php` - Xóa bài test

### 3️⃣ Test_Questions CRUD (Quản lý Câu hỏi trong Bài thi)
**File:** `api/tests_questions_crud.php`

- **GET** `/api/tests_questions_crud.php` - Lấy câu hỏi của bài test
  - Filter: test_code, question_id
  - Pagination: limit, offset

- **POST** `/api/tests_questions_crud.php` - Thêm câu hỏi vào bài test
  - Bắt buộc: test_code, question_id
  - Validation: kiểm tra trùng lặp

- **PUT** `/api/tests_questions_crud.php` - Cập nhật (refresh timest)
- **DELETE** `/api/tests_questions_crud.php` - Xóa câu hỏi khỏi bài test

---

## 🔐 Xác thực

Tất cả endpoints yêu cầu **API Token**:

```
# Option 1: Authorization Header
Authorization: Bearer YOUR_API_TOKEN

# Option 2: Query Parameter
?token=YOUR_API_TOKEN
```

Lấy token từ: `/api/auto_generate_token.php`

---

## 📊 HTTP Status Codes

| Code | Ý nghĩa |
|------|---------|
| 200 | OK - Request thành công |
| 201 | Created - Tạo resource thành công |
| 400 | Bad Request - Dữ liệu không hợp lệ |
| 401 | Unauthorized - Token không hợp lệ |
| 403 | Forbidden - Không có quyền |
| 404 | Not Found - Resource không tồn tại |
| 409 | Conflict - Xung đột (dữ liệu trùng) |
| 500 | Server Error - Lỗi máy chủ |

---

## 📝 Response Format

### Success Response
```json
{
  "success": true,
  "message": "Thông báo thành công",
  "data": {
    // Chi tiết dữ liệu
  }
}
```

### Error Response
```json
{
  "success": false,
  "error": {
    "code": "2010002",
    "message": "Trường bắt buộc không được để trống",
    "details": "Chi tiết lỗi"
  },
  "data": {}
}
```

---

## 🚀 Nhanh chóng bắt đầu

### 1. Lấy token
```bash
curl http://localhost/tracnghiem/api/auto_generate_token.php
```

### 2. Test Questions API
```bash
# Lấy danh sách
curl "http://localhost/tracnghiem/api/questions_crud.php?token=YOUR_TOKEN"

# Tạo câu hỏi
curl -X POST "http://localhost/tracnghiem/api/questions_crud.php?token=YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "question_content": "Đạo hàm của sinx?",
    "answer_a": "cosx",
    "answer_b": "-cosx",
    "answer_c": "sinx",
    "answer_d": "-sinx",
    "correct_answer": "A",
    "grade_id": 12,
    "subject_id": 1
  }'
```

### 3. Test Test_Questions API
```bash
# Lấy câu hỏi của bài test 101
curl "http://localhost/tracnghiem/api/tests_questions_crud.php?token=YOUR_TOKEN&test_code=101"

# Thêm câu hỏi vào bài test
curl -X POST "http://localhost/tracnghiem/api/tests_questions_crud.php?token=YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"test_code": 101, "question_id": 5}'
```

---

## 🔍 Validation & Error Handling

### Validation
- ✅ Kiểm tra token
- ✅ Kiểm tra trường bắt buộc
- ✅ Kiểm tra kiểu dữ liệu
- ✅ Kiểm tra format (correct_answer: A/B/C/D)
- ✅ Kiểm tra resource tồn tại
- ✅ Kiểm tra dữ liệu trùng lặp

### Error Codes
- `2010002` - Missing fields
- `2010003` - Invalid type
- `2010004` - Invalid format
- `3020002` - Test not found
- `3030001` - Question not found
- `3040001` - Test question not found
- `3040002` - Test question already exists
- `4000008` - Insert failed
- `4000006` - Update failed
- `4000007` - Delete failed

---

## 📚 Tài liệu tham khảo

### Tài liệu chi tiết
👉 Xem: `API_CRUD_DOCUMENTATION.md`

### Hướng dẫn test
👉 Xem: `API_CRUD_TESTING.md`

---

## 💾 Cấu trúc Database

### questions
```
question_id (PK)
grade_id
unit
level_id
question_content
answer_a, answer_b, answer_c, answer_d
correct_answer (A/B/C/D)
subject_id
sent_by
status_id
```

### tests
```
test_code (PK)
test_name
password
subject_id
grade_id
total_questions
time_to_do
note
status_id
timest
```

### test_questions
```
test_code (FK)
question_id (FK)
timest
```

---

## 🛠️ Công nghệ sử dụng

- **Language**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Architecture**: REST API
- **Auth**: Token-based (Bearer)
- **Format**: JSON
- **CORS**: Enabled

---

## 📋 Checklist

- ✅ Questions CRUD - Hoàn thành
- ✅ Tests CRUD - Hoàn thành (có sẵn)
- ✅ Test_Questions CRUD - Hoàn thành
- ✅ Error handling - Hoàn thành
- ✅ Validation - Hoàn thành
- ✅ Documentation - Hoàn thành
- ✅ Testing guide - Hoàn thành
- ✅ Token authentication - Hoàn thành

---

## 🎓 Ví dụ workflow

### Workflow: Tạo bài test hoàn chỉnh

1. **Tạo câu hỏi** (POST questions)
   ```
   question_id: 1, 2, 3, ... 20
   ```

2. **Tạo bài test** (POST tests)
   ```
   test_code: 101
   ```

3. **Thêm câu hỏi vào bài** (POST test_questions)
   ```
   Lặp: test_code=101, question_id=1,2,3,...20
   ```

4. **Xem kết quả** (GET tests_questions)
   ```
   test_code=101 → Lấy 20 câu
   ```

5. **Chỉnh sửa** (PUT)
   ```
   Cập nhật câu hỏi: question_id=1, content="..."
   Cập nhật bài test: test_code=101, total_questions=25
   ```

6. **Xóa** (DELETE)
   ```
   Xóa câu khỏi bài: test_code=101, question_id=1
   Xóa bài: test_code=101
   Xóa câu hỏi: question_id=1
   ```

---

## 🔧 Khắc phục sự cố

### Token không hợp lệ
→ Tạo token mới từ `auto_generate_token.php`

### Dữ liệu JSON không hợp lệ
→ Kiểm tra syntax, đảm bảo UTF-8 encoding

### Missing fields
→ Kiểm tra tài liệu xem trường nào bắt buộc

### Câu hỏi không tìm thấy
→ Kiểm tra question_id có tồn tại trong DB

### Thêm câu hỏi trùng vào bài thi
→ Kiểm tra xem câu hỏi đó đã có trong bài chưa

---

## 📞 Hỗ trợ

Tác giả: Nong Van Du (Dzu)  
Email: dzu6996@gmail.com

---

**Ngày tạo**: 04/02/2026  
**Version**: 1.0  
**Status**: ✅ Production Ready
