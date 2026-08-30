<?php
header('Content-Type: application/json');

// Get raw JSON payload
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

$studentId = isset($data['student_id']) ? htmlspecialchars(trim($data['student_id'])) : null;
$examId    = isset($data['exam_id']) ? htmlspecialchars(trim($data['exam_id'])) : null;
$imageData = $data['image_data'] ?? null;

if (!$studentId || !$examId || !$imageData) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Missing required payload data']);
    exit;
}

// Extract base64 image data
if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
    $imageData = substr($imageData, strpos($imageData, ',') + 1);
    $type = strtolower($type[1]); // jpg, png, jpeg

    if (!in_array($type, ['jpg', 'jpeg', 'png'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid image format']);
        exit;
    }

    $decodedImage = base64_decode($imageData);
    if ($decodedImage === false) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Base64 decode failed']);
        exit;
    }
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid base64 string format']);
    exit;
}

// Ensure storage directories exist
$storageDir = __DIR__ . '/uploads/exam_captures/';
$dataDir    = __DIR__ . '/data/';

if (!is_dir($storageDir)) {
    mkdir($storageDir, 0755, true);
}
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0755, true);
}

// Generate unique image filename
$filename = 'exam_' . $examId . '_std_' . $studentId . '_' . time() . '.' . $type;
$filePath = $storageDir . $filename;

// Save image to disk
if (file_put_contents($filePath, $decodedImage)) {
    
    // Store record in JSON file
    $logFile = $dataDir . 'exam_captures.json';
    $logs = file_exists($logFile) ? json_decode(file_get_contents($logFile), true) : [];

    $logs[] = [
        'student_id'   => $studentId,
        'exam_id'      => $examId,
        'snapshot_url' => 'uploads/exam_captures/' . $filename,
        'timestamp'    => date('Y-m-d H:i:s')
    ];

    file_put_contents($logFile, json_encode($logs, JSON_PRETTY_PRINT), LOCK_EX);

    echo json_encode([
        'status'  => 'success',
        'message' => 'Capture saved successfully',
        'file'    => $filename
    ]);
} else {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Failed to write image file to directory']);
}
?>

