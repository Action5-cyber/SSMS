<?php
// htdocs/ssms/take_exam.php
session_start();
$studentId = $_SESSION['student_id'] ?? 'STU-2026-004';

$examId = $_GET['exam_id'] ?? '';
$examsFile = __DIR__ . '/data/exams.json';
$exams = file_exists($examsFile) ? json_decode(file_get_contents($examsFile), true) : [];

$exam = null;
foreach ($exams as $e) {
    if (isset($e['exam_id']) && $e['exam_id'] === $examId) {
        $exam = $e;
        break;
    }
}

if (!$exam) {
    header("Location: student_dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($exam['title'] ?? 'Take Exam') ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background: #0f172a; color: #f8fafc; min-height: 100vh; }

        .exam-wrapper { display: flex; flex-direction: column; height: 100vh; }
        .top-bar { background: #1e293b; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #334155; }
        .timer-badge { background: #dc2626; color: white; padding: 8px 16px; border-radius: 20px; font-weight: bold; font-size: 1.1rem; }

        .content-body { display: flex; flex: 1; overflow: hidden; flex-direction: column; }
        .paper-view { flex: 2; padding: 20px; overflow-y: auto; background: #ffffff; color: #0f172a; }
        .proctor-panel { flex: 1; background: #1e293b; padding: 20px; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; }

        .option-label { display: flex; align-items: center; background: #f1f5f9; padding: 16px; border-radius: 10px; margin: 10px 0; cursor: pointer; border: 2px solid transparent; min-height: 54px; font-size: 1rem; }
        .option-label:has(input:checked) { border-color: #2563eb; background: #eff6ff; }
        .option-label input { width: 22px; height: 22px; margin-right: 15px; }

        .instruction-modal { position: fixed; inset: 0; background: rgba(0,0,0,0.85); display: flex; justify-content: center; align-items: center; padding: 20px; z-index: 1000; }
        .modal-card { background: white; color: #0f172a; padding: 25px; border-radius: 12px; max-width: 500px; width: 100%; }

        #webcam { width: 100%; max-width: 280px; border-radius: 8px; background: #000; margin-top: 15px; }

        @media (min-width: 769px) {
            .content-body { flex-direction: row; }
        }
    </style>
</head>
<body>

<div id="instructionModal" class="instruction-modal">
    <div class="modal-card">
        <h2>Exam Instructions</h2>
        <p style="margin: 15px 0; color: #475569;"><?= nl2br(htmlspecialchars($exam['instructions'] ?? 'Follow all rules provided below.')) ?></p>
        <ul style="margin-left: 20px; color: #475569; font-size: 0.9rem; margin-bottom: 20px;">
            <li>Do not switch tabs or leave this browser window.</li>
            <li>Maintain a quiet environment; background audio is monitored.</li>
            <li>Your work auto-saves continuously.</li>
            <li>Camera streaming must remain active during the entire test.</li> 
        </ul>
        <button type="button" onclick="startExamSession()" style="width:100%; padding:14px; background:#2563eb; color:white; border:none; border-radius:8px; font-size:1rem; font-weight:bold; cursor:pointer;">
            I Understand, Begin Exam
        </button>
    </div>
</div>

<div class="exam-wrapper">
    <div class="top-bar">
        <div>
            <h2 style="font-size: 1.1rem; color: #f8fafc;"><?= htmlspecialchars($exam['title'] ?? '') ?></h2>
            <small style="color: #94a3b8;"><?= htmlspecialchars($exam['subject'] ?? '') ?></small>
        </div>
        <div id="timer" class="timer-badge">00:00</div>
    </div>

    <div class="content-body">
        <div class="paper-view">
            <?php if (!empty($exam['file_url'])): ?>
                <div style="margin-bottom: 20px;">
                    <iframe src="<?= htmlspecialchars($exam['file_url']) ?>" style="width:100%; height:350px; border:1px solid #e2e8f0; border-radius:8px;"></iframe>
                </div>
            <?php endif; ?>

            <form id="examForm" action="submit_exam.php" method="POST">
                <input type="hidden" name="exam_id" value="<?= htmlspecialchars($exam['exam_id'] ?? '') ?>">
                
                <div style="margin-bottom: 25px;">
                    <p style="font-weight: bold; font-size: 1.1rem; margin-bottom: 10px;">Q1. Sample Multiple Choice Question?</p>
                    
                    <label class="option-label">
                        <input type="radio" name="answers[q1]" value="A"> Option A Choice
                    </label>
                    <label class="option-label">
                        <input type="radio" name="answers[q1]" value="B"> Option B Choice
                    </label>
                    <label class="option-label">
                        <input type="radio" name="answers[q1]" value="C"> Option C Choice
                    </label>
                </div>

                <button type="submit" style="width:100%; padding:16px; background:#16a34a; color:white; border:none; border-radius:8px; font-size:1.1rem; font-weight:bold; cursor:pointer;">
                    Submit Exam Paper
                </button>
            </form>
        </div>

        <div class="proctor-panel">
            <h3 style="font-size:1rem; color:#94a3b8;">Live Supervision</h3>
            <video id="webcam" autoplay playsinline muted></video>
            <p id="statusLog" style="color:#4ade80; font-size:0.85rem; margin-top:15px;">● Camera Initializing...</p>
        </div>
    </div>
</div>

<canvas id="canvasFrame" style="display:none;"></canvas>

<script>
    const studentId = "<?= htmlspecialchars($studentId, ENT_QUOTES, 'UTF-8') ?>";
    let durationMinutes = <?= (int)($exam['duration'] ?? 45) ?>;
    let totalSeconds = durationMinutes * 60;
    const video = document.getElementById('webcam');
    const canvas = document.getElementById('canvasFrame');
    let streamInterval = null;
    let isUploading = false;

    function startExamSession() {
        // 1. Hide the instruction modal overlay
        const modal = document.getElementById('instructionModal');
        if (modal) {
            modal.style.display = 'none';
        }

        // 2. Request Fullscreen
        try {
            if (document.documentElement.requestFullscreen) {
                document.documentElement.requestFullscreen().catch(() => {});
            }
        } catch (e) {
            console.warn("Fullscreen request skipped:", e);
        }

        // 3. Start Exam Timer Loop
        const timerElem = document.getElementById('timer');
        const interval = setInterval(() => {
            let m = Math.floor(totalSeconds / 60);
            let s = totalSeconds % 60;
            if (timerElem) {
                timerElem.innerText = `${m < 10 ? '0' : ''}${m}:${s < 10 ? '0' : ''}${s}`;
            }

            if (totalSeconds <= 0) {
                clearInterval(interval);
                alert("Time is up! Your exam paper will be submitted automatically.");
                document.getElementById('examForm').submit();
            }
            totalSeconds--;
        }, 1000);

        // 4. Start Camera Stream
        initCameraStream();
    }

    function initCameraStream() {
        const constraints = {
            video: { facingMode: "user", width: { ideal: 320 }, height: { ideal: 240 } },
            audio: false
        };

        if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
            navigator.mediaDevices.getUserMedia(constraints)
                .then(stream => {
                    video.srcObject = stream;
                    video.play().then(() => {
                        const statusLog = document.getElementById('statusLog');
                        if (statusLog) {
                            statusLog.innerText = "● Camera Active & Streaming";
                            statusLog.style.color = "#4ade80";
                        }
                        // Start sending frames every 300ms AFTER camera is active
                        setInterval(sendFrameToServer, 300);
                    }).catch(err => console.error("Play prevented:", err));
                })
                .catch(err => {
                    console.error("Camera Error:", err);
                    const statusLog = document.getElementById('statusLog');
                    if (statusLog) {
                        statusLog.innerText = "✖ Camera Access Denied";
                        statusLog.style.color = "#f87171";
                    }
                });
        }
    }

    function sendFrameToServer() {
        // Skip execution if previous request hasn't completed yet
        if (isUploading || !video || !video.videoWidth || !video.videoHeight) return;
        
        canvas.width = 240;
        canvas.height = 180;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, 240, 180);
        
        const base64Image = canvas.toDataURL('image/jpeg', 0.2);

        isUploading = true;
        fetch('update_stream.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'student_id=' + encodeURIComponent(studentId) + '&frame=' + encodeURIComponent(base64Image)
        })
        .then(res => res.text())
        .then(data => {
            const statusLog = document.getElementById('statusLog');
            if (statusLog) {
                statusLog.innerText = "● Live Stream Active (" + new Date().toLocaleTimeString() + ")";
                statusLog.style.color = data.trim() === "OK" ? "#4ade80" : "#f87171";
            }
        })
        .catch(err => console.error(err))
        .finally(() => {
            isUploading = false;
        });
    }
</script>