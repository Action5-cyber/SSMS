<?php
// htdocs/SSMS/save_stream.php
error_reporting(0);
ini_set('display_errors', 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['student_id']) && !empty($_POST['image'])) {
    $studentId = preg_replace('/[^a-zA-Z0-9_-]/', '', $_POST['student_id']);
    $imageData = $_POST['image'];

    if (strpos($imageData, 'data:image') === 0) {
        $tempDir = sys_get_temp_dir() . '/ssms_streams/';
        if (!is_dir($tempDir)) {
            @mkdir($tempDir, 0777, true);
        }

        // Save raw base64 string directly to fast RAM temp folder
        file_put_contents($tempDir . $studentId . '.txt', $imageData, LOCK_EX);
        echo json_encode(['status' => 'ok']);
        exit;
    }
}

echo json_encode(['status' => 'error']);