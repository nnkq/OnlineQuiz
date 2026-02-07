# API CRUD - Quick Reference

## 🚀 Bắt đầu nhanh

### 1. Lấy Token
```bash
curl http://localhost/tracnghiem/api/auto_generate_token.php
# Copy token từ response
```

### 2. Thiết lập biến
```bash
export TOKEN="your_token_here"
export BASE="http://localhost/tracnghiem/api"
```

---

## 📌 QUESTIONS API

### Danh sách câu hỏi
```bash
GET $BASE/questions_crud.php?token=$TOKEN
GET $BASE/questions_crud.php?token=$TOKEN&subject_id=1&grade_id=12&limit=50
```

### Chi tiết câu hỏi
```bash
GET $BASE/questions_crud.php?token=$TOKEN&question_id=1
```

### Tạo câu hỏi
```bash
POST $BASE/questions_crud.php?token=$TOKEN
{
  "question_content": "Nội dung",
  "answer_a": "A", "answer_b": "B", "answer_c": "C", "answer_d": "D",
  "correct_answer": "A",
  "grade_id": 12,
  "subject_id": 1
}
```

### Cập nhật câu hỏi
```bash
PUT $BASE/questions_crud.php?token=$TOKEN
{
  "question_id": 1,
  "question_content": "Nội dung mới"
}
```

### Xóa câu hỏi
```bash
DELETE $BASE/questions_crud.php?token=$TOKEN&question_id=1
```

---

## 📌 TESTS API

### Danh sách bài test
```bash
GET $BASE/tests_crud.php?token=$TOKEN
```

### Chi tiết bài test
```bash
GET $BASE/tests_crud.php?token=$TOKEN&test_code=101
```

### Tạo bài test
```bash
POST $BASE/tests_crud.php?token=$TOKEN
{
  "test_code": 101,
  "test_name": "Kiểm tra",
  "grade_id": 12,
  "subject_id": 1,
  "total_questions": 20,
  "time_to_do": 45
}
```

### Cập nhật bài test
```bash
PUT $BASE/tests_crud.php?token=$TOKEN
{
  "test_code": 101,
  "total_questions": 25
}
```

### Xóa bài test
```bash
DELETE $BASE/tests_crud.php?token=$TOKEN&test_code=101
```

---

## 📌 TEST_QUESTIONS API

### Câu hỏi của bài test
```bash
GET $BASE/tests_questions_crud.php?token=$TOKEN&test_code=101
GET $BASE/tests_questions_crud.php?token=$TOKEN&test_code=101&question_id=1
```

### Thêm câu hỏi vào bài test
```bash
POST $BASE/tests_questions_crud.php?token=$TOKEN
{
  "test_code": 101,
  "question_id": 5
}
```

### Cập nhật câu hỏi trong bài test
```bash
PUT $BASE/tests_questions_crud.php?token=$TOKEN
{
  "test_code": 101,
  "question_id": 5
}
```

### Xóa câu hỏi khỏi bài test
```bash
DELETE $BASE/tests_questions_crud.php?token=$TOKEN&test_code=101&question_id=5
```

---

## 📊 Error Codes

| Code | Message |
|------|---------|
| 2010002 | Trường bắt buộc không được để trống |
| 2010003 | Kiểu dữ liệu không đúng |
| 2010004 | Định dạng dữ liệu không hợp lệ |
| 3020002 | Bài test không tìm thấy |
| 3030001 | Câu hỏi không tìm thấy |
| 3040001 | Câu hỏi trong bài test không tìm thấy |
| 3040002 | Câu hỏi đã tồn tại trong bài test |
| 4000008 | Chèn bản ghi thất bại |
| 4000006 | Cập nhật bản ghi thất bại |
| 4000007 | Xóa bản ghi thất bại |

---

## 🔗 Liên kết tài liệu

| Tài liệu | Nội dung |
|---------|---------|
| API_CRUD_DOCUMENTATION.md | Tài liệu chi tiết đầy đủ |
| API_CRUD_TESTING.md | Hướng dẫn test chi tiết |
| api/QuizAPIClient.php | Client library PHP |
| api/questions_crud.php | Source code Questions |
| api/tests_questions_crud.php | Source code Test_Questions |
| api/tests_crud.php | Source code Tests |

---

## 📝 Mẫu cURL

### Tạo file test.sh
```bash
#!/bin/bash

TOKEN="your_token"
BASE="http://localhost/tracnghiem/api"

# Get all questions
curl -X GET "$BASE/questions_crud.php?token=$TOKEN"

# Create question
curl -X POST "$BASE/questions_crud.php?token=$TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "question_content": "Test?",
    "answer_a": "A", "answer_b": "B", "answer_c": "C", "answer_d": "D",
    "correct_answer": "A",
    "grade_id": 12,
    "subject_id": 1
  }'

# Add to test
curl -X POST "$BASE/tests_questions_crud.php?token=$TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"test_code": 101, "question_id": 1}'
```

---

## 💡 Tips

✅ Lưu token vào file .env  
✅ Sử dụng Postman collection  
✅ Bật debug mode khi có lỗi  
✅ Kiểm tra logs database  
✅ Rate limit để tránh spam  

---

## 📞 Support

Tác giả: Nong Van Du (Dzu)  
Email: dzu6996@gmail.com  
Github: meesudzu

---

**Last Updated:** 04/02/2026  
**Version:** 1.0
