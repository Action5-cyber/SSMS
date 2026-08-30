<?php
// htdocs/ssms/request_access.php
error_reporting(0);
ini_set('display_errors', 0);

$requestsFile = __DIR__ . '/data/requests.json';
$requests = file_exists($requestsFile) ? json_decode(file_get_contents($requestsFile), true) : [];

$action = $_REQUEST['action'] ?? '';

// 1. Student Sends Request
if ($action === 'request') {
    $studentId = $_POST['student_id'] ?? '';
    $examId    = $_POST['exam_id'] ?? '';

    $exists = false;
    foreach ($requests as $r) {
        if ($r['student_id'] === $studentId && $r['exam_id'] === $examId) {
            $exists = true;
            break;
        }
    }

    if (!$exists) {
        $requests[] = [
            'request_id' => 'REQ_' . time(),
            'student_id' => $studentId,
            'exam_id'    => $examId,
            'status'     => 'pending',
            'timestamp'  => date('Y-m-d H:i:s')
        ];
        file_put_contents($requestsFile, json_encode($requests, JSON_PRETTY_PRINT));
    }
    header("Location: student_dashboard.php");
    exit;
}

// 2. Admin Approves Request
if ($action === 'approve') {
    $reqId = $_GET['request_id'] ?? '';
    foreach ($requests as &$r) {
        if ($r['request_id'] === $reqId) {
            $r['status'] = 'approved';
            break;
        }
    }
    file_put_contents($requestsFile, json_encode($requests, JSON_PRETTY_PRINT));
    header("Location: admin_dashboard.php");
    exit;
}
?>