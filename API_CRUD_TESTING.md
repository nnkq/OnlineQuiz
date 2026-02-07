# API CRUD Testing Guide

## Chuẩn bị

### 1. Lấy API Token
Trước khi test, bạn cần có một token hợp lệ. Truy cập:
```
http://localhost/tracnghiem/api/auto_generate_token.php
```

### 2. Công cụ Testing
- **Postman**: Giao diện GUI
- **cURL**: Command line (Windows/Mac/Linux)
- **VS Code REST Client**: Plugin trong VS Code

---

## Ví dụ Test với cURL

### Thiết lập biến
```bash
export TOKEN="YOUR_API_TOKEN"
export BASE_URL="http://localhost/tracnghiem"
```

---

## Test Questions API

### 1. Lấy danh sách tất cả câu hỏi
```bash
curl -X GET "$BASE_URL/api/questions_crud.php?token=$TOKEN"
```

### 2. Lấy câu hỏi theo ID
```bash
curl -X GET "$BASE_URL/api/questions_crud.php?token=$TOKEN&question_id=1"
```

### 3. Lấy câu hỏi theo môn học (subject_id=1)
```bash
curl -X GET "$BASE_URL/api/questions_crud.php?token=$TOKEN&subject_id=1&grade_id=12"
```

### 4. Tạo câu hỏi mới
```bash
curl -X POST "$BASE_URL/api/questions_crud.php?token=$TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "question_content": "Hàm số y = x^2 + 3x + 1 có đạo hàm bằng?",
    "answer_a": "2x + 3",
    "answer_b": "x + 3",
    "answer_c": "2x",
    "answer_d": "3x + 1",
    "correct_answer": "A",
    "grade_id": 12,
    "subject_id": 1,
    "unit": 1,
    "level_id": 1
  }'
```

**Response:**
```json
{
  "success": true,
  "message": "Tạo câu hỏi thành công",
  "data": {
    "question_id": 50
  }
}
```

### 5. Cập nhật câu hỏi
```bash
curl -X PUT "$BASE_URL/api/questions_crud.php?token=$TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "question_id": 50,
    "question_content": "Câu hỏi đã sửa",
    "correct_answer": "B"
  }'
```

### 6. Xóa câu hỏi
```bash
curl -X DELETE "$BASE_URL/api/questions_crud.php?token=$TOKEN&question_id=50"
```

---

## Test Tests API

### 1. Lấy danh sách tất cả bài test
```bash
curl -X GET "$BASE_URL/api/tests_crud.php?token=$TOKEN"
```

### 2. Lấy bài test theo mã
```bash
curl -X GET "$BASE_URL/api/tests_crud.php?token=$TOKEN&test_code=101"
```

### 3. Tạo bài test
```bash
curl -X POST "$BASE_URL/api/tests_crud.php?token=$TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "test_code": 999,
    "test_name": "Kiểm tra 15 phút - Toán",
    "password": "test123",
    "subject_id": 1,
    "grade_id": 12,
    "total_questions": 10,
    "time_to_do": 15,
    "note": "Kiểm tra định kỳ",
    "status_id": 1
  }'
```

### 4. Cập nhật bài test
```bash
curl -X PUT "$BASE_URL/api/tests_crud.php?token=$TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "test_code": 999,
    "total_questions": 15,
    "time_to_do": 20
  }'
```

### 5. Xóa bài test
```bash
curl -X DELETE "$BASE_URL/api/tests_crud.php?token=$TOKEN&test_code=999"
```

---

## Test Test_Questions API

### 1. Lấy tất cả câu hỏi của bài test 101
```bash
curl -X GET "$BASE_URL/api/tests_questions_crud.php?token=$TOKEN&test_code=101"
```

### 2. Lấy câu hỏi cụ thể trong bài test
```bash
curl -X GET "$BASE_URL/api/tests_questions_crud.php?token=$TOKEN&test_code=101&question_id=1"
```

### 3. Thêm câu hỏi vào bài test
```bash
curl -X POST "$BASE_URL/api/tests_questions_crud.php?token=$TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "test_code": 101,
    "question_id": 10
  }'
```

**Success Response (201):**
```json
{
  "success": true,
  "message": "Thêm câu hỏi vào bài thi thành công",
  "data": {
    "test_code": 101,
    "question_id": 10
  }
}
```

**Error Response - Câu hỏi đã tồn tại (409):**
```json
{
  "success": false,
  "error": {
    "code": "3040002",
    "message": "Câu hỏi đã tồn tại trong bài test này",
    "details": "Câu hỏi này đã tồn tại trong bài thi"
  }
}
```

### 4. Cập nhật (Refresh timest) câu hỏi trong bài test
```bash
curl -X PUT "$BASE_URL/api/tests_questions_crud.php?token=$TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "test_code": 101,
    "question_id": 10
  }'
```

### 5. Xóa câu hỏi khỏi bài test
```bash
curl -X DELETE "$BASE_URL/api/tests_questions_crud.php?token=$TOKEN&test_code=101&question_id=10"
```

---

## Test với Postman

### Cấu hình Collection

1. **Tạo Environment Variable**
   - Bấm "Manage Environments"
   - Tạo environment mới với:
     - `token`: YOUR_API_TOKEN
     - `base_url`: http://localhost/tracnghiem

2. **Tạo Request**
   - URL: `{{base_url}}/api/questions_crud.php?token={{token}}`
   - Chọn method tương ứng (GET, POST, PUT, DELETE)
   - Điền body cho POST/PUT

---

## Test với VS Code REST Client

**File: `test.http`**
```http
@token = YOUR_API_TOKEN
@baseUrl = http://localhost/tracnghiem

### Get all questions
GET {{baseUrl}}/api/questions_crud.php?token={{token}}

### Get specific question
GET {{baseUrl}}/api/questions_crud.php?token={{token}}&question_id=1

### Create question
POST {{baseUrl}}/api/questions_crud.php?token={{token}}
Content-Type: application/json

{
  "question_content": "Test question",
  "answer_a": "Option A",
  "answer_b": "Option B",
  "answer_c": "Option C",
  "answer_d": "Option D",
  "correct_answer": "A",
  "grade_id": 12,
  "subject_id": 1
}

### Update question
PUT {{baseUrl}}/api/questions_crud.php?token={{token}}
Content-Type: application/json

{
  "question_id": 1,
  "question_content": "Updated content"
}

### Delete question
DELETE {{baseUrl}}/api/questions_crud.php?token={{token}}&question_id=1

### Get all tests
GET {{baseUrl}}/api/tests_crud.php?token={{token}}

### Create test
POST {{baseUrl}}/api/tests_crud.php?token={{token}}
Content-Type: application/json

{
  "test_code": 999,
  "test_name": "Test Name",
  "grade_id": 12,
  "subject_id": 1,
  "total_questions": 20,
  "time_to_do": 45
}

### Get test questions
GET {{baseUrl}}/api/tests_questions_crud.php?token={{token}}&test_code=101

### Add question to test
POST {{baseUrl}}/api/tests_questions_crud.php?token={{token}}
Content-Type: application/json

{
  "test_code": 101,
  "question_id": 1
}

### Remove question from test
DELETE {{baseUrl}}/api/tests_questions_crud.php?token={{token}}&test_code=101&question_id=1
```

---

## Kiểm tra Lỗi

### Test Missing Token
```bash
curl -X GET "$BASE_URL/api/questions_crud.php"
```
**Expected Response (401):**
```json
{
  "success": false,
  "message": "Token xác thực không được cung cấp",
  "methods": [
    "Header: Authorization: Bearer YOUR_API_KEY",
    "Query: ?token=YOUR_API_KEY"
  ]
}
```

### Test Invalid Token
```bash
curl -X GET "$BASE_URL/api/questions_crud.php?token=invalid_token"
```

### Test Missing Required Fields
```bash
curl -X POST "$BASE_URL/api/questions_crud.php?token=$TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "question_content": "Câu hỏi"
  }'
```
**Expected Response (400):**
```json
{
  "success": false,
  "error": {
    "code": "2010002",
    "message": "Trường bắt buộc không được để trống"
  },
  "data": {
    "missing_fields": ["answer_a", "answer_b", "answer_c", "answer_d", "correct_answer", "grade_id", "subject_id"],
    "required_fields": ["question_content", "answer_a", "answer_b", "answer_c", "answer_d", "correct_answer", "grade_id", "subject_id"]
  }
}
```

### Test Not Found
```bash
curl -X GET "$BASE_URL/api/questions_crud.php?token=$TOKEN&question_id=99999"
```
**Expected Response (404):**
```json
{
  "success": false,
  "error": {
    "code": "3030001",
    "message": "Câu hỏi không tìm thấy"
  }
}
```

---

## Performance Testing Tips

1. **Batch Insert**: Thêm 100+ câu hỏi
```bash
for i in {1..100}; do
  curl -X POST "$BASE_URL/api/questions_crud.php?token=$TOKEN" \
    -H "Content-Type: application/json" \
    -d "{
      \"question_content\": \"Question $i\",
      \"answer_a\": \"A$i\",
      \"answer_b\": \"B$i\",
      \"answer_c\": \"C$i\",
      \"answer_d\": \"D$i\",
      \"correct_answer\": \"A\",
      \"grade_id\": 12,
      \"subject_id\": 1
    }"
done
```

2. **Batch Query**: Lấy 10000 bản ghi
```bash
curl -X GET "$BASE_URL/api/questions_crud.php?token=$TOKEN&limit=10000"
```

---

## Troubleshooting

### Error: "Token không hợp lệ"
- Kiểm tra token còn hạn không
- Kiểm tra token có bị blacklist không
- Tạo token mới từ `/api/auto_generate_token.php`

### Error: "Dữ liệu JSON không hợp lệ"
- Kiểm tra JSON syntax
- Đảm bảo header `Content-Type: application/json` được set
- Kiểm tra encoding UTF-8

### Error: "Câu hỏi không tìm thấy"
- Kiểm tra question_id có tồn tại không
- Sử dụng GET không tham số để lấy danh sách

---

## Chú ý

✅ **Luôn sử dụng HTTPS** khi deploy lên production  
✅ **Validate token** định kỳ  
✅ **Rate limiting** để tránh abuse  
✅ **Log tất cả requests** để tracking  
✅ **Backup database** thường xuyên  
