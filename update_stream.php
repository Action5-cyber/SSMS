<?php
// htdocs/SSMS/update_stream.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$streamDir = __DIR__ . '/data/streams/';

if (!file_exists($streamDir)) {
    mkdir($streamDir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['student_id']) && !empty($_POST['frame'])) {
    $studentId = preg_replace('/[^a-zA-Z0-9_-]/', '', $_POST['student_id']);
    $frameData = $_POST['frame'];

    $filePath = $streamDir . $studentId . '.jpg';
    $data = explode(',', $frameData);
    
    if (count($data) > 1) {
        if (file_put_contents($filePath, base64_decode($data[1]))) {
            echo "OK";
        } else {
            echo "ERROR_SAVING_FILE";
        }
    } else {
        echo "INVALID_FRAME_DATA";
    }
} else {
    echo "NO_DATA_RECEIVED";
}
?>