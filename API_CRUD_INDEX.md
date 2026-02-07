# 📚 REST API CRUD - Complete Index

## 📖 Tài liệu chính

| Tài liệu | Mô tả | Dành cho |
|---------|-------|---------|
| **API_CRUD_SUMMARY.md** | 📋 Tóm tắt toàn bộ dự án | Quản lý/Tổng quan |
| **API_QUICK_REFERENCE.md** | ⚡ Tham chiếu nhanh | Developer |
| **API_CRUD_DOCUMENTATION.md** | 📖 Tài liệu chi tiết đầy đủ | Developer |
| **API_CRUD_TESTING.md** | 🧪 Hướng dẫn test & ví dụ | QA/Developer |

---

## 🗂️ Cấu trúc thư mục

```
tracnghiem/
├── api/
│   ├── questions_crud.php          ✅ Câu hỏi CRUD
│   ├── tests_questions_crud.php    ✅ Câu hỏi trong bài thi
│   ├── tests_crud.php              ✅ Bài thi CRUD (có sẵn)
│   ├── QuizAPIClient.php           ✨ Client library PHP
│   ├── auth.php                    🔐 Xác thực token
│   ├── error_codes.php             ⚠️ Định nghĩa lỗi
│   ├── token_manager.php           🔑 Quản lý token
│   └── ...
├── API_CRUD_SUMMARY.md             📋 Tóm tắt
├── API_QUICK_REFERENCE.md          ⚡ Tham chiếu nhanh
├── API_CRUD_DOCUMENTATION.md       📖 Tài liệu chi tiết
└── API_CRUD_TESTING.md             🧪 Hướng dẫn test
```

---

## 🎯 3 Bảng Chính

### 1️⃣ Questions (Câu hỏi)
**File:** `api/questions_crud.php`

**CRUD Operations:**
- 📖 **GET** - Lấy danh sách/chi tiết
- ➕ **POST** - Tạo câu hỏi mới
- ✏️ **PUT** - Cập nhật câu hỏi
- ❌ **DELETE** - Xóa câu hỏi

**Trường:**
```
question_id, grade_id, unit, level_id, question_content,
answer_a, answer_b, answer_c, answer_d, correct_answer,
subject_id, sent_by, status_id
```

**Ví dụ:**
```bash
# Lấy câu hỏi
GET /api/questions_crud.php?token=XXX

# Tạo câu hỏi
POST /api/questions_crud.php?token=XXX
{
  "question_content": "...",
  "answer_a": "...", "answer_b": "...", "answer_c": "...", "answer_d": "...",
  "correct_answer": "A",
  "grade_id": 12,
  "subject_id": 1
}
```

---

### 2️⃣ Tests (Bài thi)
**File:** `api/tests_crud.php`

**CRUD Operations:**
- 📖 **GET** - Lấy danh sách/chi tiết
- ➕ **POST** - Tạo bài thi mới
- ✏️ **PUT** - Cập nhật bài thi
- ❌ **DELETE** - Xóa bài thi

**Trường:**
```
test_code, test_name, password, subject_id, grade_id,
total_questions, time_to_do, note, status_id, timest
```

**Ví dụ:**
```bash
# Tạo bài thi
POST /api/tests_crud.php?token=XXX
{
  "test_code": 101,
  "test_name": "Kiểm tra toán",
  "grade_id": 12,
  "subject_id": 1,
  "total_questions": 20,
  "time_to_do": 45
}
```

---

### 3️⃣ Test_Questions (Câu hỏi trong bài thi)
**File:** `api/tests_questions_crud.php`

**CRUD Operations:**
- 📖 **GET** - Lấy câu hỏi của bài thi
- ➕ **POST** - Thêm câu hỏi vào bài thi
- ✏️ **PUT** - Cập nhật/Refresh
- ❌ **DELETE** - Xóa câu hỏi khỏi bài thi

**Trường:**
```
test_code, question_id, timest
```

**Ví dụ:**
```bash
# Thêm câu hỏi vào bài thi
POST /api/tests_questions_crud.php?token=XXX
{
  "test_code": 101,
  "question_id": 5
}

# Xóa câu hỏi
DELETE /api/tests_questions_crud.php?token=XXX&test_code=101&question_id=5
```

---

## 🔐 Xác thực

Tất cả API yêu cầu **API Token**:

```bash
# Cách 1: Header
Authorization: Bearer YOUR_API_TOKEN

# Cách 2: Query parameter
?token=YOUR_API_TOKEN
```

**Lấy token:**
```bash
curl http://localhost/tracnghiem/api/auto_generate_token.php
```

---

## 📊 HTTP Methods & Status Codes

| Method | Mô tả | Status |
|--------|-------|--------|
| GET | Lấy dữ liệu | 200 |
| POST | Tạo dữ liệu | 201 |
| PUT | Cập nhật | 200 |
| DELETE | Xóa | 200 |
| - | Lỗi | 4xx, 5xx |

---

## ✅ Validation

### Kiểm tra
- ✅ Token hợp lệ
- ✅ Trường bắt buộc
- ✅ Kiểu dữ liệu
- ✅ Format (correct_answer: A/B/C/D)
- ✅ Resource tồn tại
- ✅ Dữ liệu trùng lặp

### Lỗi thường gặp

| Code | Ý nghĩa |
|------|---------|
| 2010002 | Missing required fields |
| 2010003 | Invalid data type |
| 2010004 | Invalid format |
| 3020002 | Test not found |
| 3030001 | Question not found |
| 3040002 | Duplicate in test |
| 4000008 | Insert failed |

---

## 🚀 Workflow Ví dụ

### Tạo bài thi hoàn chỉnh

```
Step 1: Tạo câu hỏi (POST questions)
        ↓
Step 2: Tạo bài thi (POST tests)
        ↓
Step 3: Thêm câu hỏi vào bài (POST test_questions)
        ↓
Step 4: Xem danh sách (GET test_questions)
        ↓
Step 5: Chỉnh sửa (PUT questions/tests)
        ↓
Step 6: Xóa (DELETE)
```

**Code ví dụ:**
```bash
# 1. Tạo câu hỏi
curl -X POST "http://localhost/tracnghiem/api/questions_crud.php?token=XXX" \
  -d '{"question_content": "...", ...}'

# 2. Tạo bài thi
curl -X POST "http://localhost/tracnghiem/api/tests_crud.php?token=XXX" \
  -d '{"test_code": 101, ...}'

# 3. Thêm câu hỏi
curl -X POST "http://localhost/tracnghiem/api/tests_questions_crud.php?token=XXX" \
  -d '{"test_code": 101, "question_id": 1}'
```

---

## 📚 Nguồn tài liệu

### 📖 Chi tiết đầy đủ
👉 **API_CRUD_DOCUMENTATION.md**
- Tất cả endpoints
- Request/Response ví dụ
- Error codes
- Pagination

### ⚡ Tham chiếu nhanh
👉 **API_QUICK_REFERENCE.md**
- Lệnh cURL
- Endpoint summary
- Error codes table

### 🧪 Hướng dẫn test
👉 **API_CRUD_TESTING.md**
- Test với cURL
- Test với Postman
- Test với VS Code
- Troubleshooting

### 📋 Tóm tắt
👉 **API_CRUD_SUMMARY.md**
- Tổng quan dự án
- Checklist hoàn thành
- Các ví dụ workflow
- Quick start

---

## 💻 Công cụ Test

### 1. cURL (Command Line)
```bash
curl -X GET "http://localhost/tracnghiem/api/questions_crud.php?token=XXX"
```

### 2. Postman (GUI)
- Import URL
- Set headers
- Send request

### 3. VS Code REST Client
```http
@token = YOUR_TOKEN
GET http://localhost/tracnghiem/api/questions_crud.php?token={{token}}
```

### 4. PHP Client Library
```php
require 'api/QuizAPIClient.php';
$api = new QuizAPIClient($token);
$questions = $api->getQuestions();
```

---

## 🎓 Bắt đầu nhanh

### 1. Lấy Token
```bash
curl http://localhost/tracnghiem/api/auto_generate_token.php
```

### 2. Test API
```bash
export TOKEN="your_token"
export BASE="http://localhost/tracnghiem/api"

# Lấy câu hỏi
curl "$BASE/questions_crud.php?token=$TOKEN"

# Tạo câu hỏi
curl -X POST "$BASE/questions_crud.php?token=$TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"question_content": "...", "answer_a": "A", "answer_b": "B", "answer_c": "C", "answer_d": "D", "correct_answer": "A", "grade_id": 12, "subject_id": 1}'
```

### 3. Đọc tài liệu
- Bắt đầu: **API_QUICK_REFERENCE.md**
- Chi tiết: **API_CRUD_DOCUMENTATION.md**
- Test: **API_CRUD_TESTING.md**

---

## 🔧 Hỗ trợ

**Vấn đề?**
1. Kiểm tra error code
2. Đọc tài liệu chi tiết
3. Xem ví dụ test
4. Kiểm tra token
5. Debug database

**Contact:**
- Author: Nong Van Du (Dzu)
- Email: dzu6996@gmail.com
- GitHub: meesudzu

---

## 📝 Checklist

- ✅ Questions CRUD
- ✅ Tests CRUD
- ✅ Test_Questions CRUD
- ✅ Token authentication
- ✅ Error handling
- ✅ Validation
- ✅ Documentation
- ✅ Testing guides
- ✅ PHP Client library
- ✅ Quick reference

---

## 📅 Thông tin bản phát hành

- **Ngày tạo:** 04/02/2026
- **Version:** 1.0
- **Status:** ✅ Production Ready
- **Cập nhật cuối cùng:** 04/02/2026

---

## 🎯 Tiếp theo

1. ✅ Hoàn thành REST API CRUD
2. ⏭️ Thêm authentication (OAuth/JWT)
3. ⏭️ Rate limiting
4. ⏭️ API versioning
5. ⏭️ WebSocket support
6. ⏭️ Analytics & Monitoring

---

**Happy Coding! 🚀**
