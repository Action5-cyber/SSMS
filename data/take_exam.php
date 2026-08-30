<?php
// C:/Users/HUDSON/Downloads/BUSIC/htdocs/SSMS/take_exam.php
error_reporting(0);
ini_set('display_errors', 0);

$studentId = $_GET['student_id'] ?? 'STU-2026-004';
$examId    = $_GET['exam_id'] ?? 'EXAM-101';

$examsFile = __DIR__ . '/data/exams.json';
$allExams  = file_exists($examsFile) ? json_decode(file_get_contents($examsFile), true) : [];
$exam      = null;

foreach ($allExams as $e) {
    if ($e['exam_id'] === $examId) {
        $exam = $e;
        break;
    }
}

if (!$exam) {
    $exam = [
        'exam_id' => $examId,
        'title' => 'End of Term Mathematics',
        'subject' => 'Mathematics',
        'duration' => 45
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($exam['title']) ?> - Examination Session</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background: #f8fafc; color: #1e293b; padding: 20px; }
        
        .header { background: #0f172a; color: white; padding: 15px 20px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .timer-badge { background: #dc2626; padding: 6px 12px; border-radius: 6px; font-weight: bold; font-size: 1.1rem; }
        
        .main-container { display: grid; grid-template-columns: 1fr 260px; gap: 20px; }
        @media (max-width: 768px) { .main-container { grid-template-columns: 1fr; } }
        
        .exam-card { background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; }
        .proctor-sidebar { background: white; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0; text-align: center; }
        
        video, canvas { width: 100%; border-radius: 6px; background: #000; margin-bottom: 8px; }
        #canvasFrame { display: none; }
        
        .status-text { font-size: 0.8rem; color: #64748b; font-weight: 600; }
        .btn-submit { background: #16a34a; color: white; padding: 10px 20px; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; margin-top: 15px; width: 100%; }
        .btn-submit:hover { background: #15803d; }

        /* Instruction Modal */
        #instructionModal { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.9); display: flex; justify-content: center; align-items: center; padding: 20px; z-index: 99999; }
        .modal-card { background: white; border-radius: 12px; max-width: 500px; width: 100%; padding: 25px; text-align: center; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.3); }
        .btn-start { background: #2563eb; color: white; padding: 12px 24px; border: none; border-radius: 6px; font-size: 1rem; font-weight: bold; cursor: pointer; margin-top: 20px; width: 100%; display: block; }
        .btn-start:hover { background: #1d4ed8; }
    </style>
</head>
<body>

<!-- Instruction Modal Window -->
<div id="instructionModal">
    <div class="modal-card">
        <h2>⚠️ Examination Instructions</h2>
        <p style="margin: 15px 0; color: #475569; font-size: 0.9rem; text-align: left; line-height: 1.5;">
            1. Ensure your webcam is enabled and functioning properly.<br>
            2. Switching browser tabs during the examination will be flagged.<br>
            3. The stream is actively monitored by the administrator.
        </p>
        <button id="beginExamBtn" type="button" class="btn-start">Begin Exam</button>
    </div>
</div>

<div class="header">
    <div>
        <h2><?= htmlspecialchars($exam['title']) ?></h2>
        <small><?= htmlspecialchars($exam['subject']) ?> | Student ID: <?= htmlspecialchars($studentId) ?></small>
    </div>
    <div class="timer-badge" id="timer">--:--</div>
</div>

<div class="main-container">
    <div class="exam-card">
        <form id="examForm" action="submit_exam.php" method="POST">
            <input type="hidden" name="student_id" value="<?= htmlspecialchars($studentId) ?>">
            <input type="hidden" name="exam_id" value="<?= htmlspecialchars($exam['exam_id']) ?>">

            <h3>Question 1</h3>
            <p style="margin: 10px 0 15px 0;">Solve for <em>x</em> in the linear equation: <strong>2x + 6 = 14</strong></p>
            <label style="display:block; margin-bottom: 8px;"><input type="radio" name="q1" value="A"> A) x = 3</label>
            <label style="display:block; margin-bottom: 8px;"><input type="radio" name="q1" value="B"> B) x = 4</label>
            <label style="display:block; margin-bottom: 8px;"><input type="radio" name="q1" value="C"> C) x = 5</label>
            
            <button type="submit" class="btn-submit">Submit Exam</button>
        </form>
    </div>

    <div class="proctor-sidebar">
        <h4>Live Camera Feed</h4>
        <video id="webcam" autoplay playsinline muted></video>
        <canvas id="canvasFrame"></canvas>
        <div id="statusLog" class="status-text">Connecting camera...</div>
    </div>
</div>

<script>
    // Essential Variables
    var studentId = "<?= htmlspecialchars($studentId, ENT_QUOTES, 'UTF-8') ?>";
    var totalSeconds = <?= (int)($exam['duration'] ?? 45) ?> * 60;
    var timerInterval = null;
    var isUploading = false;

    // Direct Event Attachment via Vanilla JS
    document.getElementById('beginExamBtn').onclick = function(e) {
        if (e) e.preventDefault();
        
        // Hide Modal IMMEDIATELY
        var modal = document.getElementById('instructionModal');
        if (modal) {
            modal.setAttribute('style', 'display: none !important;');
        }

        // Start Timer
        if (!timerInterval) {
            timerInterval = setInterval(updateTimer, 1000);
        }

        // Try Fullscreen safely
        try {
            var docEl = document.documentElement;
            var requestFS = docEl.requestFullscreen || docEl.mozRequestFullScreen || docEl.webkitRequestFullScreen || docEl.msRequestFullscreen;
            if (requestFS) {
                requestFS.call(docEl).catch(function(){});
            }
        } catch(err) {}

        return false;
    };

    function updateTimer() {
        var timerElem = document.getElementById('timer');
        if (totalSeconds <= 0) {
            clearInterval(timerInterval);
            document.getElementById('examForm').submit();
            return;
        }
        var m = Math.floor(totalSeconds / 60);
        var s = totalSeconds % 60;
        if (timerElem) {
            timerElem.innerText = (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
        }
        totalSeconds--;
    }

    // Isolated Camera Handler
    function initCamera() {
        var video = document.getElementById('webcam');
        var statusLog = document.getElementById('statusLog');

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            if (statusLog) statusLog.innerText = "✖ Require HTTPs or Localhost for Camera";
            return;
        }

        navigator.mediaDevices.getUserMedia({ video: true, audio: false })
            .then(function(stream) {
                if (video) {
                    video.srcObject = stream;
                    video.play();
                }
                if (statusLog) {
                    statusLog.innerText = "● Camera Connected";
                    statusLog.style.color = "#4ade80";
                }
                setInterval(sendFrame, 400);
            })
            .catch(function(err) {
                if (statusLog) {
                    statusLog.innerText = "✖ Camera Error / Access Denied";
                    statusLog.style.color = "#f87171";
                }
            });
    }

    function sendFrame() {
        var video = document.getElementById('webcam');
        var canvas = document.getElementById('canvasFrame');
        if (isUploading || !video || !video.videoWidth || !video.videoHeight) return;

        try {
            canvas.width = 240;
            canvas.height = 180;
            var ctx = canvas.getContext('2d');
            ctx.drawImage(video, 0, 0, 240, 180);

            var base64Image = canvas.toDataURL('image/jpeg', 0.2);

            isUploading = true;
            fetch('update_stream.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'student_id=' + encodeURIComponent(studentId) + '&frame=' + encodeURIComponent(base64Image)
            })
            .then(function(res) { return res.text(); })
            .finally(function() { isUploading = false; });
        } catch(e) {
            isUploading = false;
        }
    }

    // Run camera initialization after window loads
    window.onload = function() {
        initCamera();
    };
</script>
</body>
</html>