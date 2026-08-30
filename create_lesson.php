<?php
// Function to send SMS notification via Africa's Talking
function notifyStudentsSMS($subject, $topic, $date, $time, $roomCode) {
    $username = "sandbox";
    $apiKey   = "atsk_630787d64c78042f0e41ac925e54775e9489d2f9fe84172ea76d5ed381f270e754c0728d";
    $url      = "https://api.sandbox.africastalking.com/version1/messaging";

    // Sample recipient list (replace or load dynamically from your students database)
    $phoneNumbers = "+254712345678"; 

    $message = "NOTICE: Live Holiday Class scheduled for {$subject} ({$topic}) on {$date} at {$time}. Join online via SSMS Portal.";

    $data = [
        'username' => $username,
        'to'       => $phoneNumbers,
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
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;
}

$statusMessage = "";

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject     = trim($_POST['subject']);
    $topic       = trim($_POST['topic']);
    $teacher     = trim($_POST['teacher']);
    $targetClass = trim($_POST['target_class']);
    $date        = $_POST['date'];
    $time        = $_POST['time'];
    $sendSMS     = isset($_POST['send_sms']);

    // Generate a clean room code for Jitsi
    $cleanSubject = preg_replace('/[^a-zA-Z0-9]/', '', $subject);
    $roomCode     = "SSMS_" . $cleanSubject . "_" . time();

    $newLesson = [
        "id"           => "les_" . uniqid(),
        "subject"      => $subject,
        "topic"        => $topic,
        "teacher"      => $teacher,
        "target_class" => $targetClass,
        "date"         => $date,
        "time"         => $time,
        "room_code"    => $roomCode,
        "status"       => "Upcoming"
    ];

    // Save to lessons.json
    $file = 'lessons.json';
    $existingLessons = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
    if (!is_array($existingLessons)) $existingLessons = [];

    array_unshift($existingLessons, $newLesson); // Add to beginning of array
    file_put_contents($file, json_encode($existingLessons, JSON_PRETTY_PRINT));

    // Optional SMS broadcast
    if ($sendSMS) {
        notifyStudentsSMS($subject, $topic, $date, $time, $roomCode);
        $statusMessage = "Lesson scheduled successfully and SMS alert dispatched!";
    } else {
        $statusMessage = "Lesson scheduled successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Live Holiday Lesson | SSMS</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 20px auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); }
        h2 { color: #2c3e50; margin-top: 0; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; color: #34495e; }
        input[type="text"], input[type="date"], input[type="time"], select {
            width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-size: 14px;
        }
        .checkbox-group { display: flex; align-items: center; gap: 8px; font-size: 14px; }
        .btn-submit { background-color: #3498db; color: #fff; border: none; padding: 12px 20px; border-radius: 4px; font-size: 16px; cursor: pointer; width: 100%; font-weight: bold; margin-top: 10px; }
        .btn-submit:hover { background-color: #2980b9; }
        .alert { padding: 12px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 4px; margin-bottom: 20px; }
        .nav-link { display: inline-block; margin-top: 15px; color: #3498db; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <h2>Schedule a Holiday Live Lesson</h2>

    <?php if (!empty($statusMessage)): ?>
        <div class="alert"><?php echo htmlspecialchars($statusMessage); ?></div>
    <?php endif; ?>

    <form method="POST" action="create_lesson.php">
        <div class="form-group">
            <label for="subject">Subject / Course Name</label>
            <input type="text" id="subject" name="subject" placeholder="e.g. Building Technology Level 6" required>
        </div>

        <div class="form-group">
            <label for="topic">Lesson Topic</label>
            <input type="text" id="topic" name="topic" placeholder="e.g. Roof Trusses & Structural Design" required>
        </div>

        <div class="form-group">
            <label for="teacher">Instructor Name</label>
            <input type="text" id="teacher" name="teacher" placeholder="e.g. Eng. Ochieng" required>
        </div>

        <div class="form-group">
            <label for="target_class">Target Class / Stream</label>
            <select id="target_class" name="target_class" required>
                <option value="Diploma Level 6">Diploma Level 6</option>
                <option value="Diploma Level 5">Diploma Level 5</option>
                <option value="Craft Certificate">Craft Certificate</option>
                <option value="All Students">All Holiday Students</option>
            </select>
        </div>

        <div class="form-group">
            <label for="date">Scheduled Date</label>
            <input type="date" id="date" name="date" required>
        </div>

        <div class="form-group">
            <label for="time">Scheduled Time</label>
            <input type="time" id="time" name="time" required>
        </div>

        <div class="form-group checkbox-group">
            <input type="checkbox" id="send_sms" name="send_sms" value="1" checked>
            <label for="send_sms" style="font-weight: normal; margin: 0;">Send SMS notification to students/parents via Africa's Talking</label>
        </div>

        <button type="submit" class="btn-submit">Schedule & Publish Class</button>
    </form>

    <a href="live_lessons.php" class="nav-link">&larr; View Student Live Classes Portal</a>
</div>

</body>
</html>