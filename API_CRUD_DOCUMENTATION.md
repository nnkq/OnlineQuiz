# API DOCUMENTATION - CRUD Operations cho 3 bảng

## Tổng quan

Hệ thống này cung cấp REST API CRUD đầy đủ cho 3 bảng chính:
1. **questions** - Quản lý câu hỏi
2. **tests** - Quản lý bài thi
3. **test_questions** - Quản lý các câu hỏi trong mỗi bài thi

## Xác thực (Authentication)

Tất cả các API endpoints yêu cầu **API Token** để xác thực.

### Cách cung cấp token:

**Option 1: Authorization Header**
```
Authorization: Bearer YOUR_API_TOKEN
```

**Option 2: Query Parameter**
```
GET /api/questions_crud.php?token=YOUR_API_TOKEN
```

---

## 1. API QUESTIONS CRUD

**File:** `api/questions_crud.php`

### 1.1 Lấy danh sách câu hỏi (GET)

**Endpoint:**
```
GET /api/questions_crud.php
```

**Query Parameters:**
- `token` (required) - API Token
- `question_id` (optional) - ID câu hỏi cụ thể
- `subject_id` (optional) - Lọc theo môn học
- `grade_id` (optional) - Lọc theo khối lớp
- `level_id` (optional) - Lọc theo mức độ
- `status_id` (optional) - Lọc theo trạng thái
- `limit` (optional, default: 100) - Số bản ghi trả về
- `offset` (optional, default: 0) - Vị trí bắt đầu

**Example:**
```bash
# Lấy tất cả câu hỏi
curl -X GET "http://localhost/tracnghiem/api/questions_crud.php?token=YOUR_TOKEN"

# Lấy câu hỏi của môn 1, khối 12
curl -X GET "http://localhost/tracnghiem/api/questions_crud.php?token=YOUR_TOKEN&subject_id=1&grade_id=12&limit=50"

# Lấy câu hỏi cụ thể
curl -X GET "http://localhost/tracnghiem/api/questions_crud.php?token=YOUR_TOKEN&question_id=1"
```

**Response (Success - 200):**
```json
{
  "success": true,
  "message": "Lấy danh sách câu hỏi thành công",
  "data": {
    "total": 100,
    "limit": 50,
    "offset": 0,
    "questions": [
      {
        "question_id": 1,
        "grade_id": 12,
        "unit": 1,
        "level_id": 1,
        "question_content": "Hàm số nào sau đây có đạo hàm bằng 0?",
        "answer_a": "y = x^3 + x",
        "answer_b": "y = x^2",
        "answer_c": "y = sin(x)",
        "answer_d": "y = 1/x",
        "correct_answer": "A",
        "subject_id": 1,
        "sent_by": 1,
        "status_id": 1
      }
    ]
  }
}
```

### 1.2 Tạo câu hỏi mới (POST)

**Endpoint:**
```
POST /api/questions_crud.php
```

**Headers:**
```
Authorization: Bearer YOUR_API_TOKEN
Content-Type: application/json
```

**Request Body:**
```json
{
  "question_content": "Nội dung câu hỏi",
  "answer_a": "Đáp án A",
  "answer_b": "Đáp án B",
  "answer_c": "Đáp án C",
  "answer_d": "Đáp án D",
  "correct_answer": "A",
  "grade_id": 12,
  "subject_id": 1,
  "unit": 1,
  "level_id": 1,
  "sent_by": 1,
  "status_id": 1
}
```

**Required Fields:**
- `question_content` - Nội dung câu hỏi
- `answer_a`, `answer_b`, `answer_c`, `answer_d` - 4 đáp án
- `correct_answer` - Đáp án đúng (A, B, C hoặc D)
- `grade_id` - Khối lớp
- `subject_id` - Môn học

**Optional Fields:**
- `unit` (default: 1) - Đơn vị
- `level_id` (default: 1) - Mức độ
- `sent_by` (default: 1) - Người gửi
- `status_id` (default: 1) - Trạng thái

**Example:**
```bash
curl -X POST "http://localhost/tracnghiem/api/questions_crud.php?token=YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "question_content": "Đạo hàm của sinx là gì?",
    "answer_a": "cosx",
    "answer_b": "-cosx",
    "answer_c": "sinx",
    "answer_d": "-sinx",
    "correct_answer": "A",
    "grade_id": 12,
    "subject_id": 1
  }'
```

**Response (Success - 201):**
```json
{
  "success": true,
  "message": "Tạo câu hỏi thành công",
  "data": {
    "question_id": 1001
  }
}
```

### 1.3 Cập nhật câu hỏi (PUT)

**Endpoint:**
```
PUT /api/questions_crud.php
```

**Request Body:**
```json
{
  "question_id": 1,
  "question_content": "Nội dung cập nhật",
  "correct_answer": "B",
  "status_id": 1
}
```

**Required Fields:**
- `question_id` - ID câu hỏi cần cập nhật

**Optional Fields:**
- Bất kỳ trường nào khác trong bảng questions

**Example:**
```bash
curl -X PUT "http://localhost/tracnghiem/api/questions_crud.php?token=YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "question_id": 1,
    "question_content": "Nội dung câu hỏi đã sửa",
    "correct_answer": "C"
  }'
```

**Response (Success - 200):**
```json
{
  "success": true,
  "message": "Cập nhật câu hỏi thành công"
}
```

### 1.4 Xóa câu hỏi (DELETE)

**Endpoint:**
```
DELETE /api/questions_crud.php
```

**Query Parameter:**
- `question_id` (required) - ID câu hỏi cần xóa

**Alternative - Request Body:**
```json
{
  "question_id": 1
}
```

**Example:**
```bash
# Method 1: Query parameter
curl -X DELETE "http://localhost/tracnghiem/api/questions_crud.php?token=YOUR_TOKEN&question_id=1"

# Method 2: Request body
curl -X DELETE "http://localhost/tracnghiem/api/questions_crud.php?token=YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"question_id": 1}'
```

**Response (Success - 200):**
```json
{
  "success": true,
  "message": "Xóa câu hỏi thành công"
}
```

---

## 2. API TESTS CRUD

**File:** `api/tests_crud.php` (đã tồn tại)

### 2.1 Lấy danh sách bài test (GET)

**Endpoint:**
```
GET /api/tests_crud.php
```

**Query Parameters:**
- `token` (required) - API Token
- `test_code` (optional) - Mã bài test cụ thể

**Example:**
```bash
curl -X GET "http://localhost/tracnghiem/api/tests_crud.php?token=YOUR_TOKEN"
curl -X GET "http://localhost/tracnghiem/api/tests_crud.php?token=YOUR_TOKEN&test_code=101"
```

### 2.2 Tạo bài test (POST)

**Endpoint:**
```
POST /api/tests_crud.php
```

**Request Body:**
```json
{
  "test_code": 101,
  "test_name": "Kiểm tra Giải tích chương 1",
  "password": "123456",
  "subject_id": 1,
  "grade_id": 12,
  "total_questions": 20,
  "time_to_do": 45,
  "note": "Không sử dụng tài liệu",
  "status_id": 1
}
```

**Required Fields:**
- `test_code` - Mã bài test
- `test_name` - Tên bài test
- `grade_id` - Khối lớp

### 2.3 Cập nhật bài test (PUT)

**Endpoint:**
```
PUT /api/tests_crud.php
```

**Request Body:**
```json
{
  "test_code": 101,
  "test_name": "Tên mới",
  "total_questions": 25
}
```

### 2.4 Xóa bài test (DELETE)

**Endpoint:**
```
DELETE /api/tests_crud.php?token=YOUR_TOKEN&test_code=101
```

---

## 3. API TEST_QUESTIONS CRUD

**File:** `api/tests_questions_crud.php`

Quản lý quan hệ giữa câu hỏi và bài thi (Thêm/Xóa câu hỏi từ bài thi)

### 3.1 Lấy danh sách câu hỏi trong bài thi (GET)

**Endpoint:**
```
GET /api/tests_questions_crud.php
```

**Query Parameters:**
- `token` (required) - API Token
- `test_code` (optional) - Lọc theo mã bài test
- `question_id` (optional) - Lọc theo ID câu hỏi
- `limit` (optional, default: 100)
- `offset` (optional, default: 0)

**Example:**
```bash
# Lấy tất cả câu hỏi của bài test 101
curl -X GET "http://localhost/tracnghiem/api/tests_questions_crud.php?token=YOUR_TOKEN&test_code=101"

# Lấy câu hỏi cụ thể trong bài thi
curl -X GET "http://localhost/tracnghiem/api/tests_questions_crud.php?token=YOUR_TOKEN&test_code=101&question_id=1"
```

**Response (Success - 200):**
```json
{
  "success": true,
  "message": "Lấy danh sách câu hỏi trong bài thi thành công",
  "data": {
    "total": 20,
    "limit": 100,
    "offset": 0,
    "test_questions": [
      {
        "test_code": 101,
        "question_id": 1,
        "timest": "2026-02-04 09:49:24"
      },
      {
        "test_code": 101,
        "question_id": 2,
        "timest": "2026-02-04 09:49:24"
      }
    ]
  }
}
```

### 3.2 Thêm câu hỏi vào bài thi (POST)

**Endpoint:**
```
POST /api/tests_questions_crud.php
```

**Request Body:**
```json
{
  "test_code": 101,
  "question_id": 1
}
```

**Required Fields:**
- `test_code` - Mã bài test
- `question_id` - ID câu hỏi

**Validation:**
- Bài test phải tồn tại
- Câu hỏi phải tồn tại
- Không được thêm câu hỏi trùng lặp vào cùng bài thi

**Example:**
```bash
curl -X POST "http://localhost/tracnghiem/api/tests_questions_crud.php?token=YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "test_code": 101,
    "question_id": 5
  }'
```

**Response (Success - 201):**
```json
{
  "success": true,
  "message": "Thêm câu hỏi vào bài thi thành công",
  "data": {
    "test_code": 101,
    "question_id": 5
  }
}
```

### 3.3 Cập nhật câu hỏi trong bài thi (PUT)

**Endpoint:**
```
PUT /api/tests_questions_crud.php
```

**Request Body:**
```json
{
  "test_code": 101,
  "question_id": 1
}
```

**Example:**
```bash
curl -X PUT "http://localhost/tracnghiem/api/tests_questions_crud.php?token=YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "test_code": 101,
    "question_id": 1
  }'
```

**Response (Success - 200):**
```json
{
  "success": true,
  "message": "Cập nhật câu hỏi trong bài thi thành công"
}
```

### 3.4 Xóa câu hỏi khỏi bài thi (DELETE)

**Endpoint:**
```
DELETE /api/tests_questions_crud.php
```

**Query Parameters:**
- `test_code` (required) - Mã bài test
- `question_id` (required) - ID câu hỏi

**Alternative - Request Body:**
```json
{
  "test_code": 101,
  "question_id": 1
}
```

**Example:**
```bash
# Method 1: Query parameter
curl -X DELETE "http://localhost/tracnghiem/api/tests_questions_crud.php?token=YOUR_TOKEN&test_code=101&question_id=1"

# Method 2: Request body
curl -X DELETE "http://localhost/tracnghiem/api/tests_questions_crud.php?token=YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "test_code": 101,
    "question_id": 1
  }'
```

**Response (Success - 200):**
```json
{
  "success": true,
  "message": "Xóa câu hỏi khỏi bài thi thành công"
}
```

---

## Error Codes & Responses

### Error Response Format
```json
{
  "success": false,
  "error": {
    "code": "3030001",
    "message": "Câu hỏi không tìm thấy",
    "details": "Chi tiết bổ sung (nếu có)"
  },
  "data": {}
}
```

### Common Error Codes

| Code | Message | HTTP Status |
|------|---------|-------------|
| 2010002 | Trường bắt buộc không được để trống | 400 |
| 2010003 | Kiểu dữ liệu không đúng | 400 |
| 2010004 | Định dạng dữ liệu không hợp lệ | 400 |
| 3020002 | Bài test không tìm thấy | 404 |
| 3030001 | Câu hỏi không tìm thấy | 404 |
| 3040001 | Câu hỏi trong bài test không tìm thấy | 404 |
| 3040002 | Câu hỏi đã tồn tại trong bài test này | 409 |
| 4000008 | Chèn bản ghi thất bại | 500 |
| 4000006 | Cập nhật bản ghi thất bại | 500 |
| 4000007 | Xóa bản ghi thất bại | 500 |

---

## Các ví dụ thực hành

### Workflow 1: Tạo bài thi với câu hỏi

```bash
# 1. Tạo bài test
curl -X POST "http://localhost/tracnghiem/api/tests_crud.php?token=YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "test_code": 101,
    "test_name": "Kiểm tra Toán",
    "grade_id": 12,
    "subject_id": 1,
    "total_questions": 20
  }'

# 2. Tạo câu hỏi (hoặc lấy ID câu hỏi có sẵn)
curl -X POST "http://localhost/tracnghiem/api/questions_crud.php?token=YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "question_content": "Đạo hàm của sinx là gì?",
    "answer_a": "cosx",
    "answer_b": "-cosx",
    "answer_c": "sinx",
    "answer_d": "-sinx",
    "correct_answer": "A",
    "grade_id": 12,
    "subject_id": 1
  }'

# 3. Thêm câu hỏi vào bài test
curl -X POST "http://localhost/tracnghiem/api/tests_questions_crud.php?token=YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "test_code": 101,
    "question_id": 1
  }'

# 4. Xem danh sách câu hỏi trong bài test
curl -X GET "http://localhost/tracnghiem/api/tests_questions_crud.php?token=YOUR_TOKEN&test_code=101"
```

---

## Notes

- Tất cả các response đều trả về JSON format
- Thời gian (timest) được tự động ghi nhận khi tạo/cập nhật
- Status code mặc định: `1` (Kích hoạt), `-1` (Vô hiệu hóa)
- Correct answer phải là một trong: `A`, `B`, `C`, `D`
