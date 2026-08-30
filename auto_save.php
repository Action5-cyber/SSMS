<?php
header('Content-Type: application/json');

$studentId = $_POST['student_id'] ?? '';
$examId    = $_POST['exam_id'] ?? '';
$answers   = $_POST['answers'] ?? [];

if ($studentId && $examId) {
    $file = __DIR__ . "/data/draft_{$studentId}_{$examId}.json";
    file_put_contents($file, json_encode([
        'student_id'   => $studentId,
        'exam_id'      => $examId,
        'answers'      => $answers,
        'last_updated' => date('Y-m-d H:i:s')
    ], JSON_PRETTY_PRINT));

    echo json_encode(['status' => 'success']);
    exit;
}

echo json_encode(['status' => 'error']);
?>