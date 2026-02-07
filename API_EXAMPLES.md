# API Usage Examples

## Hệ Thống Trắc Nghiệm Online - API Documentation & Examples

---

## 1. Token Management

### 1.1 Auto-Generate Token

**Endpoint:** `GET /api/auto_generate_token.php`

**Description:** Tạo token mới tự động với thông số mặc định

**cURL Example:**
```bash
curl -X GET "http://100.121.64.29/tracnghiem/api/auto_generate_token.php"
```

**PHP Example:**
```php
<?php
$url = 'http://100.121.64.29/tracnghiem/api/auto_generate_token.php';
$response = file_get_contents($url);
$data = json_decode($response, true);

if ($data['success']) {
    $token = $data['data']['token'];
    echo "Token tạo thành công: " . $token;
    echo "Hạn sử dụng: " . $data['data']['expires_at'];
}
?>
```

**JavaScript Example:**
```javascript
fetch('http://100.121.64.29/tracnghiem/api/auto_generate_token.php')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Token:', data.data.token);
            console.log('Expires:', data.data.expires_at);
        }
    });
```

**Success Response:**
```json
{
  "success": true,
  "message": "Tạo token tự động thành công",
  "data": {
    "token": "a1b2c3d4e5f6g7h8...",
    "name": "Auto Generated Token - 2024-01-15 10:30:45",
    "max_requests": 1000,
    "current_requests": 0,
    "created_at": "2024-01-15 10:30:45",
    "expires_at": "2024-04-15 10:30:45",
    "is_active": true,
    "usage_info": {
      "limit": 1000,
      "used": 0,
      "remaining": 1000
    }
  }
}
```

---

### 1.2 Get All Tokens (Admin Only)

**Endpoint:** `GET /api/manage_tokens.php?admin_key=admin_key_2024`

**Description:** Lấy danh sách tất cả tokens (yêu cầu admin key)

**cURL Example:**
```bash
curl -X GET "http://100.121.64.29/tracnghiem/api/manage_tokens.php?admin_key=admin_key_2024"
```

**PHP Example:**
```php
<?php
$adminKey = 'admin_key_2024';
$url = 'http://100.121.64.29/tracnghiem/api/manage_tokens.php?admin_key=' . $adminKey;

$response = file_get_contents($url);
$data = json_decode($response, true);

if ($data['success']) {
    foreach ($data['data'] as $token) {
        echo "Token: " . $token['token'] . "\n";
        echo "Name: " . $token['name'] . "\n";
        echo "Remaining: " . ($token['max_requests'] - $token['current_requests']) . "\n";
        echo "---\n";
    }
}
?>
```

---

### 1.3 Create New Token (Admin Only)

**Endpoint:** `POST /api/manage_tokens.php?admin_key=admin_key_2024`

**Description:** Tạo token mới với các thông số tùy chỉnh

**cURL Example:**
```bash
curl -X POST "http://100.121.64.29/tracnghiem/api/manage_tokens.php?admin_key=admin_key_2024" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Mobile App Token",
    "max_requests": 5000,
    "expires_in_days": 365
  }'
```

**PHP Example:**
```php
<?php
$adminKey = 'admin_key_2024';
$url = 'http://100.121.64.29/tracnghiem/api/manage_tokens.php?admin_key=' . $adminKey;

$data = [
    'name' => 'Mobile App Token',
    'max_requests' => 5000,
    'expires_in_days' => 365
];

$options = [
    'http' => [
        'header'  => "Content-type: application/json\r\n",
        'method'  => 'POST',
        'content' => json_encode($data),
    ]
];

$context = stream_context_create($options);
$response = file_get_contents($url, false, $context);
$result = json_decode($response, true);

if ($result['success']) {
    echo "Token tạo thành công: " . $result['data']['token'];
}
?>
```

**Request Body:**
```json
{
  "name": "Mobile App Token",
  "max_requests": 5000,
  "expires_in_days": 365
}
```

**Success Response:**
```json
{
  "success": true,
  "message": "Tạo token thành công",
  "data": {
    "token": "new_token_hash_64chars",
    "name": "Mobile App Token",
    "max_requests": 5000,
    "current_requests": 0,
    "created_at": "2024-01-15 10:30:45",
    "expires_at": "2025-01-15 10:30:45",
    "is_active": true
  }
}
```

---

token [9ae83be71d291b938fa38c3937a4cf569761c58f77d95d360e31c4301319116e]

## 2. Tests API

### 2.1 Get All Tests

**Endpoint:** `GET /api/tests_crud.php?token=YOUR_API_TOKEN`

**Description:** Lấy danh sách tất cả đề thi

**cURL Example:**
```bash
curl -X GET "http://100.121.64.29/tracnghiem/api/tests_crud.php?token=tracnghiem_api_key_2024"
```

**PHP Example:**
```php
<?php
$token = 'tracnghiem_api_key_2024';
$url = 'http://100.121.64.29/tracnghiem/api/tests_crud.php?token=' . $token;

$response = file_get_contents($url);
$data = json_decode($response, true);

if ($data['success']) {
    echo "Total tests: " . $data['total'] . "\n";
    foreach ($data['data'] as $test) {
        echo "Test: " . $test->test_name . " (" . $test->total_questions . " câu)\n";
    }
}
?>
```

**JavaScript Example:**
```javascript
const token = 'tracnghiem_api_key_2024';
fetch(`http://100.121.64.29/tracnghiem/api/tests_crud.php?token=${token}`)
    .then(response => res3
    ponse.json())
    .then(data => {
        if (data.success) {
            console.log(`Total: ${data.total}`);
            data.data.forEach(test => {
                console.log(`${test.test_name} - ${test.total_questions} questions`);
            });
        }
    });
```

**Success Response:**
```json
{
  "success": true,
  "total": 3,
  "data": [
    {
      "test_code": 1,
      "test_name": "Đề thi Toán 12 - Học kỳ I",
      "grade_id": 12,
      "subject_id": 5,
      "total_questions": 50,
      "time_to_do": 90,
      "password": "12345",
      "note": "Đề thi học kỳ I",
      "status_id": 1,
      "created_at": "2024-01-10 09:00:00"
    },
    {
      "test_code": 2,
      "test_name": "Đề thi Lý 12 - Giữa kỳ",
      "grade_id": 12,
      "subject_id": 6,
      "total_questions": 40,
      "time_to_do": 60,
      "password": "54321",
      "note": "Đề thi giữa kỳ",
      "status_id": 1,
      "created_at": "2024-01-12 10:30:00"
    }
  ]
}
```

---

### 2.2 Get Specific Test

**Endpoint:** `GET /api/get_tests.php?test_code=1&token=YOUR_API_TOKEN`

**Description:** Lấy thông tin một đề thi cụ thể

**cURL Example:**
```bash
curl -X GET "http://100.121.64.29/tracnghiem/api/get_tests.php?test_code=1&token=tracnghiem_api_key_2024"
```

**PHP Example:**
```php
<?php
$testId = 1;
$token = 'tracnghiem_api_key_2024';
$url = "http://100.121.64.29/tracnghiem/api/get_tests.php?test_code=$testId&token=$token";

$response = file_get_contents($url);
$data = json_decode($response, true);

if ($data['success']) {
    $test = $data['data'];
    echo "Test: " . $test->test_name . "\n";
    echo "Questions: " . $test->total_questions . "\n";
    echo "Duration: " . $test->time_to_do . " minutes\n";
}
?>
```

---

### 2.3 Create New Test

**Endpoint:** `POST /api/tests_crud.php?token=YOUR_API_TOKEN`

**Description:** Tạo đề thi mới

**cURL Example:**
```bash
curl -X POST "http://100.121.64.29/tracnghiem/api/tests_crud.php?token=tracnghiem_api_key_2024" \
  -H "Content-Type: application/json" \
  -d '{
    "test_code": 5,
    "test_name": "Đề thi Hóa 12",
    "grade_id": 12,
    "subject_id": 7,
    "total_questions": 45,
    "time_to_do": 75,
    "password": "hoa123",
    "note": "Đề thi cuối kỳ",
    "status_id": 1
  }'
```

**PHP Example:**
```php
<?php
$token = 'tracnghiem_api_key_2024';
$url = "http://100.121.64.29/tracnghiem/api/tests_crud.php?token=$token";

$testData = [
    'test_code' => 5,
    'test_name' => 'Đề thi Hóa 12',
    'grade_id' => 12,
    'subject_id' => 7,
    'total_questions' => 45,
    'time_to_do' => 75,
    'password' => 'hoa123',
    'note' => 'Đề thi cuối kỳ',
    'status_id' => 1
];

$options = [
    'http' => [
        'header'  => "Content-type: application/json\r\n",
        'method'  => 'POST',
        'content' => json_encode($testData),
    ]
];

$context = stream_context_create($options);
$response = file_get_contents($url, false, $context);
$result = json_decode($response, true);

if ($result['success']) {
    echo "Test created with ID: " . $result['test_code'];
}
?>
```

**Request Body:**
```json
{
  "test_code": 5,
  "test_name": "Đề thi Hóa 12",
  "grade_id": 12,
  "subject_id": 7,
  "total_questions": 45,
  "time_to_do": 75,
  "password": "hoa123",
  "note": "Đề thi cuối kỳ",
  "status_id": 1
}
```

**Success Response:**
```json
{
  "success": true,
  "message": "Tạo đề thi thành công",
  "test_code": 5
}
```

---

### 2.4 Update Test

**Endpoint:** `PUT /api/tests_crud.php?token=YOUR_API_TOKEN`

**Description:** Cập nhật thông tin đề thi

**cURL Example:**
```bash
curl -X PUT "http://100.121.64.29/tracnghiem/api/tests_crud.php?token=tracnghiem_api_key_2024" \
  -H "Content-Type: application/json" \
  -d '{
    "test_code": 1,
    "test_name": "Đề thi Toán 12 - Updated",
    "total_questions": 60,
    "time_to_do": 120
  }'
```

**Request Body:**
```json
{
  "test_code": 1,
  "test_name": "Đề thi Toán 12 - Updated",
  "total_questions": 60,
  "time_to_do": 120
}
```

---

### 2.5 Delete Test

**Endpoint:** `DELETE /api/tests_crud.php?token=YOUR_API_TOKEN`

**Description:** Xóa đề thi

**cURL Example:**
```bash
curl -X DELETE "http://100.121.64.29/tracnghiem/api/tests_crud.php?token=tracnghiem_api_key_2024" \
  -H "Content-Type: application/json" \
  -d '{
    "test_code": 1
  }'
```

**Request Body:**
```json
{
  "test_code": 1
}
```

**Success Response:**
```json
{
  "success": true,
  "message": "Xóa đề thi thành công"
}
```

---

## 3. Authorization Methods

### Using Authorization Header

**With Bearer Token:**
```bash
curl -X GET "http://100.121.64.29/tracnghiem/api/tests_crud.php" \
  -H "Authorization: Bearer tracnghiem_api_key_2024"
```

**PHP:**
```php
$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => 'Authorization: Bearer tracnghiem_api_key_2024'
    ]
]);

$response = file_get_contents($url, false, $context);
```

### Using Query Parameter

```bash
curl -X GET "http://100.121.64.29/tracnghiem/api/tests_crud.php?token=tracnghiem_api_key_2024"
```

---

## 4. Error Handling

### Token Not Provided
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

### Invalid Token
```json
{
  "success": false,
  "message": "Token không tồn tại"
}
```

### Token Expired
```json
{
  "success": false,
  "message": "Token đã hết hạn"
}
```

### Limit Exceeded
```json
{
  "success": false,
  "message": "Đã vượt quá lượt sử dụng cho phép",
  "limit": 1000,
  "used": 1000
}
```

### Missing Required Fields
```json
{
  "success": false,
  "message": "Missing required fields",
  "missing_fields": ["test_name", "grade_id"]
}
```

---

## 5. Best Practices

### 1. Store tokens securely
- Never hardcode tokens in client-side code
- Use environment variables
- Rotate tokens regularly

### 2. Handle errors properly
```php
try {
    $response = file_get_contents($url);
    $data = json_decode($response, true);
    
    if (!$data['success']) {
        error_log($data['message']);
        // Handle error
    }
} catch (Exception $e) {
    error_log($e->getMessage());
}
```

### 3. Implement retry logic
```php
$maxRetries = 3;
$retryCount = 0;

while ($retryCount < $maxRetries) {
    try {
        $response = file_get_contents($url);
        if ($response !== false) break;
    } catch (Exception $e) {
        $retryCount++;
        sleep(2 ** $retryCount); // Exponential backoff
    }
}
```

### 4. Cache responses
```php
$cacheKey = 'api_tests_' . md5($url);
$cacheData = apcu_fetch($cacheKey);

if ($cacheData === false) {
    $response = file_get_contents($url);
    apcu_store($cacheKey, $response, 3600); // 1 hour cache
    $data = json_decode($response, true);
} else {
    $data = json_decode($cacheData, true);
}
```

---

## 6. Rate Limiting Info

Each token has:
- `max_requests`: Maximum requests allowed
- `current_requests`: Current usage count
- `remaining`: max_requests - current_requests

Example:
```json
{
  "limit": 1000,
  "used": 150,
  "remaining": 850
}
```

Monitor your usage and request new tokens if needed!

---

## Support

For issues or questions:
- Email: dzu6996@gmail.com
- GitHub: https://github.com/meesudzu/trac-nghiem-online
