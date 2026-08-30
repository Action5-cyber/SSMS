<?php
// htdocs/ssms/student_dashboard.php
session_start();

// Redirect if student is not authenticated
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit;
}

error_reporting(0);
ini_set('display_errors', 0);

// Retrieve active session details
$studentId   = $_SESSION['student_id'] ?? 'STU-2026-004';
$studentName = $_SESSION['student_name'] ?? 'Hudson Wamalwa';

$student = [
    'id'     => $studentId,
    'name'   => $studentName,
    'class'  => 'Form 2',
    'stream' => 'Form 2 Red',
    'email'  => $_SESSION['student_email'] ?? 'hudson@example.com'
];

// Calculate time-based greeting on server side
$hour = (int)date('H');
if ($hour >= 5 && $hour < 12) {
    $timeGreeting = "Good morning";
} elseif ($hour >= 12 && $hour < 17) {
    $timeGreeting = "Good afternoon";
} elseif ($hour >= 17 && $hour < 22) {
    $timeGreeting = "Good evening";
} else {
    $timeGreeting = "Good night";
}

$examsFile    = __DIR__ . '/data/exams.json';
$allExams     = file_exists($examsFile) ? json_decode(file_get_contents($examsFile), true) : [];

$requestsFile = __DIR__ . '/data/requests.json';
$requests     = file_exists($requestsFile) ? json_decode(file_get_contents($requestsFile), true) : [];

// Index exams by ID for quick lookup
$examMap = [];
foreach ($allExams as $e) {
    $examMap[$e['exam_id']] = $e;
}

// Filter notifications for this student
$studentNotifications = [];
foreach ($requests as $r) {
    if ($r['student_id'] === $student['id'] && in_array($r['status'], ['approved', 'rejected'])) {
        $examInfo = $examMap[$r['exam_id']] ?? null;
        if ($examInfo) {
            $studentNotifications[] = [
                'request' => $r,
                'exam'    => $examInfo
            ];
        }
    }
}

$alertCount = count($studentNotifications);
$examCount  = count($allExams);

// Sample Results Data
$studentResults = [
    ['exam_title' => 'End of Term Mathematics', 'subject' => 'Mathematics', 'score' => '82%', 'grade' => 'A', 'date' => '2026-08-15'],
    ['exam_title' => 'Mid-Term Physics Quiz', 'subject' => 'Physics', 'score' => '74%', 'grade' => 'B+', 'date' => '2026-08-10']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Online Portal</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        
        body { background-color: #fdf2f4; color: #1e293b; padding-bottom: 75px; }
        
        .navbar { background: #881337; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .navbar a.logout-btn { color: #fecdd3; text-decoration: none; font-size: 0.85rem; font-weight: 600; border: 1px solid #fecdd3; padding: 4px 10px; border-radius: 4px; }
        .navbar a.logout-btn:hover { background: #be123c; color: white; }

        .container { max-width: 900px; margin: 20px auto; padding: 0 15px; }
        
        /* Dynamic Greeting Hero Banner */
        .hero-banner { 
            position: relative; 
            border-radius: 12px; 
            overflow: hidden; 
            margin-bottom: 20px; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.08); 
            background: #fff;
        }
        .hero-banner img { 
            width: 100%; 
            height: 180px; 
            object-fit: cover; 
            display: block; 
            transform: skewY(-1.5deg) scale(1.05); 
        }
        .hero-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(136, 19, 55, 0.95));
            color: white;
            padding: 20px;
        }

        .card { background: white; border-radius: 12px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 6px rgba(136, 19, 55, 0.06); }
        .exam-item { border: 1px solid #fecdd3; border-radius: 8px; padding: 15px; margin-top: 10px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; background: #fff5f7; }
        
        .badge { background: #ffe4e6; color: #9f1239; padding: 3px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: bold; margin-bottom: 5px; display: inline-block; }
        
        .action-box { display: flex; flex-direction: column; align-items: flex-end; gap: 4px; }
        .btn { background: #be123c; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: bold; border: none; cursor: pointer; display: inline-block; text-align: center; }
        .btn:hover { background: #9f1239; }
        .btn-request { background: #d97706; }
        .btn-pending { background: #64748b; cursor: not-allowed; }
        .btn-rejected { background: #dc2626; cursor: not-allowed; }

        .helper-text { font-size: 0.78rem; font-weight: 600; margin-top: 2px; text-align: right; }
        .text-granted { color: #16a34a; }
        .text-pending { color: #d97706; }
        .text-rejected { color: #dc2626; }

        /* Mobile Bottom Nav */
        .mobile-nav { 
            position: fixed; bottom: 0; left: 0; right: 0; 
            background: #ffffff; border-top: 1px solid #fecdd3; 
            display: flex; justify-content: space-around; align-items: center; 
            padding: 8px 0; z-index: 1000; box-shadow: 0 -2px 10px rgba(136, 19, 55, 0.08);
        }

        .mobile-nav a { 
            flex: 1; color: #881337; text-decoration: none; 
            font-size: 0.75rem; text-align: center; display: flex; 
            flex-direction: column; align-items: center; gap: 2px; position: relative; cursor: pointer;
        }

        .mobile-nav a.active { color: #be123c; font-weight: bold; }

        .nav-badge {
            position: absolute; top: -2px; right: 24%;
            background: #ef4444; color: white; border-radius: 50%;
            padding: 2px 6px; font-size: 0.65rem; font-weight: bold;
        }

        .nav-badge-blue { background: #be123c; }

        .mobile-nav a.profile-tab {
            background: #be123c; color: white; border-radius: 50%;
            width: 44px; height: 44px; margin-top: -15px;
            justify-content: center; box-shadow: 0 4px 10px rgba(190, 18, 60, 0.4);
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed; inset: 0; background: rgba(136, 19, 55, 0.4);
            display: none; justify-content: center; align-items: center;
            padding: 15px; z-index: 2000; backdrop-filter: blur(3px);
        }

        .modal-card {
            background: white; border-radius: 12px; max-width: 500px; width: 100%;
            padding: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            max-height: 80vh; overflow-y: auto; position: relative;
        }

        .modal-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #fecdd3; padding-bottom: 12px; margin-bottom: 15px; }
        .close-btn { background: none; border: none; font-size: 1.5rem; color: #881337; cursor: pointer; }

        .notif-card { background: #fff5f7; border: 1px solid #fecdd3; border-radius: 8px; padding: 14px; margin-bottom: 12px; }
        .notif-card.approved { border-left: 4px solid #16a34a; }
        .notif-card.rejected { border-left: 4px solid #dc2626; }

        .profile-row { display: flex; justify-content: space-between; border-bottom: 1px solid #ffe4e6; padding: 10px 0; font-size: 0.9rem; }
        .profile-row span:first-child { color: #881337; font-weight: 500; }
        .profile-row span:last-child { color: #0f172a; font-weight: 600; }

        @media (min-width: 769px) { 
            .mobile-nav { display: none; } 
            body { padding-bottom: 0; }
        }
    </style>
</head>
<body>

<div class="navbar">
    <h2>Student Portal</h2>
    <div>
        <span style="margin-right: 12px;"><?= htmlspecialchars($student['name']) ?></span>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</div>

<div class="container">

    <!-- Hero Banner with Oblique Image and Dynamic Time Greeting -->
    <div class="hero-banner">
        <img src="https://encrypted-tbn0.gstatic.com/licensed-image?q=tbn:ANd9GcRWMgSBLPArPQL6QXBBjLXsjeV7Z4ScZY3jKcyVRRQXSmGtuQeTsytwh43pv6lAURSsedAhwkYDoio3YU4" alt="Learners studying together">
        <div class="hero-overlay">
            <h3 style="font-size: 1.25rem;">
                <span id="dynamicGreeting"><?= $timeGreeting ?></span>, <?= htmlspecialchars($student['name']) ?>! 👋
            </h3>
            <p style="font-size: 0.85rem; opacity: 0.9; margin-top: 4px;">Ready to continue your examinations?</p>
        </div>
    </div>

    <div class="card" id="profileCard">
        <h3>Student Profile</h3>
        <p style="margin-top: 8px; color: #64748b;">
            <strong>Class:</strong> <?= htmlspecialchars($student['class']) ?> (<?= htmlspecialchars($student['stream']) ?>)
        </p>
    </div>

    <div class="card" id="examsContainer">
        <h3>All Available Examinations</h3>
        <?php foreach ($allExams as $exam): 
            $isTargeted = (
                empty($exam['target_type']) || 
                $exam['target_type'] === 'all' || 
                $exam['target_class'] === $student['stream'] || 
                $exam['target_class'] === $student['class']
            );

            $requestStatus = null;
            foreach ($requests as $r) {
                if ($r['student_id'] === $student['id'] && $r['exam_id'] === $exam['exam_id']) {
                    $requestStatus = $r['status'];
                    break;
                }
            }

            $canTake = $isTargeted || ($requestStatus === 'approved');
        ?>
            <div class="exam-item">
                <div>
                    <span class="badge">Target: <?= htmlspecialchars($exam['target_class'] ?? 'All') ?></span>
                    <h4 style="color: #0f172a;"><?= htmlspecialchars($exam['title']) ?></h4>
                    <small style="color: #64748b;"><?= htmlspecialchars($exam['subject']) ?> • <?= (int)$exam['duration'] ?> Mins</small>
                </div>

                <div class="action-box">
                    <?php if ($canTake): ?>
                        <a href="take_exam.php?exam_id=<?= urlencode($exam['exam_id']) ?>" class="btn">Take Exam</a>
                        
                        <?php if ($requestStatus === 'approved'): ?>
                            <small class="helper-text text-granted">✔ You have been granted permission to open this exam</small>
                        <?php endif; ?>

                    <?php elseif ($requestStatus === 'pending'): ?>
                        <button class="btn btn-pending" disabled>Request Pending</button>
                        <small class="helper-text text-pending">Waiting for admin authorization...</small>

                    <?php elseif ($requestStatus === 'rejected'): ?>
                        <button class="btn btn-rejected" disabled>Access Denied</button>
                        <small class="helper-text text-rejected">Admin declined your access request.</small>

                    <?php else: ?>
                        <form action="request_access.php" method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="request">
                            <input type="hidden" name="student_id" value="<?= htmlspecialchars($student['id']) ?>">
                            <input type="hidden" name="exam_id" value="<?= htmlspecialchars($exam['exam_id']) ?>">
                            <button type="submit" class="btn btn-request">Request Permission</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Modal 1: Account / Profile Details -->
<div id="accountModal" class="modal-overlay">
    <div class="modal-card">
        <div class="modal-header">
            <h3>👤 Student Account Information</h3>
            <button class="close-btn" onclick="toggleModal('accountModal', false)">&times;</button>
        </div>
        <div style="text-align: center; margin-bottom: 15px;">
            <div style="width: 60px; height: 60px; background: #ffe4e6; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 1.5rem; margin: 0 auto 8px auto;">👤</div>
            <h4 style="color: #0f172a;"><?= htmlspecialchars($student['name']) ?></h4>
            <small style="color: #64748b;"><?= htmlspecialchars($student['id']) ?></small>
        </div>
        <div class="profile-row"><span>Student ID</span><span><?= htmlspecialchars($student['id']) ?></span></div>
        <div class="profile-row"><span>Full Name</span><span><?= htmlspecialchars($student['name']) ?></span></div>
        <div class="profile-row"><span>Academic Class</span><span><?= htmlspecialchars($student['class']) ?></span></div>
        <div class="profile-row"><span>Assigned Stream</span><span><?= htmlspecialchars($student['stream']) ?></span></div>
        <div class="profile-row"><span>Portal Status</span><span style="color: #16a34a;">Active Session</span></div>
        <div style="margin-top: 20px; text-align: center;">
            <a href="logout.php" class="btn" style="width: 100%;">Sign Out</a>
        </div>
    </div>
</div>

<!-- Modal 2: Results Overview -->
<div id="resultsModal" class="modal-overlay">
    <div class="modal-card">
        <div class="modal-header">
            <h3>📊 Academic Results</h3>
            <button class="close-btn" onclick="toggleModal('resultsModal', false)">&times;</button>
        </div>
        <?php if (empty($studentResults)): ?>
            <p style="color: #64748b; text-align: center; padding: 20px 0;">No completed exam results found.</p>
        <?php else: ?>
            <?php foreach ($studentResults as $res): ?>
                <div class="notif-card" style="border-left: 4px solid #be123c;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <strong style="color: #0f172a;"><?= htmlspecialchars($res['exam_title']) ?></strong>
                        <span style="font-size: 1.1rem; font-weight: bold; color: #be123c;"><?= htmlspecialchars($res['score']) ?></span>
                    </div>
                    <p style="font-size: 0.85rem; color: #475569; margin-top: 6px;">
                        Subject: <?= htmlspecialchars($res['subject']) ?> | Grade: <strong><?= htmlspecialchars($res['grade']) ?></strong>
                    </p>
                    <small style="color: #94a3b8; font-size: 0.75rem;">Completed on <?= htmlspecialchars($res['date']) ?></small>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Modal 3: Alerts Notifications -->
<div id="alertsModal" class="modal-overlay">
    <div class="modal-card">
        <div class="modal-header">
            <h3>🔔 Exam Access Alerts</h3>
            <button class="close-btn" onclick="toggleModal('alertsModal', false)">&times;</button>
        </div>

        <?php if (empty($studentNotifications)): ?>
            <p style="color: #64748b; text-align: center; padding: 20px 0;">No new notifications found.</p>
        <?php else: ?>
            <?php foreach ($studentNotifications as $item): 
                $req  = $item['request'];
                $exam = $item['exam'];
                $isApproved = ($req['status'] === 'approved');
            ?>
                <div class="notif-card <?= $isApproved ? 'approved' : 'rejected' ?>">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 6px;">
                        <strong style="color: #0f172a; font-size: 1rem;"><?= htmlspecialchars($exam['title']) ?></strong>
                        <span style="font-size: 0.75rem; font-weight: bold; color: <?= $isApproved ? '#16a34a' : '#dc2626' ?>;">
                            <?= $isApproved ? '✔ GRANTED' : '✖ DECLINED' ?>
                        </span>
                    </div>

                    <p style="font-size: 0.85rem; color: #475569; margin-bottom: 10px;">
                        <strong>Subject:</strong> <?= htmlspecialchars($exam['subject']) ?><br>
                        <strong>Duration:</strong> <?= (int)$exam['duration'] ?> Minutes<br>
                        <strong>Target Class:</strong> <?= htmlspecialchars($exam['target_class'] ?? 'All') ?>
                    </p>

                    <p style="font-size: 0.82rem; color: <?= $isApproved ? '#15803d' : '#b91c1c' ?>; margin-bottom: 12px; background: <?= $isApproved ? '#f0fdf4' : '#fef2f2' ?>; padding: 8px; border-radius: 6px;">
                        <?= $isApproved 
                            ? 'You have been granted permission by the administrator to open and attempt this exam.' 
                            : 'Your request to take this exam was rejected by the administrator.' 
                        ?>
                    </p>

                    <?php if ($isApproved): ?>
                        <a href="take_exam.php?exam_id=<?= urlencode($exam['exam_id']) ?>" class="btn" style="width: 100%; text-align: center;">
                            Open Exam Now
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- 5-Icon Bottom Navigation Bar -->
<div class="mobile-nav">
    <a href="student_dashboard.php" class="active">
        <span>🏠</span><span>Home</span>
    </a>
    <a onclick="scrollToExams()">
        <span>📝</span><span>Exams</span>
        <?php if ($examCount > 0): ?>
            <span class="nav-badge nav-badge-blue"><?= $examCount ?></span>
        <?php endif; ?>
    </a>
    
    <a onclick="toggleModal('accountModal', true)" class="profile-tab">
        <span style="font-size: 1.2rem;">👤</span>
    </a>
    
    <a onclick="toggleModal('resultsModal', true)">
        <span>📊</span><span>Results</span>
    </a>
    <a onclick="toggleModal('alertsModal', true)">
        <span>🔔</span><span>Alerts</span>
        <?php if ($alertCount > 0): ?>
            <span class="nav-badge"><?= $alertCount ?></span>
        <?php endif; ?>
    </a>
</div>

<script>
    function toggleModal(modalId, show) {
        document.getElementById(modalId).style.display = show ? 'flex' : 'none';
    }

    function scrollToExams() {
        const el = document.getElementById('examsContainer');
        if (el) {
            el.scrollIntoView({ behavior: 'smooth' });
        }
    }

    // Client-side time check to ensure real-time local accuracy
    document.addEventListener("DOMContentLoaded", function() {
        const hour = new Date().getHours();
        let greeting = "Good morning";

        if (hour >= 5 && hour < 12) {
            greeting = "Good morning";
        } else if (hour >= 12 && hour < 17) {
            greeting = "Good afternoon";
        } else if (hour >= 17 && hour < 22) {
            greeting = "Good evening";
        } else {
            greeting = "Good night";
        }

        const elem = document.getElementById("dynamicGreeting");
        if (elem) {
            elem.textContent = greeting;
        }
    });
</script>

</body>
</html>