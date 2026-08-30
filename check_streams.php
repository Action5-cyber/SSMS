<?php
// htdocs/SSMS/check_streams.php
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$tempDir = sys_get_temp_dir() . '/ssms_streams/';
$streamsData = [];

if (is_dir($tempDir)) {
    $files = scandir($tempDir);
    $currentTime = time();

    foreach ($files as $file) {
        if (pathinfo($file, PATHINFO_EXTENSION) === 'txt') {
            $filePath = $tempDir . $file;
            $studentId = pathinfo($file, PATHINFO_FILENAME);

            // If frame updated within last 5 seconds, include it
            if (($currentTime - filemtime($filePath)) < 5) {
                $streamsData[$studentId] = file_get_contents($filePath);
            }
        }
    }
}

echo json_encode(['streams' => $streamsData]);