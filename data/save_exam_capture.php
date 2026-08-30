
<?php
header('Content-Type: application/json');

$studentId = $_POST['student_id'] ?? 'STD-UNKNOWN';
$examId    = $_POST['exam_id'] ?? 'EXAM-2026';
$imgData   = $_POST['image'] ?? '';

if (empty($imgData)) {
    echo json_encode(['status' => 'error', 'message' => 'No image data payload']);
    exit;
}

// Format Base64 String
$imgData = str_replace('data:image/jpeg;base64,', '', $imgData);
$imgData = str_replace(' ', '+', $imgData);
$data = base64_decode($imgData);

// Set Directory Path
$uploadDir = __DIR__ . '/uploads/exam_captures/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Generate Unique Image File Name
$filename = 'capture_' . time() . '_' . rand(100, 999) . '.jpg';
$filepath = $uploadDir . $filename;
file_put_contents($filepath, $data);

// Append Entry to JSON Log
$jsonFile = __DIR__ . '/data/exam_captures.json';
$logs = file_exists($jsonFile) ? json_decode(file_get_contents($jsonFile), true) : [];

$newEntry = [
    'student_id'   => $studentId,
    'exam_id'      => $examId,
    'snapshot_url' => 'uploads/exam_captures/' . $filename,
    'timestamp'    => date('Y-m-d H:i:s')
];

array_unshift($logs, $newEntry); // Newest captures top
file_put_contents($jsonFile, json_encode($logs, JSON_PRETTY_PRINT));

echo json_encode(['status' => 'success', 'file' => $filename]);
?>