<?php
// C:/Users/HUDSON/Downloads/BUSIC/htdocs/SSMS/admin_dashboard.php
error_reporting(0);
ini_set('display_errors', 0);

$examsFile = __DIR__ . '/data/exams.json';
$allExams  = file_exists($examsFile) ? json_decode(file_get_contents($examsFile), true) : [];

// Handle Exam Creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_type']) && $_POST['action_type'] === 'create_exam') {
    $newExam = [
        'exam_id'      => 'EXAM-' . time(),
        'title'        => trim($_POST['title']),
        'subject'      => trim($_POST['subject']),
        'duration'     => (int)$_POST['duration'],
        'target_class' => trim($_POST['target_class']),
        'created_at'   => date('Y-m-d H:i:s')
    ];
    $allExams[] = $newExam;
    file_put_contents($examsFile, json_encode($allExams, JSON_PRETTY_PRINT));
    header("Location: admin_dashboard.php?msg=exam_created");
    exit;
}

// Handle Exam Deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_type']) && $_POST['action_type'] === 'delete_exam') {
    $examIdToDelete = $_POST['exam_id'];
    $allExams = array_values(array_filter($allExams, function($e) use ($examIdToDelete) {
        return $e['exam_id'] !== $examIdToDelete;
    }));
    file_put_contents($examsFile, json_encode($allExams, JSON_PRETTY_PRINT));
    header("Location: admin_dashboard.php?msg=exam_deleted");
    exit;
}

// Recently Done Exams Data
$recentlyDoneExams = [
    ['exam_id' => 'EXAM-101', 'title' => 'End of Term Mathematics', 'subject' => 'Mathematics', 'total_taken' => 42, 'date' => '2026-08-25', 'avg_score' => '76%'],
    ['exam_id' => 'EXAM-102', 'title' => 'Mid-Term Physics Quiz', 'subject' => 'Physics', 'total_taken' => 38, 'date' => '2026-08-22', 'avg_score' => '68%']
];

// Active Students Registered for Live Monitoring
$liveStudents = [
    [
        'id'        => 'STU-2026-004',
        'name'      => 'Hudson Wamalwa',
        'exam'      => 'Mathematics Paper 1',
        'time_left' => '18:45 min',
        'warnings'  => 0
    ],
    [
        'id'        => 'STU-2026-009',
        'name'      => 'Gedion Wamalwa',
        'exam'      => 'Physics Quiz',
        'time_left' => '05:12 min',
        'warnings'  => 3
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - School Portal</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background-color: #f8fafc; color: #1e293b; padding-bottom: 75px; }

        .navbar { background: #0f172a; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
        .container { max-width: 1000px; margin: 20px auto; padding: 0 15px; }

        .grid-actions { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 25px; }
        .action-card { background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; text-align: center; cursor: pointer; transition: transform 0.15s ease, box-shadow 0.15s ease; }
        .action-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .action-card .icon { font-size: 2rem; margin-bottom: 8px; display: block; }

        .card { background: white; border-radius: 12px; padding: 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 0.88rem; }
        th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid #e2e8f0; }
        th { background: #f1f5f9; color: #475569; font-weight: 600; }

        .badge { padding: 3px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: bold; display: inline-block; }
        .badge-green { background: #dcfce7; color: #15803d; }
        .badge-red { background: #fee2e2; color: #b91c1c; }

        .btn { background: #2563eb; color: white; padding: 6px 12px; border-radius: 6px; font-weight: bold; border: none; cursor: pointer; font-size: 0.8rem; }
        .btn-danger { background: #dc2626; }
        .btn-danger:hover { background: #b91c1c; }

        /* Camera Grid */
        .camera-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 15px; margin-top: 15px; }
        .camera-card { background: #0f172a; color: white; border-radius: 10px; overflow: hidden; position: relative; }
        .camera-feed { width: 100%; height: 180px; object-fit: cover; display: block; background: #000; }
        .camera-overlay { padding: 12px; background: #1e293b; }
        .live-tag { position: absolute; top: 10px; left: 10px; background: #dc2626; color: white; padding: 2px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: bold; text-transform: uppercase; z-index: 10; }

        /* Modal Styles */
        .modal-overlay {
            position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6);
            display: none; justify-content: center; align-items: center;
            padding: 15px; z-index: 2000; backdrop-filter: blur(3px);
        }

        .modal-card {
            background: white; border-radius: 12px; max-width: 800px; width: 100%;
            padding: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            max-height: 85vh; overflow-y: auto; position: relative;
        }

        .modal-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px; margin-bottom: 15px; }
        .close-btn { background: none; border: none; font-size: 1.5rem; color: #64748b; cursor: pointer; }

        .form-group { margin-bottom: 12px; }
        .form-group label { display: block; font-size: 0.82rem; font-weight: bold; margin-bottom: 4px; }
        .form-group input { width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px; }

        /* Mobile Navigation */
        .mobile-nav { 
            position: fixed; bottom: 0; left: 0; right: 0; 
            background: #ffffff; border-top: 1px solid #e2e8f0; 
            display: flex; justify-around: space-around; align-items: center; 
            padding: 8px 0; z-index: 1000;
        }
        .mobile-nav a { flex: 1; color: #64748b; text-decoration: none; font-size: 0.75rem; text-align: center; cursor: pointer; }
    </style>
</head>
<body>

<div class="navbar">
    <h2>SSMS Administration</h2>
    <span>System Administrator</span>
</div>

<div class="container">
    <div class="grid-actions">
        <div class="action-card" onclick="toggleModal('examManagerModal', true)">
            <span class="icon">⚙️</span>
            <h4>Exam Manager</h4>
            <p>Create, Delete & View Exams</p>
        </div>

        <div class="action-card" onclick="toggleModal('cameraModal', true)">
            <span class="icon">📹</span>
            <h4>Live Camera Feed</h4>
            <p>Monitor & Disqualify Students</p>
        </div>
    </div>

    <div class="card">
        <h3>Portal Overview</h3>
        <p style="color: #64748b; font-size: 0.88rem; margin-top: 5px;">
            Select <strong>Exam Manager</strong> to add or delete exam papers, or open <strong>Live Camera Feed</strong> to proctor students streaming from their browser.
        </p>
    </div>
</div>

<!-- Modal 1: Exam Manager -->
<div id="examManagerModal" class="modal-overlay">
    <div class="modal-card">
        <div class="modal-header">
            <h3>⚙️ Exam Manager</h3>
            <button class="close-btn" onclick="toggleModal('examManagerModal', false)">&times;</button>
        </div>

        <div style="background: #f8fafc; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #e2e8f0;">
            <h4 style="margin-bottom: 10px;">➕ Create New Examination</h4>
            <form action="admin_dashboard.php" method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px;">
                <input type="hidden" name="action_type" value="create_exam">
                <div class="form-group">
                    <label>Exam Title</label>
                    <input type="text" name="title" required placeholder="e.g., Form 2 Biology Test">
                </div>
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" name="subject" required placeholder="e.g., Biology">
                </div>
                <div class="form-group">
                    <label>Duration (Minutes)</label>
                    <input type="number" name="duration" required placeholder="45">
                </div>
                <div class="form-group">
                    <label>Target Class/Stream</label>
                    <input type="text" name="target_class" placeholder="Form 2 Red or All">
                </div>
                <div style="grid-column: 1 / -1;">
                    <button type="submit" class="btn">Publish Exam</button>
                </div>
            </form>
        </div>

        <h4 style="margin-bottom: 8px;">📋 Active Exams List</h4>
        <div class="table-responsive" style="margin-bottom: 20px;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Subject</th>
                        <th>Duration</th>
                        <th>Target</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($allExams)): ?>
                        <tr><td colspan="6" style="text-align:center;">No active exams found. Create one above.</td></tr>
                    <?php else: ?>
                        <?php foreach ($allExams as $e): ?>
                            <tr>
                                <td><?= htmlspecialchars($e['exam_id']) ?></td>
                                <td><strong><?= htmlspecialchars($e['title']) ?></strong></td>
                                <td><?= htmlspecialchars($e['subject']) ?></td>
                                <td><?= (int)$e['duration'] ?> Mins</td>
                                <td><span class="badge badge-green"><?= htmlspecialchars($e['target_class'] ?? 'All') ?></span></td>
                                <td>
                                    <form action="admin_dashboard.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this exam?');">
                                        <input type="hidden" name="action_type" value="delete_exam">
                                        <input type="hidden" name="exam_id" value="<?= htmlspecialchars($e['exam_id']) ?>">
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <h4>📜 Recently Finished Examinations</h4>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Exam ID</th>
                        <th>Exam Title</th>
                        <th>Subject</th>
                        <th>Completed</th>
                        <th>Completion Date</th>
                        <th>Avg Score</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentlyDoneExams as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['exam_id']) ?></td>
                            <td><strong><?= htmlspecialchars($r['title']) ?></strong></td>
                            <td><?= htmlspecialchars($r['subject']) ?></td>
                            <td><?= $r['total_taken'] ?> Students</td>
                            <td><?= $r['date'] ?></td>
                            <td><strong style="color: #2563eb;"><?= $r['avg_score'] ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal 2: Live Camera Feed -->
<div id="cameraModal" class="modal-overlay">
    <div class="modal-card">
        <div class="modal-header">
            <h3>📹 Live Proctoring Stream</h3>
            <button class="close-btn" onclick="toggleModal('cameraModal', false)">&times;</button>
        </div>
        <div class="camera-grid">
            <?php foreach ($liveStudents as $student): ?>
                <div class="camera-card">
                    <span class="live-tag">LIVE</span>
                    <img 
                        class="student-feed-img camera-feed" 
                        data-student-id="<?= htmlspecialchars($student['id']) ?>" 
                        src="data/streams/<?= htmlspecialchars($student['id']) ?>.jpg" 
                        alt="Live Feed"
                    >
                    <div class="camera-overlay">
                        <strong style="font-size:0.9rem;"><?= htmlspecialchars($student['name']) ?></strong>
                        <p style="font-size:0.75rem; color:#94a3b8;"><?= htmlspecialchars($student['exam']) ?></p>
                        <small style="font-size:0.7rem; color:#f87171;">Time Left: <?= htmlspecialchars($student['time_left']) ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
    function toggleModal(id, show) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.style.display = show ? 'flex' : 'none';
        }
    }

    const activeRequests = {};

    // Refresh active student feeds smoothly
    setInterval(function() {
        document.querySelectorAll('.student-feed-img').forEach(function(img) {
            const studentId = img.getAttribute('data-student-id');
            if (!studentId) return;

            // Prevent stacking if request for this student is still pending
            if (activeRequests[studentId]) return;

            activeRequests[studentId] = true;
            
            const nextFrame = new Image();
            nextFrame.onload = function() {
                img.src = this.src;
                activeRequests[studentId] = false;
            };
            nextFrame.onerror = function() {
                activeRequests[studentId] = false;
            };
            // Preload new frame off-screen before rendering to eliminate flicker
            nextFrame.src = 'data/streams/' + studentId + '.jpg?t=' + Date.now();
        });
    }, 250);
</script>