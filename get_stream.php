<?php
// get_stream.php
header('Content-Type: application/json');

$studentId = $_GET['student_id'] ?? '';
$filePath = __DIR__ . '/data/streams/' . preg_replace('/[^a-zA-Z0-9_-]/', '', $studentId) . '.jpg';

if (!empty($studentId) && file_exists($filePath)) {
    $imageData = base64_encode(file_get_contents($filePath));
    echo json_encode(['status' => 'success', 'image' => 'data:image/jpeg;base64,' . $imageData]);
} else {
    echo json_encode(['status' => 'error']);
}