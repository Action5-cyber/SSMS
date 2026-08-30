<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

error_reporting(0);
ini_set('display_errors', 0);

// 1. Read input JSON from JavaScript
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["status" => "error", "message" => "No data received"]);
    exit;
}

// 2. Africa's Talking Sandbox Credentials
$username = "sandbox";
$apiKey   = "atsk_630787d64c78042f0e41ac925e54775e9489d2f9fe84172ea76d5ed381f270e754c0728d";
$url      = "https://api.sandbox.africastalking.com/version1/messaging";

// Helper function to format phone numbers to +254...
function formatKenyaPhone($phone) {
    $phone = trim($phone);
    if (substr($phone, 0, 1) === '0') {
        return '+254' . substr($phone, 1);
    } elseif (substr($phone, 0, 3) === '254') {
        return '+' . $phone;
    }
    return $phone;
}

// Helper function to send SMS via cURL
function sendATMessage($url, $username, $apiKey, $phone, $message) {
    $formattedPhone = formatKenyaPhone($phone);
    
    $postData = http_build_query([
        'username' => $username,
        'to'       => $formattedPhone,
        'message'  => $message
    ]);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Accept: application/json",
        "Content-Type: application/x-www-form-urlencoded",
        "apiKey: " . trim($apiKey)
    ]);

    $response = curl_exec($ch);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($curlError) {
        return ["status" => "error", "message" => "cURL Error: " . $curlError];
    }

    return json_decode($response, true) ?? $response;
}

// --- CASE 1: BATCH ABSENT / LATE STUDENT NOTIFICATIONS ---
if (isset($data['type']) && $data['type'] === 'absent_notification' && !empty($data['students'])) {
    $date = $data['date'] ?? date('Y-m-d');
    $results = [];

    foreach ($data['students'] as $student) {
        if (empty($student['parentPhone'])) continue;

        $studentName = $student['fullName'];
        $parentPhone = $student['parentPhone'];
        $msg = "Dear Parent, please be informed that student {$studentName} was recorded for attendance on {$date}. Please contact the school for further details.";

        $results[] = [
            "student" => $studentName,
            "phone" => $parentPhone,
            "api_response" => sendATMessage($url, $username, $apiKey, $parentPhone, $msg)
        ];
    }

    echo json_encode([
        "status" => "success",
        "message" => "Processed student notifications",
        "details" => $results
    ]);
    exit;
}

// --- CASE 2: SINGLE DIRECT SMS (Existing Feature) ---
if (!empty($data['phone']) && !empty($data['message'])) {
    $res = sendATMessage($url, $username, $apiKey, $data['phone'], $data['message']);
    
    echo json_encode([
        "status" => "success",
        "response" => $res
    ]);
    exit;
}

// If payload matches neither condition
echo json_encode(["status" => "error", "message" => "Missing required parameters (phone/message or absent students list)"]);