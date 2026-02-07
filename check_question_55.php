<?php
/**
 * Script kiểm tra question id 55 và kết nối database
 */

header('Content-Type: application/json; charset=utf-8');

require_once 'config/database.php';

try {
    $db = new Database();
    
    // Kiểm tra tổng số questions trong table
    $db->set_query("SELECT COUNT(*) as total FROM questions");
    $countResult = $db->load_row();
    $totalQuestions = $countResult->total ?? 0;
    
    // Kiểm tra question id 55 có tồn tại không
    $db->set_query(
        "SELECT 
            question_id,
            question_content,
            answer_a,
            answer_b,
            answer_c,
            answer_d,
            correct_answer,
            subject_id,
            grade_id,
            unit,
            level_id,
            status_id,
            sent_by
         FROM questions 
         WHERE question_id = 55"
    );
    
    $question55 = $db->load_row();
    
    // Lấy 10 questions gần nhất để xem có questions nào không
    $db->set_query("SELECT question_id, question_content FROM questions ORDER BY question_id DESC LIMIT 10");
    $recentQuestions = $db->load_rows();
    
    // Lấy details về các question gần question 55
    $db->set_query("SELECT question_id, question_content FROM questions WHERE question_id BETWEEN 50 AND 60 ORDER BY question_id");
    $aroundQuestion55 = $db->load_rows();
    
    if ($question55) {
        echo json_encode([
            'success' => true,
            'message' => 'Question id 55 tồn tại',
            'question' => $question55,
            'total_questions' => $totalQuestions,
            'recent_questions' => $recentQuestions,
            'questions_around_55' => $aroundQuestion55
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Question id 55 không tồn tại trong database',
            'total_questions' => $totalQuestions,
            'recent_questions' => $recentQuestions,
            'questions_around_55' => $aroundQuestion55
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Lỗi kết nối database hoặc thực thi query',
        'details' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
?>
