<?php
// virtual_classroom.php
$userRole = $_GET['role'] ?? 'student'; // 'teacher' or 'student'
$subject = $_GET['subject'] ?? 'Building Technology';
$studentName = $_GET['name'] ?? ($userRole === 'teacher' ? 'Teacher (Host)' : 'Student User');
$admNo = $_GET['adm_no'] ?? 'BT/2026/012';

$roomName = "SSMS_Class_" . preg_replace('/[^A-Za-z0-9]/', '', $subject);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Online Classroom | SSMS</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f6f9; margin: 0; padding: 20px; }
        .container { max-width: 1100px; margin: 0 auto; background: #fff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); overflow: hidden; }
        .header { background: #1e293b; color: #fff; padding: 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h2 { margin: 0; font-size: 20px; }
        .classroom-info { background: #f1f5f9; padding: 15px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; }
        .badge { background: #10b981; color: #fff; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        #meet { width: 100%; height: 600px; background: #000; }
        .nav-back { color: #94a3b8; text-decoration: none; font-size: 14px; }
        .nav-back:hover { color: #fff; }
    </style>
    <!-- Jitsi External API -->
    <script src="https://meet.jit.si/external_api.js"></script>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>🎓 SSMS Live Classroom</h2>
        <a href="class_schedule.php" class="nav-back">← Back to Timetable</a>
    </div>

    <div class="classroom-info">
        <div>
            <strong>Subject:</strong> <?php echo htmlspecialchars($subject); ?> 
            <span class="badge">🔴 LIVE SESSION</span>
        </div>
        <div>
            <strong>Logged in as:</strong> <?php echo htmlspecialchars($studentName); ?> (<?php echo ucfirst($userRole); ?>)
        </div>
    </div>

    <!-- Video Container -->
    <div id="meet"></div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const domain = "meet.jit.si";
    const options = {
        roomName: "<?php echo $roomName; ?>",
        width: "100%",
        height: 600,
        parentNode: document.querySelector('#meet'),
        userInfo: {
            displayName: "<?php echo htmlspecialchars($studentName); ?>"
        },
        configOverwrite: {
            startWithAudioMuted: false,
            disableThirdPartyRequests: true
        },
        interfaceConfigOverwrite: {
            TOOLBAR_BUTTONS: [
                'microphone', 'camera', 'desktop', 'chat', 
                'raisehand', 'tileview', 'fullscreen', 'hangup'
            ]
        }
    };

    const api = new JitsiMeetExternalAPI(domain, options);

    // Event listener triggered when participant joins video call
    api.addEventListeners({
        videoConferenceJoined: function (object) {
            console.log("Joined live class successfully!");

            // Send AJAX POST to log attendance in background
            const formData = new FormData();
            formData.append('action', 'log_attendance');
            formData.append('student_name', "<?php echo htmlspecialchars($studentName); ?>");
            formData.append('admission_no', "<?php echo htmlspecialchars($admNo); ?>");
            formData.append('subject', "<?php echo htmlspecialchars($subject); ?>");

            fetch('attendance_tracker.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => console.log("Attendance response:", data))
            .catch(err => console.error("Failed to log attendance:", err));
        }
    });
});
</script>

</body>
</html>