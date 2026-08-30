<?php
// Set response header
header('Content-Type: application/json');

// 1. Capture incoming POST data from SMS Gateway (Africa's Talking / Twilio)
$phoneNumber = $_POST['from'] ?? $_POST['From'] ?? '';
$text        = trim($_POST['text'] ?? $_POST['Body'] ?? '');

if (empty($text)) {
    echo json_encode(['status' => 'error', 'message' => 'No message content received']);
    exit;
}

// 2. Extract Admission Number (e.g., if parent texts "0746" or "RESULT 0746")
preg_match('/\d+/', $text, $matches);
$admNo = $matches[0] ?? '';

if (!$admNo) {
    $reply = "Invalid request. Please send a valid Admission Number (e.g., 0746).";
    sendSMS($phoneNumber, $reply);
    echo json_encode(['status' => 'invalid_input']);
    exit;
}

// 3. Load Data from Server Storage (JSON fallback if using file-based storage)
$studentsFile = __DIR__ . '/students.json'; // Or query your MySQL Database
$marksFile    = __DIR__ . '/marks.json';

$students = file_exists($studentsFile) ? json_decode(file_get_contents($studentsFile), true) : [];
$marks    = file_exists($marksFile) ? json_decode(file_get_contents($marksFile), true) : [];

// Search for student
$student = null;
foreach ($students as $s) {
    if (($s['admissionNo'] ?? $s['admNo'] ?? '') === $admNo) {
        $student = $s;
        break;
    }
}

if (!$student) {
    $reply = "No student found with Admission No: $admNo. Please check and try again.";
    sendSMS($phoneNumber, $reply);
    echo json_encode(['status' => 'student_not_found']);
    exit;
}

// 4. Extract Student Marks
$studentName = $student['fullName'] ?? $student['studentName'] ?? 'Student';
$className   = $student['className'] ?? 'N/A';
$studentMarks = $marks[$admNo] ?? [];

if (empty($studentMarks)) {
    $reply = "Results for $studentName ($admNo) are not available yet.";
    sendSMS($phoneNumber, $reply);
    echo json_encode(['status' => 'no_marks']);
    exit;
}

// 5. Format Results SMS Response
$summaryList = [];
$totalScore  = 0;
$count       = 0;

foreach ($studentMarks as $subject => $score) {
    $numScore = is_array($score) ? ($score['score'] ?? 0) : $score;
    $grade    = calculateGrade($numScore);
    $summaryList[] = strtoupper(substr($subject, 0, 3)) . ": $numScore($grade)";
    $totalScore += $numScore;
    $count++;
}

$avg = $count > 0 ? round($totalScore / $count, 1) : 0;
$meanGrade = calculateGrade($avg);

$marksSummary = implode(', ', $summaryList);
$smsMessage   = "EXCELLENCE ACADEMY\n"
              . "Name: $studentName ($admNo)\n"
              . "Class: $className\n"
              . "Marks: $marksSummary\n"
              . "Total: $totalScore | Mean: $avg% ($meanGrade)";

// 6. Send Response SMS
sendSMS($phoneNumber, $smsMessage);

echo json_encode(['status' => 'success', 'recipient' => $phoneNumber]);

// Helper Function: Grade Calculator
function calculateGrade($score) {
    if ($score >= 80) return 'A';
    if ($score >= 75) return 'A-';
    if ($score >= 70) return 'B+';
    if ($score >= 65) return 'B';
    if ($score >= 60) return 'B-';
    if ($score >= 55) return 'C+';
    if ($score >= 50) return 'C';
    if ($score >= 45) return 'C-';
    if ($score >= 40) return 'D+';
    if ($score >= 35) return 'D';
    return 'E';
}

// Helper Function: SMS Gateway Integration
function sendSMS($to, $message) {
    if (empty($to)) return;

    $username = "sandbox";
    $apiKey   = "atsk_630787d64c78042f0e41ac925e54775e9489d2f9fe84172ea76d5ed381f270e754c0728d";

    // Sandbox URL for testing
    $url = "https://api.sandbox.africastalking.com/version1/messaging";

    $data = [
        'username' => $username,
        'to'       => $to,
        'message'  => $message
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Accept: application/json",
        "apiKey: $apiKey"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    // Disable SSL verification for local XAMPP environment
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;
}